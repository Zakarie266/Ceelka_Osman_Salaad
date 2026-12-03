<!-- =====================================================================
     Tailwind CSS (online / CDN)  -  the UI framework of this system.
     Replaces AdminLTE + Bootstrap. Loaded once from libirary/head.php and login.php.

     * Utilities  : write them straight in the markup  (flex, gap-4, text-brand ...)
     * Components : the few repeated pieces (buttons, inputs, cards, modals, tables)
                    are defined below with @apply and are named  ui-*
     * Third-party widgets (DataTables, select2, Chart.js) are skinned in dist/css/app.css
     * Behaviour (sidebar, dropdown, modal, tabs) lives in dist/js/app.js
     Production tip: when the system goes live, build this CSS once with the Tailwind
     CLI instead of the play-CDN (smaller + faster, works offline).
     ===================================================================== -->
<style>html.tw-wait{visibility:hidden}</style>
<script>document.documentElement.classList.add('tw-wait');setTimeout(function(){document.documentElement.classList.remove('tw-wait')},2500);</script>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
  if (window.tailwind) {
    tailwind.config = {
      theme: {
        /* same breakpoints the system always used (Bootstrap 4) */
        screens: { sm: '576px', md: '768px', lg: '992px', xl: '1200px', '2xl': '1536px' },
        extend: {
          colors: {
            brand: { DEFAULT: '#0e7490', 600: '#0891b2', 700: '#0e7490', 900: '#0b2a3d' },
            ink: '#0f172a', muted: '#64748b', line: '#e2e8f0', surface: '#f1f5f9',
            ok: '#059669', warn: '#d97706', bad: '#dc2626'
          },
          fontFamily: { sans: ['Inter', 'Source Sans Pro', '-apple-system', 'Segoe UI', 'Roboto', 'Arial', 'sans-serif'] },
          borderRadius: { card: '14px' },
          boxShadow: {
            card: '0 1px 2px rgba(15,23,42,.05), 0 6px 20px rgba(15,23,42,.06)',
            modal: '0 20px 50px rgba(15,23,42,.25)'
          },
          keyframes: { shake: { '0%,100%': { transform: 'translateX(0)' }, '25%': { transform: 'translateX(-4px) rotate(-3deg)' }, '75%': { transform: 'translateX(4px) rotate(3deg)' } } },
          animation: { shake: 'shake .9s ease-in-out infinite' }
        }
      }
    };
  }
</script>
<style type="text/tailwindcss">
  @layer base {
    html { font-family: Inter, 'Source Sans Pro', -apple-system, 'Segoe UI', Roboto, Arial, sans-serif; }
    body { @apply bg-surface text-ink antialiased; font-size: 1rem; line-height: 1.5; }
    h1, h2, h3, h4, h5, h6 { letter-spacing: -.01em; }
    label { @apply inline-block mb-2 text-[.86rem] font-semibold text-slate-700; }
    table { border-color: #e2e8f0; }
    img { max-width: 100%; }
  }

  @layer components {
    /* ---- buttons ---- */
    .ui-btn { @apply inline-block align-middle text-center px-3 py-[.375rem] rounded-[10px] border border-transparent font-semibold leading-normal cursor-pointer select-none transition no-underline; }
    .ui-btn-primary, .ui-btn-add { @apply border-0 text-white bg-gradient-to-br from-[#0891b2] to-[#0e7490] hover:brightness-110; }
    .ui-btn-success { @apply text-white bg-[#28a745] hover:bg-[#218838]; }
    .ui-btn-warning { @apply bg-amber-100 text-amber-700 hover:bg-amber-200 hover:text-amber-800; }
    .ui-btn-danger  { @apply bg-red-100 text-red-700 hover:bg-red-200 hover:text-red-800; }
    .ui-btn-default { @apply bg-slate-50 border-[#ddd] text-[#444] hover:bg-[#e9ecef]; }

    /* ---- form controls ---- */
    .ui-input { @apply block w-full h-[38px] px-3 py-[.375rem] bg-white text-[#495057] border border-slate-300 rounded-[10px] outline-none transition placeholder:text-[#6c757d] focus:border-brand-600 focus:ring-[3px] focus:ring-brand-600/15 read-only:bg-[#e9ecef] disabled:bg-[#e9ecef]; }

    /* ---- card ---- */
    .ui-card { @apply relative flex flex-col min-w-0 mb-4 bg-white rounded-card shadow-card; }
    .ui-card-header { @apply relative px-5 py-4 border-b border-line; }
    .ui-card-title { @apply inline-block m-0 text-[1.05rem] font-bold text-ink; }
    .ui-card-body { @apply p-5 max-sm:p-[.9rem]; }

    /* ---- modal (behaviour in dist/js/app.js) ---- */
    .ui-modal { @apply hidden fixed inset-0 z-[1050] overflow-y-auto overflow-x-hidden bg-slate-900/50 opacity-0 transition-opacity duration-150; }
    .ui-modal.is-open { @apply block opacity-100; }
    .ui-modal-dialog { @apply relative w-[calc(100%-1rem)] max-w-[500px] mx-auto my-7 pointer-events-none translate-y-[-30px] transition-transform duration-300; }
    .ui-modal.is-open .ui-modal-dialog { @apply translate-y-0; }
    .ui-modal-content { @apply relative flex flex-col w-full bg-white rounded-2xl shadow-modal overflow-hidden pointer-events-auto; }
    .ui-modal-header { @apply flex items-start justify-between px-5 py-4 text-white bg-gradient-to-br from-[#0b2a3d] to-[#0e7490]; }
    .ui-modal-title { @apply m-0 text-[1.5rem] leading-normal font-bold text-white; }
    .ui-modal-close { @apply -m-4 ml-auto p-4 text-[1.5rem] leading-none font-bold text-white opacity-85 hover:opacity-100 cursor-pointer bg-transparent border-0; }
    .ui-modal-footer { @apply flex flex-wrap items-center justify-between p-3 border-t border-line bg-slate-50; }
    .ui-modal-footer > * { @apply m-1; }

    /* ---- table ---- */
    .ui-table { @apply w-full mb-0 border-collapse; }
    .ui-table th { @apply px-3 py-3 text-left align-middle whitespace-nowrap bg-slate-50 text-slate-600 text-[.74rem] font-bold tracking-[.06em] uppercase border border-line border-b-2; }
    .ui-table td { @apply px-3 py-3 align-middle text-[.93rem] border border-line; }
    .ui-table tbody tr:nth-of-type(odd) { background: #fbfdff; }
    .ui-table tbody tr:hover { background: #ecfeff; }

    /* ---- misc ---- */
    .ui-alert { @apply relative px-5 py-3 mb-4 rounded-lg border border-transparent; }
    .ui-alert-danger  { @apply bg-red-100 text-red-800 border-red-200; }
    .ui-alert-warning { @apply bg-amber-100 text-amber-800 border-amber-200; }
    .ui-alert-info    { @apply bg-cyan-100 text-cyan-900 border-cyan-200; }
    .ui-alert-success { @apply bg-green-100 text-green-800 border-green-200; }
  }
</style>
