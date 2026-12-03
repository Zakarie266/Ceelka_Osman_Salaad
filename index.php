<?php
/**
 * index.php  -  Dashboard + Professional Reports in one page.
 * Report tabs are opened with index.php#report-customer | #report-account | #report-balance | #report-message
 */
require_once __DIR__ . '/conn.php';
require_once __DIR__ . '/libirary/functions.php';
require_login();

$stats     = dashboard_stats($conn);
$monthly   = dashboard_monthly($conn);
$reports   = report_catalog();
$customers = report_options($conn, 'customers');
$accounts  = report_options($conn, 'accounts');
$months    = report_options($conn, 'months');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include(__DIR__ . "/libirary/head.php"); ?>
</head>
<body>
<div class="min-h-screen flex flex-col">

  <!-- Preloader -->
  <div class="preloader fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-white">
    <img class="animate-shake" src="dist/img/OsmanSalad.png" alt="Ceelka Osman Salad" height="60" width="60">
  </div>

  <?php include(__DIR__ . "/libirary/navbar.php"); ?>
  <?php include(__DIR__ . "/libirary/sidebar.php"); ?>

  <div class="app-content app-offset bg-surface">
    <div class="px-2 py-[15px]">
      <div class="w-full px-2">
        <div class="grid grid-cols-12 gap-x-[15px] mb-2">
          <div class="col-span-12 sm:col-span-6">
            <h1 class="m-0 text-[1.6rem] font-bold leading-[1.2]">Dashboard</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="px-2">
      <div class="w-full px-2">

        <!-- ============ DASHBOARD : key numbers ============ -->
        <div class="grid grid-cols-12 gap-x-[15px]">
          <div class="col-span-6 lg:col-span-3">
            <div class="group relative block mb-4 overflow-hidden rounded-card shadow-card text-white bg-gradient-to-br from-[#0891b2] to-[#0e7490]">
              <div class="p-[10px]">
                <h3 class="m-0 mb-[10px] text-[2rem] max-sm:text-[1.5rem] font-extrabold leading-[1.2] whitespace-nowrap"><?php echo number_format((float) $stats['accounts_balance']); ?></h3>
                <p class="mb-4 text-base">Total Accouns Balance</p>
              </div>
              <div class="text-black/[.09]"><i class="absolute right-[15px] top-[15px] text-[70px] transition-transform duration-300 group-hover:scale-110 fas fa-chart-pie"></i></div>
              <a href="VeiwAccoun.php" class="relative z-10 block py-[3px] text-center font-medium text-white no-underline bg-black/[.14] hover:bg-black/20">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-span-6 lg:col-span-3">
            <div class="group relative block mb-4 overflow-hidden rounded-card shadow-card text-white bg-gradient-to-br from-[#10b981] to-[#047857]">
              <div class="p-[10px]">
                <h3 class="m-0 mb-[10px] text-[2rem] max-sm:text-[1.5rem] font-extrabold leading-[1.2] whitespace-nowrap"><?php echo number_format((float) $stats['customers']); ?></h3>
                <p class="mb-4 text-base">Customers</p>
              </div>
              <div class="text-black/[.09]"><i class="absolute right-[15px] top-[15px] text-[70px] transition-transform duration-300 group-hover:scale-110 fas fa-user-plus"></i></div>
              <a href="VeiwCustomer.php" class="relative z-10 block py-[3px] text-center font-medium text-white no-underline bg-black/[.14] hover:bg-black/20">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-span-6 lg:col-span-3">
            <div class="group relative block mb-4 overflow-hidden rounded-card shadow-card text-white bg-gradient-to-br from-[#f59e0b] to-[#b45309]">
              <div class="p-[10px]">
                <h3 class="m-0 mb-[10px] text-[2rem] max-sm:text-[1.5rem] font-extrabold leading-[1.2] whitespace-nowrap"><sup style="font-size: 20px">$</sup><?php echo number_format((float) $stats['charged']); ?></h3>
                <p class="mb-4 text-base">Total Charged</p>
              </div>
              <div class="text-black/[.09]"><i class="absolute right-[15px] top-[15px] text-[70px] transition-transform duration-300 group-hover:scale-110 fas fa-money-bill-wave"></i></div>
              <a href="VeiwCharge.php" class="relative z-10 block py-[3px] text-center font-medium text-white no-underline bg-black/[.14] hover:bg-black/20">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-span-6 lg:col-span-3">
            <div class="group relative block mb-4 overflow-hidden rounded-card shadow-card text-white bg-gradient-to-br from-[#f43f5e] to-[#be123c]">
              <div class="p-[10px]">
                <h3 class="m-0 mb-[10px] text-[2rem] max-sm:text-[1.5rem] font-extrabold leading-[1.2] whitespace-nowrap"><sup style="font-size: 20px">$</sup><?php echo number_format((float) $stats['received']); ?></h3>
                <p class="mb-4 text-base">Total Received</p>
              </div>
              <div class="text-black/[.09]"><i class="absolute right-[15px] top-[15px] text-[70px] transition-transform duration-300 group-hover:scale-110 fas fa-hand-holding-usd"></i></div>
              <a href="VeiwReceive.php" class="relative z-10 block py-[3px] text-center font-medium text-white no-underline bg-black/[.14] hover:bg-black/20">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        </div>

        <!-- ============ DASHBOARD : chart + company card ============ -->
        <div class="grid grid-cols-12 gap-x-[15px]">
          <div class="col-span-12 lg:col-span-12">
            <div class="ui-card">
              <div class="ui-card-header">
                <h3 class="ui-card-title"><i class="fas fa-chart-bar mr-1"></i> Charged vs Received (last 12 months)</h3>
              </div>
              <div class="ui-card-body">
                <?php if (count($monthly['labels'])) { ?>
                <canvas id="monthlyChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                <?php } else { ?>
                <p class="text-[#6c757d] mb-0">No charge / receipt data yet.</p>
                <?php } ?>
              </div>
            </div>
          </div>
          <!-- <div class="col-span-12 lg:col-span-4">
            <div class="ui-card card-widget widget-user shadow">
              <div class="widget-user-header bg-info">
                <h3 class="widget-user-username">CEELKA BIYAHA</h3>
                <h5 class="widget-user-desc">OSMAN SALAD</h5>
              </div>
              <div class="widget-user-image">
                <img class="img-circle elevation-2" src="dist/img/OsmanSalad.png" alt="Ceelka Osman Salad">
              </div>
              <div class="card-footer">
                <div class="grid grid-cols-12 gap-x-[15px]">
                  <div class="col-span-12 sm:col-span-4 border-right">
                    <div class="description-block">
                      <h5 class="description-header"><?php echo number_format((float) $stats['invoices']); ?></h5>
                      <span class="description-text">CHARGES</span>
                    </div>
                  </div>
                  <div class="col-span-12 sm:col-span-4 border-right">
                    <div class="description-block">
                      <h5 class="description-header"><?php echo number_format((float) $stats['receipts']); ?></h5>
                      <span class="description-text">RECEIPTS</span>
                    </div>
                  </div>
                  <div class="col-span-12 sm:col-span-4">
                    <div class="description-block">
                      <h5 class="description-header"><?php echo number_format((float) $stats['payments']); ?></h5>
                      <span class="description-text">PAYMENTS</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div> -->
        </div>

        <!-- ============ PROFESSIONAL REPORTS ============ -->
        <div class="grid grid-cols-12 gap-x-[15px]" id="reports">
          <div class="col-span-12">
            <div class="ui-card border-t-[3px] border-t-brand-600">
              <div class="ui-card-header p-0 border-b-0">
                <ul class="flex flex-wrap m-0 p-0 list-none border-b border-[#dee2e6]" id="report-tabs" data-tab-group role="tablist">
                  <?php $first = true; foreach ($reports as $key => $info) { ?>
                  <li>
                    <a class="tab-link block px-[1.2rem] py-[.9rem] -mb-px font-semibold text-slate-600 border-t-[3px] border-t-transparent border-b-[3px] border-b-transparent hover:border-t-[#dee2e6] [&.is-active]:border-t-[#007bff]<?php echo $first ? ' is-active' : ''; ?>" id="tab-<?php echo $key; ?>" data-tab="#report-<?php echo $key; ?>"
                       href="#report-<?php echo $key; ?>" role="tab" aria-controls="report-<?php echo $key; ?>">
                      <i class="fas <?php echo $info[1]; ?> mr-1"></i> <?php echo h($info[0]); ?>
                    </a>
                  </li>
                  <?php $first = false; } ?>
                </ul>
              </div>
              <div class="ui-card-body">
                <div>

                  <!-- Customer statement -->
                  <div class="tab-pane is-active" id="report-customer" role="tabpanel">
                    <form class="report-form" data-report="customer" data-target="#result-customer">
                      <div class="grid grid-cols-12 gap-x-[15px]">
                        <div class="col-span-12 md:col-span-4 mb-4">
                          <label>Customer :</label>
                          <select class="select2" name="id" style="width: 100%;">
                            <option value="">Select Customer Name</option>
                            <?php foreach ($customers as $r) { ?>
                            <option value="<?php echo h($r['id']); ?>"><?php echo h($r['id'] . ' ' . $r['label']); ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="col-span-12 md:col-span-3 mb-4"><label>Start Date:</label><input type="date" name="start" class="ui-input"></div>
                        <div class="col-span-12 md:col-span-3 mb-4"><label>End Date:</label><input type="date" name="end" class="ui-input"></div>
                        <div class="col-span-12 md:col-span-2 mb-4"><label>&nbsp;</label><button type="submit" class="ui-btn ui-btn-success w-full"><i class="fa fa-search"></i> Search</button></div>
                      </div>
                    </form>
                    <div class="report-output" id="result-customer"></div>
                  </div>

                  <!-- Account statement -->
                  <div class="tab-pane" id="report-account" role="tabpanel">
                    <form class="report-form" data-report="account" data-target="#result-account">
                      <div class="grid grid-cols-12 gap-x-[15px]">
                        <div class="col-span-12 md:col-span-4 mb-4">
                          <label>Accoun :</label>
                          <select class="select2" name="id" style="width: 100%;">
                            <option value="">Select Accoun</option>
                            <?php foreach ($accounts as $r) { ?>
                            <option value="<?php echo h($r['id']); ?>"><?php echo h($r['label']); ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="col-span-12 md:col-span-3 mb-4"><label>Start Date:</label><input type="date" name="start" class="ui-input"></div>
                        <div class="col-span-12 md:col-span-3 mb-4"><label>End Date:</label><input type="date" name="end" class="ui-input"></div>
                        <div class="col-span-12 md:col-span-2 mb-4"><label>&nbsp;</label><button type="submit" class="ui-btn ui-btn-success w-full"><i class="fa fa-search"></i> Search</button></div>
                      </div>
                    </form>
                    <div class="report-output" id="result-account"></div>
                  </div>

                  <!-- Balance report -->
                  <div class="tab-pane" id="report-balance" role="tabpanel">
                    <form class="report-form" data-report="balance" data-target="#result-balance">
                      <div class="grid grid-cols-12 gap-x-[15px]">
                        <div class="col-span-12 md:col-span-3 mb-4">
                          <button type="submit" data-variant="without_zero" class="ui-btn ui-btn-success w-full">Without Zero</button>
                        </div>
                        <div class="col-span-12 md:col-span-3 mb-4">
                          <button type="submit" data-variant="with_zero" class="ui-btn ui-btn-primary w-full">With Zero</button>
                        </div>
                      </div>
                    </form>
                    <div class="report-output" id="result-balance"></div>
                  </div>

                  <!-- Message report -->
                  <div class="tab-pane" id="report-message" role="tabpanel">
                    <form class="report-form" data-report="message" data-target="#result-message">
                      <div class="grid grid-cols-12 gap-x-[15px]">
                        <div class="col-span-12 md:col-span-3 mb-4">
                          <label>Start Date:</label>
                          <select class="select2" name="start" style="width: 100%;">
                            <option value="">Start Date</option>
                            <?php foreach ($months as $r) { ?>
                            <option value="<?php echo h($r['id']); ?>"><?php echo h($r['label']); ?></option>
                            <?php } ?>
                            <option value="<?php echo date("Y-m-d"); ?>">Today</option>
                          </select>
                        </div>
                        <div class="col-span-12 md:col-span-3 mb-4">
                          <label>End Date:</label>
                          <select class="select2" name="end" style="width: 100%;">
                            <option value="">End Date</option>
                            <option value="<?php echo date("Y-m-d"); ?>">Today</option>
                            <?php foreach ($months as $r) { ?>
                            <option value="<?php echo h($r['id']); ?>"><?php echo h($r['label']); ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="col-span-12 md:col-span-3 mb-4"><label>&nbsp;</label><button type="submit" data-variant="with_resto" class="ui-btn ui-btn-success w-full">With Resto</button></div>
                        <div class="col-span-12 md:col-span-3 mb-4"><label>&nbsp;</label><button type="submit" data-variant="without_resto" class="ui-btn ui-btn-primary w-full">Without Resto</button></div>
                      </div>
                    </form>
                    <div class="report-output" id="result-message"></div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>
  </div>

  <?php include(__DIR__ . "/libirary/footer.php"); ?>

  </div>

<?php include(__DIR__ . "/libirary/script.php"); ?>

<script>
$(function () {

  /* ---- select2 filters ---- */
  $('.select2').select2({ width: '100%' });

  /* ---- open the tab named in the link  (index.php#report-balance ...) ---- */
  function openTabFromHash() {
    var hash = window.location.hash;
    if (hash && hash.indexOf('#report-') === 0) {
      var tab = $('#report-tabs a[href="' + hash + '"]');
      if (tab.length) {
        tab.tab('show');
        $('html, body').animate({ scrollTop: $('#reports').offset().top - 70 }, 300);
      }
    }
  }
  openTabFromHash();
  $(window).on('hashchange', openTabFromHash);

  /* ---- run a report through get/report.php ---- */
  $('.report-form').on('click', 'button[data-variant]', function () {
    $(this).closest('form').data('variant', $(this).data('variant'));
  });

  $('.report-form').on('submit', function (e) {
    e.preventDefault();
    var $form   = $(this);
    var $target = $($form.data('target'));
    var payload = $form.serialize() + '&report=' + encodeURIComponent($form.data('report'));
    if ($form.data('variant')) { payload += '&variant=' + encodeURIComponent($form.data('variant')); }

    $target.html('<div class="text-center p-6"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');

    $.post('get/report.php', payload)
      .done(function (html) {
        $target.html(html);
        $target.find('table.report-table').each(function () {
          var $t    = $(this);
          var title = $t.data('title') || document.title;
          var list  = ($t.data('mode') === 'list');
          var table = $t.DataTable({
            responsive: true, autoWidth: false, lengthChange: false, dom: '<"dt-top"lf>rt<"dt-bottom"ip>',
            ordering: list, paging: list, searching: list, info: list,
            buttons: [
              { extend: 'copy',  title: title }, { extend: 'csv',   title: title },
              { extend: 'excel', title: title }, { extend: 'pdf',   title: title },
              { extend: 'print', title: title }, 'colvis'
            ]
          });
          table.buttons().container().appendTo($target.find('.report-buttons'));
        });
      })
      .fail(function (xhr) {
        $target.html(xhr.responseText || '<div class="ui-alert ui-alert-danger">Report could not be loaded.</div>');
      });
  });

  /* ---- monthly chart ---- */
  <?php if (count($monthly['labels'])) { ?>
  if (typeof Chart !== 'undefined' && document.getElementById('monthlyChart')) {
    new Chart(document.getElementById('monthlyChart').getContext('2d'), {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($monthly['labels']); ?>,
        datasets: [
          { label: 'Charged',  backgroundColor: 'rgba(255,193,7,0.85)',  data: <?php echo json_encode($monthly['charged']); ?> },
          { label: 'Received', backgroundColor: 'rgba(40,167,69,0.85)', data: <?php echo json_encode($monthly['received']); ?> }
        ]
      },
      options: {
        maintainAspectRatio: false, responsive: true,
        scales: { yAxes: [{ ticks: { beginAtZero: true } }] }
      }
    });
  }
  <?php } ?>
});
</script>
</body>
</html>
