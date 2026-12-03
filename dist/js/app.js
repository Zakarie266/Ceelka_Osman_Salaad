/* =====================================================================
   app.js - small vanilla behaviours (replaces AdminLTE + Bootstrap JS)
   sidebar, tree menu, dropdown, fullscreen, modal, tabs, active links,
   searchable selects.  Needs jQuery only for select2 / DataTables / the
   $.fn.modal & $.fn.tab helpers used by the page scripts.
   ===================================================================== */
(function () {
  'use strict';
  var doc = document, body = doc.body, html = doc.documentElement;
  var $q = function (s, c) { return (c || doc).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };
  var isDesktop = function () { return window.innerWidth >= 992; };

  /* ---- show the page once Tailwind (CDN) has painted its first styles ---- */
  function reveal() { html.classList.remove('tw-wait'); }
  if (!window.tailwind) { reveal(); }
  else {
    window.addEventListener('load', function () { setTimeout(reveal, 60); });
  }

  /* ---- sidebar (desktop = mini/collapse, mobile = off-canvas) ---- */
  try { if (isDesktop() && localStorage.getItem('sb-collapse') === '1') body.classList.add('sidebar-collapse'); } catch (e) {}
  doc.addEventListener('click', function (e) {
    var t = e.target.closest('[data-sidebar-toggle]');
    if (t) {
      e.preventDefault();
      if (isDesktop()) {
        body.classList.toggle('sidebar-collapse');
        try { localStorage.setItem('sb-collapse', body.classList.contains('sidebar-collapse') ? '1' : '0'); } catch (x) {}
      } else { body.classList.toggle('sidebar-open'); }
      return;
    }
    if (e.target.closest('#sidebar-overlay')) { body.classList.remove('sidebar-open'); return; }

    /* tree menu */
    var tg = e.target.closest('[data-tree-toggle]');
    if (tg) {
      e.preventDefault();
      var li = tg.closest('.tree-item');
      if (li) { li.classList.toggle('is-open'); tg.setAttribute('aria-expanded', li.classList.contains('is-open')); }
      return;
    }

    /* dropdown */
    var dd = e.target.closest('[data-dropdown]');
    $$('.dd-panel.is-open').forEach(function (p) { if (!dd || p.parentNode !== dd.parentNode) p.classList.remove('is-open'); });
    if (dd) {
      e.preventDefault();
      var panel = dd.parentNode.querySelector('.dd-panel');
      if (panel) { panel.classList.toggle('is-open'); dd.setAttribute('aria-expanded', panel.classList.contains('is-open')); }
      return;
    }

    /* fullscreen */
    if (e.target.closest('[data-fullscreen]')) {
      e.preventDefault();
      if (!doc.fullscreenElement) { (html.requestFullscreen || function () {}).call(html); }
      else { doc.exitFullscreen(); }
      return;
    }

    /* modal open / close (data-modal-open="#id"  data-modal-close) */
    var mo = e.target.closest('[data-modal-open]');
    if (mo) { e.preventDefault(); openModal(mo.getAttribute('data-modal-open')); return; }
    var mc = e.target.closest('[data-modal-close]');
    if (mc) { e.preventDefault(); closeModal(mc.closest('.ui-modal')); return; }
    if (e.target.classList && e.target.classList.contains('ui-modal')) { closeModal(e.target); return; }

    /* tabs (data-tab="#panel-id") */
    var tab = e.target.closest('[data-tab]');
    if (tab) { e.preventDefault(); showTab(tab); return; }
  });

  doc.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    var open = $$('.ui-modal.is-open').pop();
    if (open) { closeModal(open); return; }
    $$('.dd-panel.is-open').forEach(function (p) { p.classList.remove('is-open'); });
    body.classList.remove('sidebar-open');
  });

  /* ---- modal ---- */
  function openModal(sel) {
    var m = typeof sel === 'string' ? $q(sel) : sel;
    if (!m) return;
    m.classList.add('is-open'); m.setAttribute('aria-hidden', 'false');
    body.classList.add('overflow-hidden');
  }
  function closeModal(m) {
    if (!m) return;
    m.classList.remove('is-open'); m.setAttribute('aria-hidden', 'true');
    if (!$q('.ui-modal.is-open')) body.classList.remove('overflow-hidden');
  }
  window.AppUI = { openModal: openModal, closeModal: closeModal };

  /* ---- tabs ---- */
  function showTab(link) {
    var target = link.getAttribute('data-tab') || link.getAttribute('href');
    var panel = target && $q(target);
    if (!panel) return;
    var group = link.closest('[data-tab-group]') || link.parentNode;
    $$('[data-tab]', group).forEach(function (a) { a.classList.remove('is-active'); a.setAttribute('aria-selected', 'false'); });
    link.classList.add('is-active'); link.setAttribute('aria-selected', 'true');
    $$('.tab-pane', panel.parentNode).forEach(function (p) { p.classList.remove('is-active'); });
    panel.classList.add('is-active');
  }

  /* ---- highlight the current page in sidebar + header ---- */
  function markActive() {
    var page = location.pathname.split('/').pop() || 'index.php';
    $$('.sb-link[href], .nav-top a[href]').forEach(function (a) {
      var href = (a.getAttribute('href') || '').split('#')[0];
      if (!href || href !== page || (page === 'index.php' && a.getAttribute('href').indexOf('#') > -1)) return;
      if (a.closest('.nav-top')) { a.classList.add('is-active'); return; }
      a.classList.add('is-active');
      var item = a.closest('.tree-item');
      if (item) { item.classList.add('is-open'); var p = item.querySelector(':scope > .sb-link'); if (p) p.classList.add('is-parent-active'); }
    });
  }

  doc.addEventListener('DOMContentLoaded', function () {
    markActive();

    /* preloader */
    var pre = $q('.preloader');
    if (pre) setTimeout(function () { pre.classList.add('is-done'); setTimeout(function () { pre.style.display = 'none'; }, 300); }, 150);

    /* searchable dropdowns inside modals (customer list has 600+ names) */
    if (window.jQuery && jQuery.fn.select2) {
      jQuery('.ui-modal select').each(function () {
        var $s = jQuery(this);
        if ($s.find('option').length > 12) { $s.select2({ width: '100%', dropdownParent: $s.closest('.ui-modal') }); }
      });
    }
  });

  /* ---- jQuery helpers kept for the page scripts: $('#id').modal('show') / $('a').tab('show') ---- */
  if (window.jQuery) {
    jQuery.fn.modal = function (action) {
      return this.each(function () { if (action === 'hide') closeModal(this); else openModal(this); });
    };
    jQuery.fn.tab = function () { return this.each(function () { showTab(this); }); };
    jQuery(doc).on('shown.modal', '.ui-modal', function () {
      jQuery(this).find('select.select2-hidden-accessible').trigger('change.select2');
    });
  }
})();
