<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Cetak Massal {{ count($sheets) }} Invoice ({{ strtoupper($type) }}) - Tokabe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="author" content="PT. Total Karya Berkah" />

    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/LogoTKB.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @php
        $watermarkType = strtolower($type ?? 'asli');
        $isCopy = $watermarkType === 'copy';
    @endphp

    <style id="dynamic-page-style">
        @page {
            size: 210mm 297mm;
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
        .btn-print {
            background: #FFFFFF;
            color: #008F40;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
        }
        .btn-print:hover { background: #FFFFFF; transform: translateY(-1px); }

        /* ================= PREVIEW STAGE ================= */
        .preview-stage {
            width: 100%;
            padding: 20px 10px 44px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
        }
        .sheet-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            page-break-after: always;
            break-after: page;
        }
        .sheet-wrap:last-child {
            page-break-after: auto;
            break-after: auto;
        }
        .sheet-meta-bar {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11.5px;
            font-weight: 600;
            color: #3D5448;
            margin-bottom: 6px;
            padding: 0 2px;
        }
        .sheet-meta-bar a {
            color: #007534;
            text-decoration: none;
            font-weight: 700;
        }

        /* ================= INVOICE SHEET (IDENTIK DENGAN downloadTKB) ================= */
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
        .sheet-body { padding: 0 var(--pad-x, 8.5mm) var(--pad-bot, 8mm); }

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
        .sheet-content {
            position: relative;
            z-index: 1;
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
        .hdr-left { flex: 1 1 60%; position: relative; z-index: 1; }
        .hdr-brand { display: flex; align-items: center; gap: var(--logo-gap, 10px); margin-bottom: var(--brand-mb, 6px); }
        .hdr-logo {
            background: #FFFFFF; border-radius: 50%; padding: 0; border: none; width: var(--logo-size, 36px); height: var(--logo-size, 36px); border-radius: 50%; object-fit: cover; flex-shrink: 0; }
        .hdr-brand-name { font-size: var(--fs-brand, 18px); font-weight: 800; letter-spacing: 0.8px; color: #FFFFFF; }
        .hdr-company { font-size: var(--fs-company, 10.5px); font-weight: 700; color: var(--tkb-gold-light); letter-spacing: 0.7px; text-transform: uppercase; }
        .hdr-tagline { font-size: var(--fs-tagline, 9.2px); color: #D1F2DF; margin-top: 3px; line-height: 1.38; }
        .hdr-right { flex: 0 0 auto; text-align: right; position: relative; z-index: 1; }
        .hdr-title { margin: 0; font-size: var(--fs-title, 23px); font-weight: 800; letter-spacing: 2px; color: #FFFFFF; line-height: 1.1; }
        .hdr-subtitle { font-size: var(--fs-tagline, 9.2px); color: var(--tkb-gold-light); margin-top: 2px; }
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
            letter-spacing: 0.4px;
        }

        /* INFO CARDS */
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: var(--card-gap, 14px); margin-top: var(--sec-gap, 16px); }
        .info-card { background: var(--tkb-cream); border: 1px solid var(--tkb-border); border-radius: 8px; padding: var(--card-pad, 13px 15px); }
        .card-kicker {
            font-size: var(--fs-label, 9px);
            font-weight: 700;
            color: #007534;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding-bottom: 5px;
            margin-bottom: var(--kicker-mb, 8px);
            border-bottom: 1px solid #D6E6DC;
        }
        .customer-name { font-size: var(--fs-customer, 14px); font-weight: 800; color: var(--tkb-text); margin-bottom: 3px; }
        .info-line { font-size: var(--fs-body, 11px); color: #3D5448; margin: 2px 0; }
        .meta-row { display: flex; justify-content: space-between; align-items: baseline; gap: 8px; font-size: var(--fs-body, 11px); margin-bottom: 3px; }
        .meta-row .k { color: var(--tkb-muted); }
        .meta-row .v { font-weight: 700; color: var(--tkb-text); text-align: right; }

        /* ITEMS TABLE */
        .items-box { margin-top: var(--sec-gap, 16px); border: 1px solid var(--tkb-border); border-radius: 8px; overflow: hidden; background: #FFFFFF; }
        .items-table { width: 100%; border-collapse: collapse; }
        .items-table thead tr { background: var(--tkb-dark); border-bottom: 2.5px solid var(--tkb-gold); }
        .items-table th {
            color: #FFFFFF;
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
            border-bottom: 1px solid #E5EFE9;
            vertical-align: top;
        }
        .items-table tbody tr:last-child td { border-bottom: none; }
        .item-name { font-weight: 700; color: var(--tkb-text); }
        .item-desc { font-size: var(--fs-small, 9.5px); color: var(--tkb-muted); margin-top: 2px; }
        .t-center { text-align: center !important; }
        .t-right { text-align: right !important; }
        .t-bold { font-weight: 700; }

        /* BOTTOM GRID */
        .bottom-grid { display: grid; grid-template-columns: 1.12fr 0.88fr; gap: var(--card-gap, 14px); margin-top: var(--sec-gap, 16px); align-items: start; }
        .payment-card { background: var(--tkb-cream); border: 1px solid var(--tkb-border); border-left: 3.5px solid var(--tkb-gold); border-radius: 7px; padding: var(--card-pad, 13px 15px); }
        .payment-title { font-size: var(--fs-label, 9px); font-weight: 800; color: #B91C1C; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 5px; }
        .payment-rek { font-size: var(--fs-body, 11px); font-weight: 700; color: var(--tkb-text); line-height: 1.48; }
        .rek-table { width: 100%; border-collapse: collapse; }
        .rek-table td { padding: 1.5px 0; font-size: var(--fs-body, 11px); color: var(--tkb-text); vertical-align: top; line-height: 1.4; }
        .rek-table td.rek-lbl { width: var(--rek-lbl-w, 54px); font-weight: 700; color: #3D5448; white-space: nowrap; }
        .rek-table td.rek-sep { width: var(--rek-sep-w, 10px); font-weight: 700; color: #3D5448; text-align: center; }
        .rek-table td.rek-val { font-weight: 800; color: var(--tkb-text); }
        .payment-note { font-size: var(--fs-small, 9.5px); font-style: italic; color: var(--tkb-muted); margin-top: 7px; line-height: 1.42; }

        /* SUMMARY CARD */
        .summary-card { border: 1px solid var(--tkb-border); border-radius: 8px; overflow: hidden; background: #FFFFFF; }
        .summary-table { width: 100%; border-collapse: collapse; }
        .summary-table td { padding: var(--sum-pad, 7px 13px); font-size: var(--fs-table, 10.8px); border-bottom: 1px solid #E5EFE9; }
        .summary-table tr:last-child td { border-bottom: none; }
        .summary-table .s-lbl { color: #3D5448; }
        .summary-table .s-val { text-align: right; font-weight: 700; color: var(--tkb-text); white-space: nowrap; }
        .summary-table tr.s-total td { border-top: 1.5px solid var(--tkb-gold); font-weight: 800; color: var(--tkb-text); }
        .summary-table tr.s-sisa-lunas td { background: #ECFDF5; color: #059669; font-weight: 800; font-size: var(--fs-sisa, 12px); border-top: 1px solid #A7F3D0; }
        .summary-table tr.s-sisa-belum td { background: #FEF2F2; color: #DC2626; font-weight: 800; font-size: var(--fs-sisa, 12px); border-top: 1px solid #FECACA; }

        /* SIGNATURE */
        .sig-block { margin-top: var(--sig-mt, 22px); width: var(--sig-w, 185px); text-align: center; }
        .sig-date { font-size: var(--fs-small, 9.8px); color: #3D5448; }
        .sig-space { height: var(--sig-h, 46px); }
        .sig-name { border-top: 1.2px solid var(--tkb-text); padding-top: 5px; font-size: var(--fs-body, 11px); font-weight: 800; color: var(--tkb-text); }
        .sig-company { font-size: var(--fs-small, 9.5px); color: var(--tkb-muted); margin-top: 1px; }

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

        /* 6 PRESET UKURAN & ORIENTASI */
        .invoice-sheet.paper-a4.orient-portrait {
            --sheet-w: 210mm; --sheet-h: 297mm;
            --pad-top: 8mm; --pad-x: 8.5mm; --pad-bot: 8mm;
            --header-pad: 18px 22px; --logo-size: 36px; --fs-brand: 18px;
            --fs-company: 10.5px; --fs-tagline: 9.2px; --fs-title: 23px;
            --fs-invno: 10.5px; --fs-status: 9px;
            --sec-gap: 16px; --card-gap: 14px; --card-pad: 13px 15px;
            --fs-label: 9px; --fs-body: 11px; --fs-customer: 14px; --fs-small: 9.5px;
            --th-pad: 10px 12px; --td-pad: 10px 12px; --fs-table: 10.8px;
            --sum-pad: 7px 13px; --fs-sisa: 12px;
            --sig-mt: 22px; --sig-h: 46px; --sig-w: 185px;
            --footer-pad: 9px 16px; --fs-footer: 9.2px; --fs-wm: 108px;
        }
        .invoice-sheet.paper-a4.orient-landscape {
            --sheet-w: 297mm; --sheet-h: 210mm;
            --pad-top: 6.5mm; --pad-x: 9mm; --pad-bot: 6.5mm;
            --header-pad: 13px 20px; --logo-size: 32px; --fs-brand: 17px;
            --fs-company: 9.8px; --fs-tagline: 8.8px; --fs-title: 21px;
            --fs-invno: 10px; --fs-status: 8.5px;
            --sec-gap: 11px; --card-gap: 12px; --card-pad: 10px 14px;
            --fs-label: 8.5px; --fs-body: 10.2px; --fs-customer: 13px; --fs-small: 8.8px;
            --th-pad: 8px 10px; --td-pad: 7.5px 10px; --fs-table: 10px;
            --sum-pad: 5.5px 11px; --fs-sisa: 11.2px;
            --sig-mt: 12px; --sig-h: 28px; --sig-w: 170px;
            --footer-pad: 7px 14px; --fs-footer: 8.8px; --fs-wm: 96px;
        }
        .invoice-sheet.paper-a5.orient-portrait {
            --sheet-w: 148mm; --sheet-h: 210mm;
            --pad-top: 5.5mm; --pad-x: 6mm; --pad-bot: 5.5mm;
            --header-pad: 12px 15px; --logo-size: 26px; --fs-brand: 14px;
            --fs-company: 8.2px; --fs-tagline: 7.2px; --fs-title: 16.5px;
            --fs-invno: 8.5px; --fs-status: 7.2px; --header-accent: 3px;
            --sec-gap: 10px; --card-gap: 9px; --card-pad: 9px 11px;
            --fs-label: 7.5px; --fs-body: 8.8px; --fs-customer: 10.8px; --fs-small: 7.5px;
            --th-pad: 7px 8px; --td-pad: 6.5px 8px; --fs-table: 8.5px;
            --sum-pad: 5px 9px; --fs-sisa: 9.5px;
            --sig-mt: 14px; --sig-h: 30px; --sig-w: 135px;
            --footer-pad: 6px 11px; --fs-footer: 7.3px; --fs-wm: 72px;
        }
        .invoice-sheet.paper-a5.orient-landscape {
            --sheet-w: 210mm; --sheet-h: 148mm;
            --pad-top: 4.5mm; --pad-x: 6.5mm; --pad-bot: 4.5mm;
            --header-pad: 9px 14px; --logo-size: 24px; --fs-brand: 13px;
            --fs-company: 7.8px; --fs-tagline: 6.8px; --fs-title: 15px;
            --fs-invno: 8px; --fs-status: 7px; --header-accent: 3px;
            --sec-gap: 8px; --card-gap: 9px; --card-pad: 7px 10px;
            --fs-label: 7px; --fs-body: 8.2px; --fs-customer: 10px; --fs-small: 7px;
            --th-pad: 5.5px 7px; --td-pad: 5px 7px; --fs-table: 8px;
            --sum-pad: 4px 8px; --fs-sisa: 9px;
            --sig-mt: 8px; --sig-h: 18px; --sig-w: 125px;
            --footer-pad: 5px 10px; --fs-footer: 7px; --fs-wm: 64px;
        }
        .invoice-sheet.paper-a6.orient-portrait {
            --sheet-w: 105mm; --sheet-h: 148mm;
            --pad-top: 3.5mm; --pad-x: 4mm; --pad-bot: 3.5mm;
            --header-pad: 8px 10px; --logo-size: 18px; --logo-gap: 6px; --fs-brand: 10px;
            --fs-company: 6px; --fs-tagline: 5.5px; --fs-title: 12px;
            --fs-invno: 6.5px; --fs-status: 5.5px; --header-accent: 2.5px;
            --pill-mt: 4px; --pill-pad: 2.5px 7px;
            --sec-gap: 6.5px; --card-gap: 6px; --card-pad: 6px 7.5px; --kicker-mb: 4px;
            --fs-label: 5.8px; --fs-body: 6.6px; --fs-customer: 8px; --fs-small: 5.6px;
            --th-pad: 4.5px 5.5px; --td-pad: 4.5px 5.5px; --fs-table: 6.4px;
            --sum-pad: 3.2px 6px; --fs-sisa: 7.2px;
            --sig-mt: 9px; --sig-h: 18px; --sig-w: 95px;
            --footer-pad: 4.5px 7px; --fs-footer: 5.4px; --fs-wm: 46px;
            --rek-lbl-w: 32px; --rek-sep-w: 7px;
        }
        .invoice-sheet.paper-a6.orient-landscape {
            --sheet-w: 148mm; --sheet-h: 105mm;
            --pad-top: 3mm; --pad-x: 4mm; --pad-bot: 3mm;
            --header-pad: 6.5px 10px; --logo-size: 17px; --logo-gap: 6px; --fs-brand: 9.5px;
            --fs-company: 5.8px; --fs-tagline: 5.2px; --fs-title: 11px;
            --fs-invno: 6.2px; --fs-status: 5.2px; --header-accent: 2px;
            --pill-mt: 3px; --pill-pad: 2px 6px;
            --sec-gap: 5px; --card-gap: 6px; --card-pad: 5px 7px; --kicker-mb: 3px;
            --fs-label: 5.5px; --fs-body: 6.2px; --fs-customer: 7.5px; --fs-small: 5.2px;
            --th-pad: 3.5px 5px; --td-pad: 3.5px 5px; --fs-table: 6px;
            --sum-pad: 2.6px 5.5px; --fs-sisa: 6.8px;
            --sig-mt: 6px; --sig-h: 12px; --sig-w: 90px;
            --footer-pad: 3.5px 7px; --fs-footer: 5.2px; --fs-wm: 42px;
            --rek-lbl-w: 30px; --rek-sep-w: 7px;
        }

        /* MODE COPY (HITAM-PUTIH) */
        .invoice-sheet.is-copy {
            --tkb-dark: #2B2B2B;
            --tkb-dark-2: #3D3D3D;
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
        .invoice-sheet.is-copy .inv-header::after { display: none; }
        .invoice-sheet.is-copy .hdr-company, .invoice-sheet.is-copy .hdr-subtitle { color: #D4D4D4; }
        .invoice-sheet.is-copy .hdr-tagline { color: #CCCCCC; }
        .invoice-sheet.is-copy .hdr-no-box { border-color: #888888; background: #3D3D3D; color: #F0F0F0; }
        .invoice-sheet.is-copy .card-kicker { color: #333333; }
        .invoice-sheet.is-copy .items-table thead tr { background: #2B2B2B; border-bottom-color: #666666; }
        .invoice-sheet.is-copy .items-table th { color: #FFFFFF; }
        .invoice-sheet.is-copy .payment-title { color: #222222; }
        .invoice-sheet.is-copy .summary-table tr.s-sisa-lunas td,
        .invoice-sheet.is-copy .summary-table tr.s-sisa-belum td { background: #EAEAEA; color: #1A1A1A; border-top-color: #BDBDBD; }
        .invoice-sheet.is-copy .sheet-watermark { color: rgba(0, 0, 0, 0.09); }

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
            }
            .sheet-wrap {
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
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
                <div class="toolbar-brand-text">
                    <span class="toolbar-brand-title">TOKABE.ID &bull; Cetak Massal ({{ count($sheets) }} Invoice)</span>
                    <span class="toolbar-brand-sub" id="format-indicator">Format: A4 &bull; Portrait &bull; {{ strtoupper($watermarkType) }}</span>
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
                    <span>Cetak Semua ({{ count($sheets) }})</span>
                </button>
            </div>
        </div>
    </div>

    <div class="preview-stage">
        @foreach($sheets as $idx => $s)
            @php
                $penjualan = $s['penjualan'];
                $penjualan_barang = $s['penjualan_barang'];
                $barang = $s['barang'];
                $hargaMod = $s['hargaMod'];
                $jumlahHarga = $s['jumlahHarga'];
                $norek = $s['norek'];
                $sisaBayarMod = $s['sisaBayarMod'];
                $formatTanggal = $s['formatTanggal'];
                $admin = $s['admin'];

                $katSettings = optional($penjualan->kategoriInvoice)->template_settings ?? [];
                $judulInv = !empty($katSettings['judul_invoice']) ? $katSettings['judul_invoice'] : 'INVOICE';
                $subjudulInv = $katSettings['subjudul_invoice'] ?? '';
                $labelPenerima = !empty($katSettings['label_penerima']) ? $katSettings['label_penerima'] : 'KEPADA YTH.';
                $showNpwp = isset($katSettings['tampilkan_npwp']) ? (bool)$katSettings['tampilkan_npwp'] : true;
                $catatanKaki = $katSettings['catatan_kaki'] ?? '';

                $isLunas = strtolower(trim($penjualan->status ?? '')) === 'lunas';

                $rekBank = '';
                $rekAn = '';
                $rekNo = '';
                if (!empty($norek)) {
                    $parts = array_map('trim', explode('|', $norek));
                    $rekBank = $parts[0] ?? '';
                    if (isset($parts[1])) {
                        $rekAn = trim(preg_replace('/^A\s*\/\s*N\s*:\s*/i', '', $parts[1]));
                    }
                    if (isset($parts[2])) {
                        $rekNo = trim(preg_replace('/^No\.?\s*Rek\.?\s*:\s*/i', '', $parts[2]));
                    }
                }

                $sisaDisplay = ($isLunas && ($penjualan->sisa_pembayaran ?? 0) == 0)
                    ? '0'
                    : ($sisaBayarMod ?? number_format($penjualan->sisa_pembayaran ?? 0, 0, ',', '.'));

                $layananLabel = !empty($penjualan->layanan) ? $penjualan->layanan : 'Reguler';
                $pengantaranLabel = !empty($penjualan->pengantaran) ? $penjualan->pengantaran : 'Ambil di Tempat';
                $biayaExpress = ($layananLabel === 'Express' && !empty($penjualan->biaya_express)) ? (float)$penjualan->biaya_express : 0;
                $biayaOngkir = ($pengantaranLabel === 'Dikirim' && !empty($penjualan->ongkir)) ? (float)$penjualan->ongkir : 0;
                $hasBiayaExpress = $biayaExpress > 0;
                $hasOngkir = $biayaOngkir > 0;
                $alamatPengiriman = ($pengantaranLabel === 'Dikirim' && !empty($penjualan->alamat_pengiriman)) ? trim($penjualan->alamat_pengiriman) : '';

                $hasPpn = !empty($penjualan->ppn) && (float)$penjualan->ppn > 0;
                $hasDiskon = !empty($penjualan->diskon) && (float)$penjualan->diskon > 0;
                $hasPotongan = !empty($penjualan->potongan) && (float)$penjualan->potongan > 0;
                $hasPph = !empty($penjualan->pph) && (float)$penjualan->pph > 0;

                $autoPpnNominal = 0;
                $autoPpnPersen = 0;
                if (!$hasPpn && !$hasDiskon && !$hasPotongan && !$hasPph && !$hasBiayaExpress && !$hasOngkir && $penjualan->total_pembayaran > $penjualan->total_harga && $penjualan->total_harga > 0) {
                    $autoPpnNominal = $penjualan->total_pembayaran - $penjualan->total_harga;
                    $autoPpnPersen = round(($autoPpnNominal / $penjualan->total_harga) * 100);
                    $hasPpn = true;
                }
            @endphp

            <div class="sheet-wrap">
                <div class="sheet-meta-bar no-print">
                    <span>Invoice {{ $idx + 1 }} dari {{ count($sheets) }} &mdash; {{ $penjualan->nomor_invoice }} ({{ $penjualan->customer }})</span>
                    <a href="{{ $s['singlePrintUrl'] }}" target="_blank">Buka Satuan &rarr;</a>
                </div>

                <div class="invoice-sheet paper-a4 orient-portrait {{ $isCopy ? 'is-copy' : '' }}">
                    @if(!empty($watermarkType) && $watermarkType !== 'none')
                        <div class="sheet-watermark">{{ strtoupper($watermarkType) }}</div>
                    @endif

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
                                    +62 811-5239-999<br>
                                    Komplek Setiabudi Point No. D-10, Kel. Tanjung Sari, Medan 20132<br>
                                    totalkaryaberkah@gmail.com | info@tokabe.id
                                </div>
                            </div>

                            <div class="hdr-right">
                                <h1 class="hdr-title">{{ strtoupper($judulInv) }}</h1>
                                @if(!empty($subjudulInv))
                                    <div class="hdr-subtitle">{{ $subjudulInv }}</div>
                                @endif
                                <div class="hdr-no-box">NO. {{ $penjualan->nomor_invoice }}</div>
                            </div>
                        </div>

                        <div class="sheet-body">
                            <div class="info-grid">
                                <div class="info-card">
                                    <div class="card-kicker">{{ strtoupper($labelPenerima) }}</div>
                                    <div class="customer-name">{{ $penjualan->customer }}</div>
                                    @if(!empty($penjualan->perusahaan) && $penjualan->perusahaan !== '-')
                                        <div class="info-line">Perusahaan: <strong>{{ $penjualan->perusahaan }}</strong></div>
                                    @endif
                                    <div class="info-line">Telepon: {{ $penjualan->no_telepon }}</div>
                                    @if($showNpwp && !empty($penjualan->npwp))
                                        <div class="info-line">NPWP: <strong>{{ $penjualan->npwp }}</strong></div>
                                    @endif
                                </div>

                                <div class="info-card">
                                    <div class="card-kicker">INFORMASI TRANSAKSI</div>
                                    <div class="meta-row">
                                        <span class="k">Tanggal</span>
                                        <span class="v">{{ $formatTanggal }}</span>
                                    </div>
                                    <div class="meta-row">
                                        <span class="k">Pembayaran</span>
                                        <span class="v">{{ $penjualan->jenis_pembayaran ?? '-' }}</span>
                                    </div>
                                    <div class="meta-row">
                                        <span class="k">Layanan</span>
                                        <span class="v">{{ $layananLabel }}</span>
                                    </div>
                                    <div class="meta-row">
                                        <span class="k">Pengantaran</span>
                                        <span class="v">{{ $pengantaranLabel }}</span>
                                    </div>
                                    @if(!empty($penjualan->no_faktur_pajak))
                                    <div class="meta-row">
                                        <span class="k">No. Faktur Pajak</span>
                                        <span class="v">{{ $penjualan->no_faktur_pajak }}</span>
                                    </div>
                                    @endif
                                    @if(!empty($alamatPengiriman))
                                    <div style="margin-top: 6px; padding-top: 6px; border-top: 1px dashed var(--tkb-border); text-align: left;">
                                        <div style="color: var(--tkb-muted); font-weight: 500; margin-bottom: 3px;">Alamat Pengiriman:</div>
                                        <div style="color: var(--tkb-text); font-weight: 600; line-height: 1.45; white-space: pre-line;">{{ $alamatPengiriman }}</div>
                                    </div>
                                    @endif
                                </div>
                            </div>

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
                                        @forelse ($penjualan_barang as $index => $jual)
                                            @php
                                                $product = (isset($barang[$index]) && count($barang[$index]) > 0) ? $barang[$index]->first() : null;
                                                $namaBarang = $product ? $product->jenis_barang : '';
                                                $hargaFormatted = isset($hargaMod[$index]) ? $hargaMod[$index] : number_format($jual->harga, 0, ',', '.');
                                                $jumlahFormatted = isset($jumlahHarga[$index]) ? $jumlahHarga[$index] : number_format($jual->jumlah_harga, 0, ',', '.');
                                            @endphp
                                            <tr>
                                                <td class="t-center">{{ $index + 1 }}</td>
                                                <td>
                                                    @if(!empty($namaBarang))
                                                        <div class="item-name">{{ $namaBarang }}</div>
                                                    @endif
                                                    @if(!empty($jual->deskripsi_item))
                                                        <div class="item-desc">{{ $jual->deskripsi_item }}</div>
                                                    @endif
                                                </td>
                                                <td class="t-right">Rp {{ $hargaFormatted }}</td>
                                                <td class="t-center">{{ $jual->qty }} {{ $jual->satuan ?? '' }}</td>
                                                <td class="t-right t-bold">Rp {{ $jumlahFormatted }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="t-center" style="color: #536B5E; padding: 16px;">
                                                    <em>(Tidak ada rincian item barang pada invoice ini)</em>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="bottom-grid">
                                <div>
                                    <div class="payment-card">
                                        <div class="payment-title">MOHON TRANSFER KE :</div>
                                        <div class="payment-rek">
                                            @if(!empty($rekBank) || !empty($rekAn) || !empty($rekNo))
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
                                            @else
                                                Pembayaran melalui kasir / rekening resmi PT. Total Karya Berkah.
                                            @endif
                                        </div>
                                        <div class="payment-note">
                                            @if(!empty($catatanKaki))
                                                {{ $catatanKaki }}
                                            @else
                                                Pembayaran mohon ditransfer ke rekening resmi yang tertera pada invoice.
                                            @endif
                                        </div>
                                    </div>

                                    <div class="sig-block">
                                        <div class="sig-date">Medan, {{ $formatTanggal }}</div>
                                        <div class="sig-space"></div>
                                        <div class="sig-name">{{ $admin }}</div>
                                        <div class="sig-company">PT. Total Karya Berkah</div>
                                    </div>
                                </div>

                                <div class="summary-card">
                                    <table class="summary-table">
                                        <tr>
                                            <td class="s-lbl">Total Harga</td>
                                            <td class="s-val">Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                                        </tr>
                                        @if ($hasDiskon)
                                        <tr>
                                            <td class="s-lbl">Diskon ({{ $penjualan->diskon }}%)</td>
                                            <td class="s-val">- Rp {{ number_format(($penjualan->diskon / 100) * $penjualan->total_harga, 0, ',', '.') }}</td>
                                        </tr>
                                        @endif
                                        @if ($hasPotongan)
                                        <tr>
                                            <td class="s-lbl">Spesial Diskon</td>
                                            <td class="s-val">- Rp {{ number_format($penjualan->potongan, 0, ',', '.') }}</td>
                                        </tr>
                                        @endif
                                        @if ($hasPpn)
                                        @php
                                            $ppnVal = !empty($penjualan->ppn) ? $penjualan->ppn : $autoPpnPersen;
                                            $ppnAmount = !empty($penjualan->ppn) ? (($penjualan->ppn / 100) * $penjualan->total_harga) : $autoPpnNominal;
                                            $isWapuPpn = $penjualan->is_wapu;
                                        @endphp
                                        <tr>
                                            <td class="s-lbl">PPN ({{ $ppnVal }}%){{ $isWapuPpn ? ' (WAPU ' . $penjualan->kode_ppn . ')' : '' }}</td>
                                            <td class="s-val">{{ $isWapuPpn ? 'Rp ' . number_format($ppnAmount, 0, ',', '.') . ' (Dipungut Pemungut)' : '+ Rp ' . number_format($ppnAmount, 0, ',', '.') }}</td>
                                        </tr>
                                        @endif
                                        @if ($hasPph)
                                        <tr>
                                            <td class="s-lbl">PPH ({{ $penjualan->pph }}%)</td>
                                            <td class="s-val">- Rp {{ number_format($penjualan->pph_nominal_calc, 0, ',', '.') }}</td>
                                        </tr>
                                        @endif
                                        @if ($hasBiayaExpress)
                                        <tr>
                                            <td class="s-lbl">Biaya Express</td>
                                            <td class="s-val">+ Rp {{ number_format($biayaExpress, 0, ',', '.') }}</td>
                                        </tr>
                                        @endif
                                        @if ($hasOngkir)
                                        <tr>
                                            <td class="s-lbl">Ongkir</td>
                                            <td class="s-val">+ Rp {{ number_format($biayaOngkir, 0, ',', '.') }}</td>
                                        </tr>
                                        @endif
                                        <tr class="s-total">
                                            <td>Total Pembayaran</td>
                                            <td class="t-right">Rp {{ number_format($penjualan->total_pembayaran, 0, ',', '.') }}</td>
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

                    <div class="inv-footer">
                        <div>PT. Total Karya Berkah &mdash; Member of KADIN INDONESIA</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        (function () {
            const sheets = document.querySelectorAll('.invoice-sheet');
            const pageStyle = document.getElementById('dynamic-page-style');
            const indicator = document.getElementById('format-indicator');
            const btnPrint = document.getElementById('btn-print');
            const watermarkType = @json(strtoupper($watermarkType));
            const isCopy = @json($isCopy);

            let currentPaper = 'a4';
            let currentOrient = 'portrait';

            const paperDims = {
                a4: { w: '210mm', h: '297mm' },
                a5: { w: '148mm', h: '210mm' },
                a6: { w: '105mm', h: '148mm' },
            };

            function updateFormat() {
                sheets.forEach((sheet) => {
                    sheet.className = `invoice-sheet paper-${currentPaper} orient-${currentOrient}${isCopy ? ' is-copy' : ''}`;
                });

                const dim = paperDims[currentPaper] || paperDims.a4;
                const printW = currentOrient === 'landscape' ? dim.h : dim.w;
                const printH = currentOrient === 'landscape' ? dim.w : dim.h;
                document.documentElement.style.setProperty('--print-w', printW);
                document.documentElement.style.setProperty('--print-h', printH);
                pageStyle.textContent = `@page { size: ${printW} ${printH}; margin: 0; }`;

                const orientLabel = currentOrient.charAt(0).toUpperCase() + currentOrient.slice(1);
                indicator.textContent = `Format: ${currentPaper.toUpperCase()} • ${orientLabel} • ${watermarkType}`;
            }

            document.querySelectorAll('[data-paper]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    currentPaper = btn.dataset.paper;
                    document.querySelectorAll('[data-paper]').forEach((b) => b.classList.toggle('active', b === btn));
                    updateFormat();
                });
            });

            document.querySelectorAll('[data-orient]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    currentOrient = btn.dataset.orient;
                    document.querySelectorAll('[data-orient]').forEach((b) => b.classList.toggle('active', b === btn));
                    updateFormat();
                });
            });

            btnPrint.addEventListener('click', () => window.print());
            updateFormat();
        })();
    </script>
</body>
</html>
