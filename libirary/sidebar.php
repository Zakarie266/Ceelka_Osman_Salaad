<div id="sidebar-overlay" class="hidden fixed inset-0 z-[1037] bg-black/50"></div>
<aside id="sidebar" class="app-sidebar fixed inset-y-0 left-0 z-[1038] flex flex-col text-[#b6d4df] bg-[linear-gradient(180deg,#0b2a3d_0%,#0a3b52_60%,#0b4a63_100%)] shadow-[0_14px_28px_rgba(0,0,0,.25),0_10px_10px_rgba(0,0,0,.22)]">

  <a href="index.php" class="flex items-center h-[60px] px-4 border-b border-white/10 text-white no-underline">
    <img src="dist/img/OsmanSalad.png" alt="Logo" class="w-[33px] h-[33px] ml-[.8rem] mr-2 rounded-full object-cover ring-2 ring-white/25 shadow-md">
    <span class="sb-brand-text sb-text font-bold text-[15px] tracking-[.2px] whitespace-nowrap">Ceelka Osman Salad</span>
  </a>

  <div class="sb-scroll flex-1 px-2 overflow-y-auto">
    <div class="sb-user flex mt-4 pb-4 mb-4 border-b border-white/10">
      <div class="pl-[.8rem]">
        <img src="dist/img/OsmanSalad.png" class="w-[2.1rem] h-[2.1rem] rounded-full object-cover shadow-md" alt="User">
      </div>
      <div class="py-[5px] pr-[5px] pl-[10px] leading-[1.2]">
        <a href="index.php" class="block text-[.9rem] font-medium text-[#e2f3f8]"><?php echo htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8'); echo " | "; echo htmlspecialchars((string) (isset($_SESSION['UserType']) ? $_SESSION['UserType'] : ''), ENT_QUOTES, 'UTF-8'); ?></a>
      </div>
    </div>

    <nav class="mt-2" aria-label="Main menu">
      <ul class="m-0 p-0 list-none" role="menu">
        <li>
          <a href="index.php" class="sb-link" title="Dashboard"><i class="sb-icon fas fa-tachometer-alt"></i><span class="sb-text">Dashboard</span></a>
        </li>

        <!-- Admin Area -->
        <li class="tree-item">
          <a href="#" class="sb-link" title="Admin Area" data-tree-toggle aria-expanded="false">
            <i class="sb-icon fas fa-toolbox"></i><span class="sb-text">Admin Area</span>
            <span class="sb-badge absolute right-[2.2rem] top-[.7rem] px-[.4em] py-[.25em] rounded text-[75%] font-bold leading-none text-white bg-[#17a2b8]">1</span>
            <i class="sb-arrow fas fa-angle-left absolute right-4 top-[.7rem]"></i>
          </a>
          <ul class="tree-menu">
            <li><a href="VeiwUser.php" class="sb-link" title="Users"><i class="sb-icon fas fa-user"></i><span class="sb-text">Users</span></a></li>
          </ul>
        </li>

        <!-- Transaction Area -->
        <li class="tree-item">
          <a href="#" class="sb-link" title="Transaction Area" data-tree-toggle aria-expanded="false">
            <i class="sb-icon fas fa-briefcase"></i><span class="sb-text">Transaction Area</span>
            <span class="sb-badge absolute right-[2.2rem] top-[.7rem] px-[.4em] py-[.25em] rounded text-[75%] font-bold leading-none text-white bg-[#17a2b8]">6</span>
            <i class="sb-arrow fas fa-angle-left absolute right-4 top-[.7rem]"></i>
          </a>
          <ul class="tree-menu">
            <li><a href="VeiwCustomer.php" class="sb-link" title="Customers"><i class="sb-icon fas fa-portrait"></i><span class="sb-text">Customers</span></a></li>
            <li><a href="VeiwCharge.php" class="sb-link" title="Charge"><i class="sb-icon fas fa-money-bill-wave"></i><span class="sb-text">Charge</span></a></li>
            <li><a href="VeiwChargeAndReceipt.php" class="sb-link" title="Charge &amp; Receipt"><i class="sb-icon fas fa-money-bill-wave"></i><span class="sb-text">Charge &amp; Receipt</span></a></li>
            <li><a href="VeiwReceive.php" class="sb-link" title="Receipts"><i class="sb-icon fas fa-hand-holding-usd"></i><span class="sb-text">Receipts</span></a></li>
            <li><a href="VeiwAccoun.php" class="sb-link" title="Accounts"><i class="sb-icon fas fa-shopping-bag"></i><span class="sb-text">Accounts</span></a></li>
            <li><a href="VeiwSupplier.php" class="sb-link" title="Suppliers"><i class="sb-icon fas fa-clipboard-list"></i><span class="sb-text">Suppliers</span></a></li>
            <li><a href="VeiwPayment.php" class="sb-link" title="Payments"><i class="sb-icon fas fa-money-bill-wave"></i><span class="sb-text">Payments</span></a></li>
          </ul>
        </li>

        <!-- Employee Area -->
        <li class="tree-item">
          <a href="#" class="sb-link" title="Employee Area" data-tree-toggle aria-expanded="false">
            <i class="sb-icon fas fa-users"></i><span class="sb-text">Employee Area</span>
            <span class="sb-badge absolute right-[2.2rem] top-[.7rem] px-[.4em] py-[.25em] rounded text-[75%] font-bold leading-none text-white bg-[#17a2b8]">2</span>
            <i class="sb-arrow fas fa-angle-left absolute right-4 top-[.7rem]"></i>
          </a>
          <ul class="tree-menu">
            <li><a href="VeiwEmployees.php" class="sb-link" title="Employees"><i class="sb-icon fas fa-user"></i><span class="sb-text">Employees</span></a></li>
            <li><a href="VeiwSalary.php" class="sb-link" title="Salary Payments"><i class="sb-icon fas fa-money-bill-wave"></i><span class="sb-text">Salary Payments</span></a></li>
          </ul>
        </li>

        <!-- Reports -->
        <li class="tree-item">
          <a href="index.php#report-customer" class="sb-link" title="Reports" data-tree-toggle aria-expanded="false">
            <i class="sb-icon fas fa-chart-line"></i><span class="sb-text">Reports</span>
            <span class="sb-badge absolute right-[2.2rem] top-[.7rem] px-[.4em] py-[.25em] rounded text-[75%] font-bold leading-none text-white bg-[#17a2b8]">4</span>
            <i class="sb-arrow fas fa-angle-left absolute right-4 top-[.7rem]"></i>
          </a>
          <ul class="tree-menu">
            <li><a href="index.php#report-customer" class="sb-link" title="Customer Report"><i class="sb-icon fas fa-list"></i><span class="sb-text">Customer Report</span></a></li>
            <li><a href="index.php#report-message" class="sb-link" title="Message Report"><i class="sb-icon fas fa-list"></i><span class="sb-text">Message Report</span></a></li>
            <li><a href="index.php#report-balance" class="sb-link" title="Balance Report"><i class="sb-icon fas fa-list"></i><span class="sb-text">Balance Report</span></a></li>
            <li><a href="index.php#report-account" class="sb-link" title="Accoun Report"><i class="sb-icon fas fa-list"></i><span class="sb-text">Accoun Report</span></a></li>
          </ul>
        </li>

      </ul>
    </nav>
  </div>
</aside>
