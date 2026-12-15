<?php
defined('AERO') || exit;

// Sideoppsett: header, tre kolonner (sidebar | innhold | sidebar-right), footer.
require __DIR__ . '/header.php';
?>
  <div id="cols">
    <div id="main">
<?php require ROOT . '/inc/views/' . $view . '.php'; ?>
    </div>

<?php require __DIR__ . '/sidebar.php'; ?>
<?php require __DIR__ . '/sidebar-right.php'; ?>
  </div>

<?php require __DIR__ . '/footer.php';
