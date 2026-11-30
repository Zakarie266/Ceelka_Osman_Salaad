<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Menu"><i class="fas fa-bars"></i></a>
    </li>
    <li class="nav-item d-none d-md-inline-block"><a href="index.php" class="nav-link"><i class="fas fa-home mr-1"></i>Home</a></li>
    <li class="nav-item d-none d-md-inline-block"><a href="VeiwCustomer.php" class="nav-link"><i class="fas fa-users mr-1"></i>Customers</a></li>
    <li class="nav-item d-none d-lg-inline-block"><a href="VeiwChargeAndReceipt.php" class="nav-link"><i class="fas fa-file-invoice-dollar mr-1"></i>Charge &amp; Receipt</a></li>
    <li class="nav-item d-none d-lg-inline-block"><a href="VeiwReceive.php" class="nav-link"><i class="fas fa-receipt mr-1"></i>Receipt</a></li>
    <li class="nav-item d-none d-lg-inline-block"><a href="VeiwPayment.php" class="nav-link"><i class="fas fa-money-check-alt mr-1"></i>Payment</a></li>
    <li class="nav-item d-none d-xl-inline-block"><a href="index.php#report-customer" class="nav-link"><i class="fas fa-chart-bar mr-1"></i>Reports</a></li>
  </ul>

  <ul class="navbar-nav ml-auto align-items-center">
    <li class="nav-item">
      <a class="nav-link" data-widget="fullscreen" href="#" role="button" aria-label="Fullscreen"><i class="fas fa-expand-arrows-alt"></i></a>
    </li>
    <li class="nav-item dropdown">
      <a class="nav-link user-chip" data-toggle="dropdown" href="#" aria-expanded="false">
        <img src="dist/img/OsmanSalad.png" alt="">
        <span class="d-none d-sm-block text-left">
          <b><?php echo htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></b>
          <small><?php echo htmlspecialchars((string) (isset($_SESSION['UserType']) ? $_SESSION['UserType'] : ''), ENT_QUOTES, 'UTF-8'); ?></small>
        </span>
        <i class="fas fa-chevron-down small text-muted"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-right">
        <a href="Backup/backup.php" class="dropdown-item"><i class="fas fa-database mr-2 text-muted"></i> Backup</a>
        <a href="libirary/RestoreBackup.php" class="dropdown-item"><i class="fas fa-undo mr-2 text-muted"></i> Restore</a>
        <div class="dropdown-divider"></div>
        <a href="logout.php" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt mr-2"></i> Log out</a>
      </div>
    </li>
  </ul>
</nav>
