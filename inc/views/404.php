<?php
defined('AERO') || exit;
/** 404-siden. Får: $msg */

$homeUrl = url('/');
$blogUrl = url('blog/');
?>
<div class="panel center">
  <div class="dialog">
    <div class="dialog-bar">Feil</div>
    <div class="dialog-body">
      <span class="dialog-icon" aria-hidden="true">!</span>
      <div>
        <b>404: Siden ble ikke funnet</b>
        <p><?= e($msg) ?></p>
      </div>
    </div>
    <div class="dialog-btns">
      <a class="btn btn-aqua" href="<?= e($homeUrl) ?>">OK</a>
      <a class="btn btn-silver" href="<?= e($blogUrl) ?>">Til bloggen</a>
    </div>
  </div>
</div>
