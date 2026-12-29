<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Cetak SPH - {{ $sph->nomor_sph }} - {{ $sph->tujuan_instansi }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="author" content="PT. Total Karya Berkah" />

    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/LogoTKB.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if($canCustomize ?? false)
    <link href="{{ asset('css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/sph-word-editor.css') }}" rel="stylesheet" type="text/css" />
    @endif

    @php
        $defaultPembuka = \App\Http\Controllers\SphController::DEFAULT_PEMBUKA_HTML;
        $defaultCatatan = \App\Http\Controllers\SphController::DEFAULT_CATATAN;
        $defaultPenutup = \App\Http\Controllers\SphController::DEFAULT_PENUTUP;
        $pembukaVal = trim((string) ($sph->pembuka ?: $defaultPembuka));
        $pembukaHtml = \App\Http\Controllers\SphController::renderRichHtml($pembukaVal, $defaultPembuka);
        $hasRichTable = stripos($pembukaHtml, '<table') !== false;
        $catatanVal = trim((string) ($sph->catatan ?: $defaultCatatan));
        $penutupVal = trim((string) ($sph->penutup ?: $defaultPenutup));
        $namaTtdVal = trim((string) ($sph->nama_penandatangan ?: 'Yusni Kurniasih'));
        $jabatanTtdVal = trim((string) ($sph->jabatan_penandatangan ?: 'Direktur'));
        $hasPdfAttachment = $sph->images->contains(function ($img) {
            return strtolower(pathinfo((string) $img->image_path, PATHINFO_EXTENSION)) === 'pdf';
        });
        $canCustomize = $canCustomize ?? (auth()->check() && auth()->user()->isOwner());
        $isBatalSph = ($sph->status ?? 'Aktif') === 'Batal';
    @endphp

    <style id="dynamic-page-style">
        @page {
            size: 210mm 297mm;
            margin: 8mm 0 0 0;
        }
        @page :first {
            margin: 0;
        }
    </style>

    <style>
        :root {
            --tkb-dark: #008F40;
            --tkb-dark-2: #006B30;
            --tkb-gold: #00A84E;
            --tkb-gold-light: #D1FAE5;
            --tkb-cream: #F4FAF6;
            --tkb-footer-bg: #F4FAF6;
            --tkb-border: #D6E6DC;
            --tkb-text: #162A20;
            --tkb-muted: #536B5E;
            --sheet-w: 210mm;
            --sheet-h: 297mm;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            background: #EAF1ED;
            color: var(--tkb-text);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* ================= TOOLBAR ================= */
        .toolbar-wrap {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: linear-gradient(135deg, #005C29 0%, #007A37 100%);
            border-bottom: 3px solid var(--tkb-gold);
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.22);
            padding: 10px 16px;
        }
        .toolbar-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .toolbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #FFF;
        }
        .toolbar-brand img {
            background: #FFFFFF; border-radius: 50%; padding: 0; border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }
        .toolbar-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }
        .toolbar-brand-title {
            font-weight: 800;
            font-size: 13.5px;
            letter-spacing: 0.4px;
            color: #FFF;
        }
        .toolbar-brand-sub {
            font-size: 11px;
            color: var(--tkb-gold-light);
            font-weight: 500;
        }
        .toolbar-controls {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .control-group {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 8px;
            padding: 3px;
            gap: 2px;
        }
        .control-label {
            font-size: 11px;
            font-weight: 700;
            color: #D1F2DF;
            padding: 0 8px 0 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            user-select: none;
        }
        .seg-btn {
            border: none;
            background: transparent;
            color: #D6E6DC;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 11px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.16s ease;
            white-space: nowrap;
        }
        .seg-btn:hover { background: rgba(255, 255, 255, 0.12); color: #FFF; }
        .seg-btn.active {
            background: #FFFFFF;
            color: #006B30;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(0, 143, 64, 0.4);
        }
        .toolbar-actions { display: flex; align-items: center; gap: 8px; }
        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: none;
            border-radius: 8px;
            padding: 8px 15px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.16s ease;
            white-space: nowrap;
        }
        .btn-back {
            background: rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
            border: 1px solid rgba(255, 255, 255, 0.35);
        }
        .btn-back:hover { background: rgba(255, 255, 255, 0.18); color: #FFFFFF; }
        .btn-custom {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(0, 143, 64, 0.35);
        }
        .btn-custom:hover { filter: brightness(1.07); transform: translateY(-1px); }
        .btn-print {
            background: #FFFFFF;
            color: #008F40;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
        }
        .btn-print:hover { background: #FFFFFF; transform: translateY(-1px); }

        /* ================= PANEL KUSTOM TEKS ================= */
        .custom-panel-wrap {
            background: #006B30;
            border-bottom: 1px solid rgba(255, 255, 255, 0.35);
            padding: 14px 16px;
            display: none;
        }
        .custom-panel-wrap.open { display: block; }
        .custom-panel-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 12px;
        }
        .custom-field label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: var(--tkb-gold-light);
            text-transform: uppercase;
            letter-spacing: 0.45px;
            margin-bottom: 5px;
        }
        .custom-field input,
        .custom-field textarea {
            width: 100%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 7px;
            color: #FFFFFF;
            font-family: inherit;
            font-size: 12.5px;
            padding: 8px 10px;
            outline: none;
        }
        .custom-field input:focus,
        .custom-field textarea:focus {
            border-color: var(--tkb-gold);
            background: rgba(255, 255, 255, 0.12);
        }
        /* CKEditor dark styling inside Kustom Teks panel */
        .custom-field .ck.ck-toolbar {
            background: #162A20 !important;
            border: 1px solid rgba(255, 255, 255, 0.35) !important;
            border-radius: 7px 7px 0 0 !important;
        }
        .custom-field .ck.ck-button,
        .custom-field .ck.ck-button .ck-button__label {
            color: #FFFFFF !important;
        }
        .custom-field .ck.ck-button:not(.ck-disabled):hover {
            background: rgba(255, 255, 255, 0.22) !important;
        }
        .custom-field .ck.ck-button.ck-on {
            background: rgba(0, 143, 64, 0.4) !important;
            color: #FFF !important;
        }
        .custom-field .ck.ck-editor__main > .ck-editor__editable {
            background: rgba(255, 255, 255, 0.08) !important;
            color: #FFFFFF !important;
            border: 1px solid rgba(255, 255, 255, 0.35) !important;
            border-top: none !important;
            border-radius: 0 0 7px 7px !important;
            min-height: 110px;
            max-height: 220px;
            font-size: 12.5px;
        }
        .custom-field .ck-content table td,
        .custom-field .ck-content table th {
            border: 1px solid rgba(255, 255, 255, 0.45) !important;
            padding: 4px 8px !important;
        }
        .ck.ck-dropdown__panel,
        .ck.ck-list,
        .ck.ck-balloon-panel {
            background: #008F40 !important;
            border-color: rgba(255, 255, 255, 0.45) !important;
            color: #FFFFFF !important;
            z-index: 1200 !important;
        }
        .ck.ck-list__item .ck-button { color: #FFFFFF !important; }
        .ck.ck-list__item .ck-button:hover:not(.ck-disabled) { background: rgba(255, 255, 255, 0.22) !important; }
        .ck.ck-insert-table-dropdown-grid-box { border-color: rgba(255, 255, 255, 0.4) !important; background: #006B30 !important; }
        .ck.ck-insert-table-dropdown-grid-box.ck-on { border-color: #D1FAE5 !important; background: rgba(0, 143, 64, 0.45) !important; }
        .ck.ck-insert-table-dropdown__label { color: #FFFFFF !important; }
        .custom-panel-footer {
            max-width: 1120px;
            margin: 10px auto 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
        .btn-save-custom { background: #10B981; color: #FFFFFF; padding: 7px 14px; font-size: 12px; }
        .btn-save-custom:hover { background: #059669; }
        .btn-reset-custom {
            background: rgba(255, 255, 255, 0.1);
            color: #D6E6DC;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 7px 12px;
            font-size: 12px;
        }
        .custom-save-status { font-size: 12px; color: #6EE7B7; display: none; }

        /* ================= PREVIEW STAGE ================= */
        .preview-stage {
            width: 100%;
            padding: 20px 10px 36px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 22px;
            overflow: hidden;
        }
        .preview-scaler {
            transform-origin: top center;
            transition: transform 0.15s ease;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        /* ================= SHEET (EXECUTIVE INVOICE STYLE) ================= */
        .invoice-sheet {
            position: relative;
            width: var(--sheet-w);
            min-height: var(--sheet-h);
            background: #FFFFFF;
            box-shadow: 0 10px 36px rgba(34, 18, 11, 0.18);
            border-radius: 2px;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            padding: 0;
            font-size: var(--fs-body, 11px);
            line-height: 1.5;
            color: var(--tkb-text);
        }
        .sheet-content {
            position: relative;
            z-index: 1;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }
        .batal-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-32deg);
            font-size: 72px;
            font-weight: 800;
            letter-spacing: 10px;
            color: rgba(220, 38, 38, 0.14);
            border: 6px solid rgba(220, 38, 38, 0.16);
            padding: 8px 28px;
            border-radius: 10px;
            pointer-events: none;
            user-select: none;
            z-index: 5;
        }
        .sheet-body {
            padding: 0 var(--pad-x, 8.5mm) var(--pad-bot, 8mm);
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }

        /* HEADER BANNER */
        .inv-header {
            background: linear-gradient(125deg, #006B30 0%, #008F40 52%, #007A37 100%);
            border-bottom: var(--header-accent, 4px) solid var(--tkb-gold);
            padding: var(--header-pad, 18px 22px);
            padding-left: var(--pad-x, 8.5mm);
            padding-right: var(--pad-x, 8.5mm);
            color: #FFFFFF;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            position: relative;
            overflow: hidden;
        }
        .inv-header::after {
            content: "";
            position: absolute;
            top: -40%;
            right: 18%;
            width: 38%;
            height: 220%;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.07) 50%, rgba(255, 255, 255, 0) 100%);
            transform: rotate(22deg);
            pointer-events: none;
        }
        .hdr-left { flex: 1 1 56%; position: relative; z-index: 1; }
        .hdr-brand { display: flex; align-items: center; gap: var(--logo-gap, 10px); margin-bottom: var(--brand-mb, 6px); }
        .hdr-logo {
            background: #FFFFFF; border-radius: 50%; padding: 0; border: none; width: var(--logo-size, 36px); height: var(--logo-size, 36px); border-radius: 50%; object-fit: cover; flex-shrink: 0; }
        .hdr-brand-name { font-size: var(--fs-brand, 18px); font-weight: 800; letter-spacing: 0.8px; color: #FFFFFF; }
        .hdr-company { font-size: var(--fs-company, 10.5px); font-weight: 700; color: var(--tkb-gold-light); letter-spacing: 0.7px; text-transform: uppercase; }
        .hdr-tagline { font-size: var(--fs-tagline, 9.2px); color: #D1F2DF; margin-top: 3px; line-height: 1.4; }
        .hdr-right { flex: 0 0 auto; text-align: right; align-self: center; position: relative; z-index: 1; }
        .hdr-title { margin: 0; font-size: var(--fs-title, 19px); font-weight: 800; letter-spacing: 1.2px; color: #FFFFFF; line-height: 1.15; }

        /* TOP DATE LINE */
        .date-bar {
            text-align: right;
            font-size: var(--fs-body, 11px);
            font-weight: 500;
            color: #111827;
            margin-top: var(--sec-gap, 16px);
        }

        /* FORMAL METADATA (NOMOR, LAMPIRAN, HAL) */
        .formal-meta-table {
            border-collapse: collapse;
            margin-top: 6px;
            font-size: var(--fs-body, 11px);
            color: #111827;
            line-height: 1.55;
        }
        .formal-meta-table td {
            padding: 1.5px 0;
            vertical-align: top;
        }
        .formal-meta-table td.meta-k {
            width: var(--meta-label-w, 72px);
            color: #111827;
            font-weight: 500;
            white-space: nowrap;
        }
        .formal-meta-table td.meta-sep {
            width: 14px;
            text-align: center;
            color: #111827;
        }
        .formal-meta-table td.meta-v {
            color: #111827;
            font-weight: 500;
        }
        .formal-meta-table td.meta-v.is-subject {
            font-weight: 700;
        }

        /* FORMAL RECIPIENT (KEPADA YTH.) */
        .formal-recipient {
            margin-top: var(--sec-gap, 16px);
            font-size: var(--fs-body, 11px);
            color: #111827;
            line-height: 1.55;
        }
        .formal-recipient .rec-kicker {
            font-weight: 500;
            color: #111827;
            margin-bottom: 2px;
        }
        .formal-recipient .rec-instansi {
            font-weight: 700;
            color: #111827;
        }
        .formal-recipient .rec-nama {
            font-weight: 700;
            color: #111827;
        }
        .formal-recipient .rec-lokasi {
            font-weight: 500;
            color: #111827;
            margin-top: 1px;
        }

        /* LETTER PROSE */
        .letter-intro {
            margin-top: var(--sec-gap, 16px);
            font-size: var(--fs-body, 11px);
            color: #111827;
            line-height: 1.62;
            text-align: justify;
        }
        .letter-salutation {
            font-weight: 600;
            color: #111827;
            margin-bottom: 6px;
        }
        .letter-paragraph {
            margin: 0;
            color: #111827;
        }
        .rich-content p {
            margin: 0 0 6px;
        }
        .rich-content p:last-child {
            margin-bottom: 0;
        }
        .rich-content h1, .rich-content h2, .rich-content h3, .rich-content h4 {
            margin: 8px 0 4px;
            font-weight: 700;
            color: #111827;
            line-height: 1.35;
        }
        .rich-content h2 { font-size: 1.2em; }
        .rich-content h3 { font-size: 1.1em; }
        .rich-content h4 { font-size: 1.04em; }
        .rich-content ul, .rich-content ol {
            margin: 4px 0 8px;
            padding-left: 20px;
        }
        .rich-content li {
            margin-bottom: 2px;
        }
        .rich-content blockquote {
            margin: 6px 0;
            padding: 2px 0 2px 10px;
            border-left: 2px solid #4B5563;
            font-style: italic;
            color: #1F2937;
        }
        .rich-content figure.table {
            margin: 8px 0;
            width: 100%;
        }
        .rich-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            background: #FFFFFF;
        }
        .rich-content th,
        .rich-content td {
            border: 1px solid #1F2937;
            padding: var(--td-pad, 8px 10px);
            font-size: var(--fs-table, 10.6px);
            color: #111827;
            vertical-align: top;
            text-align: left;
        }
        .rich-content th {
            font-weight: 700;
            border-bottom: 1.5px solid #1F2937;
        }

        /* FORMAL BORDERED TABLE (NO COLOR FILL) */
        .items-box {
            margin-top: var(--sec-gap, 16px);
            border: none;
            border-radius: 0;
            overflow: visible;
            background: #FFFFFF;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            background: #FFFFFF;
        }
        .items-table thead tr {
            background: #FFFFFF;
        }
        .items-table th {
            background: #FFFFFF;
            color: #111827;
            font-size: var(--fs-table-th, 10px);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: var(--th-pad, 9px 10px);
            text-align: left;
            border: 1px solid #1F2937;
            border-bottom: 1.5px solid #1F2937;
            vertical-align: middle;
        }
        .items-table td {
            background: #FFFFFF;
            padding: var(--td-pad, 9px 10px);
            font-size: var(--fs-table, 10.6px);
            color: #111827;
            border: 1px solid #1F2937;
            vertical-align: top;
        }
        .item-name { font-weight: 700; color: #111827; }
        .item-spec { white-space: pre-line; color: #111827; line-height: 1.5; }
        .t-center { text-align: center !important; }
        .t-right { text-align: right !important; }
        .t-bold { font-weight: 700; }

        /* FORMAL PLAIN NOTE & CLOSING (NO COLORED BOX) */
        .formal-note {
            margin-top: 9px;
            padding: 0;
            background: transparent;
            border: none;
        }
        .note-text {
            font-size: var(--fs-small, 10px);
            font-style: italic;
            color: #1F2937;
            margin: 0;
            white-space: pre-line;
            line-height: 1.5;
        }
        .letter-closing {
            margin-top: 14px;
            font-size: var(--fs-body, 11px);
            color: #111827;
            white-space: pre-line;
            line-height: 1.55;
        }

        /* SIGNATURE */
        .sig-block {
            margin-top: var(--sig-mt, 26px);
            width: var(--sig-w, 220px);
            text-align: left;
        }
        .sig-label { font-size: var(--fs-body, 11px); color: #111827; }
        .sig-company-top { font-size: var(--fs-body, 11px); font-weight: 700; color: #111827; margin-top: 2px; }
        .sig-space {
            position: relative;
            height: var(--sig-h, 64px);
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding-left: var(--stamp-pl, 22px);
        }
        .sig-stamp {
            height: var(--stamp-h, 46px);
            width: auto;
            max-width: 100%;
            object-fit: contain;
            opacity: 0.92;
            mix-blend-mode: multiply;
            pointer-events: none;
            user-select: none;
        }
        .sig-name {
            border-top: 1px solid #111827;
            padding-top: 5px;
            font-size: var(--fs-body, 11px);
            font-weight: 700;
            color: #111827;
            display: inline-block;
            min-width: 170px;
        }
        .sig-title {
            font-size: var(--fs-small, 10px);
            font-style: italic;
            color: #374151;
            margin-top: 2px;
        }

        /* PAGE 2: PREVIEW DESAIN */
        .design-page-title {
            text-align: center;
            font-size: 13.5px;
            font-weight: 700;
            color: #111827;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 18px 0 14px;
            padding-bottom: 8px;
            border-bottom: 1px solid #1F2937;
        }
        .design-gallery {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            margin-bottom: 12px;
        }
        .design-item {
            text-align: center;
            max-width: 100%;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .design-item img {
            max-width: 100%;
            max-height: 98mm;
            object-fit: contain;
            border-radius: 3px;
            border: 1px solid #D1D5DB;
            background: #FFFFFF;
        }
        .design-item.is-pdf-item {
            width: 100%;
        }
        .pdf-pages-list {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            width: 100%;
        }
        .pdf-page-img {
            max-width: 100%;
            max-height: 215mm !important;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 3px;
            border: 1px solid #D1D5DB;
            background: #FFFFFF;
            display: block;
            margin: 0 auto;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .pdf-render-status {
            padding: 18px 14px;
            border: 1px dashed #9CA3AF;
            border-radius: 6px;
            color: #4B5563;
            font-size: 11px;
            background: #F9FAFB;
        }
        .pdf-open-link {
            display: inline-block;
            margin-top: 6px;
            font-size: 10.5px;
            color: #2563EB;
            text-decoration: underline;
        }
        .design-caption {
            margin-top: 8px;
            font-size: 11px;
            font-weight: 700;
            color: #111827;
        }

        /* FOOTER BAR */
        .inv-footer {
            position: relative;
            z-index: 1;
            margin-top: auto;
            background: var(--tkb-footer-bg);
            border-top: 2px solid var(--tkb-gold);
            padding: var(--footer-pad, 9px 16px);
            padding-left: var(--pad-x, 8.5mm);
            padding-right: var(--pad-x, 8.5mm);
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            gap: 10px;
            font-size: var(--fs-footer, 9.2px);
            color: #3D5448;
        }

        /* ================= 6 PRESET UKURAN & ORIENTASI ================= */
        .invoice-sheet.paper-a4.orient-portrait {
            --sheet-w: 210mm; --sheet-h: 297mm;
            --pad-x: 11mm; --pad-bot: 9mm;
            --header-pad: 18px 22px; --logo-size: 36px; --fs-brand: 18px;
            --fs-company: 10.5px; --fs-tagline: 9.2px; --fs-title: 19px; --fs-invno: 10.5px;
            --sec-gap: 15px; --meta-label-w: 72px;
            --fs-label: 9px; --fs-body: 11px; --fs-small: 10px;
            --fs-table-th: 9.8px; --th-pad: 9px 10px; --td-pad: 9px 10px; --fs-table: 10.6px;
            --sig-mt: 24px; --sig-h: 64px; --sig-w: 220px; --stamp-h: 46px; --stamp-pl: 22px;
            --footer-pad: 9px 16px; --fs-footer: 9.2px;
        }
        .invoice-sheet.paper-a4.orient-landscape {
            --sheet-w: 297mm; --sheet-h: 210mm;
            --pad-x: 11mm; --pad-bot: 6.5mm;
            --header-pad: 13px 20px; --logo-size: 32px; --fs-brand: 17px;
            --fs-company: 9.8px; --fs-tagline: 8.8px; --fs-title: 17.5px; --fs-invno: 10px;
            --sec-gap: 10px; --meta-label-w: 68px;
            --fs-label: 8.5px; --fs-body: 10.2px; --fs-small: 9.2px;
            --fs-table-th: 9.2px; --th-pad: 7.5px 9px; --td-pad: 7px 9px; --fs-table: 10px;
            --sig-mt: 16px; --sig-h: 48px; --sig-w: 200px; --stamp-h: 36px; --stamp-pl: 18px;
            --footer-pad: 7px 14px; --fs-footer: 8.8px;
        }
        .invoice-sheet.paper-a5.orient-portrait {
            --sheet-w: 148mm; --sheet-h: 210mm;
            --pad-x: 7.5mm; --pad-bot: 5.5mm;
            --header-pad: 12px 15px; --logo-size: 26px; --fs-brand: 14px;
            --fs-company: 8.2px; --fs-tagline: 7.2px; --fs-title: 14px; --fs-invno: 8.5px; --header-accent: 3px;
            --sec-gap: 9px; --meta-label-w: 58px;
            --fs-label: 7.5px; --fs-body: 8.8px; --fs-small: 7.8px;
            --fs-table-th: 8px; --th-pad: 6.5px 7.5px; --td-pad: 6px 7.5px; --fs-table: 8.5px;
            --sig-mt: 16px; --sig-h: 42px; --sig-w: 160px; --stamp-h: 32px; --stamp-pl: 14px;
            --footer-pad: 6px 11px; --fs-footer: 7.3px;
        }
        .invoice-sheet.paper-a5.orient-landscape {
            --sheet-w: 210mm; --sheet-h: 148mm;
            --pad-x: 8mm; --pad-bot: 4.5mm;
            --header-pad: 9px 14px; --logo-size: 24px; --fs-brand: 13px;
            --fs-company: 7.8px; --fs-tagline: 6.8px; --fs-title: 13px; --fs-invno: 8px; --header-accent: 3px;
            --sec-gap: 7px; --meta-label-w: 54px;
            --fs-label: 7px; --fs-body: 8.2px; --fs-small: 7.2px;
            --fs-table-th: 7.4px; --th-pad: 5px 6.5px; --td-pad: 5px 6.5px; --fs-table: 8px;
            --sig-mt: 12px; --sig-h: 34px; --sig-w: 150px; --stamp-h: 26px; --stamp-pl: 12px;
            --footer-pad: 5px 10px; --fs-footer: 7px;
        }
        .invoice-sheet.paper-a6.orient-portrait {
            --sheet-w: 105mm; --sheet-h: 148mm;
            --pad-x: 5mm; --pad-bot: 3.5mm;
            --header-pad: 8px 10px; --logo-size: 18px; --logo-gap: 6px; --fs-brand: 10px;
            --fs-company: 6px; --fs-tagline: 5.5px; --fs-title: 10px; --fs-invno: 6.5px; --header-accent: 2.5px;
            --sec-gap: 6px; --meta-label-w: 44px;
            --fs-label: 5.8px; --fs-body: 6.6px; --fs-small: 5.8px;
            --fs-table-th: 6px; --th-pad: 4px 5px; --td-pad: 4px 5px; --fs-table: 6.4px;
            --sig-mt: 10px; --sig-h: 26px; --sig-w: 115px; --stamp-h: 20px; --stamp-pl: 8px;
            --footer-pad: 4.5px 7px; --fs-footer: 5.4px;
        }
        .invoice-sheet.paper-a6.orient-landscape {
            --sheet-w: 148mm; --sheet-h: 105mm;
            --pad-x: 5mm; --pad-bot: 3mm;
            --header-pad: 6.5px 10px; --logo-size: 17px; --logo-gap: 6px; --fs-brand: 9.5px;
            --fs-company: 5.8px; --fs-tagline: 5.2px; --fs-title: 9.5px; --fs-invno: 6.2px; --header-accent: 2px;
            --sec-gap: 5px; --meta-label-w: 42px;
            --fs-label: 5.5px; --fs-body: 6.2px; --fs-small: 5.4px;
            --fs-table-th: 5.6px; --th-pad: 3.5px 4.5px; --td-pad: 3.5px 4.5px; --fs-table: 6px;
            --sig-mt: 8px; --sig-h: 22px; --sig-w: 110px; --stamp-h: 17px; --stamp-pl: 8px;
            --footer-pad: 3.5px 7px; --fs-footer: 5.2px;
        }

        @media (max-width: 900px) {
            .custom-panel-inner { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .toolbar-wrap { padding: 10px 12px; }
            .toolbar-inner { flex-direction: column; align-items: stretch; gap: 8px; }
            .control-label { display: none; }
            .toolbar-actions { width: 100%; display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; }
            .action-btn { width: 100%; padding: 8px 8px; font-size: 12px; }
        }

        @media print {
            html, body {
                margin: 0 !important;
                padding: 0 !important;
                background: #FFFFFF !important;
                width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                overflow: visible !important;
            }
            .no-print { display: none !important; }
            .preview-stage {
                margin: 0 !important;
                padding: 0 !important;
                gap: 0 !important;
                display: block !important;
                overflow: visible !important;
            }
            .preview-scaler {
                transform: none !important;
                width: 100% !important;
                height: auto !important;
                gap: 0 !important;
                display: block !important;
            }
            .invoice-sheet {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                min-height: calc(var(--print-h, 297mm) - 2mm) !important;
                height: auto !important;
                overflow: visible !important;
            }
            .invoice-sheet.design-sheet {
                page-break-before: always !important;
                break-before: page !important;
            }
            .inv-header, .formal-meta-table, .formal-recipient, .items-table tbody tr, .formal-note, .sig-block, .inv-footer {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            .items-box { overflow: visible !important; }
            .items-table thead { display: table-header-group !important; }
        }
    </style>
</head>
<body>
    {{-- INTERACTIVE TOOLBAR --}}
    <div class="toolbar-wrap no-print">
        <div class="toolbar-inner">
            <div class="toolbar-brand">
                <img src="{{ asset('images/LogoTKB.png') }}" alt="Logo TKB">
                <div class="toolbar-brand-text">
                    <span class="toolbar-brand-title">TOKABE.ID &bull; Pratinjau Surat SPH</span>
                    <span class="toolbar-brand-sub" id="format-indicator">Format: A4 &bull; Portrait</span>
                </div>
            </div>

            <div class="toolbar-controls">
                <div class="control-group" role="group" aria-label="Ukuran Kertas">
                    <span class="control-label">Kertas</span>
                    <button type="button" class="seg-btn active" data-paper="a4">A4</button>
                    <button type="button" class="seg-btn" data-paper="a5">A5</button>
                    <button type="button" class="seg-btn" data-paper="a6">A6</button>
                </div>

                <div class="control-group" role="group" aria-label="Orientasi Kertas">
                    <span class="control-label">Orientasi</span>
                    <button type="button" class="seg-btn active" data-orient="portrait">Portrait</button>
                    <button type="button" class="seg-btn" data-orient="landscape">Landscape</button>
                </div>
            </div>

            <div class="toolbar-actions">
                <a href="{{ route('sph.index') }}" class="action-btn btn-back">
                    <span>&larr; Kembali</span>
                </a>
                @if($canCustomize)
                <button type="button" id="btn-toggle-custom" class="action-btn btn-custom">
                    <span>&#9998; Kustom Teks</span>
                </button>
                @endif
                <button type="button" id="btn-print" class="action-btn btn-print">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                    <span>Cetak (Print)</span>
                </button>
            </div>
        </div>
    </div>

    {{-- PANEL KUSTOM TEKS LIVE --}}
    @if($canCustomize)
    <div class="custom-panel-wrap no-print" id="custom-panel">
        <div class="custom-panel-inner">
            <div class="custom-field">
                <label for="input-custom-pembuka">Paragraf Pembuka</label>
                <textarea id="input-custom-pembuka" rows="3">{{ $pembukaVal }}</textarea>
            </div>
            <div class="custom-field">
                <label for="input-custom-catatan">Catatan Bawah Tabel</label>
                <textarea id="input-custom-catatan" rows="3">{{ $catatanVal }}</textarea>
            </div>
            <div>
                <div class="custom-field" style="margin-bottom: 8px;">
                    <label for="input-custom-penutup">Kalimat Penutup</label>
                    <input type="text" id="input-custom-penutup" value="{{ $penutupVal }}">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                    <div class="custom-field">
                        <label for="input-custom-nama-ttd">Nama Penandatangan</label>
                        <input type="text" id="input-custom-nama-ttd" value="{{ $namaTtdVal }}">
                    </div>
                    <div class="custom-field">
                        <label for="input-custom-jabatan-ttd">Jabatan</label>
                        <input type="text" id="input-custom-jabatan-ttd" value="{{ $jabatanTtdVal }}">
                    </div>
                </div>
            </div>
        </div>
        <div class="custom-panel-footer">
            <div class="custom-save-status" id="custom-save-status"></div>
            <div style="display: flex; gap: 8px; margin-left: auto;">
                <button type="button" id="btn-reset-custom" class="action-btn btn-reset-custom">Reset Default</button>
                <button type="button" id="btn-save-custom" class="action-btn btn-save-custom">Simpan ke SPH</button>
            </div>
        </div>
    </div>
    @endif

    {{-- STAGE PREVIEW --}}
    <div class="preview-stage" id="preview-stage">
        <div class="preview-scaler" id="preview-scaler">
            {{-- ================= HALAMAN 1: SURAT PENAWARAN HARGA ================= --}}
            <div class="invoice-sheet paper-a4 orient-portrait" data-sph-sheet>
                @if($isBatalSph)
                    <div class="batal-watermark">BATAL</div>
                @endif
                <div class="sheet-content">
                    {{-- HEADER BANNER --}}
                    <div class="inv-header">
                        <div class="hdr-left">
                            <div class="hdr-brand">
                                <img src="{{ asset('images/LogoTKB.png') }}" alt="TKB Logo" class="hdr-logo">
                                <span class="hdr-brand-name">TOKABE.ID</span>
                            </div>
                            <div class="hdr-company">PT. TOTAL KARYA BERKAH</div>
                            <div class="hdr-tagline">
                                Advertising Agency Solutions &bull; Videotron (DOOH) &bull; Billboard (OOH) &bull; Event &amp; Brand Activation
                            </div>
                            <div class="hdr-tagline">
                                <span>+62 811-5239-999</span>
                                <br>
                                <span>Komplek Setiabudi Point No. D-10, Kel. Tanjung Sari, Medan 20132</span>
                                <br>
                                <span>totalkaryaberkah@gmail.com | info@tokabe.id</span>
                            </div>
                        </div>

                        <div class="hdr-right">
                            <h1 class="hdr-title">SURAT PENAWARAN HARGA</h1>
                        </div>
                    </div>

                    <div class="sheet-body">
                        {{-- TANGGAL SURAT --}}
                        <div class="date-bar">
                            {{ $sph->kota ?: 'Medan' }}, {{ $formatTanggal }}
                        </div>

                        {{-- IDENTITAS SURAT FORMAL (NOMOR, LAMPIRAN, HAL) --}}
                        <table class="formal-meta-table">
                            <tr>
                                <td class="meta-k">Nomor</td>
                                <td class="meta-sep">:</td>
                                <td class="meta-v">{{ $sph->nomor_sph }}</td>
                            </tr>
                            <tr>
                                <td class="meta-k">Lampiran</td>
                                <td class="meta-sep">:</td>
                                <td class="meta-v">{{ $sph->lampiran ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td class="meta-k">Hal</td>
                                <td class="meta-sep">:</td>
                                <td class="meta-v is-subject">{{ $sph->perihal }}</td>
                            </tr>
                        </table>

                        {{-- TUJUAN SURAT FORMAL (KEPADA YTH.) --}}
                        <div class="formal-recipient">
                            <div class="rec-kicker">Kepada Yth.</div>
                            <div class="rec-instansi">{{ $sph->tujuan_instansi }}</div>
                            @if(!empty($sph->tujuan_nama))
                                <div class="rec-nama">{{ $sph->tujuan_nama }}</div>
                            @endif
                            <div class="rec-lokasi">{{ $sph->tujuan_lokasi ?: 'Ditempat.' }}</div>
                        </div>

                        {{-- PEMBUKA --}}
                        <div class="letter-intro">
                            <div class="letter-salutation">Dengan Hormat,</div>
                            <div class="letter-paragraph rich-content" id="sph-pembuka-text">{!! $pembukaHtml !!}</div>
                        </div>

                        {{-- TABEL RINCIAN PENAWARAN LEGACY (HANYA TAMPIL UNTUK SPH LAMA YANG BELUM PAKAI TABEL RICH TEXT) --}}
                        @if($sph->items->count() > 0 && !$hasRichTable)
                        <div class="items-box">
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th style="width: 24%;">Uraian Pekerjaan</th>
                                        <th style="width: 40%;">Spesifikasi</th>
                                        <th style="width: 15%;" class="t-center">Qty / Min Order</th>
                                        <th style="width: 21%;" class="t-right">Harga Satuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sph->items as $item)
                                        <tr>
                                            <td class="item-name">{{ $item->uraian_pekerjaan }}</td>
                                            <td class="item-spec">{{ $item->spesifikasi ?: '-' }}</td>
                                            <td class="t-center t-bold">{{ $item->qty_order ?: '-' }}</td>
                                            <td class="t-right t-bold">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif

                        {{-- CATATAN FORMAL (POLOS TANPA KOTAK BERWARNA) --}}
                        <div class="formal-note" id="sph-catatan-box" style="{{ $catatanVal === '' ? 'display:none;' : '' }}">
                            <p class="note-text" id="sph-catatan-text">{{ $catatanVal }}</p>
                        </div>

                        {{-- PENUTUP --}}
                        <div class="letter-closing" id="sph-penutup-text">{{ $penutupVal }}</div>

                        {{-- TANDA TANGAN & STEMPEL --}}
                        <div class="sig-block">
                            <div class="sig-label">Hormat kami,</div>
                            <div class="sig-company-top">PT. Total Karya Berkah</div>
                            <div class="sig-space">
                                <img src="{{ asset('images/Logo-TKB.jpg') }}" alt="Stempel PT. Total Karya Berkah" class="sig-stamp">
                            </div>
                            <div class="sig-name" id="sph-nama-ttd-text">{{ $namaTtdVal }}</div>
                            <div class="sig-title" id="sph-jabatan-ttd-text">{{ $jabatanTtdVal }}</div>
                        </div>
                    </div>
                </div>

                {{-- FOOTER BAR --}}
                <div class="inv-footer">
                    <div>PT. Total Karya Berkah &mdash; Member of KADIN INDONESIA</div>
                </div>
            </div>

            {{-- ================= HALAMAN 2: PREVIEW DESAIN (JIKA ADA GAMBAR) ================= --}}
            @if($sph->images->count() > 0)
            <div class="invoice-sheet design-sheet paper-a4 orient-portrait" data-sph-sheet>
                <div class="sheet-content">
                    <div class="inv-header">
                        <div class="hdr-left">
                            <div class="hdr-brand">
                                <img src="{{ asset('images/LogoTKB.png') }}" alt="TKB Logo" class="hdr-logo">
                                <span class="hdr-brand-name">TOKABE.ID</span>
                            </div>
                            <div class="hdr-company">PT. TOTAL KARYA BERKAH</div>
                            <div class="hdr-tagline">
                                Advertising Agency Solutions &bull; Videotron (DOOH) &bull; Billboard (OOH) &bull; Event &amp; Brand Activation
                            </div>
                            <div class="hdr-tagline">
                                <span>+62 811-5239-999</span>
                                <br>
                                <span>Komplek Setiabudi Point No. D-10, Kel. Tanjung Sari, Medan 20132</span>
                                <br>
                                <span>totalkaryaberkah@gmail.com | info@tokabe.id</span>
                            </div>
                        </div>

                        <div class="hdr-right">
                            <h1 class="hdr-title">LAMPIRAN DESAIN</h1>
                        </div>
                    </div>

                    <div class="sheet-body">
                        <div class="design-page-title">Preview Desain</div>
                        <div class="design-gallery">
                            @foreach($sph->images as $img)
                                @php
                                    $isPdfAttachment = strtolower(pathinfo((string) $img->image_path, PATHINFO_EXTENSION)) === 'pdf';
                                    $attachmentUrl = route('sph.preview-image', $img->id);
                                @endphp
                                @if($isPdfAttachment)
                                    <div class="design-item is-pdf-item">
                                        <div class="pdf-pages-list" data-sph-pdf-url="{{ $attachmentUrl }}">
                                            <div class="pdf-render-status">Memuat lampiran PDF...</div>
                                        </div>
                                        @if(!empty($img->caption))
                                            <div class="design-caption">({{ $img->caption }})</div>
                                        @endif
                                        <a href="{{ $attachmentUrl }}" target="_blank" class="pdf-open-link no-print">Buka file PDF asli &nearr;</a>
                                    </div>
                                @else
                                    <div class="design-item">
                                        <img src="{{ $attachmentUrl }}" alt="{{ $img->caption ?: 'Preview Desain' }}">
                                        @if(!empty($img->caption))
                                            <div class="design-caption">({{ $img->caption }})</div>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="inv-footer">
                    <div>PT. Total Karya Berkah &mdash; Member of KADIN INDONESIA</div>
                </div>
            </div>
            @endif
        </div>
    </div>

    @if($canCustomize)
    <script src="{{ asset('js/sph-word-editor.js') }}"></script>
    @endif
    @if($hasPdfAttachment)
    <script src="{{ asset('libs/pdfjs/pdf.min.js') }}"></script>
    @endif
    <script>
        (function () {
            const sheets = document.querySelectorAll('[data-sph-sheet]');
            const scaler = document.getElementById('preview-scaler');
            const stage = document.getElementById('preview-stage');
            const pageStyle = document.getElementById('dynamic-page-style');
            const indicator = document.getElementById('format-indicator');
            const btnPrint = document.getElementById('btn-print');

            let currentPaper = 'a4';
            let currentOrient = 'portrait';

            const paperButtons = document.querySelectorAll('[data-paper]');
            const orientButtons = document.querySelectorAll('[data-orient]');

            const paperDims = {
                a4: { w: '210mm', h: '297mm', nextTop: '8mm' },
                a5: { w: '148mm', h: '210mm', nextTop: '6mm' },
                a6: { w: '105mm', h: '148mm', nextTop: '4mm' },
            };

            function updateFormat() {
                sheets.forEach((s) => {
                    const isDesign = s.classList.contains('design-sheet');
                    s.className = `invoice-sheet${isDesign ? ' design-sheet' : ''} paper-${currentPaper} orient-${currentOrient}`;
                });

                const dim = paperDims[currentPaper] || paperDims.a4;
                const printW = currentOrient === 'landscape' ? dim.h : dim.w;
                const printH = currentOrient === 'landscape' ? dim.w : dim.h;
                document.documentElement.style.setProperty('--print-w', printW);
                document.documentElement.style.setProperty('--print-h', printH);

                pageStyle.textContent = `@page { size: ${printW} ${printH}; margin: ${dim.nextTop} 0 0 0; } @page :first { margin: 0; }`;

                const orientLabel = currentOrient.charAt(0).toUpperCase() + currentOrient.slice(1);
                indicator.textContent = `Format: ${currentPaper.toUpperCase()} • ${orientLabel}`;

                requestAnimationFrame(fitPreviewToViewport);
            }

            function fitPreviewToViewport() {
                scaler.style.transform = 'none';
                stage.style.height = 'auto';

                const firstSheet = sheets[0];
                if (!firstSheet) return;
                const availableW = Math.max(260, window.innerWidth - 20);
                const sheetW = firstSheet.getBoundingClientRect().width;
                const totalH = scaler.getBoundingClientRect().height;

                if (sheetW > availableW) {
                    const scale = availableW / sheetW;
                    scaler.style.transform = `scale(${scale})`;
                    const padV = window.innerWidth <= 768 ? 36 : 56;
                    stage.style.height = `${Math.ceil(totalH * scale) + padV}px`;
                } else {
                    scaler.style.transform = 'none';
                    stage.style.height = 'auto';
                }
            }

            paperButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    currentPaper = btn.dataset.paper;
                    paperButtons.forEach((b) => b.classList.toggle('active', b === btn));
                    updateFormat();
                });
            });

            orientButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    currentOrient = btn.dataset.orient;
                    orientButtons.forEach((b) => b.classList.toggle('active', b === btn));
                    updateFormat();
                });
            });

            function resetScaleForPrint() {
                scaler.style.transform = 'none';
                stage.style.height = 'auto';
            }

            btnPrint.addEventListener('click', () => {
                resetScaleForPrint();
                requestAnimationFrame(() => {
                    setTimeout(() => window.print(), 60);
                });
            });

            window.addEventListener('beforeprint', resetScaleForPrint);
            window.addEventListener('afterprint', () => {
                requestAnimationFrame(fitPreviewToViewport);
            });
            window.addEventListener('resize', fitPreviewToViewport);
            window.addEventListener('load', updateFormat);
            updateFormat();

            // ================= LIVE KUSTOM TEKS =================
            const btnToggleCustom = document.getElementById('btn-toggle-custom');
            const customPanel = document.getElementById('custom-panel');
            const inPembuka = document.getElementById('input-custom-pembuka');
            const inCatatan = document.getElementById('input-custom-catatan');
            const inPenutup = document.getElementById('input-custom-penutup');
            const inNamaTtd = document.getElementById('input-custom-nama-ttd');
            const inJabatanTtd = document.getElementById('input-custom-jabatan-ttd');
            const btnSaveCustom = document.getElementById('btn-save-custom');
            const btnResetCustom = document.getElementById('btn-reset-custom');
            const statusEl = document.getElementById('custom-save-status');

            const DEFAULT_PEMBUKA = @json($defaultPembuka);
            const DEFAULT_CATATAN = @json($defaultCatatan);
            const DEFAULT_PENUTUP = @json($defaultPenutup);
            const SAVE_URL = @json(route('sph.update-custom-text', $sph->id));
            const CSRF_TOKEN = @json(csrf_token());
            let customPembukaEditor = null;

            function getPembukaValue() {
                if (customPembukaEditor) {
                    return (customPembukaEditor.getData() || '').trim();
                }
                return (inPembuka.value || '').trim();
            }

            function renderPembukaPreview(val) {
                const target = document.getElementById('sph-pembuka-text');
                if (!target) return;
                const cleanVal = (val || '').trim();
                if (!cleanVal) {
                    target.textContent = DEFAULT_PEMBUKA;
                    return;
                }
                if (/<[a-z][\s\S]*>/i.test(cleanVal)) {
                    target.innerHTML = cleanVal;
                } else {
                    target.textContent = cleanVal;
                }
            }

            function syncCustomText() {
                const pembuka = getPembukaValue();
                const catatan = (inCatatan.value || '').trim();
                const penutup = (inPenutup.value || '').trim();
                const nama = (inNamaTtd.value || '').trim();
                const jabatan = (inJabatanTtd.value || '').trim();

                renderPembukaPreview(pembuka);
                const catatanBox = document.getElementById('sph-catatan-box');
                document.getElementById('sph-catatan-text').textContent = catatan;
                catatanBox.style.display = catatan === '' ? 'none' : '';
                document.getElementById('sph-penutup-text').textContent = penutup || DEFAULT_PENUTUP;
                document.getElementById('sph-nama-ttd-text').textContent = nama || 'Yusni Kurniasih';
                document.getElementById('sph-jabatan-ttd-text').textContent = jabatan || 'Direktur';
            }

            if (window.SphWordEditor && inPembuka) {
                customPembukaEditor = window.SphWordEditor.init(inPembuka, {
                    compact: true,
                    onChange: syncCustomText
                });
            }

            if (btnToggleCustom && customPanel) {
                btnToggleCustom.addEventListener('click', () => customPanel.classList.toggle('open'));
            }
            [inPembuka, inCatatan, inPenutup, inNamaTtd, inJabatanTtd].forEach((el) => {
                if (el) el.addEventListener('input', syncCustomText);
            });
            if (btnResetCustom) {
                btnResetCustom.addEventListener('click', () => {
                    if (customPembukaEditor) {
                        customPembukaEditor.setData(DEFAULT_PEMBUKA);
                    } else {
                        inPembuka.value = DEFAULT_PEMBUKA;
                    }
                    inCatatan.value = DEFAULT_CATATAN;
                    inPenutup.value = DEFAULT_PENUTUP;
                    inNamaTtd.value = 'Yusni Kurniasih';
                    inJabatanTtd.value = 'Direktur';
                    syncCustomText();
                });
            }
            if (btnSaveCustom) {
                btnSaveCustom.addEventListener('click', async () => {
                    btnSaveCustom.disabled = true;
                    btnSaveCustom.textContent = 'Menyimpan...';
                    statusEl.style.display = 'none';
                    try {
                        const res = await fetch(SAVE_URL, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': CSRF_TOKEN,
                            },
                            body: JSON.stringify({
                                pembuka: getPembukaValue(),
                                catatan: inCatatan.value.trim(),
                                penutup: inPenutup.value.trim(),
                                nama_penandatangan: inNamaTtd.value.trim(),
                                jabatan_penandatangan: inJabatanTtd.value.trim(),
                            }),
                        });
                        const data = await res.json();
                        if (res.ok && data.status === 'success') {
                            statusEl.style.color = '#6EE7B7';
                            statusEl.textContent = '✓ ' + (data.message || 'Berhasil disimpan ke SPH.');
                        } else {
                            statusEl.style.color = '#FCA5A5';
                            statusEl.textContent = 'Gagal menyimpan: ' + (data.message || 'Terjadi kesalahan.');
                        }
                    } catch (err) {
                        statusEl.style.color = '#FCA5A5';
                        statusEl.textContent = 'Gagal terhubung ke server saat menyimpan.';
                    } finally {
                        statusEl.style.display = 'block';
                        btnSaveCustom.disabled = false;
                        btnSaveCustom.textContent = 'Simpan ke SPH';
                    }
                });
            }

            // ================= RENDER LAMPIRAN PDF (JIKA ADA) =================
            const pdfContainers = document.querySelectorAll('[data-sph-pdf-url]');
            if (pdfContainers.length > 0) {
                const LOCAL_PDFJS_WORKER = @json(asset('libs/pdfjs/pdf.worker.min.js'));
                const CDN_PDFJS_URL = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
                const CDN_PDFJS_WORKER = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                function toSafeUrl(u) {
                    if (u && window.location.protocol === 'https:' && /^http:\/\//i.test(u)) {
                        return u.replace(/^http:\/\//i, 'https://');
                    }
                    return u;
                }

                function loadPdfJsLib() {
                    if (window.pdfjsLib) {
                        window.pdfjsLib.GlobalWorkerOptions.workerSrc = toSafeUrl(LOCAL_PDFJS_WORKER);
                        return Promise.resolve(window.pdfjsLib);
                    }
                    return new Promise((resolve, reject) => {
                        const s = document.createElement('script');
                        s.src = CDN_PDFJS_URL;
                        s.async = true;
                        s.onload = () => {
                            if (window.pdfjsLib) {
                                window.pdfjsLib.GlobalWorkerOptions.workerSrc = CDN_PDFJS_WORKER;
                                resolve(window.pdfjsLib);
                            } else {
                                reject(new Error('PDF.js gagal diinisialisasi.'));
                            }
                        };
                        s.onerror = () => reject(new Error('Gagal memuat PDF.js.'));
                        document.head.appendChild(s);
                    });
                }

                async function renderAllSphPdfs() {
                    let lib;
                    try {
                        lib = await loadPdfJsLib();
                    } catch (err) {
                        pdfContainers.forEach((box) => {
                            box.innerHTML = '<div class="pdf-render-status">Gagal memuat penampil PDF. Gunakan tautan "Buka file PDF asli" di bawah.</div>';
                        });
                        return;
                    }

                    for (const box of pdfContainers) {
                        const pdfUrl = toSafeUrl(box.getAttribute('data-sph-pdf-url'));
                        try {
                            const pdfDoc = await lib.getDocument({ url: pdfUrl }).promise;
                            box.innerHTML = '';
                            for (let p = 1; p <= pdfDoc.numPages; p++) {
                                const page = await pdfDoc.getPage(p);
                                const viewport = page.getViewport({ scale: 2.0 });
                                const canvas = document.createElement('canvas');
                                canvas.width = Math.ceil(viewport.width);
                                canvas.height = Math.ceil(viewport.height);
                                const ctx = canvas.getContext('2d');
                                await page.render({ canvasContext: ctx, viewport }).promise;

                                const img = document.createElement('img');
                                img.className = 'pdf-page-img';
                                img.alt = `Lampiran PDF Halaman ${p}`;
                                img.src = canvas.toDataURL('image/png');
                                box.appendChild(img);
                            }
                        } catch (e) {
                            box.innerHTML = '<div class="pdf-render-status">Pratinjau PDF tidak dapat dirender otomatis. Gunakan tautan "Buka file PDF asli" di bawah.</div>';
                        }
                    }

                    requestAnimationFrame(fitPreviewToViewport);
                }

                renderAllSphPdfs();
            }
        })();
    </script>
</body>
</html>
