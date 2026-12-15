<?php
defined('AERO') || exit;

// Sideoppsett: header, innhold + sidebar i to kolonner, footer.
require __DIR__ . '/header.php';
?>
  <div id="cols">
    <div id="main">
<?php require ROOT . '/inc/views/' . $view . '.php'; ?>
    </div>

<?php require __DIR__ . '/sidebar.php'; ?>
  </div>

<?php require __DIR__ . '/footer.php';
