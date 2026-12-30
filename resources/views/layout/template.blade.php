<!doctype html>
<html lang="id" data-theme="dark" data-layout-mode="dark" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="sm-hover" data-sidebar-image="none" data-preloader="disable">

<head>

<meta charset="utf-8" />
<meta name="color-scheme" content="dark light">
<meta name="Kasir Tokabe" content="Tokabe">
<title>Tokabe Kasir</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta content="Kasir Tokabe" name="description" />

<!-- Anti-Flicker Theme Loader (runs before first paint) -->
<script>
    (function () {
        var savedTheme = 'dark';
        try {
            var stored = localStorage.getItem('tokabe_theme');
            if (stored === 'light' || stored === 'dark') {
                savedTheme = stored;
            }
        } catch (e) {}
        document.documentElement.setAttribute('data-theme', savedTheme);
        document.documentElement.setAttribute('data-layout-mode', savedTheme);
        document.documentElement.setAttribute('data-sidebar', savedTheme);
        document.documentElement.style.colorScheme = savedTheme;
    })();
</script>

<!-- Critical Anti-Flicker Base Style -->
<style>
    :root {
        --bg-app: #0C0F14;
        --bg-surface: #12161D;
        --border-subtle: #232A35;
        --text-tertiary: #94A3B8;
    }
    html[data-theme="light"] {
        --bg-app: #F3F6F4;
        --bg-surface: #FFFFFF;
        --border-subtle: #DCE6DF;
        --text-tertiary: #52665B;
    }
    :root, html, body, #layout-wrapper, .main-content, .page-content {
        background-color: var(--bg-app, #0C0F14) !important;
    }
    html, body {
        max-width: 100% !important;
        overflow-x: hidden !important;
    }
    #layout-wrapper, .main-content {
        max-width: 100% !important;
        overflow-x: clip !important;
    }
    .footer {
        background-color: var(--bg-app, #0C0F14) !important;
        color: var(--text-tertiary, #94A3B8) !important;
        border-top: 1px solid var(--border-subtle, #232A35) !important;
        box-shadow: none !important;
    }
</style>

<!-- App favicon -->
<link rel="icon" type="image/png" sizes="32x32" href="{{asset('images/favicon-32x32.png')}}?v=3">
<link rel="icon" type="image/png" sizes="16x16" href="{{asset('images/favicon-16x16.png')}}?v=3">
<link rel="icon" type="image/png" href="{{asset('images/LogoTKB.png')}}?v=3">
<link rel="shortcut icon" href="{{asset('favicon.ico')}}?v=3">
<link rel="apple-touch-icon" sizes="180x180" href="{{asset('images/apple-touch-icon.png')}}?v=3">
<script>
    (function() {
        var link = document.createElement('link');
        link.type = 'image/png';
        link.rel = 'icon';
        link.href = "{{asset('images/LogoTKB.png')}}?v=" + new Date().getTime();
        document.getElementsByTagName('head')[0].appendChild(link);
    })();
</script>

<script>
    // Ensure default sidebar is sm-hover for modern shadcn-style micro-expand rail
    if (!sessionStorage.getItem("data-sidebar-size") || sessionStorage.getItem("data-sidebar-size") === "lg") {
        sessionStorage.setItem("data-sidebar-size", "sm-hover");
    }
</script>

<!-- Layout config Js -->
<script src="{{asset('js/layout.js')}}"></script>
<!-- Bootstrap Css -->
<link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
<!-- Icons Css -->
<link href="{{asset('css/icons.min.css')}}" rel="stylesheet" type="text/css" />
<!-- App Css-->
<link href="{{asset('css/app.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('libs/flatpickr/flatpickr.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />

{{-- HEAD CSS  --}}
@yield('head')

<link rel="preconnect" href="https://code.jquery.com" crossorigin>
<link rel="preconnect" href="https://cdn.datatables.net" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{asset('libs/sweetalert2/sweetalert2.all.min.js')}}"></script>

<!-- Speculation Rules: Instant page transitions on link hover -->
<script type="speculationrules">
{
  "prefetch": [
    {
      "source": "list",
      "urls": [
        "/welcomeTKB",
        "/list-invoice/tokabe",
        "/addInvoiceTokabe",
        "/daftar-spb",
        "/daftar-spj",
        "/daftar-spl",
        "/daftar-sph",
        "/pembelian",
        "/beban-belanja",
        "/items",
        "/daftar-pelanggan",
        "/daftar-laporan",
        "/daftar-laporan/custom"
      ],
      "eagerness": "moderate"
    }
  ]
}
</script>
<script>
    // Universal hover-prefetch fallback for instant navigation
    document.addEventListener('DOMContentLoaded', function () {
        var prefetched = new Set();
        document.addEventListener('mouseover', function (e) {
            var a = e.target.closest('a');
            if (!a || !a.href || a.target === '_blank' || a.hasAttribute('download')) return;
            if (/\/(toggle|status|ubah-status|delete|hapus|batal|logout)/i.test(a.pathname)) return;
            if (a.origin === window.location.origin && a.pathname !== window.location.pathname && !prefetched.has(a.href)) {
                prefetched.add(a.href);
                var link = document.createElement('link');
                link.rel = 'prefetch';
                link.href = a.href;
                document.head.appendChild(link);
            }
        }, { passive: true });
    });
</script>
  
  <style>
      /* Dark Mode Select, Input, and Option High-Contrast Fix */
      .form-select,
      select.form-select,
      .form-control,
      input.form-control {
          color: #f8f9fa !important;
          background-color: #212529 !important;
          border-color: #383e45 !important;
      }

      .form-select option,
      select option {
          background-color: #212529 !important;
          color: #f8f9fa !important;
          padding: 8px 12px;
      }

      .form-select:focus,
      .form-control:focus {
          color: #ffffff !important;
          background-color: #272c32 !important;
          border-color: #405189 !important;
      }

      /* ========================================================================= */
      /* SWEETALERT2 DARK THEME — MODALS & TOASTS (DESIGN.md §15.3 & §4.1)         */
      /* ========================================================================= */
      
      /* --- Modal Container (Non-Toast) --- */
      body:not(.swal2-toast-shown) .swal2-container:not(.swal2-top-end):not(.swal2-top-right):not(:has(.swal2-toast)) {
          position: fixed !important;
          top: 0 !important;
          left: 0 !important;
          right: 0 !important;
          bottom: 0 !important;
          width: 100vw !important;
          height: 100vh !important;
          display: flex !important;
          align-items: center !important;
          justify-content: center !important;
          z-index: 100000 !important;
          background-color: rgba(0, 0, 0, 0.72) !important;
          backdrop-filter: blur(4px) !important;
          -webkit-backdrop-filter: blur(4px) !important;
          overflow-y: auto !important;
      }

      /* Fallback selector for centered modal container */
      .swal2-container.swal2-center:not(:has(.swal2-toast)) {
          background-color: rgba(0, 0, 0, 0.72) !important;
          backdrop-filter: blur(4px) !important;
          -webkit-backdrop-filter: blur(4px) !important;
      }

      body:not(.swal2-toast-shown) .swal2-popup:not(.swal2-toast) {
          margin: auto !important;
          position: relative !important;
          background-color: #161B22 !important;
          background: #161B22 !important;
          color: #F8F9FA !important;
          border: 1px solid #2D333B !important;
          border-radius: 16px !important;
          box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7), 0 8px 16px -4px rgba(0, 0, 0, 0.5) !important;
          padding: 24px !important;
          max-width: 460px !important;
          width: 90% !important;
      }

      .swal2-popup:not(.swal2-toast) .swal2-title {
          color: #F8F9FA !important;
          font-size: 18px !important;
          font-weight: 600 !important;
          margin-top: 12px !important;
          margin-bottom: 8px !important;
      }
      .swal2-popup:not(.swal2-toast) .swal2-html-container {
          color: #CBD5E1 !important;
          font-size: 14px !important;
          line-height: 1.5 !important;
          margin: 8px 0 16px 0 !important;
      }
      .swal2-actions {
          margin-top: 20px !important;
          gap: 12px !important;
      }
      .swal2-styled.swal2-confirm {
          border-radius: 8px !important;
          font-size: 14px !important;
          font-weight: 600 !important;
          padding: 9px 20px !important;
          box-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
          transition: all 0.15s ease !important;
      }
      .swal2-styled.swal2-confirm:hover {
          transform: translateY(-1px) !important;
          box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
      }
      .swal2-styled.swal2-confirm:focus {
          box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.45) !important;
      }
      .swal2-styled.swal2-cancel {
          background-color: #1E293B !important;
          color: #CBD5E1 !important;
          border: 1px solid #334155 !important;
          border-radius: 8px !important;
          font-size: 14px !important;
          font-weight: 500 !important;
          padding: 9px 20px !important;
          transition: all 0.15s ease !important;
      }
      .swal2-styled.swal2-cancel:hover {
          background-color: #334155 !important;
          color: #FFFFFF !important;
          border-color: #475569 !important;
          transform: translateY(-1px) !important;
      }
      .swal2-styled.swal2-cancel:focus {
          box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.35) !important;
      }
      .swal2-icon.swal2-warning {
          border-color: #F59E0B !important;
          color: #F59E0B !important;
      }
      .swal2-icon.swal2-error {
          border-color: #EF4444 !important;
          color: #EF4444 !important;
      }
      .swal2-icon.swal2-error [class^='swal2-x-mark-line'] {
          background-color: #EF4444 !important;
      }
      .swal2-icon.swal2-question {
          border-color: #3B82F6 !important;
          color: #3B82F6 !important;
      }
      .swal2-icon.swal2-success {
          border-color: #10B981 !important;
          color: #10B981 !important;
      }
      .swal2-icon.swal2-success [class^='swal2-success-line'] {
          background-color: #10B981 !important;
      }
      .swal2-icon.swal2-success .swal2-success-ring {
          border-color: rgba(16, 185, 129, 0.3) !important;
      }
      .swal2-icon.swal2-info {
          border-color: #38BDF8 !important;
          color: #38BDF8 !important;
      }
      .swal2-textarea,
      .swal2-input {
          background-color: #0F172A !important;
          color: #F8F9FA !important;
          border: 1px solid #334155 !important;
          border-radius: 8px !important;
          font-size: 14px !important;
          box-shadow: none !important;
      }
      .swal2-textarea:focus,
      .swal2-input:focus {
          border-color: #6366F1 !important;
          box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25) !important;
          outline: none !important;
      }

      /* --- SweetAlert2 Toast Container (Non-blocking, Floating Top-Right) --- */
      body.swal2-toast-shown,
      html.swal2-toast-shown {
          overflow: auto !important;
      }
      body.swal2-toast-shown .swal2-container,
      .swal2-container.swal2-top-end,
      .swal2-container.swal2-top-right,
      .swal2-container:has(.swal2-toast) {
          position: fixed !important;
          top: 24px !important;
          right: 24px !important;
          bottom: auto !important;
          left: auto !important;
          width: auto !important;
          height: auto !important;
          max-width: calc(100vw - 32px) !important;
          background: transparent !important;
          background-color: transparent !important;
          backdrop-filter: none !important;
          -webkit-backdrop-filter: none !important;
          pointer-events: none !important;
          display: flex !important;
          flex-direction: column !important;
          align-items: flex-end !important;
          justify-content: flex-start !important;
          padding: 0 !important;
          overflow: visible !important;
          z-index: 100000 !important;
      }

      /* --- SweetAlert2 Premium Toast Card Styling --- */
      .swal2-popup.swal2-toast {
          pointer-events: auto !important;
          width: 390px !important;
          max-width: calc(100vw - 32px) !important;
          margin: 0 0 10px 0 !important;
          padding: 14px 18px 16px 16px !important;
          background: #181d24 !important;
          background-color: #181d24 !important;
          color: #F8FAFC !important;
          border: 1px solid rgba(255, 255, 255, 0.08) !important;
          border-left: 4px solid #38BDF8 !important;
          border-radius: 12px !important;
          box-shadow: 0 16px 36px -6px rgba(0, 0, 0, 0.7), 0 4px 14px rgba(0, 0, 0, 0.45) !important;
          backdrop-filter: blur(14px) !important;
          -webkit-backdrop-filter: blur(14px) !important;
          display: grid !important;
          grid-template-columns: auto 1fr auto !important;
          align-items: start !important;
          column-gap: 12px !important;
          row-gap: 4px !important;
          box-sizing: border-box !important;
          transition: transform 0.2s ease, box-shadow 0.2s ease !important;
          position: relative !important;
          overflow: hidden !important;
      }

      .swal2-popup.swal2-toast.swal2-show {
          animation: swal2ToastSlideIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards !important;
      }

      .swal2-popup.swal2-toast.swal2-hide {
          animation: swal2ToastSlideOut 0.2s ease-in forwards !important;
      }

      .swal2-popup.swal2-toast:hover {
          transform: translateY(-2px) !important;
          box-shadow: 0 20px 42px -6px rgba(0, 0, 0, 0.8), 0 6px 18px rgba(0, 0, 0, 0.5) !important;
      }

      /* Toast Icon */
      .swal2-popup.swal2-toast .swal2-icon {
          width: 28px !important;
          height: 28px !important;
          min-width: 28px !important;
          margin: 0 !important;
          border-width: 2px !important;
          border-radius: 50% !important;
          grid-column: 1 !important;
          grid-row: 1 / span 2 !important;
          display: flex !important;
          align-items: center !important;
          justify-content: center !important;
      }
      .swal2-popup.swal2-toast .swal2-icon .swal2-icon-content {
          font-size: 15px !important;
          line-height: 26px !important;
          font-weight: 700 !important;
      }

      /* Toast Typography */
      .swal2-popup.swal2-toast .swal2-title {
          color: #FFFFFF !important;
          font-size: 14px !important;
          font-weight: 600 !important;
          letter-spacing: -0.01em !important;
          margin: 0 !important;
          padding: 0 !important;
          text-align: left !important;
          grid-column: 2 !important;
          grid-row: 1 !important;
      }

      .swal2-popup.swal2-toast .swal2-html-container {
          color: #94A3B8 !important;
          font-size: 12.5px !important;
          line-height: 1.45 !important;
          margin: 0 !important;
          padding: 0 !important;
          text-align: left !important;
          grid-column: 2 !important;
          grid-row: 2 !important;
      }

      /* Toast Close Button */
      .swal2-popup.swal2-toast .swal2-close {
          position: static !important;
          grid-column: 3 !important;
          grid-row: 1 !important;
          color: #94A3B8 !important;
          font-size: 18px !important;
          width: 22px !important;
          height: 22px !important;
          line-height: 22px !important;
          padding: 0 !important;
          margin: -2px -2px 0 0 !important;
          border-radius: 6px !important;
          display: flex !important;
          align-items: center !important;
          justify-content: center !important;
          background: transparent !important;
          border: none !important;
          transition: all 0.15s ease !important;
          cursor: pointer !important;
      }
      .swal2-popup.swal2-toast .swal2-close:hover {
          color: #FFFFFF !important;
          background: rgba(255, 255, 255, 0.1) !important;
      }

      /* Toast Progress Bar */
      .swal2-popup.swal2-toast .swal2-timer-progress-bar {
          background: linear-gradient(90deg, #38BDF8, #60A5FA) !important;
          height: 3px !important;
          position: absolute !important;
          bottom: 0 !important;
          left: 0 !important;
          right: 0 !important;
          border-radius: 0 0 12px 12px !important;
      }

      /* Icon-specific borders & progress bar colors */
      .swal2-popup.swal2-toast:has(.swal2-success),
      .swal2-popup.swal2-toast.swal2-icon-success {
          border-left-color: #10B981 !important;
      }
      .swal2-popup.swal2-toast:has(.swal2-success) .swal2-timer-progress-bar {
          background: linear-gradient(90deg, #10B981, #34D399) !important;
      }

      .swal2-popup.swal2-toast:has(.swal2-warning),
      .swal2-popup.swal2-toast.swal2-icon-warning {
          border-left-color: #F59E0B !important;
      }
      .swal2-popup.swal2-toast:has(.swal2-warning) .swal2-timer-progress-bar {
          background: linear-gradient(90deg, #F59E0B, #FBBF24) !important;
      }

      .swal2-popup.swal2-toast:has(.swal2-error),
      .swal2-popup.swal2-toast.swal2-icon-error {
          border-left-color: #EF4444 !important;
      }
      .swal2-popup.swal2-toast:has(.swal2-error) .swal2-timer-progress-bar {
          background: linear-gradient(90deg, #EF4444, #F87171) !important;
      }

      @keyframes swal2ToastSlideIn {
          from {
              opacity: 0;
              transform: translateX(36px) scale(0.96);
          }
          to {
              opacity: 1;
              transform: translateX(0) scale(1);
          }
      }

      @keyframes swal2ToastSlideOut {
          from {
              opacity: 1;
              transform: translateX(0) scale(1);
          }
          to {
              opacity: 0;
              transform: translateX(36px) scale(0.96);
          }
      }


      /* ========================================================================= */
      /* FLATPICKR SOLID DARK THEME (HIGH-CONTRAST OPAQUE CALENDAR FIX) */
      /* ========================================================================= */
      .flatpickr-calendar {
          background-color: #1e2227 !important;
          background: #1e2227 !important;
          border: 1px solid #383e45 !important;
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8), 0 0 1px rgba(255, 255, 255, 0.15) !important;
          border-radius: 8px !important;
          z-index: 99999 !important;
          width: 310px !important;
          overflow: hidden !important;
      }

      .flatpickr-calendar .flatpickr-innerContainer,
      .flatpickr-calendar .flatpickr-rContainer,
      .flatpickr-calendar .flatpickr-days,
      .flatpickr-calendar .dayContainer {
          background-color: #1e2227 !important;
          background: #1e2227 !important;
          width: 308px !important;
          min-width: 308px !important;
          max-width: 308px !important;
      }

      /* Header Bulan & Tahun */
      .flatpickr-calendar .flatpickr-months {
          background: #2b7a67 !important;
          border-top-left-radius: 7px !important;
          border-top-right-radius: 7px !important;
          padding: 6px 0 !important;
          align-items: center !important;
      }

      .flatpickr-calendar .flatpickr-months .flatpickr-month {
          background: transparent !important;
          color: #ffffff !important;
          fill: #ffffff !important;
          height: 38px !important;
      }

      .flatpickr-calendar .flatpickr-current-month {
          color: #ffffff !important;
          font-size: 15px !important;
          font-weight: 600 !important;
          padding: 6px 0 0 0 !important;
      }

      .flatpickr-calendar .flatpickr-current-month .cur-month {
          color: #ffffff !important;
          font-weight: 700 !important;
      }

      .flatpickr-calendar .flatpickr-current-month .cur-year {
          color: #ffffff !important;
          font-weight: 700 !important;
      }

      .flatpickr-calendar .flatpickr-current-month .flatpickr-monthDropdown-months {
          color: #ffffff !important;
          font-weight: 700 !important;
          background-color: transparent !important;
      }

      .flatpickr-calendar .flatpickr-current-month .flatpickr-monthDropdown-months option {
          background-color: #212529 !important;
          color: #ffffff !important;
      }

      .flatpickr-calendar .flatpickr-current-month input.cur-year {
          color: #ffffff !important;
      }

      .flatpickr-calendar .flatpickr-current-month .numInputWrapper span.arrowUp:after {
          border-bottom-color: #ffffff !important;
      }

      .flatpickr-calendar .flatpickr-current-month .numInputWrapper span.arrowDown:after {
          border-top-color: #ffffff !important;
      }

      /* Tombol Navigasi Bulan Prev & Next */
      .flatpickr-calendar .flatpickr-prev-month,
      .flatpickr-calendar .flatpickr-next-month {
          color: #ffffff !important;
          fill: #ffffff !important;
          padding: 8px 12px !important;
          height: 38px !important;
      }

      .flatpickr-calendar .flatpickr-prev-month:hover,
      .flatpickr-calendar .flatpickr-next-month:hover {
          color: #ffffff !important;
          fill: #ffffff !important;
          background-color: rgba(255, 255, 255, 0.15) !important;
          border-radius: 4px !important;
      }

      .flatpickr-calendar .flatpickr-prev-month svg,
      .flatpickr-calendar .flatpickr-next-month svg {
          fill: #ffffff !important;
          stroke: #ffffff !important;
      }

      /* Baris Nama Hari (Sun, Mon, Tue...) */
      .flatpickr-calendar .flatpickr-weekdays {
          background-color: #236555 !important;
          height: 32px !important;
          border-bottom: 1px solid rgba(0, 0, 0, 0.2) !important;
      }

      .flatpickr-calendar span.flatpickr-weekday {
          color: #e8f5e9 !important;
          font-size: 12px !important;
          font-weight: 600 !important;
          letter-spacing: 0.5px !important;
      }

      /* Area Tanggal */
      .flatpickr-calendar .flatpickr-days {
          padding: 6px 0 !important;
      }

      .flatpickr-calendar .flatpickr-day {
          color: #ffffff !important;
          background: transparent !important;
          border: 1px solid transparent !important;
          border-radius: 50% !important;
          font-weight: 500 !important;
          height: 36px !important;
          line-height: 36px !important;
          max-width: 36px !important;
          margin: 2px auto !important;
          transition: all 0.15s ease !important;
      }

      /* Tanggal Bulan Sebelumnya/Berikutnya */
      .flatpickr-calendar .flatpickr-day.prevMonthDay,
      .flatpickr-calendar .flatpickr-day.nextMonthDay {
          color: #555b62 !important;
      }

      /* Hover Tanggal */
      .flatpickr-calendar .flatpickr-day:hover,
      .flatpickr-calendar .flatpickr-day:focus {
          background-color: #2c3238 !important;
          border-color: #2b7a67 !important;
          color: #ffffff !important;
      }

      /* Hari Ini (Today) */
      .flatpickr-calendar .flatpickr-day.today {
          border-color: #2b7a67 !important;
          color: #20c997 !important;
          font-weight: 700 !important;
          background-color: transparent !important;
      }

      .flatpickr-calendar .flatpickr-day.today:hover {
          background-color: #2b7a67 !important;
          color: #ffffff !important;
      }

      /* Tanggal Terpilih (Selected) */
      .flatpickr-calendar .flatpickr-day.selected,
      .flatpickr-calendar .flatpickr-day.selected:hover,
      .flatpickr-calendar .flatpickr-day.selected:focus {
          background-color: #2b7a67 !important;
          border-color: #2b7a67 !important;
          color: #ffffff !important;
          font-weight: 700 !important;
          box-shadow: 0 2px 8px rgba(43, 122, 103, 0.5) !important;
      }

      /* Panah Tooltip Kalender */
      .flatpickr-calendar.arrowTop:before {
          border-bottom-color: #383e45 !important;
      }
      .flatpickr-calendar.arrowTop:after {
          border-bottom-color: #2b7a67 !important;
      }
      .flatpickr-calendar.arrowBottom:before {
          border-top-color: #383e45 !important;
      }
      .flatpickr-calendar.arrowBottom:after {
          border-top-color: #1e2227 !important;
      }

      /* Flatpickr Timepicker Dark Theme */
      .flatpickr-time {
          background: #1e2227 !important;
          border-top: 1px solid #383e45 !important;
          line-height: 40px !important;
          max-height: 40px !important;
      }
      .flatpickr-time .numInputWrapper input.flatpickr-hour,
      .flatpickr-time .numInputWrapper input.flatpickr-minute {
          color: #ffffff !important;
          font-weight: 600 !important;
      }
      .flatpickr-time .flatpickr-time-separator {
          color: #ffffff !important;
      }
      .flatpickr-time .numInputWrapper span.arrowUp:after {
          border-bottom-color: #2b7a67 !important;
      }
      .flatpickr-time .numInputWrapper span.arrowDown:after {
          border-top-color: #2b7a67 !important;
      }
      .flatpickr-time .numInputWrapper:hover {
          background: #2c3238 !important;
      }
      .flatpickr-calendar.hasTime.noCalendar {
          width: 160px !important;
          padding: 4px 0 !important;
      }

      /* =========================================================
         ULTRA-SMOOTH SHADCN THEMED SIDEBAR STYLING
         ========================================================= */
      :root {
          --shadcn-sidebar-bg: #0d1117;
          --shadcn-sidebar-surface: #161b22;
          --shadcn-sidebar-border: rgba(255, 255, 255, 0.08);
          --shadcn-sidebar-muted: #8b949e;
          --shadcn-sidebar-text: #e6edf3;
          --shadcn-sidebar-active-bg: rgba(56, 189, 248, 0.12);
          --shadcn-sidebar-active-text: #38bdf8;
          --shadcn-sidebar-hover-bg: rgba(255, 255, 255, 0.06);
      }

      /* Sidebar Base Container with GPU acceleration */
      .app-menu.navbar-menu {
          background-color: var(--shadcn-sidebar-bg) !important;
          border-right: 1px solid var(--shadcn-sidebar-border) !important;
          box-shadow: 4px 0 24px rgba(0, 0, 0, 0.35) !important;
          transition: width 0.28s cubic-bezier(0.25, 1, 0.5, 1), box-shadow 0.28s cubic-bezier(0.25, 1, 0.5, 1) !important;
          will-change: width;
          display: flex !important;
          flex-direction: column !important;
          padding: 0 !important;
          overflow: hidden !important;
          z-index: 1002 !important;
          contain: paint;
      }

      /* Top: Org Header */
      .sidebar-org-box {
          height: 60px;
          min-height: 60px;
          display: flex;
          align-items: center;
          padding: 8px 0;
          border-bottom: 1px solid var(--shadcn-sidebar-border);
          box-sizing: border-box;
          overflow: hidden;
      }
      .org-trigger-btn {
          background: transparent !important;
          border: none !important;
          padding: 0 !important;
          margin: 0 8px !important;
          height: 44px !important;
          border-radius: 8px !important;
          color: var(--shadcn-sidebar-text) !important;
          display: flex !important;
          align-items: center !important;
          transition: background 0.18s ease !important;
          width: calc(100% - 16px) !important;
          overflow: hidden !important;
      }
      .org-trigger-btn:hover {
          background: var(--shadcn-sidebar-hover-bg) !important;
      }
      .org-avatar-badge {
          width: 36px;
          height: 36px;
          min-width: 36px;
          border-radius: 8px;
          background: #1f2937;
          display: flex;
          align-items: center;
          justify-content: center;
          overflow: hidden;
          border: 1px solid rgba(255, 255, 255, 0.12);
          margin-left: 8px;
          flex-shrink: 0;
      }
      .org-avatar-img {
          width: 26px;
          height: 26px;
          object-fit: contain;
      }
      .org-info {
          display: flex;
          align-items: center;
          justify-content: space-between;
          flex-grow: 1;
          margin-left: 10px;
          margin-right: 8px;
          white-space: nowrap;
          overflow: hidden;
          opacity: 1;
          transform: translateX(0);
          max-width: 170px;
          transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s,
                      transform 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s,
                      max-width 0.26s cubic-bezier(0.16, 1, 0.3, 1);
      }
      .org-name {
          font-size: 13.5px;
          font-weight: 600;
          color: #f0f6fc;
          line-height: 1.2;
      }
      .org-badge-pro {
          font-size: 9px;
          font-weight: 700;
          letter-spacing: 0.05em;
          color: #38bdf8;
          background: rgba(56, 189, 248, 0.12);
          padding: 1px 5px;
          border-radius: 4px;
          display: inline-block;
          margin-top: 2px;
      }
      .org-chevron, .user-chevron {
          font-size: 15px;
          opacity: 0.6;
      }

      /* Middle Scroll Area */
      .sidebar-scroll-area {
          flex: 1 1 auto;
          overflow-y: auto !important;
          overflow-x: hidden !important;
          padding: 8px 0;
      }
      .sidebar-scroll-area::-webkit-scrollbar {
          width: 4px;
      }
      .sidebar-scroll-area::-webkit-scrollbar-thumb {
          background: rgba(255, 255, 255, 0.12);
          border-radius: 4px;
      }

      /* Navigation Links */
      .navbar-menu .navbar-nav {
          padding: 0 !important;
          margin: 0 !important;
          width: 100% !important;
      }
      .navbar-menu .navbar-nav .nav-item {
          width: 100% !important;
          margin-bottom: 2px !important;
      }
      .navbar-menu .navbar-nav .nav-link {
          display: flex !important;
          align-items: center !important;
          padding: 0 !important;
          margin: 2px 8px !important;
          height: 40px !important;
          border-radius: 8px !important;
          color: var(--shadcn-sidebar-muted) !important;
          font-size: 13px !important;
          font-weight: 500 !important;
          line-height: 1.4 !important;
          transition: background-color 0.18s ease, color 0.18s ease !important;
          text-decoration: none !important;
          overflow: hidden !important;
          position: relative !important;
      }
      .navbar-menu .navbar-nav .nav-link:hover {
          background-color: var(--shadcn-sidebar-hover-bg) !important;
          color: #ffffff !important;
      }
      .navbar-menu .navbar-nav .nav-link.active {
          background-color: var(--shadcn-sidebar-active-bg) !important;
          color: var(--shadcn-sidebar-active-text) !important;
          font-weight: 600 !important;
      }
      .navbar-menu .navbar-nav .nav-link.active:before {
          display: none !important;
      }
      .navbar-menu .navbar-nav .nav-link .icon-box {
          width: 52px !important;
          min-width: 52px !important;
          height: 40px !important;
          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;
          flex-shrink: 0 !important;
      }
      .navbar-menu .navbar-nav .nav-link i.menu-icon {
          font-size: 20px !important;
          color: inherit !important;
          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;
          transition: transform 0.18s ease;
      }
      .navbar-menu .navbar-nav .nav-link:hover i.menu-icon {
          transform: scale(1.08);
      }
      .navbar-menu .navbar-nav .nav-link .menu-text {
          font-size: 13px !important;
          white-space: nowrap !important;
          overflow: hidden !important;
          opacity: 1;
          transform: translateX(0);
          max-width: 170px;
          transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s,
                      transform 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s,
                      max-width 0.26s cubic-bezier(0.16, 1, 0.3, 1);
      }

      /* Divider */
      .sidebar-divider {
          height: 1px;
          background-color: var(--shadcn-sidebar-border);
          margin: 8px 12px;
          transition: opacity 0.2s ease;
      }

      /* Badges */
      .sidebar-badge-beta {
          font-size: 9px !important;
          font-weight: 700 !important;
          padding: 2px 6px !important;
          border-radius: 4px !important;
          background: rgba(56, 189, 248, 0.15) !important;
          color: #38bdf8 !important;
          letter-spacing: 0.04em !important;
          margin-left: auto !important;
          margin-right: 12px !important;
          white-space: nowrap !important;
          opacity: 1;
          transform: scale(1);
          max-width: 45px;
          overflow: hidden;
          transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s,
                      transform 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s;
      }
      .sidebar-badge-spt {
          font-size: 9.5px !important;
          font-weight: 700 !important;
          padding: 2px 7px !important;
          border-radius: 5px !important;
          letter-spacing: 0.03em !important;
          margin-left: auto !important;
          margin-right: 12px !important;
          white-space: nowrap !important;
          flex-shrink: 0 !important;
          opacity: 1;
          transform: scale(1);
          max-width: 60px;
          overflow: hidden;
          transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s,
                      transform 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s;
      }

      /* =========================================================
         COLLAPSIBLE MENU DROPDOWN (Surat & Laporan Smooth Slide)
         ========================================================= */
      /* Eliminate legacy bullet dot completely */
      .navbar-menu .navbar-nav .nav-sm .nav-link:before,
      .navbar-menu .navbar-nav .sub-menu-list .nav-link:before {
          display: none !important;
          content: none !important;
      }

      /* Dropdown chevron arrow on parent nav-link */
      .navbar-menu .navbar-nav .nav-link[data-bs-toggle="collapse"]:after {
          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;
          content: "\f107" !important; /* Line Awesome angle-down */
          font-family: "Line Awesome Free" !important;
          font-weight: 900 !important;
          font-size: 13px !important;
          position: absolute !important;
          right: 14px !important;
          left: auto !important;
          color: var(--shadcn-sidebar-muted) !important;
          transform: rotate(-90deg) !important; /* points right when closed */
          transition: transform 0.28s cubic-bezier(0.25, 1, 0.5, 1), color 0.18s ease !important;
      }
      .navbar-menu .navbar-nav .nav-link[data-bs-toggle="collapse"][aria-expanded="true"]:after {
          transform: rotate(0deg) !important; /* points down when open */
          color: #ffffff !important;
      }
      [data-sidebar-size="sm-hover"] .navbar-menu:not(:hover) .nav-link[data-bs-toggle="collapse"]:after {
          opacity: 0 !important;
          pointer-events: none !important;
      }
      [data-sidebar-size="sm-hover"] .navbar-menu:hover .nav-link[data-bs-toggle="collapse"]:after {
          opacity: 1 !important;
          pointer-events: auto !important;
          transition: opacity 0.22s ease 0.08s, transform 0.28s cubic-bezier(0.25, 1, 0.5, 1) !important;
      }

      /* Bootstrap Collapsing & Show Smooth Transition */
      .navbar-menu .menu-dropdown.collapsing {
          display: block !important;
          height: 0;
          overflow: hidden !important;
          transition: height 0.28s cubic-bezier(0.25, 1, 0.5, 1) !important;
      }
      .navbar-menu .menu-dropdown.collapse.show {
          display: block !important;
          height: auto !important;
          overflow: visible !important;
      }
      /* Only suppress dropdown when sidebar is in collapsed rail mode (not hovered) */
      [data-sidebar-size="sm-hover"] .navbar-menu:not(:hover) .menu-dropdown {
          display: none !important;
      }

      /* Submenu List Container & Items */
      .navbar-menu .navbar-nav .sub-menu-list {
          padding: 2px 0 4px 0 !important;
          margin: 0 !important;
          list-style: none !important;
          position: relative !important;
      }
      /* Subtle vertical branch guide line (tree view) */
      .navbar-menu .navbar-nav .sub-menu-list:before {
          content: "";
          position: absolute;
          left: 33px;
          top: 4px;
          bottom: 6px;
          width: 1px;
          background: rgba(255, 255, 255, 0.08);
      }
      .navbar-menu .navbar-nav .sub-menu-list .nav-item {
          margin-bottom: 2px !important;
      }
      .navbar-menu .navbar-nav .sub-menu-list .nav-link {
          padding: 0 12px 0 46px !important;
          height: 36px !important;
          margin: 1px 8px !important;
          border-radius: 6px !important;
          font-size: 13px !important;
          color: #8b949e !important;
          display: flex !important;
          align-items: center !important;
          transition: background-color 0.16s ease, color 0.16s ease !important;
          background: transparent !important;
          position: relative !important;
      }
      .navbar-menu .navbar-nav .sub-menu-list .nav-link:hover {
          color: #ffffff !important;
          background: rgba(255, 255, 255, 0.05) !important;
      }
      .navbar-menu .navbar-nav .sub-menu-list .nav-link.active {
          color: #38bdf8 !important;
          background: rgba(56, 189, 248, 0.12) !important;
          font-weight: 600 !important;
      }
      .navbar-menu .navbar-nav .sub-menu-list .sub-menu-icon {
          font-size: 16px !important;
          min-width: 20px !important;
          margin-right: 8px !important;
          color: inherit !important;
          display: inline-flex !important;
          align-items: center !important;
      }
      /* Staggered slide in for sub-items */
      .navbar-menu .menu-dropdown.collapsing .sub-menu-list .nav-item,
      .navbar-menu .menu-dropdown.show .sub-menu-list .nav-item {
          animation: shadcnSubItemSlideIn 0.24s cubic-bezier(0.16, 1, 0.3, 1) both;
      }
      @keyframes shadcnSubItemSlideIn {
          from {
              opacity: 0;
              transform: translateY(-4px);
          }
          to {
              opacity: 1;
              transform: translateY(0);
          }
      }

      /* Bottom: User Footer */
      .sidebar-user-footer {
          margin-top: auto;
          border-top: 1px solid var(--shadcn-sidebar-border);
          padding: 8px 0;
          background: var(--shadcn-sidebar-bg);
          box-sizing: border-box;
          overflow: visible !important;
          position: relative;
          z-index: 1005;
      }
      .user-trigger-btn {
          background: transparent !important;
          border: none !important;
          padding: 0 !important;
          margin: 0 8px !important;
          height: 44px !important;
          border-radius: 8px !important;
          color: var(--shadcn-sidebar-text) !important;
          display: flex !important;
          align-items: center !important;
          transition: background 0.18s ease !important;
          width: calc(100% - 16px) !important;
          overflow: hidden !important;
          cursor: pointer;
      }
      .user-trigger-btn:hover,
      .user-trigger-btn[aria-expanded="true"] {
          background: var(--shadcn-sidebar-hover-bg) !important;
      }
      .user-trigger-btn[aria-expanded="true"] .user-chevron {
          color: #ffffff !important;
          transform: rotate(180deg);
      }
      .user-chevron {
          transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), color 0.18s ease;
      }
      .user-avatar-badge {
          width: 34px;
          height: 34px;
          min-width: 34px;
          border-radius: 50%;
          background: linear-gradient(135deg, #2563eb, #38bdf8);
          color: #ffffff;
          display: flex;
          align-items: center;
          justify-content: center;
          font-weight: 700;
          font-size: 12px;
          box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
          margin-left: 9px;
          flex-shrink: 0;
      }
      .user-avatar-badge.size-sm {
          width: 28px;
          height: 28px;
          min-width: 28px;
          font-size: 11px;
          margin-left: 0;
      }
      .user-meta {
          display: flex;
          align-items: center;
          justify-content: space-between;
          flex-grow: 1;
          margin-left: 10px;
          margin-right: 8px;
          white-space: nowrap;
          overflow: hidden;
          opacity: 1;
          transform: translateX(0);
          max-width: 170px;
          transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s,
                      transform 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s,
                      max-width 0.26s cubic-bezier(0.16, 1, 0.3, 1);
      }
      .user-name {
          font-size: 13px;
          font-weight: 600;
          color: #f0f6fc;
          line-height: 1.2;
      }
      .user-role-label {
          font-size: 11px;
          color: var(--shadcn-sidebar-muted);
          line-height: 1.2;
      }

      /* Dropdown Menu popover container */
      .shadcn-dropdown-menu {
          background: transparent !important;
          border: none !important;
          box-shadow: none !important;
          padding: 0 !important;
          margin-bottom: 8px !important;
          min-width: 230px !important;
          z-index: 1050 !important;
      }

      /* Inner card with shadow & backdrop blur */
      .shadcn-menu-inner {
          background: #161b22 !important;
          border: 1px solid var(--shadcn-sidebar-border) !important;
          border-radius: 12px !important;
          box-shadow: 0 14px 36px rgba(0, 0, 0, 0.65), 0 0 0 1px rgba(255, 255, 255, 0.06) !important;
          backdrop-filter: blur(12px) !important;
          -webkit-backdrop-filter: blur(12px) !important;
          overflow: hidden;
          transform-origin: bottom left;
          will-change: transform, opacity;
      }

      /* Entrance animation when opening (Masuk) */
      .shadcn-dropdown-menu.show:not(.is-closing) .shadcn-menu-inner {
          animation: shadcnMenuEnter 0.22s cubic-bezier(0.16, 1, 0.3, 1) forwards !important;
      }

      /* Exit animation when closing (Keluar) */
      .shadcn-dropdown-menu.is-closing {
          display: block !important;
          pointer-events: none !important;
      }
      .shadcn-dropdown-menu.is-closing .shadcn-menu-inner {
          animation: shadcnMenuExit 0.16s cubic-bezier(0.4, 0, 1, 1) forwards !important;
      }

      @keyframes shadcnMenuEnter {
          0% {
              opacity: 0;
              transform: translateY(10px) scale(0.94);
          }
          100% {
              opacity: 1;
              transform: translateY(0) scale(1);
          }
      }

      @keyframes shadcnMenuExit {
          0% {
              opacity: 1;
              transform: translateY(0) scale(1);
          }
          100% {
              opacity: 0;
              transform: translateY(8px) scale(0.95);
          }
      }

      /* Item styling & micro-interactions */
      .shadcn-dropdown-menu .shadcn-item {
          padding: 8px 12px !important;
          border-radius: 7px !important;
          font-size: 13px !important;
          font-weight: 500 !important;
          color: #c9d1d9 !important;
          transition: background 0.14s ease, color 0.14s ease, transform 0.14s ease !important;
      }
      .shadcn-dropdown-menu .shadcn-item:hover {
          background: var(--shadcn-sidebar-hover-bg) !important;
          color: #ffffff !important;
          transform: translateX(3px) !important;
      }
      .shadcn-dropdown-menu .shadcn-item.text-danger:hover {
          background: rgba(239, 68, 68, 0.14) !important;
          color: #f87171 !important;
          transform: translateX(3px) !important;
      }

      /* Keep sidebar expanded when user dropdown is active */
      [data-sidebar-size="sm-hover"] .navbar-menu.user-dropdown-active {
          width: 250px !important;
          box-shadow: 14px 0 38px rgba(0, 0, 0, 0.6) !important;
      }
      [data-sidebar-size="sm-hover"] .navbar-menu.user-dropdown-active .org-info,
      [data-sidebar-size="sm-hover"] .navbar-menu.user-dropdown-active .user-meta,
      [data-sidebar-size="sm-hover"] .navbar-menu.user-dropdown-active .menu-text {
          opacity: 1 !important;
          transform: translateX(0) !important;
          max-width: 170px !important;
          pointer-events: auto !important;
      }

      /* =========================================================
         SM-HOVER STATE MANAGEMENT (Zero Jumping, Butter-Smooth Glide)
         ========================================================= */
      [data-sidebar-size="sm-hover"] .navbar-menu {
          width: 68px !important;
      }
      /* Collapsed: Hide label text smoothly without display:none */
      [data-sidebar-size="sm-hover"] .navbar-menu .org-info,
      [data-sidebar-size="sm-hover"] .navbar-menu .user-meta,
      [data-sidebar-size="sm-hover"] .navbar-menu .menu-text {
          opacity: 0 !important;
          transform: translateX(-12px) !important;
          max-width: 0 !important;
          pointer-events: none !important;
          transition: opacity 0.15s ease, transform 0.15s ease, max-width 0.22s ease !important;
      }
      [data-sidebar-size="sm-hover"] .navbar-menu .sidebar-badge-beta,
      [data-sidebar-size="sm-hover"] .navbar-menu .sidebar-badge-spt {
          opacity: 0 !important;
          transform: scale(0.7) !important;
          max-width: 0 !important;
          margin-right: 0 !important;
          padding: 0 !important;
          border-width: 0 !important;
          pointer-events: none !important;
          transition: opacity 0.15s ease, transform 0.15s ease !important;
      }

      /* Expanded: Glide in smoothly with 60ms delay */
      [data-sidebar-size="sm-hover"] .navbar-menu:hover {
          width: 250px !important;
          box-shadow: 14px 0 38px rgba(0, 0, 0, 0.6) !important;
      }
      [data-sidebar-size="sm-hover"] .navbar-menu:hover .org-info,
      [data-sidebar-size="sm-hover"] .navbar-menu:hover .user-meta,
      [data-sidebar-size="sm-hover"] .navbar-menu:hover .menu-text {
          opacity: 1 !important;
          transform: translateX(0) !important;
          max-width: 170px !important;
          pointer-events: auto !important;
          transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s,
                      transform 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s,
                      max-width 0.26s cubic-bezier(0.16, 1, 0.3, 1) !important;
      }
      [data-sidebar-size="sm-hover"] .navbar-menu:hover .sidebar-badge-beta {
          opacity: 1 !important;
          transform: scale(1) !important;
          max-width: 45px !important;
          margin-right: 12px !important;
          padding: 2px 6px !important;
          pointer-events: auto !important;
          transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s,
                      transform 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s !important;
      }
      [data-sidebar-size="sm-hover"] .navbar-menu:hover .sidebar-badge-spt {
          opacity: 1 !important;
          transform: scale(1) !important;
          max-width: 60px !important;
          margin-right: 12px !important;
          padding: 2px 7px !important;
          border-width: 1px !important;
          pointer-events: auto !important;
          transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s,
                      transform 0.22s cubic-bezier(0.16, 1, 0.3, 1) 0.06s !important;
      }

      /* Clean No-Header Layout (Modern Shadcn Dashboard) */
      #page-topbar {
          display: none !important;
          height: 0 !important;
          min-height: 0 !important;
      }
      .main-content {
          margin-top: 0 !important;
      }
      .page-content {
          padding-top: 24px !important;
      }

      /* Solid dark card fallback for top org dropdown menu */
      ul.shadcn-dropdown-menu {
          background: #161b22 !important;
          border: 1px solid var(--shadcn-sidebar-border) !important;
          border-radius: 12px !important;
          padding: 6px !important;
          box-shadow: 0 14px 36px rgba(0, 0, 0, 0.65) !important;
      }
      ul.shadcn-dropdown-menu .dropdown-item {
          border-radius: 7px !important;
          font-size: 13px !important;
          padding: 8px 12px !important;
      }

      /* =========================================================
         MOBILE NAVIGATION BAR & SLIDE-OVER SIDEBAR DRAWER (<992px)
         ========================================================= */
      #mobile-topbar,
      #mobile-sidebar-close {
          display: none;
      }

      @media (max-width: 991.98px) {
          html[data-layout="vertical"] {
              min-height: 0 !important;
          }

          /* Sticky Mobile Top Navigation Bar */
          #mobile-topbar {
              display: flex !important;
              align-items: center;
              justify-content: space-between;
              gap: 10px;
              position: fixed;
              top: 0;
              left: 0;
              right: 0;
              height: 56px;
              padding: 0 12px;
              background: rgba(13, 17, 23, 0.94);
              backdrop-filter: blur(12px);
              -webkit-backdrop-filter: blur(12px);
              border-bottom: 1px solid var(--shadcn-sidebar-border);
              box-shadow: 0 4px 18px rgba(0, 0, 0, 0.32);
              z-index: 1035;
          }

          .mobile-topbar-left {
              display: flex;
              align-items: center;
              gap: 10px;
              min-width: 0;
              flex: 1 1 auto;
          }

          .mobile-menu-toggle-btn {
              width: 40px;
              height: 40px;
              min-width: 40px;
              border-radius: 10px;
              border: 1px solid rgba(255, 255, 255, 0.1);
              background: rgba(255, 255, 255, 0.05);
              color: #f0f6fc;
              display: inline-flex;
              align-items: center;
              justify-content: center;
              font-size: 21px;
              padding: 0;
              cursor: pointer;
              transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.12s ease;
              -webkit-tap-highlight-color: transparent;
          }
          .mobile-menu-toggle-btn:hover,
          .mobile-menu-toggle-btn:active {
              background: rgba(56, 189, 248, 0.14);
              border-color: rgba(56, 189, 248, 0.35);
              color: #38bdf8;
          }
          .mobile-menu-toggle-btn:active {
              transform: scale(0.95);
          }

          .mobile-brand-link {
              display: flex;
              align-items: center;
              gap: 9px;
              min-width: 0;
              text-decoration: none !important;
          }
          .mobile-brand-logo {
              width: 32px;
              height: 32px;
              min-width: 32px;
              border-radius: 8px;
              background: #1f2937;
              border: 1px solid rgba(255, 255, 255, 0.12);
              display: flex;
              align-items: center;
              justify-content: center;
              overflow: hidden;
          }
          .mobile-brand-logo img {
              width: 22px;
              height: 22px;
              object-fit: contain;
          }
          .mobile-brand-text {
              display: flex;
              flex-direction: column;
              min-width: 0;
              line-height: 1.15;
          }
          .mobile-brand-title {
              font-size: 14px;
              font-weight: 700;
              color: #f8fafc;
              white-space: nowrap;
              overflow: hidden;
              text-overflow: ellipsis;
          }
          .mobile-brand-subtitle {
              font-size: 11px;
              font-weight: 500;
              color: #94a3b8;
              white-space: nowrap;
              overflow: hidden;
              text-overflow: ellipsis;
          }

          .mobile-topbar-right {
              display: flex;
              align-items: center;
              gap: 8px;
              flex-shrink: 0;
          }
          .mobile-topbar-icon-btn {
              width: 38px;
              height: 38px;
              border-radius: 10px;
              border: 1px solid rgba(255, 255, 255, 0.08);
              background: rgba(255, 255, 255, 0.04);
              color: #cbd5e1;
              display: inline-flex;
              align-items: center;
              justify-content: center;
              font-size: 18px;
              position: relative;
              text-decoration: none !important;
              transition: background-color 0.16s ease, color 0.16s ease;
          }
          .mobile-topbar-icon-btn:hover,
          .mobile-topbar-icon-btn.active {
              background: rgba(56, 189, 248, 0.14);
              border-color: rgba(56, 189, 248, 0.35);
              color: #38bdf8;
          }
          .mobile-topbar-avatar {
              width: 36px;
              height: 36px;
              border-radius: 50%;
              background: linear-gradient(135deg, #2563eb, #38bdf8);
              color: #ffffff !important;
              font-size: 13px;
              font-weight: 700;
              display: inline-flex;
              align-items: center;
              justify-content: center;
              text-decoration: none !important;
              border: 1px solid rgba(255, 255, 255, 0.18);
              box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
          }

          /* Push main content cleanly below mobile topbar and remove left rail margin */
          html[data-layout="vertical"] .main-content,
          html[data-layout="vertical"][data-sidebar-size] .main-content {
              margin-left: 0 !important;
              padding-top: 56px !important;
              min-height: 100vh !important;
              width: 100% !important;
              max-width: 100% !important;
          }
          html[data-layout="vertical"] .footer,
          html[data-layout="vertical"][data-sidebar-size] .footer {
              left: 0 !important;
          }
          .page-content {
              padding-top: 16px !important;
              padding-left: 10px !important;
              padding-right: 10px !important;
              margin-top: 0 !important;
              max-width: 100% !important;
              overflow-x: clip !important;
          }
          .page-content > .container-fluid {
              padding-left: 6px !important;
              padding-right: 6px !important;
              max-width: 100% !important;
          }
          .page-title-box {
              margin: 0 0 14px 0 !important;
              padding: 4px 0 8px 0 !important;
              display: flex !important;
              flex-wrap: wrap !important;
              align-items: center !important;
              justify-content: space-between !important;
              gap: 6px 12px !important;
          }
          .page-title-box .breadcrumb {
              flex-wrap: wrap !important;
          }

          /* Global Mobile Containment: prevent cards, toolbars, bars & controls from overflowing */
          .card,
          .card-header,
          .card-body,
          .sub-panel,
          .custom-filter-panel,
          .bb-filter-card,
          .metric-card,
          .kpi-card,
          .stat-box,
          .table-container-card,
          .dash-table-wrapper {
              max-width: 100% !important;
              min-width: 0 !important;
          }
          .card-header.d-flex,
          .card-footer.d-flex {
              flex-wrap: wrap !important;
              gap: 10px !important;
          }
          .table-responsive {
              max-width: 100% !important;
              overflow-x: auto !important;
              -webkit-overflow-scrolling: touch !important;
          }
          .swal2-popup:not(.swal2-toast) {
              max-width: calc(100vw - 24px) !important;
          }

          /* Global Segmented Control / Filter Bars — never overflow card or viewport */
          .segmented-control {
              display: flex !important;
              flex-wrap: wrap !important;
              align-items: stretch !important;
              max-width: 100% !important;
              width: 100% !important;
              box-sizing: border-box !important;
              gap: 4px !important;
              padding: 4px !important;
          }
          .segmented-control .segmented-item,
          .segmented-control button.segmented-item {
              flex: 1 1 auto !important;
              justify-content: center !important;
              text-align: center !important;
              min-width: 0 !important;
              max-width: 100% !important;
              padding: 6px 10px !important;
              font-size: 12.5px !important;
              white-space: nowrap !important;
          }
          .btn-custom-filter,
          button.btn-custom-filter {
              max-width: 100% !important;
              justify-content: center !important;
          }
          .custom-filter-panel {
              padding: 12px !important;
          }
          .custom-filter-panel > .d-flex,
          .custom-filter-panel .d-flex {
              max-width: 100% !important;
              min-width: 0 !important;
          }
          .custom-filter-panel .form-control,
          .custom-filter-panel .form-select,
          .custom-filter-panel .dash-input,
          .custom-filter-panel .dash-select {
              min-width: 0 !important;
              max-width: 100% !important;
          }

          /* Quick Filter Pill Bars */
          .filter-tab-pill {
              padding: 5px 10px !important;
              font-size: 12px !important;
              max-width: 100% !important;
          }

          /* DataTables Controls & Pagination — stay inside card width */
          .dataTables_wrapper {
              max-width: 100% !important;
          }
          .dataTables_controls_top {
              padding: 12px !important;
              gap: 10px !important;
          }
          .dataTables_wrapper .dataTables_length,
          .dataTables_wrapper .dataTables_filter {
              float: none !important;
              text-align: left !important;
              margin-left: 0 !important;
              max-width: 100% !important;
          }
          .dataTables_wrapper .dataTables_filter input {
              max-width: 100% !important;
              min-width: 0 !important;
          }
          .dataTables_wrapper .dataTables_paginate .pagination,
          .pagination {
              flex-wrap: wrap !important;
              justify-content: center !important;
              gap: 4px !important;
          }

          /* Close button inside sidebar header */
          #mobile-sidebar-close {
              display: inline-flex !important;
              align-items: center;
              justify-content: center;
              width: 34px;
              height: 34px;
              min-width: 34px;
              margin-right: 10px;
              border-radius: 8px;
              border: 1px solid rgba(255, 255, 255, 0.1);
              background: rgba(255, 255, 255, 0.05);
              color: #cbd5e1;
              font-size: 19px;
              padding: 0;
              cursor: pointer;
              flex-shrink: 0;
              transition: background-color 0.16s ease, color 0.16s ease;
          }
          #mobile-sidebar-close:hover,
          #mobile-sidebar-close:active {
              background: rgba(239, 68, 68, 0.16);
              border-color: rgba(239, 68, 68, 0.35);
              color: #f87171;
          }

          /* Slide-Over Sidebar Drawer (immune to sm-hover / sm / lg attributes) */
          html[data-layout="vertical"] .app-menu.navbar-menu,
          html[data-layout="vertical"][data-sidebar-size] .app-menu.navbar-menu,
          html[data-layout="vertical"][data-sidebar-size="sm-hover"] .app-menu.navbar-menu,
          html[data-layout="vertical"][data-sidebar-size="sm"] .app-menu.navbar-menu {
              position: fixed !important;
              top: 0 !important;
              bottom: 0 !important;
              left: 0 !important;
              width: 280px !important;
              max-width: 85vw !important;
              height: 100vh !important;
              height: 100dvh !important;
              margin-left: 0 !important;
              padding: 0 !important;
              transform: translateX(-105%) !important;
              visibility: hidden !important;
              pointer-events: none !important;
              z-index: 1052 !important;
              transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.28s ease !important;
              will-change: transform !important;
              box-shadow: none !important;
          }

          html[data-layout="vertical"] body.mobile-sidebar-open .app-menu.navbar-menu,
          html[data-layout="vertical"] body.vertical-sidebar-enable .app-menu.navbar-menu {
              transform: translateX(0) !important;
              visibility: visible !important;
              pointer-events: auto !important;
              box-shadow: 16px 0 42px rgba(0, 0, 0, 0.72) !important;
          }

          /* Ensure smooth touch scroll & pinned bottom user footer */
          html[data-layout="vertical"] .app-menu.navbar-menu .sidebar-scroll-area {
              flex: 1 1 auto !important;
              height: auto !important;
              min-height: 0 !important;
              overflow-y: auto !important;
              overflow-x: hidden !important;
              -webkit-overflow-scrolling: touch !important;
          }
          html[data-layout="vertical"] .app-menu.navbar-menu .simplebar-mask,
          html[data-layout="vertical"] .app-menu.navbar-menu .simplebar-content-wrapper {
              overflow-x: hidden !important;
          }

          /* Always show all sidebar labels, badges, and chevrons inside mobile drawer */
          html[data-layout="vertical"] .app-menu.navbar-menu .org-info,
          html[data-layout="vertical"] .app-menu.navbar-menu .user-meta {
              display: flex !important;
              opacity: 1 !important;
              transform: none !important;
              max-width: none !important;
              pointer-events: auto !important;
          }
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .nav-link {
              min-height: 44px !important;
              height: auto !important;
              padding: 4px 12px 4px 0 !important;
              width: auto !important;
          }
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .nav-link .icon-box {
              display: inline-flex !important;
              width: 48px !important;
              min-width: 48px !important;
          }
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .nav-link .menu-text {
              display: inline-block !important;
              opacity: 1 !important;
              transform: none !important;
              max-width: none !important;
              padding-left: 0 !important;
              pointer-events: auto !important;
          }
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .nav-link .sidebar-badge-beta,
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .nav-link .sidebar-badge-spt {
              display: inline-flex !important;
              opacity: 1 !important;
              transform: none !important;
              max-width: none !important;
              margin-right: 10px !important;
              padding: 2px 7px !important;
              pointer-events: auto !important;
          }
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .nav-link[data-bs-toggle="collapse"] .sidebar-badge-spt {
              margin-right: 30px !important;
          }
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .nav-link[data-bs-toggle="collapse"]:after {
              display: inline-flex !important;
              opacity: 1 !important;
              pointer-events: auto !important;
          }

          /* Keep collapsible submenus inline inside drawer (never hover-flyout) */
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > a.menu-link {
              width: auto !important;
          }
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > .menu-dropdown {
              position: static !important;
              left: auto !important;
              width: auto !important;
              background: transparent !important;
              box-shadow: none !important;
              padding: 0 !important;
          }
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .menu-dropdown.collapse:not(.show) {
              display: none !important;
          }
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .menu-dropdown.collapse.show,
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .menu-dropdown.collapsing {
              display: block !important;
              position: static !important;
              left: auto !important;
              width: auto !important;
          }
          html[data-layout="vertical"] .app-menu.navbar-menu .navbar-nav .sub-menu-list .nav-link {
              min-height: 40px !important;
              padding: 4px 12px 4px 44px !important;
          }

          /* Mobile Backdrop Overlay */
          .vertical-overlay {
              position: fixed !important;
              inset: 0 !important;
              width: 100vw !important;
              height: 100vh !important;
              background-color: rgba(0, 0, 0, 0.62) !important;
              backdrop-filter: blur(3px);
              -webkit-backdrop-filter: blur(3px);
              z-index: 1051 !important;
              display: block !important;
              opacity: 0;
              visibility: hidden;
              pointer-events: none;
              transition: opacity 0.25s ease, visibility 0.25s ease;
          }
          body.mobile-sidebar-open .vertical-overlay,
          body.vertical-sidebar-enable .vertical-overlay {
              opacity: 1 !important;
              visibility: visible !important;
              pointer-events: auto !important;
          }
          body.mobile-sidebar-open {
              overflow: hidden !important;
          }
      }

      @media (max-width: 767.98px) {
          .dataTables_wrapper .dataTables_filter,
          .dataTables_wrapper .dataTables_length {
              width: 100% !important;
          }
          .dataTables_wrapper .dataTables_filter label {
              display: flex !important;
              align-items: center !important;
              flex-wrap: wrap !important;
              gap: 6px !important;
              width: 100% !important;
              height: auto !important;
          }
          .dataTables_wrapper .dataTables_filter input,
          .dataTables_wrapper .dataTables_filter input:focus {
              width: 100% !important;
              flex: 1 1 160px !important;
              max-width: 100% !important;
          }

          /* Prevent inline min-width filter controls from overflowing phones */
          .card-header select,
          .card-header input[type="text"],
          .card-header input[type="search"],
          .card-header .position-relative,
          .custom-filter-panel .d-inline-flex,
          .custom-filter-panel [id^="wrapper-"] {
              max-width: 100% !important;
              min-width: 0 !important;
          }
          .card-header .position-relative {
              flex: 1 1 180px;
          }
          .bb-filter-card .input-group {
              flex-wrap: wrap !important;
              gap: 6px !important;
          }
          .bb-filter-card .input-group > .form-control,
          .bb-filter-card .input-group > .bb-input-search-group {
              min-width: 0 !important;
              flex: 1 1 120px !important;
          }
          .card-header .d-inline-flex {
              flex-wrap: wrap !important;
              max-width: 100% !important;
          }
          .card-header .ms-auto {
              margin-left: 0 !important;
          }
          .custom-filter-panel [id^="wrapper-"] {
              flex-wrap: wrap !important;
              width: 100% !important;
          }
          .custom-filter-panel [id^="wrapper-"] > .form-control,
          .custom-filter-panel [id^="wrapper-"] > .form-select,
          .custom-filter-panel [id^="wrapper-"] > .dash-input,
          .custom-filter-panel [id^="wrapper-"] > .dash-select {
              flex: 1 1 120px !important;
              min-width: 0 !important;
          }
          .btn-custom-filter,
          button.btn-custom-filter {
              width: 100% !important;
          }
          #sptGlobalReminderBanner {
              padding: 12px 12px 0 12px !important;
          }
      }

      @media print {
          #mobile-topbar,
          .app-menu.navbar-menu,
          .vertical-overlay {
              display: none !important;
          }
          html[data-layout="vertical"] .main-content {
              margin-left: 0 !important;
              padding-top: 0 !important;
          }
      }

      .error-help-block{
        color: #ca131e;
    }
    #loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(26, 29, 33, 0.7);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    .spinner-border{
        width: 7rem;
        height: 7rem;
    }
  </style>
    <!-- Dual Theme (Light & Dark Mode — Referensi Warna Logo TKB) -->
    <link href="{{ asset('css/tkb-theme.css') }}?v={{ file_exists(public_path('css/tkb-theme.css')) ? filemtime(public_path('css/tkb-theme.css')) : time() }}" rel="stylesheet" type="text/css" />
  </head>

  {{-- batas --}}
  <body>
    @include('layout.partials.airlock-transition')
    @include('sweetalert::alert')
    <!-- Begin page -->
    <div id="layout-wrapper">
        {{-- Hidden Logout Form for Bottom Sidebar Profile --}}
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>

      <div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="NotificationModalbtn-close"></button>
                </div>

            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
      </div><!-- /.modal -->
      @php
          $panelItems = $sptReminder['panel_notifications'] ?? [];
          $notifCount = count($panelItems);
          $hasReminder = $notifCount > 0;
          $notifParams = $sptReminder['preview_query'] ?? [];

          $mobilePageTitle = 'Dashboard';
          if (Request::is('welcomeTKB*')) {
              $mobilePageTitle = 'Dashboard';
          } elseif (Request::is('addInvoiceTokabe*') || Request::is('addInvoiceTelkomsel*') || Request::is('add-invoice*')) {
              $mobilePageTitle = 'Tambah Invoice';
          } elseif (Request::is('edit-invoice*') || Request::is('editInvoice*')) {
              $mobilePageTitle = 'Edit Invoice';
          } elseif (Request::is('list-invoice/tokabe*') || Request::is('list_invoice*') || Request::is('list-invoice*')) {
              $mobilePageTitle = 'Invoice Keluar';
          } elseif (Request::is('kategori-invoice*')) {
              $mobilePageTitle = 'Kategori Invoice';
          } elseif (Request::is('items*')) {
              $mobilePageTitle = 'Item';
          } elseif (Request::is('pembelian*')) {
              $mobilePageTitle = 'Invoice Masuk';
          } elseif (Request::is('beban-belanja*')) {
              $mobilePageTitle = 'Beban Belanja';
          } elseif (Request::is('spt-masa*')) {
              $mobilePageTitle = request()->query('jenis_pajak') ?: 'SPT Masa';
          } elseif (Request::is('daftar-spb*') || Request::is('tambah-spb*') || Request::is('edit-spb*')) {
              $mobilePageTitle = 'Surat (SPB)';
          } elseif (Request::is('spj*') || Request::is('daftar-spj*')) {
              $mobilePageTitle = 'Surat (SPJ)';
          } elseif (Request::is('daftar-spl*') || Request::is('tambah-spl*') || Request::is('edit-spl*')) {
              $mobilePageTitle = 'Surat (SPL)';
          } elseif (Request::is('daftar-sph*') || Request::is('tambah-sph*') || Request::is('edit-sph*')) {
              $mobilePageTitle = 'Surat (SPH)';
          } elseif (Request::is('daftar-laporan/custom*')) {
              $mobilePageTitle = 'Laporan Custom';
          } elseif (Request::is('*laporan.pembelian*')) {
              $mobilePageTitle = 'Laporan Pembelian';
          } elseif (Request::is('*laporan*')) {
              $mobilePageTitle = 'Laporan';
          } elseif (Request::is('daftar.pelanggan*')) {
              $mobilePageTitle = 'Daftar Pelanggan';
          } elseif (Request::is('rekening*') || Request::is('daftar-rekening*') || Request::is('tambah-rekening*')) {
              $mobilePageTitle = 'Rekening';
          } elseif (Request::is('daftar-user*', 'add-user*', 'edit-user*', 'user*')) {
              $mobilePageTitle = 'Karyawan';
          } elseif (Request::is('daftar-budget*', 'tambah-budget*', 'edit-budget*', 'budget*')) {
              $mobilePageTitle = 'Anggaran';
          } elseif (Request::is('notifikasi*')) {
              $mobilePageTitle = 'Notifikasi';
          } elseif (Request::is('profile*') || Request::is('profil*')) {
              $mobilePageTitle = 'Profil';
          } else {
              $mobilePageTitle = 'Tokabe Kasir';
          }
      @endphp

      <!-- ========== Mobile Top Navigation Bar (<992px) ========== -->
      <header id="mobile-topbar" class="mobile-topbar" role="banner">
          <div class="mobile-topbar-left">
              <button type="button"
                      id="mobile-menu-toggle"
                      class="mobile-menu-toggle-btn"
                      aria-label="Buka menu navigasi"
                      aria-controls="tokabe-sidebar-menu"
                      aria-expanded="false">
                  <i class="ri-menu-2-line"></i>
              </button>
              <a href="{{ url('/welcomeTKB') }}" class="mobile-brand-link">
                  <span class="mobile-brand-logo">
                      <img src="{{asset('images/LogoTKB.png')}}" alt="Tokabe">
                  </span>
                  <span class="mobile-brand-text">
                      <span class="mobile-brand-title">Tokabe</span>
                      <span class="mobile-brand-subtitle">{{ $mobilePageTitle }}</span>
                  </span>
              </a>
          </div>
          <div class="mobile-topbar-right">
              @if(Auth::check() && in_array(Auth::user()->role, ['Admin', 'Pemilik', 'Developer']))
              <a href="{{ route('notifikasi.index', $notifParams) }}"
                 class="mobile-topbar-icon-btn {{ Request::is('notifikasi*') ? 'active' : '' }}"
                 aria-label="Notifikasi Pajak"
                 title="Notifikasi">
                  <i class="ri-notification-3-line"></i>
                  @if($hasReminder)
                      <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill {{ ($sptReminder['level'] ?? '') === 'danger' ? 'bg-danger' : 'bg-warning text-dark' }}" style="font-size: 9px; padding: 2px 5px;">
                          {{ $notifCount }}
                      </span>
                  @endif
              </a>
              @endif
              @if(Auth::check())
              <a href="{{ route('auth.profile') }}"
                 class="mobile-topbar-avatar"
                 aria-label="Profil {{ Auth::user()->nama ?? 'User' }}"
                 title="{{ Auth::user()->nama ?? 'User' }}">
                  {{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}
              </a>
              @endif
          </div>
      </header>

      <!-- ========== App Menu (SHADCN STYLE SIDEBAR) ========== -->
      <div id="tokabe-sidebar-menu" class="app-menu navbar-menu shadcn-sidebar">
        <!-- TOP: Organization Header (like shadcn SessionNavBar) -->
        <div class="sidebar-org-box">
            <div class="dropdown flex-grow-1" style="min-width: 0;">
                <button type="button" class="btn org-trigger-btn d-flex align-items-center w-100" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="org-avatar-badge">
                        <img src="{{asset('images/LogoTKB.png')}}" alt="Tokabe Logo" class="org-avatar-img">
                    </div>
                    <div class="org-info">
                        <div class="text-start overflow-hidden">
                            <span class="org-name text-truncate d-block">Tokabe</span>
                            <span class="org-badge-pro">INVOICE</span>
                        </div>
                        <i class="ri-expand-up-down-line org-chevron ms-auto text-muted"></i>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-dark shadcn-dropdown-menu shadow-lg">
                    <li><h6 class="dropdown-header text-muted text-uppercase fs-11">Organisasi</h6></li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ url('/welcomeTKB') }}"><i class="las la-house-damage fs-16"></i> Dashboard Tokabe</a></li>
                    @if (Auth::check() && (Auth::user()->role == 'Admin' || Auth::user()->role == 'Pemilik' || Auth::user()->role == 'Developer'))
                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('user.index') }}"><i class="las la-users-cog fs-16"></i> Kelola Karyawan</a></li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('rekening.index') }}"><i class="las la-wallet fs-16"></i> Rekening Toko</a></li>
                    @endif
                    <li><hr class="dropdown-divider border-secondary opacity-25"></li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2 text-info" href="{{ route('list_invoice_tokabe') }}"><i class="ri-file-list-3-line fs-16"></i> Semua Transaksi</a></li>
                </ul>
            </div>
            <button type="button" id="mobile-sidebar-close" aria-label="Tutup menu navigasi" title="Tutup menu">
                <i class="ri-close-line"></i>
            </button>
        </div>

        <!-- MIDDLE: Navigation Items (ScrollArea) -->
        <div id="scrollbar" class="sidebar-scroll-area">
            <div class="container-fluid p-0">
                <div id="two-column-menu"></div>
                <ul class="navbar-nav" id="navbar-nav">
                    @if (Auth::check() && (Auth::user()->role == 'Admin' || Auth::user()->role == 'Pemilik' || Auth::user()->role == 'Developer'))
                    <li class="nav-item">
                        <a class="nav-link menu-link {{ Request::is('welcomeTKB*') ? 'active' : '' }}" href="{{ url('/welcomeTKB') }}">
                            <span class="icon-box"><i class="las la-tachometer-alt menu-icon"></i></span>
                            <span class="menu-text" data-key="t-invoices">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ Request::is('list-invoice/tokabe*') || Request::is('list_invoice*') || Request::is('addInvoiceTokabe*') || Request::is('addInvoiceTelkomsel*') || Request::is('editInvoiceTelkomsel*') ? 'active' : '' }}" href="{{ route('list_invoice_tokabe') }}">
                            <span class="icon-box"><i class="las la-file-invoice-dollar menu-icon"></i></span>
                            <span class="menu-text" data-key="t-invoices">Invoice Keluar</span>
                        </a>
                    </li>

                    @if (Auth::user()->isOwner())
                    <li class="nav-item">
                        <a class="nav-link menu-link {{ Request::is('kategori-invoice*') ? 'active' : '' }}" href="{{ route('kategori-invoice.index') }}">
                            <span class="icon-box"><i class="las la-folder-open menu-icon"></i></span>
                            <span class="menu-text">Kategori Invoice</span>
                        </a>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ Request::is('items*') ? 'active' : '' }}" href="{{ route('item.index') }}">
                            <span class="icon-box"><i class="las la-tags menu-icon"></i></span>
                            <span class="menu-text">Item</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ Request::is('pembelian*') ? 'active' : '' }}" href="{{ route('pembelian.index') }}">
                            <span class="icon-box"><i class="las la-shopping-cart menu-icon"></i></span>
                            <span class="menu-text">Invoice Masuk</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ Request::is('beban-belanja*') ? 'active' : '' }}" href="{{ route('beban-belanja.index') }}">
                            <span class="icon-box"><i class="las la-wallet menu-icon"></i></span>
                            <span class="menu-text">Beban Belanja</span>
                        </a>
                    </li>

                    @php
                        $isSptMenuOpen = Request::is('spt-masa*');
                        $activeSptJenis = request()->query('jenis_pajak', 'all');
                    @endphp
                    <li class="nav-item">
                        <a class="nav-link menu-link {{ $isSptMenuOpen ? 'active' : '' }}" href="#sidebarSptMasa" data-bs-toggle="collapse" role="button" aria-expanded="{{ $isSptMenuOpen ? 'true' : 'false' }}" aria-controls="sidebarSptMasa">
                            <span class="icon-box position-relative">
                                <i class="las la-balance-scale menu-icon"></i>
                                @if(!empty($sptReminder['should_remind']))
                                    <span class="position-absolute rounded-circle {{ ($sptReminder['level'] ?? '') === 'danger' ? 'bg-danger' : 'bg-warning' }}"
                                          style="top: 7px; right: 11px; width: 8px; height: 8px; border: 2px solid #0C0F14;"
                                          title="{{ $sptReminder['headline'] ?? 'Reminder SPT Masa' }}"></span>
                                @endif
                            </span>
                            <span class="menu-text">SPT Masa</span>
                            @if(!empty($sptReminder['should_remind']))
                                <span class="badge sidebar-badge-spt"
                                      style="background: {{ ($sptReminder['level'] ?? '') === 'danger' ? 'rgba(244,63,94,0.2)' : 'rgba(245,158,11,0.2)' }}; color: {{ ($sptReminder['level'] ?? '') === 'danger' ? '#FDA4AF' : '#FCD34D' }}; border: 1px solid {{ ($sptReminder['level'] ?? '') === 'danger' ? 'rgba(244,63,94,0.4)' : 'rgba(245,158,11,0.4)' }}; margin-right: 12px;">
                                    {{ ($sptReminder['days_remaining'] ?? 0) === 0 ? 'H-0' : ($sptReminder['countdown_label'] ?? 'H-5') }}
                                </span>
                            @endif
                        </a>
                        <div class="collapse menu-dropdown {{ $isSptMenuOpen ? 'show' : '' }}" id="sidebarSptMasa">
                            <ul class="nav nav-sm flex-column sub-menu-list">
                                <li class="nav-item">
                                    <a class="nav-link menu-link {{ ($isSptMenuOpen && $activeSptJenis === 'SPT Masa PPN') ? 'active' : '' }}" href="{{ route('spt-masa.index', ['jenis_pajak' => 'SPT Masa PPN']) }}">
                                        <i class="ri-file-list-3-line sub-menu-icon"></i> <span class="menu-text">SPT Masa PPN</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link {{ ($isSptMenuOpen && $activeSptJenis === 'PPh Pasal 23') ? 'active' : '' }}" href="{{ route('spt-masa.index', ['jenis_pajak' => 'PPh Pasal 23']) }}">
                                        <i class="ri-percent-line sub-menu-icon"></i> <span class="menu-text">PPh Pasal 23</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link {{ ($isSptMenuOpen && $activeSptJenis === 'PPh Pasal 21') ? 'active' : '' }}" href="{{ route('spt-masa.index', ['jenis_pajak' => 'PPh Pasal 21']) }}">
                                        <i class="ri-user-star-line sub-menu-icon"></i> <span class="menu-text">PPh Pasal 21</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <div class="sidebar-divider"></div>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ (Request::is('daftar-spb*') || Request::is('tambah-spb*') || Request::is('edit-spb*') || Request::is('spj*') || Request::is('daftar-spj*') || Request::is('daftar-spl*') || Request::is('tambah-spl*') || Request::is('edit-spl*') || Request::is('daftar-sph*') || Request::is('tambah-sph*') || Request::is('edit-sph*')) ? 'active' : '' }}" href="#sidebarSurat" data-bs-toggle="collapse" role="button" aria-expanded="{{ (Request::is('daftar-spb*') || Request::is('tambah-spb*') || Request::is('edit-spb*') || Request::is('spj*') || Request::is('daftar-spj*') || Request::is('daftar-spl*') || Request::is('tambah-spl*') || Request::is('edit-spl*') || Request::is('daftar-sph*') || Request::is('tambah-sph*') || Request::is('edit-sph*')) ? 'true' : 'false' }}" aria-controls="sidebarSurat">
                            <span class="icon-box"><i class="las la-envelope-open-text menu-icon"></i></span>
                            <span class="menu-text" data-key="t-invoices">Surat</span>
                        </a>
                        <div class="collapse menu-dropdown {{ (Request::is('daftar-spb*') || Request::is('tambah-spb*') || Request::is('edit-spb*') || Request::is('spj*') || Request::is('daftar-spj*') || Request::is('daftar-spl*') || Request::is('tambah-spl*') || Request::is('edit-spl*') || Request::is('daftar-sph*') || Request::is('tambah-sph*') || Request::is('edit-sph*')) ? 'show' : '' }}" id="sidebarSurat">
                            <ul class="nav nav-sm flex-column sub-menu-list">
                                <li class="nav-item">
                                    <a class="nav-link menu-link {{ Request::is('daftar-spb*') || Request::is('tambah-spb*') || Request::is('edit-spb*') ? 'active' : '' }}" href="{{ route('daftar-spb') }}">
                                        <i class="ri-truck-line sub-menu-icon"></i> <span class="menu-text">SPB</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link {{ (Request::is('spj*') || Request::is('daftar-spj*')) ? 'active' : '' }}" href="{{ route('spj.index') }}">
                                        <i class="ri-mail-send-line sub-menu-icon"></i> <span class="menu-text">SPJ</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link {{ (Request::is('daftar-spl*') || Request::is('tambah-spl*') || Request::is('edit-spl*')) ? 'active' : '' }}" href="{{ route('spl.index') }}">
                                        <i class="ri-map-pin-line sub-menu-icon"></i> <span class="menu-text">SPL</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link {{ (Request::is('daftar-sph*') || Request::is('tambah-sph*') || Request::is('edit-sph*')) ? 'active' : '' }}" href="{{ route('sph.index') }}">
                                        <i class="ri-file-text-line sub-menu-icon"></i> <span class="menu-text">SPH</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ Request::is('*laporan*') || Request::is('daftar.pelanggan*') ? 'active' : '' }}" href="#sidebarLaporan" data-bs-toggle="collapse" role="button" aria-expanded="{{ Request::is('*laporan*') || Request::is('daftar.pelanggan*') ? 'true' : 'false' }}" aria-controls="sidebarLaporan">
                            <span class="icon-box"><i class="ri-bar-chart-box-line menu-icon"></i></span>
                            <span class="menu-text" data-key="t-invoices">Laporan</span>
                        </a>
                        <div class="collapse menu-dropdown {{ Request::is('*laporan*') || Request::is('daftar.pelanggan*') ? 'show' : '' }}" id="sidebarLaporan">
                            <ul class="nav nav-sm flex-column sub-menu-list">
                                <li class="nav-item">
                                    <a class="nav-link menu-link {{ Request::is('daftar-laporan') ? 'active' : '' }}" href="{{ url('/daftar-laporan') }}">
                                        <i class="ri-file-chart-line sub-menu-icon"></i> <span class="menu-text">Laporan Penjualan</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link {{ Request::is('*laporan.pembelian*') ? 'active' : '' }}" href="{{ route('laporan.pembelian') }}">
                                        <i class="ri-shopping-bag-line sub-menu-icon"></i> <span class="menu-text">Laporan Pembelian</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link {{ Request::is('daftar.pelanggan*') ? 'active' : '' }}" href="{{ route('daftar.pelanggan') }}">
                                        <i class="ri-file-user-line sub-menu-icon"></i> <span class="menu-text">Daftar Pelanggan</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    @if (Auth::user()->isOwner())
                    <div class="sidebar-divider"></div>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ (Request::is('rekening*') || Request::is('daftar-rekening*') || Request::is('tambah-rekening*')) ? 'active' : '' }}" href="{{ route('rekening.index') }}">
                            <span class="icon-box"><i class="las la-wallet menu-icon"></i></span>
                            <span class="menu-text">Rekening</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ Request::is('daftar-user*', 'add-user*', 'edit-user*', 'user*') ? 'active' : '' }}" href="{{ route('user.index') }}">
                            <span class="icon-box"><i class="las la-users-cog menu-icon"></i></span>
                            <span class="menu-text">Karyawan</span>
                            <span class="badge sidebar-badge-beta">TIM</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ Request::is('daftar-budget*', 'tambah-budget*', 'edit-budget*', 'budget*') ? 'active' : '' }}" href="{{ route('budget.list') }}">
                            <span class="icon-box"><i class="las la-coins menu-icon"></i></span>
                            <span class="menu-text">Anggaran</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ Request::is('log-activity*') ? 'active' : '' }}" href="{{ route('activity-log.index') }}">
                            <span class="icon-box"><i class="ri-history-line menu-icon"></i></span>
                            <span class="menu-text">Log Activity</span>
                        </a>
                    </li>
                    @endif

                    @if (Auth::user()->isDeveloper())
                    <div class="sidebar-divider"></div>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ Request::is('developer*') ? 'active' : '' }}" href="{{ route('developer.index') }}">
                            <span class="icon-box"><i class="ri-terminal-box-line menu-icon" style="color: #C084FC;"></i></span>
                            <span class="menu-text">Developer Panel</span>
                            <span class="badge" style="background: rgba(168,85,247,0.2); color: #D8B4FE; border: 1px solid rgba(168,85,247,0.4); font-size: 9.5px;">DEV</span>
                        </a>
                    </li>
                    @endif
                    @endif
                </ul>
            </div>
        </div>

        <!-- BOTTOM: User Account Footer (like shadcn SessionNavBar footer) -->
        <div class="sidebar-user-footer">
            {{-- TOMBOL GANTI LIGHT / DARK MODE (TEMA TKB) --}}
            <button type="button"
                id="btn-toggle-tkb-theme"
                class="btn user-trigger-btn tkb-theme-toggle-btn d-flex align-items-center w-100 mb-2"
                onclick="toggleTokabeTheme()"
                title="Ganti Light Mode / Dark Mode">
                <div class="user-avatar-badge tkb-theme-icon-box">
                    <i class="ri-sun-line fs-16" id="tkb-theme-icon"></i>
                </div>
                <div class="user-meta">
                    <div class="text-truncate overflow-hidden text-start">
                        <span class="user-name text-truncate d-block" id="tkb-theme-label">Mode Terang</span>
                        <span class="user-role-label text-truncate d-block" id="tkb-theme-sublabel">Ganti ke Light Mode</span>
                    </div>
                    <i class="ri-contrast-2-line user-chevron ms-auto text-muted"></i>
                </div>
            </button>

            @if(Auth::check() && in_array(Auth::user()->role, ['Admin', 'Pemilik', 'Developer']))
            <a href="{{ route('notifikasi.index', $notifParams) }}"
               class="btn user-trigger-btn d-flex align-items-center w-100 position-relative mb-2 text-decoration-none {{ Request::is('notifikasi*') ? 'active' : '' }}"
               style="{{ Request::is('notifikasi*') ? 'background: rgba(99, 102, 241, 0.14); border-color: rgba(99, 102, 241, 0.35);' : '' }}"
               title="Buka Halaman Notifikasi Pajak">
                <div class="user-avatar-badge position-relative" style="background: {{ $hasReminder ? 'rgba(245,158,11,0.16)' : '#1E263B' }}; border: 1px solid {{ $hasReminder ? 'rgba(245,158,11,0.4)' : '#282E37' }}; color: {{ $hasReminder ? '#FCD34D' : '#94A3B8' }};">
                    <i class="ri-notification-3-line fs-16"></i>
                    @if($hasReminder)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill {{ ($sptReminder['level'] ?? '') === 'danger' ? 'bg-danger' : 'bg-warning text-dark' }}" style="font-size: 9px; padding: 2px 5px;">
                            {{ $notifCount }}
                        </span>
                    @endif
                </div>
                <div class="user-meta">
                    <div class="text-truncate overflow-hidden text-start">
                        <span class="user-name text-truncate d-block">Notifikasi</span>
                        <span class="user-role-label text-truncate d-block">
                            {{ $hasReminder ? ($notifCount . ' pengingat aktif') : 'Semua SPT aman' }}
                        </span>
                    </div>
                    <i class="ri-arrow-right-s-line user-chevron ms-auto text-muted"></i>
                </div>
            </a>
            @endif
            <div class="dropup w-100">
                <button type="button" class="btn user-trigger-btn d-flex align-items-center w-100" data-bs-toggle="dropdown" data-bs-offset="[0, 10]" aria-expanded="false">
                    <div class="user-avatar-badge">
                        <span class="avatar-fallback">{{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}</span>
                    </div>
                    <div class="user-meta">
                        <div class="text-truncate overflow-hidden text-start">
                            <span class="user-name text-truncate d-block">{{ Auth::user()->nama ?? 'User' }}</span>
                            <span class="user-role-label text-truncate d-block">{{ Auth::user()->role ?? 'Admin' }}</span>
                        </div>
                        <i class="ri-expand-up-down-line user-chevron ms-auto text-muted"></i>
                    </div>
                </button>
                <div class="dropdown-menu dropdown-menu-dark shadcn-dropdown-menu">
                    <div class="shadcn-menu-inner">
                        <div class="px-3 py-2 border-bottom border-secondary border-opacity-25">
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-avatar-badge size-sm">
                                    <span class="avatar-fallback">{{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}</span>
                                </div>
                                <div class="text-start overflow-hidden">
                                    <span class="fw-semibold text-light fs-13 d-block text-truncate">{{ Auth::user()->nama ?? 'User' }}</span>
                                    <span class="text-muted fs-11 d-block text-truncate">{{ Auth::user()->role ?? 'Admin' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-1">
                            <a class="dropdown-item shadcn-item d-flex align-items-center gap-2 mt-1" href="{{ route('auth.profile') }}">
                                <i class="las la-user-circle fs-16 text-primary"></i>
                                <span>Profil</span>
                            </a>
                            <div class="dropdown-divider my-1 border-secondary opacity-25"></div>
                            <a class="dropdown-item shadcn-item d-flex align-items-center gap-2 text-danger" href="{{ route('logout') }}" onclick="triggerTokabeLogout(event)">
                                <i class="las la-sign-out-alt fs-16"></i>
                                <span>Keluar</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sidebar-background"></div>
      </div>
      <!-- Left Sidebar End -->
      <!-- Vertical Overlay-->
      <div class="vertical-overlay"></div>
      <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
        @if(session()->has('impersonator_id') && Auth::check())
            <div class="impersonate-global-banner" style="background: linear-gradient(90deg, #581C87 0%, #7E22CE 50%, #6D28D9 100%); border-bottom: 1px solid rgba(216,180,254,0.35); color: #FAF5FF; padding: 10px 20px; position: sticky; top: 0; z-index: 1040; box-shadow: 0 4px 14px rgba(88, 28, 135, 0.45);">
                <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between gap-2 px-0">
                    <div class="d-flex align-items-center gap-2 fs-13">
                        <i class="ri-spy-line fs-18 text-warning"></i>
                        <span>
                            <strong>Mode Impersonate Aktif:</strong>
                            Sedang masuk sebagai <strong>{{ Auth::user()->nama }}</strong>
                            <span class="badge bg-dark bg-opacity-50 text-white ms-1">{{ Auth::user()->role }}</span>
                            @if(Auth::user()->status !== 'Aktif')
                                <span class="badge bg-danger ms-1">{{ Auth::user()->status }}</span>
                            @endif
                            <span class="opacity-75 ms-2 d-none d-md-inline">(Developer: {{ session('impersonator_name', 'Developer') }})</span>
                        </span>
                    </div>
                    <form method="POST" action="{{ route('developer.impersonate.leave') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm fw-semibold" style="background: #FFFFFF; color: #581C87; border-radius: 7px; padding: 4px 12px;">
                            <i class="ri-logout-box-r-line me-1"></i>Kembali ke Developer
                        </button>
                    </form>
                </div>
            </div>
        @endif
        @if(!Request::is('notifikasi*'))
            <x-spt-reminder-banner :reminder="$sptReminder ?? []" />
        @endif
        @yield('content')

        @include('layout.footer')
        </div>

    </div>
    {{-- @extends('layout.customizer') --}}

    {{-- OVERLAY TRANSISI TEMA: ROKET & ASTRONOT + ASAP PENUH LAYAR (100% VEKTOR) --}}
    <div id="tkb-launch-overlay" class="tkb-launch-overlay" aria-hidden="true">
        {{-- Asap tebal yang keluar dari roket & astronot (di-generate dinamis oleh JS) --}}
        <div id="tkb-clouds-layer" class="tkb-clouds-layer"></div>

        {{-- Roket & Astronot Full-Color Vektor Tajam --}}
        <div class="tkb-launch-hero">
            <svg class="tkb-launch-svg" viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="tkbRocketBody" x1="138" y1="70" x2="188" y2="170" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FFFFFF"/>
                        <stop offset="55%" stop-color="#E2E8F0"/>
                        <stop offset="100%" stop-color="#94A3B8"/>
                    </linearGradient>
                    <linearGradient id="tkbSuitGrad" x1="40" y1="68" x2="112" y2="165" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FFFFFF"/>
                        <stop offset="100%" stop-color="#CBD5E1"/>
                    </linearGradient>
                </defs>

                <!-- ==== ROKET FULL COLOR ==== -->
                <g transform="translate(8,0)">
                    <!-- Api roket 3 lapis -->
                    <g class="tkb-rocket-flame">
                        <path d="M142 164 C142 192, 160 222, 160 222 C160 222, 178 192, 178 164 Z" class="tkb-flame-outer"/>
                        <path d="M148 164 C148 184, 160 206, 160 206 C160 206, 172 184, 172 164 Z" class="tkb-flame-mid"/>
                        <path d="M153 164 C153 176, 160 190, 160 190 C160 190, 167 176, 167 164 Z" class="tkb-flame-core"/>
                    </g>
                    <!-- Sirip roket -->
                    <path d="M136 130 L114 162 L140 156 Z" class="tkb-accent-fill tkb-suit-outline" stroke-width="3" stroke-linejoin="round"/>
                    <path d="M184 130 L206 162 L180 156 Z" class="tkb-accent-fill tkb-suit-outline" stroke-width="3" stroke-linejoin="round"/>
                    <!-- Nozel bawah -->
                    <rect x="145" y="156" width="30" height="10" rx="3" fill="#334155" class="tkb-suit-outline" stroke-width="2.5"/>
                    <!-- Badan roket -->
                    <path d="M160 44 C132 76, 132 126, 138 158 L182 158 C188 126, 188 76, 160 44 Z" fill="url(#tkbRocketBody)" class="tkb-suit-outline" stroke-width="3.2" stroke-linejoin="round"/>
                    <!-- Kerucut hidung roket berwarna -->
                    <path d="M160 44 C147 60, 141 72, 139 80 L181 80 C179 72, 173 60, 160 44 Z" class="tkb-accent-fill tkb-suit-outline" stroke-width="3" stroke-linejoin="round"/>
                    <!-- Strip hijau bawah -->
                    <path d="M136 140 L184 140 L182 150 L138 150 Z" class="tkb-accent-fill"/>
                    <!-- Jendela kaca porthole -->
                    <circle cx="160" cy="108" r="14" fill="#334155" class="tkb-suit-outline" stroke-width="2.5"/>
                    <circle cx="160" cy="108" r="9.5" fill="#0EA5E9"/>
                    <path d="M155 104 C157 101, 161 101, 163 103" stroke="#E0F2FE" stroke-width="2.4" stroke-linecap="round"/>
                    <!-- Sirip tengah -->
                    <path d="M157 128 L163 128 L163 160 L160 165 L157 160 Z" class="tkb-accent-fill tkb-suit-outline" stroke-width="2.2" stroke-linejoin="round"/>
                </g>

                <!-- ==== ASTRONOT HEROIK FULL COLOR ==== -->
                <g transform="translate(-4,2)">
                    <!-- Api jetpack mini -->
                    <g class="tkb-rocket-flame">
                        <ellipse cx="64" cy="156" rx="6" ry="15" class="tkb-flame-mid" opacity="0.9"/>
                        <ellipse cx="64" cy="150" rx="3.2" ry="8" class="tkb-flame-core"/>
                    </g>
                    <!-- Ransel jetpack -->
                    <rect x="46" y="96" width="24" height="44" rx="8" fill="#475569" class="tkb-suit-outline" stroke-width="3"/>
                    <rect x="52" y="104" width="12" height="10" rx="2.5" class="tkb-accent-fill"/>
                    <!-- Lengan kiri ke bawah -->
                    <path d="M62 104 L42 128" class="tkb-suit-outline" stroke-width="18" stroke-linecap="round"/>
                    <path d="M62 104 L42 128" stroke="#FFFFFF" stroke-width="12" stroke-linecap="round"/>
                    <circle cx="40" cy="132" r="7.5" class="tkb-accent-fill tkb-suit-outline" stroke-width="2.5"/>
                    <!-- Lengan kanan mengepal ke atas (pose heroik!) -->
                    <path d="M88 100 C102 88, 108 66, 110 46" class="tkb-suit-outline" stroke-width="18" stroke-linecap="round"/>
                    <path d="M88 100 C102 88, 108 66, 110 46" stroke="#FFFFFF" stroke-width="12" stroke-linecap="round"/>
                    <circle cx="110" cy="42" r="8" class="tkb-accent-fill tkb-suit-outline" stroke-width="2.6"/>
                    <!-- Kaki -->
                    <path d="M66 140 L56 178" class="tkb-suit-outline" stroke-width="19" stroke-linecap="round"/>
                    <path d="M66 140 L56 178" stroke="#FFFFFF" stroke-width="13" stroke-linecap="round"/>
                    <path d="M82 140 L76 176" class="tkb-suit-outline" stroke-width="19" stroke-linecap="round"/>
                    <path d="M82 140 L76 176" stroke="#FFFFFF" stroke-width="13" stroke-linecap="round"/>
                    <rect x="44" y="172" width="22" height="11" rx="5.5" class="tkb-accent-fill tkb-suit-outline" stroke-width="2.5"/>
                    <rect x="65" y="170" width="22" height="11" rx="5.5" class="tkb-accent-fill tkb-suit-outline" stroke-width="2.5"/>
                    <!-- Badan -->
                    <rect x="54" y="96" width="40" height="46" rx="14" fill="url(#tkbSuitGrad)" class="tkb-suit-outline" stroke-width="3.2"/>
                    <rect x="54" y="126" width="40" height="7" rx="3.5" fill="#1E293B"/>
                    <!-- Panel dada -->
                    <rect x="64" y="106" width="22" height="13" rx="3.5" fill="#0F172A" class="tkb-accent-stroke" stroke-width="1.6"/>
                    <circle cx="70" cy="112.5" r="2.2" fill="#34D399"/>
                    <circle cx="77" cy="112.5" r="2.2" fill="#FDE047"/>
                    <!-- Antena helm -->
                    <line x1="88" y1="54" x2="94" y2="40" class="tkb-suit-outline" stroke-width="2.8" stroke-linecap="round"/>
                    <circle cx="95" cy="38" r="3.5" fill="#34D399"/>
                    <!-- Helm & visor reflektif -->
                    <circle cx="74" cy="72" r="24" fill="url(#tkbSuitGrad)" class="tkb-suit-outline" stroke-width="3.2"/>
                    <rect x="56" y="59" width="36" height="24" rx="12" class="tkb-visor-fill tkb-suit-outline" stroke-width="2"/>
                    <path d="M62 66 C67 62, 75 62, 80 65" class="tkb-visor-glint" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="83" cy="71" r="2.2" fill="#FFFFFF" opacity="0.85"/>
                </g>
            </svg>
        </div>
    </div>

    @extends('layout.vendor-script')

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var MOBILE_BREAKPOINT = 991.98;

            function isMobileViewport() {
                return window.innerWidth <= MOBILE_BREAKPOINT;
            }

            function setMobileToggleAria(isOpen) {
                var toggleBtn = document.getElementById("mobile-menu-toggle");
                if (toggleBtn) {
                    toggleBtn.setAttribute("aria-expanded", isOpen ? "true" : "false");
                }
            }

            function openMobileSidebar() {
                if (!isMobileViewport()) return;
                document.documentElement.setAttribute("data-sidebar-size", "lg");
                document.body.classList.add("mobile-sidebar-open");
                document.body.classList.remove("vertical-sidebar-enable");
                setMobileToggleAria(true);
            }

            function closeMobileSidebar() {
                document.body.classList.remove("mobile-sidebar-open");
                document.body.classList.remove("vertical-sidebar-enable");
                setMobileToggleAria(false);
            }

            function toggleMobileSidebar() {
                if (document.body.classList.contains("mobile-sidebar-open")) {
                    closeMobileSidebar();
                } else {
                    openMobileSidebar();
                }
            }

            function syncMobileSidebarState() {
                if (isMobileViewport()) {
                    document.documentElement.setAttribute("data-sidebar-size", "lg");
                } else {
                    closeMobileSidebar();
                    var savedSize = sessionStorage.getItem("data-sidebar-size") || "sm-hover";
                    if (window.innerWidth >= 1025) {
                        document.documentElement.setAttribute("data-sidebar-size", savedSize);
                    }
                }
            }

            syncMobileSidebarState();
            window.addEventListener("load", syncMobileSidebarState);
            window.addEventListener("resize", syncMobileSidebarState);
            window.addEventListener("pageshow", closeMobileSidebar);

            // Event delegation so handlers remain active even if app.js re-renders .navbar-menu
            document.addEventListener("click", function (e) {
                if (e.target.closest("#mobile-menu-toggle")) {
                    e.preventDefault();
                    toggleMobileSidebar();
                    return;
                }

                if (e.target.closest("#mobile-sidebar-close") || e.target.closest(".vertical-overlay")) {
                    closeMobileSidebar();
                    return;
                }

                // Auto-close mobile drawer when tapping a real navigation link (not a collapse/dropdown toggle)
                if (isMobileViewport() && document.body.classList.contains("mobile-sidebar-open")) {
                    var navLink = e.target.closest(".app-menu.navbar-menu a[href]");
                    if (navLink) {
                        var href = (navLink.getAttribute("href") || "").trim();
                        var toggleType = navLink.getAttribute("data-bs-toggle");
                        if (!toggleType && href && href !== "#" && !href.startsWith("#") && !href.toLowerCase().startsWith("javascript:")) {
                            closeMobileSidebar();
                        }
                    }
                }
            });

            document.addEventListener("keydown", function (e) {
                if (e.key === "Escape" && document.body.classList.contains("mobile-sidebar-open")) {
                    closeMobileSidebar();
                }
            });

            // Swipe-left gesture on open drawer to close naturally on touch devices
            var touchStartX = 0;
            var touchStartY = 0;
            var sidebarEl = document.querySelector(".app-menu.navbar-menu");
            if (sidebarEl) {
                sidebarEl.addEventListener("touchstart", function (e) {
                    if (!document.body.classList.contains("mobile-sidebar-open") || !e.touches.length) return;
                    touchStartX = e.touches[0].clientX;
                    touchStartY = e.touches[0].clientY;
                }, { passive: true });

                sidebarEl.addEventListener("touchend", function (e) {
                    if (!document.body.classList.contains("mobile-sidebar-open") || !e.changedTouches.length) return;
                    var dx = e.changedTouches[0].clientX - touchStartX;
                    var dy = e.changedTouches[0].clientY - touchStartY;
                    if (dx < -55 && Math.abs(dx) > Math.abs(dy) * 1.4) {
                        closeMobileSidebar();
                    }
                }, { passive: true });
            }

            var hamburger = document.getElementById("topnav-hamburger-icon");
            if (hamburger) {
                hamburger.addEventListener("click", function (e) {
                    var html = document.documentElement;
                    var currentSize = html.getAttribute("data-sidebar-size");
                    var newSize = (currentSize === "sm-hover" || currentSize === "sm") ? "lg" : "sm-hover";
                    html.setAttribute("data-sidebar-size", newSize);
                    sessionStorage.setItem("data-sidebar-size", newSize);
                });
            }

            // Smooth entrance and exit animations for sidebar footer popup menus
            var userFooter = document.querySelector(".sidebar-user-footer");
            if (userFooter) {
                var sidebar = document.querySelector(".navbar-menu");
                userFooter.querySelectorAll(".dropup, .dropdown").forEach(function (dropContainer) {
                    var toggleBtn = dropContainer.querySelector('[data-bs-toggle="dropdown"]');
                    var menuEl = dropContainer.querySelector(".shadcn-dropdown-menu");
                    var isClosing = false;

                    if (toggleBtn && menuEl) {
                        dropContainer.addEventListener("show.bs.dropdown", function () {
                            if (sidebar) sidebar.classList.add("user-dropdown-active");
                        });

                        dropContainer.addEventListener("hide.bs.dropdown", function (e) {
                            if (isClosing) {
                                return;
                            }

                            e.preventDefault();
                            isClosing = true;
                            menuEl.classList.add("is-closing");

                            setTimeout(function () {
                                menuEl.classList.remove("is-closing");
                                if (sidebar) sidebar.classList.remove("user-dropdown-active");

                                var bsDropdown = bootstrap.Dropdown.getInstance(toggleBtn);
                                if (bsDropdown) {
                                    bsDropdown.hide();
                                } else {
                                    menuEl.classList.remove("show");
                                }
                                isClosing = false;
                            }, 160);
                        });

                        dropContainer.addEventListener("hidden.bs.dropdown", function () {
                            if (sidebar) sidebar.classList.remove("user-dropdown-active");
                        });
                    }
                });

                // Tutup dropdown & kembalikan ukuran sidebar saat kursor keluar dari area sidebar (desktop saja)
                if (sidebar) {
                    sidebar.addEventListener("mouseleave", function () {
                        if (isMobileViewport()) return;
                        userFooter.querySelectorAll('.shadcn-dropdown-menu.show').forEach(function (openMenu) {
                            var parentDrop = openMenu.closest('.dropup, .dropdown');
                            var btn = parentDrop ? parentDrop.querySelector('[data-bs-toggle="dropdown"]') : null;
                            if (btn && typeof bootstrap !== 'undefined') {
                                var inst = bootstrap.Dropdown.getInstance(btn);
                                if (inst) inst.hide();
                            }
                        });
                        sidebar.classList.remove("user-dropdown-active");
                    });
                }
            }
        });

        // ============ TOGGLE LIGHT / DARK MODE (FULL-COLOR VECTOR LAUNCH) ============
        var tkbThemeTransitioning = false;

        function syncTokabeThemeUI(theme) {
            var icon = document.getElementById('tkb-theme-icon');
            var label = document.getElementById('tkb-theme-label');
            var sublabel = document.getElementById('tkb-theme-sublabel');
            if (theme === 'light') {
                if (icon) icon.className = 'ri-moon-clear-line fs-16';
                if (label) label.textContent = 'Mode Gelap';
                if (sublabel) sublabel.textContent = 'Ganti ke Dark Mode';
            } else {
                if (icon) icon.className = 'ri-sun-line fs-16';
                if (label) label.textContent = 'Mode Terang';
                if (sublabel) sublabel.textContent = 'Ganti ke Light Mode';
            }
        }

        function applyTokabeTheme(theme) {
            theme = (theme === 'light') ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.setAttribute('data-layout-mode', theme);
            document.documentElement.setAttribute('data-sidebar', theme);
            document.documentElement.style.colorScheme = theme;
            try { localStorage.setItem('tokabe_theme', theme); } catch (e) {}
            syncTokabeThemeUI(theme);
            window.dispatchEvent(new CustomEvent('tokabe-theme-changed', { detail: { theme: theme } }));
        }

        function buildTokabeSmokeTrail(container) {
            container.innerHTML = '';

            var isMobile = window.innerWidth <= 576;

            // 1. Kepulan asap langsung dari bawah roket & jetpack astronot (lebih hemat di HP: 18 elemen total)
            var trail = isMobile ? [
                { x: 52, y: 74, s: 20, delay: 0.08, dur: 0.56, dx: '0px',   dy: '8px' },
                { x: 40, y: 76, s: 22, delay: 0.13, dur: 0.58, dx: '-18px', dy: '12px' },
                { x: 62, y: 76, s: 24, delay: 0.16, dur: 0.60, dx: '18px',  dy: '12px' },
                { x: 49, y: 66, s: 28, delay: 0.22, dur: 0.64, dx: '-8px',  dy: '14px' },
                { x: 26, y: 72, s: 34, delay: 0.27, dur: 0.66, dx: '-24px', dy: '10px' },
                { x: 76, y: 72, s: 34, delay: 0.30, dur: 0.66, dx: '24px',  dy: '10px' },
                { x: 50, y: 54, s: 38, delay: 0.36, dur: 0.68, dx: '4px',   dy: '12px' },
                { x: 24, y: 52, s: 44, delay: 0.42, dur: 0.70, dx: '-18px', dy: '8px' },
                { x: 78, y: 52, s: 44, delay: 0.45, dur: 0.70, dx: '18px',  dy: '8px' },
                { x: 50, y: 36, s: 48, delay: 0.50, dur: 0.68, dx: '0px',   dy: '8px' },
                { x: 26, y: 24, s: 54, delay: 0.56, dur: 0.66, dx: '-12px', dy: '6px' },
                { x: 74, y: 24, s: 54, delay: 0.58, dur: 0.66, dx: '12px',  dy: '6px' }
            ] : [
                { x: 52, y: 74, s: 18, delay: 0.08, dur: 0.56, dx: '0px',   dy: '8px' },
                { x: 44, y: 76, s: 16, delay: 0.11, dur: 0.58, dx: '-18px', dy: '12px' },
                { x: 58, y: 78, s: 20, delay: 0.14, dur: 0.60, dx: '22px',  dy: '14px' },
                { x: 49, y: 69, s: 24, delay: 0.18, dur: 0.64, dx: '-12px', dy: '16px' },
                { x: 38, y: 73, s: 26, delay: 0.21, dur: 0.66, dx: '-34px', dy: '14px' },
                { x: 63, y: 74, s: 28, delay: 0.23, dur: 0.66, dx: '34px',  dy: '14px' },
                { x: 51, y: 63, s: 30, delay: 0.27, dur: 0.68, dx: '4px',   dy: '18px' },
                { x: 26, y: 79, s: 34, delay: 0.30, dur: 0.70, dx: '-40px', dy: '10px' },
                { x: 75, y: 78, s: 34, delay: 0.32, dur: 0.70, dx: '40px',  dy: '10px' },
                { x: 48, y: 55, s: 36, delay: 0.36, dur: 0.72, dx: '-16px', dy: '16px' },
                { x: 55, y: 54, s: 36, delay: 0.39, dur: 0.72, dx: '22px',  dy: '16px' },
                { x: 34, y: 62, s: 38, delay: 0.42, dur: 0.72, dx: '-32px', dy: '8px' },
                { x: 67, y: 62, s: 38, delay: 0.44, dur: 0.72, dx: '32px',  dy: '8px' },
                { x: 16, y: 68, s: 44, delay: 0.47, dur: 0.74, dx: '-24px', dy: '12px' },
                { x: 84, y: 68, s: 44, delay: 0.49, dur: 0.74, dx: '24px',  dy: '12px' },
                { x: 50, y: 44, s: 44, delay: 0.50, dur: 0.72, dx: '0px',   dy: '14px' },
                { x: 42, y: 36, s: 46, delay: 0.54, dur: 0.70, dx: '-20px', dy: '8px' },
                { x: 59, y: 36, s: 46, delay: 0.56, dur: 0.70, dx: '20px',  dy: '8px' },
                { x: 24, y: 44, s: 52, delay: 0.58, dur: 0.70, dx: '-18px', dy: '6px' },
                { x: 76, y: 44, s: 52, delay: 0.60, dur: 0.70, dx: '18px',  dy: '6px' },
                { x: 50, y: 24, s: 54, delay: 0.63, dur: 0.68, dx: '0px',   dy: '8px' },
                { x: 30, y: 20, s: 58, delay: 0.66, dur: 0.66, dx: '-14px', dy: '6px' },
                { x: 70, y: 20, s: 58, delay: 0.68, dur: 0.66, dx: '14px',  dy: '6px' }
            ];

            // 2. Asap penutup akhir yang memenuhi 100% seluruh layar termasuk sudut-sudut
            var covers = isMobile ? [
                { x: 25, y: 95, s: 90, delay: 0.48, dur: 0.60, cover: true },
                { x: 75, y: 95, s: 90, delay: 0.50, dur: 0.60, cover: true },
                { x: 50, y: 60, s: 98, delay: 0.54, dur: 0.58, cover: true },
                { x: 50, y: 32, s: 98, delay: 0.58, dur: 0.58, cover: true },
                { x: 20, y: 6,  s: 92, delay: 0.62, dur: 0.56, cover: true },
                { x: 80, y: 6,  s: 92, delay: 0.64, dur: 0.56, cover: true }
            ] : [
                { x: 0,   y: 100, s: 86, delay: 0.52, dur: 0.62, cover: true },
                { x: 50,  y: 100, s: 88, delay: 0.48, dur: 0.60, cover: true },
                { x: 100, y: 100, s: 86, delay: 0.52, dur: 0.62, cover: true },
                { x: 0,   y: 50,  s: 90, delay: 0.58, dur: 0.60, cover: true },
                { x: 50,  y: 50,  s: 96, delay: 0.55, dur: 0.58, cover: true },
                { x: 100, y: 50,  s: 90, delay: 0.58, dur: 0.60, cover: true },
                { x: 0,   y: 0,   s: 92, delay: 0.64, dur: 0.58, cover: true },
                { x: 50,  y: 0,   s: 94, delay: 0.62, dur: 0.58, cover: true },
                { x: 100, y: 0,   s: 92, delay: 0.64, dur: 0.58, cover: true }
            ];

            var all = trail.concat(covers);
            for (var i = 0; i < all.length; i++) {
                var p = all[i];
                var el = document.createElement('span');
                el.className = 'tkb-smoke-puff' + (p.cover ? ' is-cover' : '');
                el.style.left = p.x + '%';
                el.style.top = p.y + '%';
                el.style.width = p.s + 'vmax';
                el.style.height = p.s + 'vmax';
                el.style.setProperty('--tkb-delay', p.delay + 's');
                el.style.setProperty('--tkb-dur', p.dur + 's');
                if (p.dx) el.style.setProperty('--tkb-dx', p.dx);
                if (p.dy) el.style.setProperty('--tkb-dy', p.dy);
                container.appendChild(el);
            }
        }

        window.toggleTokabeTheme = function () {
            if (tkbThemeTransitioning) return;

            var current = document.documentElement.getAttribute('data-theme') || 'dark';
            var nextTheme = (current === 'light') ? 'dark' : 'light';
            var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var overlay = document.getElementById('tkb-launch-overlay');
            var clouds = document.getElementById('tkb-clouds-layer');

            if (prefersReduced || !overlay || !clouds) {
                applyTokabeTheme(nextTheme);
                return;
            }

            tkbThemeTransitioning = true;

            var icon = document.getElementById('tkb-theme-icon');
            if (icon) icon.classList.add('is-switching');

            overlay.classList.remove('is-active', 'is-to-dark', 'is-to-light', 'is-running', 'is-fading');
            buildTokabeSmokeTrail(clouds);
            overlay.classList.add('is-active', nextTheme === 'dark' ? 'is-to-dark' : 'is-to-light');
            void overlay.offsetWidth;
            overlay.classList.add('is-running');

            // Ganti tema tepat saat roket selesai naik & layar tertutup penuh asap
            setTimeout(function () {
                applyTokabeTheme(nextTheme);
                if (icon) icon.classList.remove('is-switching');
            }, 1180);

            // Asap langsung menghilang cepat tanpa jeda lama setelah roket naik
            setTimeout(function () {
                overlay.classList.add('is-fading');
                setTimeout(function () {
                    overlay.classList.remove('is-active', 'is-to-dark', 'is-to-light', 'is-running', 'is-fading');
                    clouds.innerHTML = '';
                    tkbThemeTransitioning = false;
                }, 300);
            }, 1200);
        };

        document.addEventListener('DOMContentLoaded', function () {
            var activeTheme = document.documentElement.getAttribute('data-theme') || 'dark';
            syncTokabeThemeUI(activeTheme);
        });
    </script>

  </body>
</html>