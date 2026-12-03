<!-- jQuery (DataTables, select2 and the page scripts need it) -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- ChartJS (dashboard chart) -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- Select2 (searchable dropdowns) -->
<script src="plugins/select2/js/select2.full.min.js"></script>
<!-- DataTables (core, skinned in dist/css/app.css) + extensions -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- App behaviour: sidebar, modal, tabs, dropdown (replaces AdminLTE + Bootstrap JS) -->
<script src="dist/js/app.js"></script>
<script>
  $(function () {
    var dom = '<"dt-top"lf>Brt<"dt-bottom"ip>';
    if ($("#example1").length) {
      $("#example1").DataTable({
        "responsive": true, "lengthChange": true, "autoWidth": false, "pageLength": 15, "lengthMenu": [10,15,25,50,100], "order": [],
        "dom": dom,
        "language": {"search": "", "searchPlaceholder": "Search...", "lengthMenu": "Show _MENU_"},
        "buttons": [
            "copy", "csv", "excel",
            {
              extend: "pdf",
              title: "CEELKA BIYAHA OSMAN SALAD",          // title-ka PDF-ka
              messageTop: "Water Billing System",           // qoraal yar hoos title-ka (ikhtiyaari)
              filename: "customer_list",                    // magaca faylka la soo dejiyo
              orientation: "landscape",                     // ikhtiyaari
              pageSize: "A4"
            },
            {
              extend: "print",
              title: "CEELKA BIYAHA OSMAN SALAD",          // title-ka PDF-ka
              messageTop: "Water Billing System",           // qoraal yar hoos title-ka (ikhtiyaari)
              filename: "customer_list",                    // magaca faylka la soo dejiyo
              orientation: "landscape",                     // ikhtiyaari
              pageSize: "A4"
            }, 
            "colvis"
          ]
      });
    }
    if ($("#example2").length) {
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "dom": 'rt<"dt-bottom"ip>'
      });
    }
  });
</script>
