<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>{{ $penjualan->nomor_invoice ?? 'Invoice Telkomsel' }} - {{ $penjualan->customer ?? 'Telkomsel' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/LogoTKB.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @php
        $watermarkType = strtolower($type ?? 'asli');
        $isCopy = $watermarkType === 'copy';
        $isLunas = strtolower(trim($penjualan->status ?? '')) === 'lunas';
        $sisaDisplay = $isLunas ? '0' : number_format($penjualan->sisa_pembayaran ?? $netAmount, 0, ',', '.');
        $pdfBaseUrl = route('download.inv.telkomsel.pdf', ['id' => $penjualan->id]);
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
            --tkb-dark: #2A160E;
            --tkb-gold: #C58B3B;
            --tkb-gold-light: #D4A359;
            --tkb-cream: #FDFBF7;
            --tkb-footer-bg: #FBF7F0;
            --tkb-border: #E8DFD3;
            --tkb-text: #2C1810;
            --tkb-muted: #6E5D52;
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
            background: #EAE5DF;
            color: var(--tkb-text);
            min-height: 100vh;
        }

        /* TOOLBAR */
        .toolbar-wrap {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: linear-gradient(135deg, #21110A 0%, #331B11 100%);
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
        .toolbar-brand img { width: 30px; height: 30px; border-radius: 50%; }
        .toolbar-brand-title { font-weight: 800; font-size: 13.5px; display: block; color: #FFF; }
        .toolbar-brand-sub { font-size: 11px; color: var(--tkb-gold-light); display: block; }
        .toolbar-controls { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .control-group {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(212, 163, 89, 0.35);
            border-radius: 8px;
            padding: 3px;
            gap: 2px;
        }
        .control-label { font-size: 11px; font-weight: 700; color: #D4C5B9; padding: 0 8px 0 6px; text-transform: uppercase; }
        .seg-btn {
            border: none;
            background: transparent;
            color: #E8DFD3;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 11px;
            border-radius: 6px;
            cursor: pointer;
        }
        .seg-btn.active { background: var(--tkb-gold); color: #1F1009; font-weight: 700; }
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
        .btn-print { background: #FFFFFF; color: #2A160E; }
        .btn-pdf { background: linear-gradient(135deg, #D49A45 0%, #B87B28 100%); color: #1E0F08; }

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

        /* SHEET (IDENTIK DENGAN INVOICE KELUAR) */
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
            color: rgba(44, 24, 16, 0.048);
            text-transform: uppercase;
            pointer-events: none;
            user-select: none;
            white-space: nowrap;
            z-index: 0;
        }
        .sheet-content { position: relative; z-index: 1; flex: 1 1 auto; display: flex; flex-direction: column; }
        .sheet-body { padding: 0 var(--pad-x, 8.5mm) var(--pad-bot, 8mm); }

        /* HEADER BANNER */
        .inv-header {
            background: linear-gradient(125deg, #23110A 0%, #341B11 52%, #24120B 100%);
            border-bottom: var(--header-accent, 4px) solid var(--tkb-gold);
            padding: var(--header-pad, 18px 22px);
            padding-left: var(--pad-x, 8.5mm);
            padding-right: var(--pad-x, 8.5mm);
            color: #FFFFFF;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
        }
        .hdr-left { flex: 1 1 60%; }
        .hdr-brand { display: flex; align-items: center; gap: var(--logo-gap, 10px); margin-bottom: var(--brand-mb, 6px); }
        .hdr-logo { width: var(--logo-size, 36px); height: var(--logo-size, 36px); border-radius: 50%; }
        .hdr-brand-name { font-size: var(--fs-brand, 18px); font-weight: 800; letter-spacing: 0.8px; color: #FFFFFF; }
        .hdr-company { font-size: var(--fs-company, 10.5px); font-weight: 700; color: var(--tkb-gold-light); letter-spacing: 0.7px; text-transform: uppercase; }
        .hdr-tagline { font-size: var(--fs-tagline, 9.2px); color: #C7B9AC; margin-top: 3px; line-height: 1.38; }
        .hdr-right { flex: 0 0 auto; text-align: right; }
        .hdr-title { margin: 0; font-size: var(--fs-title, 23px); font-weight: 800; letter-spacing: 2px; color: #FFFFFF; line-height: 1.1; }
        .hdr-no-box {
            display: inline-block;
            margin-top: var(--pill-mt, 7px);
            padding: var(--pill-pad, 4px 11px);
            border: 1px solid rgba(212, 163, 89, 0.55);
            background: rgba(255, 255, 255, 0.06);
            border-radius: 6px;
            font-size: var(--fs-invno, 10.5px);
            font-weight: 700;
            color: #F5E6CC;
        }
        .hdr-status-wrap { margin-top: var(--status-mt, 6px); }
        .status-pill {
            display: inline-block;
            padding: var(--status-pad, 3px 12px);
            border-radius: 999px;
            font-size: var(--fs-status, 9px);
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
        }
        .status-pill.lunas { background: rgba(16, 185, 129, 0.18); border: 1px solid #34D399; color: #6EE7B7; }
        .status-pill.belum { background: rgba(239, 68, 68, 0.2); border: 1px solid #F87171; color: #FCA5A5; }

        /* INFO CARDS */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--card-gap, 14px);
            margin-top: var(--sec-gap, 16px);
        }
        .info-card {
            background: var(--tkb-cream);
            border: 1px solid var(--tkb-border);
            border-radius: 8px;
            padding: var(--card-pad, 13px 15px);
        }
        .card-kicker {
            font-size: var(--fs-label, 9px);
            font-weight: 700;
            color: #B8863B;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding-bottom: 5px;
            margin-bottom: var(--kicker-mb, 8px);
            border-bottom: 1px solid #EAE0D5;
        }
        .customer-name { font-size: var(--fs-customer, 14px); font-weight: 800; color: var(--tkb-text); margin-bottom: 3px; }
        .info-line { font-size: var(--fs-body, 11px); color: #4A3B32; margin: 2px 0; }
        .meta-row { display: flex; justify-content: space-between; align-items: baseline; gap: 8px; font-size: var(--fs-body, 11px); margin-bottom: 3px; }
        .meta-row .k { color: var(--tkb-muted); }
        .meta-row .v { font-weight: 700; color: var(--tkb-text); text-align: right; }

        /* ITEMS TABLE */
        .items-box {
            margin-top: var(--sec-gap, 16px);
            border: 1px solid var(--tkb-border);
            border-radius: 8px;
            overflow: hidden;
            background: #FFFFFF;
        }
        .items-table { width: 100%; border-collapse: collapse; }
        .items-table thead tr { background: var(--tkb-dark); border-bottom: 2.5px solid var(--tkb-gold); }
        .items-table th {
            color: #F5EFE6;
            font-size: var(--fs-label, 9px);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            padding: var(--th-pad, 10px 12px);
            text-align: left;
        }
        .items-table td {
            padding: var(--td-pad, 10px 12px);
            font-size: var(--fs-table, 10.8px);
            color: var(--tkb-text);
            border-bottom: 1px solid #F1EAE0;
            vertical-align: top;
        }
        .items-table tbody tr:last-child td { border-bottom: none; }
        .t-center { text-align: center !important; }
        .t-right { text-align: right !important; }
        .t-bold { font-weight: 700; }

        /* BOTTOM GRID */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1.12fr 0.88fr;
            gap: var(--card-gap, 14px);
            margin-top: var(--sec-gap, 16px);
            align-items: start;
        }
        .payment-card {
            background: var(--tkb-cream);
            border: 1px solid var(--tkb-border);
            border-left: 3.5px solid var(--tkb-gold);
            border-radius: 7px;
            padding: var(--card-pad, 13px 15px);
        }
        .payment-title { font-size: var(--fs-label, 9px); font-weight: 800; color: #B91C1C; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 5px; }
        .rek-table { width: 100%; border-collapse: collapse; }
        .rek-table td { padding: 1.5px 0; font-size: var(--fs-body, 11px); color: var(--tkb-text); vertical-align: top; line-height: 1.4; }
        .rek-table td.rek-lbl { width: var(--rek-lbl-w, 54px); font-weight: 700; color: #5C4D43; white-space: nowrap; }
        .rek-table td.rek-sep { width: var(--rek-sep-w, 10px); font-weight: 700; color: #5C4D43; text-align: center; }
        .rek-table td.rek-val { font-weight: 800; color: var(--tkb-text); }
        .payment-note { font-size: var(--fs-small, 9.5px); font-style: italic; color: var(--tkb-muted); margin-top: 7px; line-height: 1.42; }

        .summary-card { border: 1px solid var(--tkb-border); border-radius: 8px; overflow: hidden; background: #FFFFFF; }
        .summary-table { width: 100%; border-collapse: collapse; }
        .summary-table td { padding: var(--sum-pad, 7px 13px); font-size: var(--fs-table, 10.8px); border-bottom: 1px solid #F3ECE2; }
        .summary-table tr:last-child td { border-bottom: none; }
        .summary-table .s-lbl { color: #5C4D43; }
        .summary-table .s-val { text-align: right; font-weight: 700; color: var(--tkb-text); white-space: nowrap; }
        .summary-table tr.s-total td { border-top: 1.5px solid var(--tkb-gold); font-weight: 800; color: var(--tkb-text); }
        .summary-table tr.s-sisa-lunas td { background: #ECFDF5; color: #059669; font-weight: 800; font-size: var(--fs-sisa, 12px); border-top: 1px solid #A7F3D0; }
        .summary-table tr.s-sisa-belum td { background: #FEF2F2; color: #DC2626; font-weight: 800; font-size: var(--fs-sisa, 12px); border-top: 1px solid #FECACA; }

        .sig-block { margin-top: var(--sig-mt, 22px); width: var(--sig-w, 185px); text-align: center; }
        .sig-date { font-size: var(--fs-small, 9.8px); color: #4A3B32; }
        .sig-space { height: var(--sig-h, 46px); }
        .sig-name { border-top: 1.2px solid var(--tkb-text); padding-top: 5px; font-size: var(--fs-body, 11px); font-weight: 800; color: var(--tkb-text); }
        .sig-company { font-size: var(--fs-small, 9.5px); color: var(--tkb-muted); margin-top: 1px; }

        /* FOOTER BAR */
        .inv-footer {
            margin-top: auto;
            background: var(--tkb-footer-bg);
            border-top: 2px solid var(--tkb-gold);
            padding: var(--footer-pad, 9px 16px);
            padding-left: var(--pad-x, 8.5mm);
            padding-right: var(--pad-x, 8.5mm);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: var(--fs-footer, 9.2px);
            color: #5C4D43;
        }

        /* 6 PRESETS */
        .invoice-sheet.paper-a4.orient-portrait {
            --sheet-w: 210mm; --sheet-h: 297mm; --pad-x: 8.5mm; --pad-bot: 8mm;
            --header-pad: 18px 22px; --logo-size: 36px; --fs-brand: 18px;
            --fs-company: 10.5px; --fs-tagline: 9.2px; --fs-title: 23px;
            --fs-invno: 10.5px; --fs-status: 9px; --sec-gap: 16px; --card-gap: 14px; --card-pad: 13px 15px;
            --fs-label: 9px; --fs-body: 11px; --fs-customer: 14px; --fs-small: 9.5px;
            --th-pad: 10px 12px; --td-pad: 10px 12px; --fs-table: 10.8px;
            --sum-pad: 7px 13px; --fs-sisa: 12px; --sig-mt: 22px; --sig-h: 46px; --sig-w: 185px;
            --footer-pad: 9px 16px; --fs-footer: 9.2px; --rek-lbl-w: 54px; --rek-sep-w: 10px;
        }
        .invoice-sheet.paper-a4.orient-landscape {
            --sheet-w: 297mm; --sheet-h: 210mm; --pad-x: 9mm; --pad-bot: 6.5mm;
            --header-pad: 13px 20px; --logo-size: 32px; --fs-brand: 17px;
            --fs-company: 9.8px; --fs-tagline: 8.8px; --fs-title: 21px;
            --fs-invno: 10px; --fs-status: 8.5px; --sec-gap: 11px; --card-gap: 12px; --card-pad: 10px 14px;
            --fs-label: 8.5px; --fs-body: 10.2px; --fs-customer: 13px; --fs-small: 8.8px;
            --th-pad: 8px 10px; --td-pad: 7.5px 10px; --fs-table: 10px;
            --sum-pad: 5.5px 11px; --fs-sisa: 11.2px; --sig-mt: 12px; --sig-h: 28px; --sig-w: 170px;
            --footer-pad: 7px 14px; --fs-footer: 8.8px; --rek-lbl-w: 48px; --rek-sep-w: 9px;
        }
        .invoice-sheet.paper-a5.orient-portrait {
            --sheet-w: 148mm; --sheet-h: 210mm; --pad-x: 6mm; --pad-bot: 5.5mm;
            --header-pad: 12px 15px; --logo-size: 26px; --fs-brand: 14px;
            --fs-company: 8.2px; --fs-tagline: 7.2px; --fs-title: 16.5px;
            --fs-invno: 8.5px; --fs-status: 7.2px; --header-accent: 3px;
            --sec-gap: 10px; --card-gap: 9px; --card-pad: 9px 11px;
            --fs-label: 7.5px; --fs-body: 8.8px; --fs-customer: 10.8px; --fs-small: 7.5px;
            --th-pad: 7px 8px; --td-pad: 6.5px 8px; --fs-table: 8.5px;
            --sum-pad: 5px 9px; --fs-sisa: 9.5px; --sig-mt: 14px; --sig-h: 30px; --sig-w: 135px;
            --footer-pad: 6px 11px; --fs-footer: 7.3px; --rek-lbl-w: 40px; --rek-sep-w: 8px;
        }
        .invoice-sheet.paper-a5.orient-landscape {
            --sheet-w: 210mm; --sheet-h: 148mm; --pad-x: 6.5mm; --pad-bot: 4.5mm;
            --header-pad: 9px 14px; --logo-size: 24px; --fs-brand: 13px;
            --fs-company: 7.8px; --fs-tagline: 6.8px; --fs-title: 15px;
            --fs-invno: 8px; --fs-status: 7px; --header-accent: 3px;
            --sec-gap: 8px; --card-gap: 9px; --card-pad: 7px 10px;
            --fs-label: 7px; --fs-body: 8.2px; --fs-customer: 10px; --fs-small: 7px;
            --th-pad: 5.5px 7px; --td-pad: 5px 7px; --fs-table: 8px;
            --sum-pad: 4px 8px; --fs-sisa: 9px; --sig-mt: 8px; --sig-h: 18px; --sig-w: 125px;
            --footer-pad: 5px 10px; --fs-footer: 7px; --rek-lbl-w: 38px; --rek-sep-w: 8px;
        }
        .invoice-sheet.paper-a6.orient-portrait {
            --sheet-w: 105mm; --sheet-h: 148mm; --pad-x: 4mm; --pad-bot: 3.5mm;
            --header-pad: 8px 10px; --logo-size: 18px; --logo-gap: 6px; --fs-brand: 10px;
            --fs-company: 6px; --fs-tagline: 5.5px; --fs-title: 12px;
            --fs-invno: 6.5px; --fs-status: 5.5px; --header-accent: 2.5px;
            --pill-mt: 4px; --pill-pad: 2.5px 7px; --status-mt: 4px; --status-pad: 2px 7px;
            --sec-gap: 6.5px; --card-gap: 6px; --card-pad: 6px 7.5px; --kicker-mb: 4px;
            --fs-label: 5.8px; --fs-body: 6.6px; --fs-customer: 8px; --fs-small: 5.6px;
            --th-pad: 4.5px 5.5px; --td-pad: 4.5px 5.5px; --fs-table: 6.4px;
            --sum-pad: 3.2px 6px; --fs-sisa: 7.2px; --sig-mt: 9px; --sig-h: 18px; --sig-w: 95px;
            --footer-pad: 4.5px 7px; --fs-footer: 5.4px; --rek-lbl-w: 32px; --rek-sep-w: 7px;
        }
        .invoice-sheet.paper-a6.orient-landscape {
            --sheet-w: 148mm; --sheet-h: 105mm; --pad-x: 4mm; --pad-bot: 3mm;
            --header-pad: 6.5px 10px; --logo-size: 17px; --logo-gap: 6px; --fs-brand: 9.5px;
            --fs-company: 5.8px; --fs-tagline: 5.2px; --fs-title: 11px;
            --fs-invno: 6.2px; --fs-status: 5.2px; --header-accent: 2px;
            --pill-mt: 3px; --pill-pad: 2px 6px; --status-mt: 3px; --status-pad: 1.5px 6px;
            --sec-gap: 5px; --card-gap: 6px; --card-pad: 5px 7px; --kicker-mb: 3px;
            --fs-label: 5.5px; --fs-body: 6.2px; --fs-customer: 7.5px; --fs-small: 5.2px;
            --th-pad: 3.5px 5px; --td-pad: 3.5px 5px; --fs-table: 6px;
            --sum-pad: 2.6px 5.5px; --fs-sisa: 6.8px; --sig-mt: 6px; --sig-h: 12px; --sig-w: 90px;
            --footer-pad: 3.5px 7px; --fs-footer: 5.2px; --rek-lbl-w: 30px; --rek-sep-w: 7px;
        }

        /* MODE FOTOCOPY (COPY / HITAM-PUTIH) */
        .invoice-sheet.is-copy {
            --tkb-dark: #2B2B2B;
            --tkb-gold: #666666;
            --tkb-gold-light: #D4D4D4;
            --tkb-cream: #F5F5F5;
            --tkb-footer-bg: #F2F2F2;
            --tkb-border: #CFCFCF;
            --tkb-text: #1A1A1A;
            --tkb-muted: #555555;
            filter: grayscale(100%) contrast(1.06);
        }
        .invoice-sheet.is-copy .inv-header { background: #2B2B2B; border-bottom-color: #666666; }
        .invoice-sheet.is-copy .hdr-logo { filter: grayscale(100%) contrast(1.1); }
        .invoice-sheet.is-copy .hdr-company { color: #D4D4D4; }
        .invoice-sheet.is-copy .hdr-tagline { color: #CCCCCC; }
        .invoice-sheet.is-copy .hdr-no-box { border-color: #888888; background: #3D3D3D; color: #F0F0F0; }
        .invoice-sheet.is-copy .card-kicker { color: #333333; }
        .invoice-sheet.is-copy .items-table thead tr { background: #2B2B2B; border-bottom-color: #666666; }
        .invoice-sheet.is-copy .items-table th { color: #FFFFFF; }
        .invoice-sheet.is-copy .payment-title { color: #222222; }
        .invoice-sheet.is-copy .summary-table tr.s-sisa-lunas td,
        .invoice-sheet.is-copy .summary-table tr.s-sisa-belum td { background: #EAEAEA; color: #1A1A1A; border-top-color: #BDBDBD; }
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
            .inv-header, .info-grid, .info-card, .items-table tbody tr, .bottom-grid, .payment-card, .summary-card, .sig-block, .inv-footer {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            .items-box { overflow: visible !important; }
            .items-table thead { display: table-header-group !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar-wrap no-print">
        <div class="toolbar-inner">
            <div class="toolbar-brand">
                <img src="{{ asset('images/LogoTKB.png') }}" alt="Logo TKB">
                <div>
                    <span class="toolbar-brand-title">TOKABE.ID &bull; Invoice Telkomsel</span>
                    <span class="toolbar-brand-sub" id="format-indicator">Format: A4 &bull; Portrait</span>
                </div>
            </div>
            <div class="toolbar-controls">
                <div class="control-group">
                    <span class="control-label">Kertas</span>
                    <button type="button" class="seg-btn active" data-paper="a4">A4</button>
                    <button type="button" class="seg-btn" data-paper="a5">A5</button>
                    <button type="button" class="seg-btn" data-paper="a6">A6</button>
                </div>
                <div class="control-group">
                    <span class="control-label">Orientasi</span>
                    <button type="button" class="seg-btn active" data-orient="portrait">Portrait</button>
                    <button type="button" class="seg-btn" data-orient="landscape">Landscape</button>
                </div>
            </div>
            <div class="toolbar-actions">
                <button type="button" id="btn-print" class="action-btn btn-print">Cetak (Print)</button>
                <a href="{{ $pdfBaseUrl }}?paper=a4&orientation=portrait&type={{ urlencode($watermarkType) }}" id="btn-download-pdf" class="action-btn btn-pdf">Download PDF</a>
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
                                +62 811-5239-999<br>
                                Komplek Setiabudi Point No. D-10, Kel. Tanjung Sari, Medan 20132
                            </div>
                        </div>

                        <div class="hdr-right">
                            <h1 class="hdr-title">INVOICE</h1>
                            <div class="hdr-no-box">NO. {{ $penjualan->nomor_invoice }}</div>
                        </div>
                    </div>

                    <div class="sheet-body">
                        {{-- INFO CARDS --}}
                        <div class="info-grid">
                            <div class="info-card">
                                <div class="card-kicker">KEPADA YTH.</div>
                                <div class="customer-name">{{ $penjualan->customer }}</div>
                                @if(!empty($penjualan->bill_to_address))
                                    <div class="info-line">{!! nl2br(e($penjualan->bill_to_address)) !!}</div>
                                @else
                                    <div class="info-line">Telepon: {{ $penjualan->no_telepon }}</div>
                                @endif
                                @if(!empty($penjualan->npwp))
                                    <div class="info-line" style="margin-top: 4px;">NPWP: <strong>{{ $penjualan->npwp }}</strong></div>
                                @endif
                            </div>

                            <div class="info-card">
                                <div class="card-kicker">INFORMASI TRANSAKSI &amp; DOKUMEN</div>
                                <div class="meta-row">
                                    <span class="k">Invoice Date</span>
                                    <span class="v">{{ $invoiceDate }}</span>
                                </div>
                                <div class="meta-row">
                                    <span class="k">Delivery Date</span>
                                    <span class="v">{{ $deliveryDate }}</span>
                                </div>
                                <div class="meta-row">
                                    <span class="k">NO PO</span>
                                    <span class="v">{{ $penjualan->no_po ?: '-' }}</span>
                                </div>
                                <div class="meta-row">
                                    <span class="k">NO BAST</span>
                                    <span class="v">{{ $penjualan->no_bast ?: '-' }}</span>
                                </div>
                                @if(!empty($penjualan->reference_buyer))
                                <div class="meta-row">
                                    <span class="k">Reference / Buyer</span>
                                    <span class="v">{{ $penjualan->reference_buyer }}</span>
                                </div>
                                @endif
                                <div class="meta-row">
                                    <span class="k">Pembayaran</span>
                                    <span class="v">{{ $penjualan->jenis_pembayaran ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- ITEMS TABLE --}}
                        <div class="items-box">
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th style="width: 6%;" class="t-center">#</th>
                                        <th style="width: 46%;">DESKRIPSI BARANG / LAYANAN</th>
                                        <th style="width: 17%;" class="t-right">HARGA</th>
                                        <th style="width: 13%;" class="t-center">QTY</th>
                                        <th style="width: 18%;" class="t-right">JUMLAH</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($items as $index => $item)
                                        <tr>
                                            <td class="t-center">{{ $index + 1 }}</td>
                                            <td>{!! nl2br(e($item->deskripsi_item)) !!}</td>
                                            <td class="t-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                            <td class="t-center">{{ $item->qty }} {{ $item->satuan ?? '' }}</td>
                                            <td class="t-right t-bold">Rp {{ number_format($item->jumlah_harga, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="t-center" style="color: #8C7A6E; padding: 16px;">
                                                <em>(Tidak ada rincian item pada invoice ini)</em>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- PAYMENT INFO & SUMMARY --}}
                        <div class="bottom-grid">
                            <div>
                                <div class="payment-card">
                                    <div class="payment-title">MOHON TRANSFER KE :</div>
                                    <table class="rek-table">
                                        <tr>
                                            <td class="rek-lbl">BANK</td>
                                            <td class="rek-sep">:</td>
                                            <td class="rek-val">{{ $rekBank ?: '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="rek-lbl">A / N</td>
                                            <td class="rek-sep">:</td>
                                            <td class="rek-val">{{ $rekAn ?: '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="rek-lbl">No REK</td>
                                            <td class="rek-sep">:</td>
                                            <td class="rek-val">{{ $rekNo ?: '-' }}</td>
                                        </tr>
                                    </table>
                                    <div class="payment-note">
                                        Pembayaran mohon ditransfer ke rekening resmi yang tertera pada invoice.
                                    </div>
                                </div>

                                <div class="sig-block">
                                    <div class="sig-date">Medan, {{ $invoiceDate }}</div>
                                    <div class="sig-space"></div>
                                    <div class="sig-name">{{ $adminName }}</div>
                                    <div class="sig-company">PT. Total Karya Berkah</div>
                                </div>
                            </div>

                            <div class="summary-card">
                                <table class="summary-table">
                                    <tr>
                                        <td class="s-lbl">Total Harga (Gross)</td>
                                        <td class="s-val">Rp {{ number_format($grossAmount, 0, ',', '.') }}</td>
                                    </tr>
                                    @if ($vatAmount > 0)
                                    <tr>
                                        <td class="s-lbl">PPN / VAT ({{ $ppnPct }}%)</td>
                                        <td class="s-val">+ Rp {{ number_format($vatAmount, 0, ',', '.') }}</td>
                                    </tr>
                                    @endif
                                    <tr class="s-total">
                                        <td>Total Pembayaran (Net)</td>
                                        <td class="t-right">Rp {{ number_format($netAmount, 0, ',', '.') }}</td>
                                    </tr>
                                    @if (!empty($penjualan->dp) && (float)$penjualan->dp > 0)
                                    <tr>
                                        <td class="s-lbl">DP / Panjar</td>
                                        <td class="s-val">- Rp {{ number_format($penjualan->dp, 0, ',', '.') }}</td>
                                    </tr>
                                    @endif
                                    <tr class="{{ $isLunas ? 's-sisa-lunas' : 's-sisa-belum' }}">
                                        <td>Sisa Pembayaran</td>
                                        <td class="t-right">Rp {{ $sisaDisplay }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FOOTER BAR --}}
                <div class="inv-footer">
                    <div>info@tokabe.id</div>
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
