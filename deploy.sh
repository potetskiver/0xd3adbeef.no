#!/usr/bin/env bash
#
# Deployer 2007-versjonen av 0xd3adbeef.no til /var/www/html/public-2007
# som brukeren potetskiver.
#
#   ./deploy.sh                  # kjøres på serveren selv
#   ./deploy.sh min-server.no    # fra egen maskin, via ssh som potetskiver@min-server.no
#   DRY_RUN=1 ./deploy.sh ...    # vis hva som ville blitt endret, uten å gjøre noe
#
# Skriptet deployer ALLTID branchen web-2007, uansett hvilken branch du står
# på. Det er siste commit på web-2007 som går ut, ikke filer som ligger og
# slenger i arbeidsmappen. data/ (besøkstelleren) blir aldri overskrevet.
#
# Miljøvariabler:
#   DEPLOY_USER   (standard: potetskiver)
#   DEPLOY_PATH   (standard: /var/www/html/public-2007)
#   DEPLOY_HOST   (alternativ til første argument)
#   WEB_GROUP     gruppen PHP kjører som, får skrive i data/ (standard: www-data)
#   DRY_RUN       sett til 1 for tørrkjøring

set -euo pipefail

DEPLOY_USER="${DEPLOY_USER:-potetskiver}"
DEPLOY_PATH="${DEPLOY_PATH:-/var/www/html/public-2007}"
DEPLOY_HOST="${1:-${DEPLOY_HOST:-}}"
WEB_GROUP="${WEB_GROUP:-www-data}"
BRANCH="web-2007"

c_blue=$'\033[1;34m'; c_green=$'\033[1;32m'; c_yellow=$'\033[1;33m'; c_red=$'\033[1;31m'; c_off=$'\033[0m'
say()  { printf '%s==>%s %s\n' "$c_blue" "$c_off" "$*"; }
ok()   { printf '%s ✔ %s %s\n' "$c_green" "$c_off" "$*"; }
warn() { printf '%s ! %s %s\n' "$c_yellow" "$c_off" "$*" >&2; }
die()  { printf '%s ✘ %s %s\n' "$c_red" "$c_off" "$*" >&2; exit 1; }

cd "$(dirname "$0")"
git rev-parse --is-inside-work-tree >/dev/null 2>&1 || die "Må kjøres fra git-repoet."

# --- Sjekker ----------------------------------------------------------------

git rev-parse --verify --quiet "refs/heads/$BRANCH" >/dev/null \
  || die "Fant ikke branchen '$BRANCH'. Kjør: git fetch origin $BRANCH:$BRANCH"

current_branch="$(git rev-parse --abbrev-ref HEAD)"
if [[ "$current_branch" != "$BRANCH" ]]; then
  warn "Du står på '$current_branch', men det er '$BRANCH' som deployes."
elif [[ -n "$(git status --porcelain)" ]]; then
  warn "Du har ucommittede endringer på $BRANCH. De blir IKKE med."
fi

# Advar hvis lokal branch og origin har gått hver sin vei
if git rev-parse --verify --quiet "refs/remotes/origin/$BRANCH" >/dev/null; then
  read -r behind ahead < <(git rev-list --left-right --count "origin/$BRANCH...$BRANCH")
  (( behind > 0 )) && warn "$BRANCH er $behind commit(s) bak origin/$BRANCH. Glemt git pull?"
  (( ahead > 0 ))  && warn "$BRANCH har $ahead commit(s) som ikke er pushet."
fi

command -v rsync >/dev/null || die "rsync mangler."

if [[ -z "$DEPLOY_HOST" && "$(uname -s)" == "Darwin" ]]; then
  die "Du kjører på en Mac uten å oppgi server. Bruk: ./deploy.sh <server>"
fi

# --- Bygg en ren kopi av web-2007 ---------------------------------------------

stage="$(mktemp -d "${TMPDIR:-/tmp}/aero-deploy.XXXXXX")"
trap 'rm -rf "$stage"' EXIT

say "Pakker ut $BRANCH @ $(git rev-parse --short "$BRANCH")"
git archive --format=tar "refs/heads/$BRANCH" | tar -x -C "$stage"

# Ting som ikke skal ut på nettet
rm -rf "$stage/deploy.sh" "$stage/nginx" "$stage/README.md" "$stage/.gitignore" "$stage/.gitattributes" \
       "$stage/data/.gitignore"
find "$stage" -name '.DS_Store' -delete
# Rettigheter settes her og ikke med rsync --chmod, som macOS sin rsync ikke kan
find "$stage" -type d -exec chmod 755 {} +
find "$stage" -type f -exec chmod 644 {} +
chmod 755 "$stage"

if command -v php >/dev/null; then
  say "Sjekker PHP-syntaks"
  while IFS= read -r -d '' f; do
    php -l "$f" >/dev/null || die "Syntaksfeil i ${f#"$stage"/}"
  done < <(find "$stage" -name '*.php' -print0)
  ok "PHP ser fint ut"
else
  warn "php finnes ikke lokalt, hopper over syntakssjekk."
fi

# --- Rsync ------------------------------------------------------------------

rsync_opts=(
  -rlptz --delete --delay-updates
  --filter='P data/'          # beskytt telleren mot --delete
  --exclude='data/counter.txt'
  --itemize-changes
)
[[ "${DRY_RUN:-0}" == "1" ]] && rsync_opts+=(--dry-run) && warn "TØRRKJØRING, ingenting endres."

# Kommandoer som kjøres etter rsync, på målmaskinen, som DEPLOY_USER.
# data/ må være skrivbar for PHP for at besøkstelleren skal virke.
post_cmds="set -e
cd '$DEPLOY_PATH'
mkdir -p data
touch data/counter.txt
if chgrp '$WEB_GROUP' data data/counter.txt 2>/dev/null; then
  chmod 2775 data && chmod 664 data/counter.txt
  echo 'data/ er skrivbar for gruppen $WEB_GROUP'
else
  echo 'OBS: fikk ikke satt gruppe $WEB_GROUP på data/. Hvis PHP ikke kjører som $DEPLOY_USER viser telleren bare streker.'
  echo '     Fiks: legg $DEPLOY_USER i gruppen $WEB_GROUP, eller: sudo chgrp $WEB_GROUP $DEPLOY_PATH/data{,/counter.txt}'
fi"

if [[ -n "$DEPLOY_HOST" ]]; then
  target="$DEPLOY_USER@$DEPLOY_HOST"
  say "Deployer til $target:$DEPLOY_PATH"
  ssh "$target" "test -d '$DEPLOY_PATH' && test -w '$DEPLOY_PATH'" \
    || die "$DEPLOY_PATH finnes ikke eller er ikke skrivbar for $DEPLOY_USER på $DEPLOY_HOST."
  rsync "${rsync_opts[@]}" -e ssh "$stage/" "$target:$DEPLOY_PATH/"
  [[ "${DRY_RUN:-0}" == "1" ]] || ssh "$target" "$post_cmds"
else
  # Lokalt på serveren. Er vi ikke potetskiver allerede, kjør som potetskiver.
  as_user=()
  if [[ "$(id -un)" != "$DEPLOY_USER" ]]; then
    command -v sudo >/dev/null || die "Du er ikke $DEPLOY_USER, og sudo mangler."
    as_user=(sudo -u "$DEPLOY_USER")
  fi
  say "Deployer lokalt til $DEPLOY_PATH som $DEPLOY_USER"
  ${as_user[@]+"${as_user[@]}"} test -d "$DEPLOY_PATH" -a -w "$DEPLOY_PATH" \
    || die "$DEPLOY_PATH finnes ikke eller er ikke skrivbar for $DEPLOY_USER. Kjør: sudo mkdir -p $DEPLOY_PATH && sudo chown $DEPLOY_USER: $DEPLOY_PATH"
  ${as_user[@]+"${as_user[@]}"} rsync "${rsync_opts[@]}" "$stage/" "$DEPLOY_PATH/"
  [[ "${DRY_RUN:-0}" == "1" ]] || ${as_user[@]+"${as_user[@]}"} bash -c "$post_cmds"
fi

ok "Ferdig! 🎄  $BRANCH @ $(git log -1 --format='%h %s' "$BRANCH")"
