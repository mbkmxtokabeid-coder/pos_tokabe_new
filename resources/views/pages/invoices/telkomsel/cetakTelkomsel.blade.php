<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>{{ $penjualan->nomor_invoice ?? 'Invoice Telkomsel' }} - {{ $penjualan->customer ?? 'Telkomsel' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/LogoTKB.png') }}">

    <style>
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ asset('fonts/PlusJakartaSans-Regular.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ asset('fonts/PlusJakartaSans-Medium.ttf') }}') format('truetype');
            font-weight: 500;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ asset('fonts/PlusJakartaSans-SemiBold.ttf') }}') format('truetype');
            font-weight: 600;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ asset('fonts/PlusJakartaSans-Bold.ttf') }}') format('truetype');
            font-weight: 700;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ asset('fonts/PlusJakartaSans-ExtraBold.ttf') }}') format('truetype');
            font-weight: 800;
            font-style: normal;
        }
    </style>

    @php
        $watermarkType = strtolower($type ?? 'asli');
        $isCopy = $watermarkType === 'copy';
        $pdfBaseUrl = route('download.inv.telkomsel.pdf', ['id' => $penjualan->id]);
        $invDateText = $invoiceDateSlash ?? \Carbon\Carbon::parse($penjualan->tgl_penjualan)->format('d/m/Y');
        $delivDateText = $deliveryDateShort ?? ($penjualan->tgl_selesai ? \Carbon\Carbon::parse($penjualan->tgl_selesai)->format('d/m/y') : \Carbon\Carbon::parse($penjualan->tgl_penjualan)->format('d/m/y'));
        $blankRowsCount = count($items) <= 3 ? max(0, 4 - count($items)) : 0;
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
            --tkb-gold: #00A84E;
            --tkb-gold-light: #D1FAE5;
            --tkb-cream: #F4FAF6;
            --tkb-footer-bg: #F4FAF6;
            --tkb-border: #162A20;
            --tkb-text: #162A20;
            --tkb-muted: #3D5448;
            --tkb-link: #1D4ED8;
            --sheet-w: 210mm;
            --sheet-h: 297mm;
            --print-w: 210mm;
            --print-h: 297mm;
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
        }

        /* TOOLBAR */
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
        .toolbar-brand { display: flex; align-items: center; gap: 10px; color: #FFF; }
        .toolbar-brand img {
            background: #FFFFFF; border-radius: 50%; padding: 0; border: none; width: 30px; height: 30px; border-radius: 50%; }
        .toolbar-brand-title { font-weight: 800; font-size: 13.5px; display: block; color: #FFF; }
        .toolbar-brand-sub { font-size: 11px; color: var(--tkb-gold-light); display: block; }
        .toolbar-controls { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .control-group {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 8px;
            padding: 3px;
            gap: 2px;
        }
        .control-label { font-size: 11px; font-weight: 700; color: #D1F2DF; padding: 0 8px 0 6px; text-transform: uppercase; }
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
        }
        .seg-btn.active { background: #FFFFFF; color: #006B30; font-weight: 700; }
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
        }
        .btn-print { background: #FFFFFF; color: #008F40; }
        .btn-pdf { background: linear-gradient(135deg, #10B981 0%, #059669 100%); color: #FFFFFF; }

        /* PREVIEW STAGE */
        .preview-stage {
            width: 100%;
            padding: 20px 10px 36px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            overflow: hidden;
        }
        .preview-scaler { transform-origin: top center; }

        /* SHEET */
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
            line-height: 1.45;
            color: var(--tkb-text);
        }
        .sheet-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-28deg);
            font-size: var(--fs-wm, 108px);
            font-weight: 800;
            letter-spacing: 12px;
            color: rgba(0, 143, 64, 0.048);
            text-transform: uppercase;
            pointer-events: none;
            user-select: none;
            white-space: nowrap;
            z-index: 0;
        }
        .sheet-content { position: relative; z-index: 1; flex: 1 1 auto; display: flex; flex-direction: column; }
        .sheet-body { padding: 0 var(--pad-x, 12mm) var(--pad-bot, 10mm); }

        /* HEADER BANNER (INVOICE UMUM) */
        .inv-header {
            background: linear-gradient(125deg, #006B30 0%, #008F40 52%, #007A37 100%);
            border-bottom: var(--header-accent, 4px) solid var(--tkb-gold);
            padding: var(--header-pad, 18px 22px);
            padding-left: var(--pad-x, 12mm);
            padding-right: var(--pad-x, 12mm);
            color: #FFFFFF;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
        }
        .hdr-left { flex: 1 1 60%; }
        .hdr-brand { display: flex; align-items: center; gap: var(--logo-gap, 10px); margin-bottom: var(--brand-mb, 6px); }
        .hdr-logo {
            background: #FFFFFF; border-radius: 50%; padding: 0; border: none; width: var(--logo-size, 36px); height: var(--logo-size, 36px); border-radius: 50%; }
        .hdr-brand-name { font-size: var(--fs-brand, 18px); font-weight: 800; letter-spacing: 0.8px; color: #FFFFFF; }
        .hdr-company { font-size: var(--fs-company, 10.5px); font-weight: 700; color: var(--tkb-gold-light); letter-spacing: 0.7px; text-transform: uppercase; }
        .hdr-tagline { font-size: var(--fs-tagline, 9.2px); color: #D1F2DF; margin-top: 3px; line-height: 1.38; }
        .hdr-right { flex: 0 0 auto; text-align: right; }
        .hdr-title { margin: 0; font-size: var(--fs-title, 23px); font-weight: 800; letter-spacing: 2px; color: #FFFFFF; line-height: 1.1; }
        .hdr-no-box {
            display: inline-block;
            margin-top: var(--pill-mt, 7px);
            padding: var(--pill-pad, 4px 11px);
            border: 1px solid rgba(255, 255, 255, 0.55);
            background: rgba(255, 255, 255, 0.06);
            border-radius: 6px;
            font-size: var(--fs-invno, 10.5px);
            font-weight: 700;
            color: #FFFFFF;
        }

        /* COMPANY CENTERED INFO (FORMAT TELKOMSEL) */
        .telk-company-center {
            text-align: center;
            margin-top: var(--sec-gap, 16px);
            line-height: 1.55;
            font-size: var(--fs-body, 11px);
            color: var(--tkb-text);
        }
        .telk-company-center .comp-title {
            font-weight: 800;
            font-size: var(--fs-comp-center, 12px);
            letter-spacing: 0.3px;
            margin-bottom: 2px;
        }
        .telk-company-center .comp-email {
            color: var(--tkb-link);
            text-decoration: underline;
        }

        /* INVOICE DATE & BILL TO / PAY TO */
        .telk-date-row {
            margin-top: var(--sec-gap-lg, 20px);
            text-align: right;
            font-size: var(--fs-body, 11px);
            font-weight: 500;
            color: var(--tkb-text);
        }
        .telk-parties {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: var(--party-gap, 24px);
            margin-top: 4px;
            font-size: var(--fs-body, 11px);
            line-height: 1.48;
        }
        .party-heading {
            font-weight: 700;
            margin-bottom: var(--party-mb, 10px);
            color: var(--tkb-text);
        }
        .party-name {
            font-weight: 700;
            color: var(--tkb-text);
        }
        .party-text {
            color: var(--tkb-text);
        }

        /* METADATA TABLE (INVOICE) */
        .telk-meta-section {
            margin-top: var(--sec-gap-xl, 26px);
        }
        .telk-section-title {
            font-size: var(--fs-body, 11px);
            font-weight: 800;
            letter-spacing: 0.4px;
            margin-bottom: 3px;
            color: var(--tkb-text);
        }
        .telk-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: var(--fs-table, 10.5px);
            color: var(--tkb-text);
        }
        .telk-table th,
        .telk-table td {
            border: 1px solid var(--tkb-border);
            padding: var(--td-pad, 5px 8px);
            vertical-align: middle;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .telk-table th {
            font-weight: 600;
            text-align: center;
            background: #FFFFFF;
        }
        .telk-meta-table td {
            text-align: center;
            min-height: var(--meta-h, 22px);
        }

        /* ITEMS & SUMMARY UNIFIED TABLE */
        .telk-items-section {
            margin-top: var(--items-mt, 12px);
        }
        .telk-items-table td.col-qty,
        .telk-items-table td.col-unit {
            text-align: center;
        }
        .telk-items-table td.col-desc {
            text-align: left;
            vertical-align: top;
        }
        .telk-items-table td.col-price,
        .telk-items-table td.col-amount {
            text-align: right;
            white-space: nowrap;
        }
        .telk-items-table tr.blank-row td {
            height: var(--blank-h, 19px);
            padding-top: 2px;
            padding-bottom: 2px;
        }
        .telk-items-table td.bank-cell {
            vertical-align: top;
            text-align: left;
            line-height: 1.48;
            font-weight: 500;
        }
        .telk-items-table td.sum-lbl-cell {
            font-weight: 700;
            text-align: left;
            white-space: nowrap;
        }
        .telk-items-table td.sum-val-cell {
            padding: var(--td-pad, 5px 8px);
            white-space: nowrap;
        }
        .idr-split {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
        }
        .idr-split.is-net {
            font-weight: 700;
        }

        /* FOOTER BAR (INVOICE UMUM) */
        .inv-footer {
            margin-top: auto;
            background: var(--tkb-footer-bg);
            border-top: 2px solid var(--tkb-gold);
            padding: var(--footer-pad, 9px 16px);
            padding-left: var(--pad-x, 12mm);
            padding-right: var(--pad-x, 12mm);
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            gap: 10px;
            font-size: var(--fs-footer, 9.2px);
            color: #3D5448;
        }

        /* 6 PRESETS */
        .invoice-sheet.paper-a4.orient-portrait {
            --sheet-w: 210mm; --sheet-h: 297mm; --pad-x: 12mm; --pad-bot: 10mm;
            --header-pad: 18px 22px; --logo-size: 36px; --fs-brand: 18px;
            --fs-company: 10.5px; --fs-tagline: 9.2px; --fs-title: 23px;
            --fs-invno: 10.5px; --header-accent: 4px;
            --sec-gap: 16px; --sec-gap-lg: 22px; --sec-gap-xl: 28px; --items-mt: 14px;
            --party-gap: 26px; --party-mb: 10px;
            --fs-comp-center: 12px; --fs-body: 11px; --fs-table: 10.5px;
            --td-pad: 5.5px 8px; --blank-h: 20px;
            --footer-pad: 9px 16px; --fs-footer: 9.2px; --fs-wm: 108px;
        }
        .invoice-sheet.paper-a4.orient-landscape {
            --sheet-w: 297mm; --sheet-h: 210mm; --pad-x: 12mm; --pad-bot: 7mm;
            --header-pad: 13px 20px; --logo-size: 32px; --fs-brand: 17px;
            --fs-company: 9.8px; --fs-tagline: 8.8px; --fs-title: 21px;
            --fs-invno: 10px; --header-accent: 3.5px;
            --sec-gap: 10px; --sec-gap-lg: 12px; --sec-gap-xl: 14px; --items-mt: 10px;
            --party-gap: 24px; --party-mb: 6px;
            --fs-comp-center: 11px; --fs-body: 10px; --fs-table: 9.8px;
            --td-pad: 4.5px 7px; --blank-h: 15px;
            --footer-pad: 7px 14px; --fs-footer: 8.8px; --fs-wm: 94px;
        }
        .invoice-sheet.paper-a5.orient-portrait {
            --sheet-w: 148mm; --sheet-h: 210mm; --pad-x: 8mm; --pad-bot: 6mm;
            --header-pad: 12px 15px; --logo-size: 26px; --fs-brand: 14px;
            --fs-company: 8.2px; --fs-tagline: 7.2px; --fs-title: 16.5px;
            --fs-invno: 8.5px; --header-accent: 3px;
            --sec-gap: 10px; --sec-gap-lg: 13px; --sec-gap-xl: 16px; --items-mt: 9px;
            --party-gap: 16px; --party-mb: 6px;
            --fs-comp-center: 9.5px; --fs-body: 8.6px; --fs-table: 8.2px;
            --td-pad: 4px 6px; --blank-h: 14px;
            --footer-pad: 6px 11px; --fs-footer: 7.3px; --fs-wm: 72px;
        }
        .invoice-sheet.paper-a5.orient-landscape {
            --sheet-w: 210mm; --sheet-h: 148mm; --pad-x: 8mm; --pad-bot: 5mm;
            --header-pad: 9px 14px; --logo-size: 24px; --fs-brand: 13px;
            --fs-company: 7.8px; --fs-tagline: 6.8px; --fs-title: 15px;
            --fs-invno: 8px; --header-accent: 3px;
            --sec-gap: 7px; --sec-gap-lg: 8px; --sec-gap-xl: 10px; --items-mt: 7px;
            --party-gap: 16px; --party-mb: 4px;
            --fs-comp-center: 8.8px; --fs-body: 8px; --fs-table: 7.6px;
            --td-pad: 3px 5.5px; --blank-h: 11px;
            --footer-pad: 5px 10px; --fs-footer: 7px; --fs-wm: 64px;
        }
        .invoice-sheet.paper-a6.orient-portrait {
            --sheet-w: 105mm; --sheet-h: 148mm; --pad-x: 5mm; --pad-bot: 4mm;
            --header-pad: 8px 10px; --logo-size: 18px; --logo-gap: 6px; --fs-brand: 10px;
            --fs-company: 6px; --fs-tagline: 5.5px; --fs-title: 12px;
            --fs-invno: 6.5px; --header-accent: 2.5px;
            --pill-mt: 4px; --pill-pad: 2.5px 7px;
            --sec-gap: 6px; --sec-gap-lg: 8px; --sec-gap-xl: 10px; --items-mt: 6px;
            --party-gap: 10px; --party-mb: 4px;
            --fs-comp-center: 7px; --fs-body: 6.4px; --fs-table: 6px;
            --td-pad: 2.5px 4px; --blank-h: 10px;
            --footer-pad: 4.5px 7px; --fs-footer: 5.4px; --fs-wm: 46px;
        }
        .invoice-sheet.paper-a6.orient-landscape {
            --sheet-w: 148mm; --sheet-h: 105mm; --pad-x: 5mm; --pad-bot: 3mm;
            --header-pad: 6px 10px; --logo-size: 16px; --logo-gap: 6px; --fs-brand: 9.2px;
            --fs-company: 5.6px; --fs-tagline: 5px; --fs-title: 10.5px;
            --fs-invno: 6px; --header-accent: 2px;
            --pill-mt: 3px; --pill-pad: 2px 6px;
            --sec-gap: 4px; --sec-gap-lg: 5px; --sec-gap-xl: 6px; --items-mt: 4.5px;
            --party-gap: 10px; --party-mb: 2.5px;
            --fs-comp-center: 6.5px; --fs-body: 5.8px; --fs-table: 5.5px;
            --td-pad: 2px 3.5px; --blank-h: 8px;
            --footer-pad: 3.5px 7px; --fs-footer: 5px; --fs-wm: 38px;
        }

        /* MODE FOTOCOPY (COPY / HITAM-PUTIH) */
        .invoice-sheet.is-copy {
            --tkb-dark: #2B2B2B;
            --tkb-gold: #666666;
            --tkb-gold-light: #D4D4D4;
            --tkb-cream: #F5F5F5;
            --tkb-footer-bg: #F2F2F2;
            --tkb-border: #222222;
            --tkb-text: #1A1A1A;
            --tkb-muted: #555555;
            --tkb-link: #1A1A1A;
            filter: grayscale(100%) contrast(1.06);
        }
        .invoice-sheet.is-copy .inv-header { background: #2B2B2B; border-bottom-color: #666666; }
        .invoice-sheet.is-copy .hdr-logo {
            background: #FFFFFF; border-radius: 50%; padding: 0; border: none; filter: grayscale(100%) contrast(1.1); }
        .invoice-sheet.is-copy .hdr-company { color: #D4D4D4; }
        .invoice-sheet.is-copy .hdr-tagline { color: #CCCCCC; }
        .invoice-sheet.is-copy .hdr-no-box { border-color: #888888; background: #3D3D3D; color: #F0F0F0; }
        .invoice-sheet.is-copy .sheet-watermark { color: rgba(0, 0, 0, 0.09); }

        @media (max-width: 768px) {
            .toolbar-inner { flex-direction: column; align-items: stretch; gap: 8px; }
            .control-label { display: none; }
            .control-group { flex: 1 1 auto; justify-content: center; }
            .seg-btn { flex: 1 1 auto; text-align: center; }
            .toolbar-actions { display: grid; grid-template-columns: 1fr 1fr; }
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
            .preview-stage, .preview-scaler {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                height: auto !important;
                transform: none !important;
                display: block !important;
                overflow: visible !important;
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
            .inv-header, .telk-company-center, .telk-parties, .telk-meta-section, .telk-items-table tbody tr, .telk-items-table tfoot, .inv-footer {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            .telk-table thead { display: table-header-group !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar-wrap no-print">
        <div class="toolbar-inner">
            <div class="toolbar-brand">
                <img src="{{ asset('images/LogoTKB.png') }}" alt="Logo TKB">
                <div class="toolbar-brand-text">
                    <span class="toolbar-brand-title">TOKABE.ID &bull; Pratinjau Invoice Telkomsel</span>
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
                <button type="button" id="btn-print" class="action-btn btn-print">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                    <span>Cetak (Print)</span>
                </button>
                <a href="{{ $pdfBaseUrl }}?paper=a4&orientation=portrait&type={{ urlencode($watermarkType) }}" id="btn-download-pdf" class="action-btn btn-pdf">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                    <span>Download PDF</span>
                </a>
            </div>
        </div>
    </div>

    <div class="preview-stage" id="preview-stage">
        <div class="preview-scaler" id="preview-scaler">
            <div class="invoice-sheet paper-a4 orient-portrait {{ $isCopy ? 'is-copy' : '' }}" id="invoice-sheet">
                @if(!empty($watermarkType) && $watermarkType !== 'none')
                    <div class="sheet-watermark">{{ strtoupper($watermarkType) }}</div>
                @endif
                <div class="sheet-content">
                    {{-- HEADER BANNER (INVOICE UMUM) --}}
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
                                +62 811-5239-999<br>
                                Komplek Setiabudi Point No. D-10, Kel. Tanjung Sari, Medan 20132<br>
                                <span class="comp-email">totalkaryaberkah@gmail.com | info@tokabe.id</span><br>
                                {{ $penjualan->npwp ?: '40.705.203.4-124.000' }}
                            </div>
                            
                        </div>

                        <div class="hdr-right">
                            <h1 class="hdr-title">INVOICE</h1>
                            <div class="hdr-no-box">NO. {{ $penjualan->nomor_invoice }}</div>
                        </div>
                    </div>

                    <div class="sheet-body">
                        {{-- COMPANY INFO CENTERED (FORMAT TELKOMSEL) --}}
                        

                        {{-- INVOICE DATE --}}
                        <div class="telk-date-row">
                            Invoice Date : {{ $invDateText }}
                        </div>

                        {{-- BILL TO & PAY TO --}}
                        <div class="telk-parties">
                            <div>
                                <div class="party-heading">Bill To</div>
                                <div class="party-name">{{ $penjualan->customer }}</div>
                                @if(!empty($penjualan->bill_to_address))
                                    <div class="party-text">{!! nl2br(e($penjualan->bill_to_address)) !!}</div>
                                @elseif(!empty($penjualan->no_telepon))
                                    <div class="party-text">Tel: {{ $penjualan->no_telepon }}</div>
                                @endif
                            </div>
                            <div>
                                <div class="party-heading">Pay To</div>
                                <div class="party-name">{{ $payToName ?? 'PT. Total Karya Berkah' }}</div>
                                <div class="party-text">
                                    {!! nl2br(e($payToAddress ?? "Jl Setia Budi Komplek Setia Budi Point No D-10 Kelurahan Tanjungsari, Kec. Medan Selayang\n20132")) !!}
                                    @if(!empty($payToEmail))
                                        <br>{{ $payToEmail }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- INVOICE METADATA TABLE --}}
                        <div class="telk-meta-section">
                            <div class="telk-section-title">INVOICE</div>
                            <table class="telk-table telk-meta-table">
                                <thead>
                                    <tr>
                                        <th style="width: 21%;">Reference / Buyer</th>
                                        <th style="width: 20%;">PO Number</th>
                                        <th style="width: 20%;">BAST Number</th>
                                        <th style="width: 22%;">Invoice No</th>
                                        <th style="width: 17%;">Delivery Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $penjualan->reference_buyer ?: '' }}</td>
                                        <td>{{ $penjualan->no_po ?: '' }}</td>
                                        <td>{{ $penjualan->no_bast ?: '' }}</td>
                                        <td>{{ $penjualan->nomor_invoice ?: '' }}</td>
                                        <td>{{ $delivDateText }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- ITEMS + BANK & TOTALS TABLE --}}
                        <div class="telk-items-section">
                            <table class="telk-table telk-items-table">
                                <thead>
                                    <tr>
                                        <th style="width: 11%;">Quantity</th>
                                        <th style="width: 41%;">Description</th>
                                        <th style="width: 11%;">Unit</th>
                                        <th style="width: 16%;">Unit Price</th>
                                        <th style="width: 21%;">Amount IDR</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($items as $item)
                                        <tr>
                                            <td class="col-qty">{{ $item->qty }}</td>
                                            <td class="col-desc">{!! nl2br(e($item->deskripsi_item)) !!}</td>
                                            <td class="col-unit">{{ $item->satuan ?? '' }}</td>
                                            <td class="col-price">
                                                @if((float)($item->harga ?? 0) > 0)
                                                    IDR {{ number_format($item->harga, 0, ',', '.') }}
                                                @endif
                                            </td>
                                            <td class="col-amount">
                                                <div class="idr-split">
                                                    <span>IDR</span>
                                                    <span>{{ number_format($item->jumlah_harga, 0, ',', '.') }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" style="text-align: center; color: #536B5E; padding: 12px;">
                                                <em>(Tidak ada rincian item pada invoice ini)</em>
                                            </td>
                                        </tr>
                                    @endforelse

                                    @for ($b = 0; $b < $blankRowsCount; $b++)
                                        <tr class="blank-row">
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                        </tr>
                                    @endfor
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" rowspan="{{ ($pphAmount ?? 0) > 0 ? 4 : 3 }}" class="bank-cell">
                                            <div>{{ $rekAn ?: 'PT. Total Karya Berkah' }}</div>
                                            <div>{{ $rekBank ?: 'Bank Mandiri' }}</div>
                                            <div>{{ $rekNo ?: '1050009589999' }}</div>
                                        </td>
                                        <td class="sum-lbl-cell">Gross Amount</td>
                                        <td class="sum-val-cell">
                                            <div class="idr-split">
                                                <span>IDR</span>
                                                <span>{{ number_format($grossAmount, 0, ',', '.') }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="sum-lbl-cell">
                                            VAT{{ !empty($isWapu) ? ' (WAPU ' . ($kodePpn ?: '03') . ')' : '' }}
                                            @if(!empty($isWapu))
                                                <div style="font-size: 0.7em; font-weight: 400; color: #555;">Dipungut Pemungut</div>
                                            @endif
                                        </td>
                                        <td class="sum-val-cell">
                                            <div class="idr-split">
                                                <span>IDR</span>
                                                <span>{{ number_format($vatAmount, 0, ',', '.') }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @if(($pphAmount ?? 0) > 0)
                                    <tr>
                                        <td class="sum-lbl-cell">PPh 23 ({{ $pphPct }}%)</td>
                                        <td class="sum-val-cell">
                                            <div class="idr-split">
                                                <span>IDR</span>
                                                <span>- {{ number_format($pphAmount, 0, ',', '.') }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td class="sum-lbl-cell">Net Amount</td>
                                        <td class="sum-val-cell">
                                            <div class="idr-split is-net">
                                                <span>IDR</span>
                                                <span>{{ number_format($netAmount, 0, ',', '.') }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- FOOTER BAR (INVOICE UMUM) --}}
                <div class="inv-footer">
                    <div>PT. Total Karya Berkah &mdash; Member of KADIN INDONESIA</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const sheet = document.getElementById('invoice-sheet');
            const scaler = document.getElementById('preview-scaler');
            const stage = document.getElementById('preview-stage');
            const pageStyle = document.getElementById('dynamic-page-style');
            const indicator = document.getElementById('format-indicator');
            const btnPdf = document.getElementById('btn-download-pdf');
            const btnPrint = document.getElementById('btn-print');
            const pdfBaseUrl = @json($pdfBaseUrl);
            const watermarkType = @json($watermarkType);
            const isCopy = @json($isCopy);

            let currentPaper = 'a4';
            let currentOrient = 'portrait';

            const paperDims = {
                a4: { w: '210mm', h: '297mm', nextTop: '8mm' },
                a5: { w: '148mm', h: '210mm', nextTop: '6mm' },
                a6: { w: '105mm', h: '148mm', nextTop: '4mm' },
            };

            function updateFormat() {
                sheet.className = `invoice-sheet paper-${currentPaper} orient-${currentOrient}${isCopy ? ' is-copy' : ''}`;
                const dim = paperDims[currentPaper] || paperDims.a4;
                const printW = currentOrient === 'landscape' ? dim.h : dim.w;
                const printH = currentOrient === 'landscape' ? dim.w : dim.h;
                document.documentElement.style.setProperty('--print-w', printW);
                document.documentElement.style.setProperty('--print-h', printH);
                pageStyle.textContent = `@page { size: ${printW} ${printH}; margin: ${dim.nextTop} 0 0 0; } @page :first { margin: 0; }`;
                indicator.textContent = `Format: ${currentPaper.toUpperCase()} • ${currentOrient.charAt(0).toUpperCase() + currentOrient.slice(1)}`;
                btnPdf.href = `${pdfBaseUrl}?paper=${currentPaper}&orientation=${currentOrient}&type=${encodeURIComponent(watermarkType)}`;
                requestAnimationFrame(fitPreview);
            }

            function fitPreview() {
                scaler.style.transform = 'none';
                stage.style.height = 'auto';
                const availW = Math.max(260, window.innerWidth - 20);
                const rect = sheet.getBoundingClientRect();
                if (rect.width > availW) {
                    const scale = availW / rect.width;
                    scaler.style.transform = `scale(${scale})`;
                    stage.style.height = `${Math.ceil(rect.height * scale) + 40}px`;
                }
            }

            document.querySelectorAll('[data-paper]').forEach((b) => {
                b.addEventListener('click', () => {
                    currentPaper = b.dataset.paper;
                    document.querySelectorAll('[data-paper]').forEach((x) => x.classList.toggle('active', x === b));
                    updateFormat();
                });
            });
            document.querySelectorAll('[data-orient]').forEach((b) => {
                b.addEventListener('click', () => {
                    currentOrient = b.dataset.orient;
                    document.querySelectorAll('[data-orient]').forEach((x) => x.classList.toggle('active', x === b));
                    updateFormat();
                });
            });

            function resetScale() { scaler.style.transform = 'none'; stage.style.height = 'auto'; }
            btnPrint.addEventListener('click', () => {
                resetScale();
                requestAnimationFrame(() => setTimeout(() => window.print(), 60));
            });
            window.addEventListener('beforeprint', resetScale);
            window.addEventListener('afterprint', () => requestAnimationFrame(fitPreview));
            window.addEventListener('resize', fitPreview);
            window.addEventListener('load', updateFormat);
            updateFormat();
        })();
    </script>
</body>
</html>
