#!/usr/bin/env bash
#
# Deployer 0xd3adbeef.no (branch web-2007) til /var/www/html/public-2007.
#
# Kjøres på serveren, fra hvor som helst. Skriptet trenger ikke repoet:
# det kloner branchen til en tmp-mappe, sjekker PHP-syntaks og rsyncer
# resultatet inn i public-2007 som brukeren potetskiver.
#
#   ./deploy.sh              # deploy
#   ./deploy.sh --dry-run    # vis hva som ville blitt endret
#
# data/ (besøkstelleren) blir aldri overskrevet.
#
# Kan overstyres med miljøvariabler:
#   REPO_URL      (standard: https://github.com/potetskiver/0xd3adbeef.no.git)
#   BRANCH        (standard: web-2007)
#   DEPLOY_PATH   (standard: /var/www/html/public-2007)
#   DEPLOY_USER   (standard: potetskiver)
#   WEB_GROUP     gruppen PHP-FPM kjører som, får skrive i data/ (standard: www-data)

set -euo pipefail

REPO_URL="${REPO_URL:-https://github.com/potetskiver/0xd3adbeef.no.git}"
BRANCH="${BRANCH:-web-2007}"
DEPLOY_PATH="${DEPLOY_PATH:-/var/www/html/public-2007}"
DEPLOY_USER="${DEPLOY_USER:-potetskiver}"
WEB_GROUP="${WEB_GROUP:-www-data}"
DRY_RUN="${DRY_RUN:-0}"

case "${1:-}" in
  -n|--dry-run) DRY_RUN=1 ;;
  -h|--help)    sed -n '3,19p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
  "")           ;;
  *)            echo "Ukjent argument: $1 (prøv --help)" >&2; exit 2 ;;
esac

c_blue=$'\033[1;34m'; c_green=$'\033[1;32m'; c_yellow=$'\033[1;33m'; c_red=$'\033[1;31m'; c_off=$'\033[0m'
say()  { printf '%s==>%s %s\n' "$c_blue" "$c_off" "$*"; }
ok()   { printf '%s ✔ %s %s\n' "$c_green" "$c_off" "$*"; }
warn() { printf '%s ! %s %s\n' "$c_yellow" "$c_off" "$*" >&2; }
die()  { printf '%s ✘ %s %s\n' "$c_red" "$c_off" "$*" >&2; exit 1; }

# --- Kjør som potetskiver -----------------------------------------------------

if [[ "$(id -un)" != "$DEPLOY_USER" ]]; then
  command -v sudo >/dev/null || die "Du er ikke $DEPLOY_USER, og sudo mangler."
  self="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)/$(basename "${BASH_SOURCE[0]}")"
  say "Bytter til $DEPLOY_USER"
  exec sudo -u "$DEPLOY_USER" -- env \
    REPO_URL="$REPO_URL" BRANCH="$BRANCH" DEPLOY_PATH="$DEPLOY_PATH" \
    DEPLOY_USER="$DEPLOY_USER" WEB_GROUP="$WEB_GROUP" DRY_RUN="$DRY_RUN" \
    bash "$self"
fi

# --- Sjekker ----------------------------------------------------------------

for cmd in git rsync; do
  command -v "$cmd" >/dev/null || die "$cmd mangler."
done
[[ -d "$DEPLOY_PATH" && -w "$DEPLOY_PATH" ]] \
  || die "$DEPLOY_PATH finnes ikke eller er ikke skrivbar for $DEPLOY_USER. Kjør: sudo mkdir -p $DEPLOY_PATH && sudo chown $DEPLOY_USER: $DEPLOY_PATH"

# --- Klon til tmp ---------------------------------------------------------------

work="$(mktemp -d "${TMPDIR:-/tmp}/0xd3adbeef-deploy.XXXXXX")"
trap 'rm -rf "$work"' EXIT
stage="$work/site"

say "Kloner $BRANCH fra $REPO_URL"
git clone --quiet --depth 1 --single-branch --branch "$BRANCH" "$REPO_URL" "$stage" \
  || die "Klarte ikke å klone $BRANCH."
rev="$(git -C "$stage" log -1 --format='%h %s')"
ok "Hentet $rev"

# Ting som ikke skal ut på nettet
rm -rf "$stage/.git" "$stage/deploy.sh" "$stage/CLAUDE.md" "$stage/nginx" "$stage/README.md" \
       "$stage/.gitignore" "$stage/.gitattributes" "$stage/data/.gitignore"
find "$stage" -name '.DS_Store' -delete
find "$stage" -type d -exec chmod 755 {} +
find "$stage" -type f -exec chmod 644 {} +

if command -v php >/dev/null; then
  say "Sjekker PHP-syntaks"
  while IFS= read -r -d '' f; do
    php -l "$f" >/dev/null || die "Syntaksfeil i ${f#"$stage"/}. Ingenting er deployet."
  done < <(find "$stage" -name '*.php' -print0)
  ok "PHP ser fint ut"
else
  warn "php-cli finnes ikke, hopper over syntakssjekk."
fi

# --- Flytt over -------------------------------------------------------------

rsync_opts=(
  -rlpt --delete --delay-updates
  --filter='P data/'           # beskytt telleren mot --delete
  --exclude='data/counter.txt'
  --itemize-changes
)
[[ "$DRY_RUN" == "1" ]] && rsync_opts+=(--dry-run) && warn "TØRRKJØRING, ingenting endres."

say "Oppdaterer $DEPLOY_PATH"
rsync "${rsync_opts[@]}" "$stage/" "$DEPLOY_PATH/"

if [[ "$DRY_RUN" != "1" ]]; then
  # data/ må være skrivbar for PHP for at besøkstelleren skal virke
  mkdir -p "$DEPLOY_PATH/data"
  touch "$DEPLOY_PATH/data/counter.txt"
  if chgrp "$WEB_GROUP" "$DEPLOY_PATH/data" "$DEPLOY_PATH/data/counter.txt" 2>/dev/null; then
    chmod 2775 "$DEPLOY_PATH/data"
    chmod 664 "$DEPLOY_PATH/data/counter.txt"
  else
    warn "Fikk ikke satt gruppe $WEB_GROUP på data/. Hvis PHP ikke kjører som $DEPLOY_USER viser telleren bare streker."
    warn "Fiks: legg $DEPLOY_USER i gruppen $WEB_GROUP, eller: sudo chgrp $WEB_GROUP $DEPLOY_PATH/data{,/counter.txt}"
  fi
fi

ok "Ferdig! 🎄  $BRANCH @ $rev"
