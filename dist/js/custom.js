/* custom.js - small UI helpers (active menu, searchable dropdowns) */
$(function () {
  // 1) highlight the current page in the sidebar + navbar
  var page = location.pathname.split('/').pop() || 'index.php';
  $('.nav-sidebar a.nav-link, .navbar-nav a.nav-link').each(function () {
    var href = ($(this).attr('href') || '').split('#')[0];
    if (href && href === page) {
      $(this).addClass(this.closest('.navbar') ? 'active-link' : 'active');
      $(this).parents('.nav-treeview').parent('.nav-item').addClass('menu-open').children('.nav-link').addClass('active');
    }
  });

  // 2) searchable dropdowns inside modals (customer list has 600+ names)
  if ($.fn.select2) {
    $('.modal select.form-control').each(function () {
      var $s = $(this);
      if ($s.find('option').length > 12) {
        $s.select2({ theme: 'bootstrap4', width: '100%', dropdownParent: $s.closest('.modal') });
      }
    });
  }

  $(document).on('shown.bs.modal', '.modal', function () {
    $(this).find('select.select2-hidden-accessible').trigger('change.select2');
  });

  // 3) hide the preloader quickly
  $('.preloader').delay(150).fadeOut(250);
});
