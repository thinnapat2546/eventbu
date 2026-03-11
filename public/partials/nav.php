<?php $current = basename($_SERVER['PHP_SELF']); ?>
<div class="app">
<aside class="sidebar">
  <div class="brand">Event Borrowing</div>
  <nav>
    <a href="dashboard.php" class="<?= $current==='dashboard.php'?'active':'' ?>">Dashboard</a>
    <a href="users.php" class="<?= $current==='users.php'?'active':'' ?>">Users</a>
    <a href="equipment.php" class="<?= $current==='equipment.php'?'active':'' ?>">Equipment</a>
    <a href="audit_logs.php" class="<?= $current==='audit_logs.php'?'active':'' ?>">Audit</a>
    <a href="barcode_bulk.php" class="<?= $current==='barcode_bulk.php'?'active':'' ?>">Barcode Bulk</a>
    <a href="settings.php" class="<?= $current==='settings.php'?'active':'' ?>">Settings</a>
  </nav>
</aside>
