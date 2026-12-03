<nav class="app-header app-offset relative z-30 flex items-center min-h-[57px] px-4 py-2 bg-white border-b border-line shadow-[0_1px_3px_rgba(15,23,42,.04)]">
  <ul class="nav-top flex items-center m-0 p-0 list-none">
    <li>
      <a class="block mx-[2px] px-3 py-[.45rem] rounded-lg font-medium text-slate-700 hover:bg-slate-100 hover:text-brand" data-sidebar-toggle href="#" role="button" aria-label="Menu"><i class="fas fa-bars"></i></a>
    </li>
    <li class="hidden md:inline-block"><a href="index.php" class="block mx-[2px] px-3 py-[.45rem] rounded-lg font-medium text-slate-700 hover:bg-slate-100 hover:text-brand"><i class="fas fa-home mr-1"></i>Home</a></li>
    <li class="hidden md:inline-block"><a href="VeiwCustomer.php" class="block mx-[2px] px-3 py-[.45rem] rounded-lg font-medium text-slate-700 hover:bg-slate-100 hover:text-brand"><i class="fas fa-users mr-1"></i>Customers</a></li>
    <li class="hidden lg:inline-block"><a href="VeiwChargeAndReceipt.php" class="block mx-[2px] px-3 py-[.45rem] rounded-lg font-medium text-slate-700 hover:bg-slate-100 hover:text-brand"><i class="fas fa-file-invoice-dollar mr-1"></i>Charge &amp; Receipt</a></li>
    <li class="hidden lg:inline-block"><a href="VeiwReceive.php" class="block mx-[2px] px-3 py-[.45rem] rounded-lg font-medium text-slate-700 hover:bg-slate-100 hover:text-brand"><i class="fas fa-receipt mr-1"></i>Receipt</a></li>
    <li class="hidden lg:inline-block"><a href="VeiwPayment.php" class="block mx-[2px] px-3 py-[.45rem] rounded-lg font-medium text-slate-700 hover:bg-slate-100 hover:text-brand"><i class="fas fa-money-check-alt mr-1"></i>Payment</a></li>
    <li class="hidden xl:inline-block"><a href="index.php#report-customer" class="block mx-[2px] px-3 py-[.45rem] rounded-lg font-medium text-slate-700 hover:bg-slate-100 hover:text-brand"><i class="fas fa-chart-bar mr-1"></i>Reports</a></li>
  </ul>

  <ul class="flex items-center gap-1 m-0 ml-auto p-0 list-none">
    <li>
      <a class="block mx-[2px] px-3 py-[.45rem] rounded-lg font-medium text-slate-700 hover:bg-slate-100 hover:text-brand" data-fullscreen href="#" role="button" aria-label="Fullscreen"><i class="fas fa-expand-arrows-alt"></i></a>
    </li>
    <li class="relative">
      <a class="flex items-center gap-[.55rem] py-[.3rem] pl-[.35rem] pr-[.7rem] border border-line rounded-[10px] text-slate-700 hover:bg-slate-50" data-dropdown href="#" aria-expanded="false">
        <img src="dist/img/OsmanSalad.png" alt="" class="w-[26px] h-[26px] rounded-full object-cover">
        <span class="hidden sm:block text-left">
          <b class="block text-[.85rem] leading-[1.15]"><?php echo htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></b>
          <small class="block leading-none text-muted"><?php echo htmlspecialchars((string) (isset($_SESSION['UserType']) ? $_SESSION['UserType'] : ''), ENT_QUOTES, 'UTF-8'); ?></small>
        </span>
        <i class="fas fa-chevron-down text-[.8em] text-muted"></i>
      </a>
      <div class="dd-panel absolute right-0 top-full z-[1000] mt-[.125rem] min-w-[10rem] p-[.4rem] bg-white border border-line rounded-xl shadow-card">
        <a href="Backup/backup.php" class="block px-6 py-1 rounded-lg text-[.92rem] text-ink hover:bg-slate-100"><i class="fas fa-database mr-2 text-muted"></i> Backup</a>
        <a href="libirary/RestoreBackup.php" class="block px-6 py-1 rounded-lg text-[.92rem] text-ink hover:bg-slate-100"><i class="fas fa-undo mr-2 text-muted"></i> Restore</a>
        <div class="my-2 border-t border-line"></div>
        <a href="logout.php" class="block px-6 py-1 rounded-lg text-[.92rem] text-red-600 hover:bg-slate-100"><i class="fas fa-sign-out-alt mr-2"></i> Log out</a>
      </div>
    </li>
  </ul>
</nav>
