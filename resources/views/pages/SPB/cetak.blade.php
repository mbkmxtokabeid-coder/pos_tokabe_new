<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Cetak SPB Tokabe - {{ $spb->customer ?? 'Tokabe' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/LogoTKB.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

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
            --tkb-border: #D6E6DC;
            --tkb-text: #162A20;
            --tkb-muted: #536B5E;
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
        .spb-sheet {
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
        .sheet-content { position: relative; z-index: 1; flex: 1 1 auto; display: flex; flex-direction: column; }
        .sheet-body { padding: 0 var(--pad-x, 12mm) var(--pad-bot, 10mm); }

        /* HEADER BANNER (SERAGAM DENGAN INVOICE UMUM, TELKOMSEL & SPJ) */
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
        .hdr-title { margin: 0; font-size: var(--fs-title, 22px); font-weight: 800; letter-spacing: 1.4px; color: #FFFFFF; line-height: 1.1; }
        .hdr-sub-title { font-size: var(--fs-subtitle, 9.5px); font-weight: 600; color: var(--tkb-gold-light); letter-spacing: 0.6px; margin-top: 2px; text-transform: uppercase; }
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

        /* INFO RECIPIENT CARD */
        .info-card {
            margin-top: var(--sec-gap, 16px);
            background: var(--tkb-cream);
            border: 1px solid var(--tkb-border);
            border-radius: 8px;
            padding: var(--card-pad, 12px 15px);
        }
        .card-kicker {
            font-size: var(--fs-label, 9px);
            font-weight: 700;
            color: #007534;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding-bottom: 5px;
            margin-bottom: 8px;
            border-bottom: 1px solid #D6E6DC;
        }
        .meta-table { width: 100%; border-collapse: collapse; }
        .meta-table td {
            padding: 2.5px 0;
            font-size: var(--fs-body, 11px);
            vertical-align: top;
        }
        .meta-table td.m-lbl { width: 110px; font-weight: 700; color: #3D5448; white-space: nowrap; }
        .meta-table td.m-sep { width: 14px; text-align: center; font-weight: 700; color: #536B5E; }
        .meta-table td.m-val { font-weight: 600; color: var(--tkb-text); }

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
            color: #FFFFFF;
            font-size: var(--fs-label, 9px);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            padding: var(--th-pad, 9px 12px);
            text-align: left;
        }
        .items-table td {
            padding: var(--td-pad, 9px 12px);
            font-size: var(--fs-table, 10.8px);
            color: var(--tkb-text);
            border-bottom: 1px solid #E5EFE9;
            vertical-align: top;
        }
        .items-table tbody tr:last-child td { border-bottom: none; }
        .t-center { text-align: center !important; }

        .spb-note {
            margin-top: var(--sec-gap-sm, 12px);
            font-size: var(--fs-small, 10px);
            font-style: italic;
            color: var(--tkb-muted);
        }

        /* SIGNATURES */
        .sig-section {
            margin-top: var(--sig-mt, 28px);
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .sig-box {
            width: var(--sig-w, 200px);
            text-align: center;
        }
        .sig-date {
            font-size: var(--fs-small, 10px);
            color: var(--tkb-muted);
            margin-bottom: 2px;
        }
        .sig-role {
            font-size: var(--fs-small, 10px);
            font-weight: 700;
            color: var(--tkb-text);
        }
        .sig-space {
            height: var(--sig-h, 54px);
        }
        .sig-name {
            border-top: 1.2px solid var(--tkb-text);
            padding-top: 5px;
            font-size: var(--fs-body, 11px);
            font-weight: 800;
            color: var(--tkb-text);
        }
        .sig-company {
            font-size: var(--fs-small, 9.2px);
            color: var(--tkb-muted);
            margin-top: 2px;
        }

        /* FOOTER BAR (TENGAH, TANPA info@tokabe.id) */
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
        .spb-sheet.paper-a4.orient-portrait {
            --sheet-w: 210mm; --sheet-h: 297mm; --pad-x: 12mm; --pad-bot: 10mm;
            --header-pad: 18px 22px; --logo-size: 36px; --fs-brand: 18px;
            --fs-company: 10.5px; --fs-tagline: 9.2px; --fs-title: 22px; --fs-subtitle: 9.5px;
            --fs-invno: 10.5px; --header-accent: 4px;
            --sec-gap: 16px; --sec-gap-sm: 12px; --card-pad: 12px 15px;
            --fs-label: 9px; --fs-body: 11px; --fs-table: 10.8px; --fs-small: 9.8px;
            --th-pad: 9px 12px; --td-pad: 9px 12px;
            --sig-mt: 28px; --sig-h: 54px; --sig-w: 205px;
            --footer-pad: 9px 16px; --fs-footer: 9.2px;
        }
        .spb-sheet.paper-a4.orient-landscape {
            --sheet-w: 297mm; --sheet-h: 210mm; --pad-x: 12mm; --pad-bot: 7mm;
            --header-pad: 13px 20px; --logo-size: 32px; --fs-brand: 17px;
            --fs-company: 9.8px; --fs-tagline: 8.8px; --fs-title: 20px; --fs-subtitle: 8.8px;
            --fs-invno: 10px; --header-accent: 3.5px;
            --sec-gap: 11px; --sec-gap-sm: 8px; --card-pad: 9px 13px;
            --fs-label: 8.5px; --fs-body: 10px; --fs-table: 10px; --fs-small: 9px;
            --th-pad: 7px 10px; --td-pad: 7px 10px;
            --sig-mt: 16px; --sig-h: 34px; --sig-w: 190px;
            --footer-pad: 7px 14px; --fs-footer: 8.8px;
        }
        .spb-sheet.paper-a5.orient-portrait {
            --sheet-w: 148mm; --sheet-h: 210mm; --pad-x: 8mm; --pad-bot: 6mm;
            --header-pad: 12px 15px; --logo-size: 26px; --fs-brand: 14px;
            --fs-company: 8.2px; --fs-tagline: 7.2px; --fs-title: 16px; --fs-subtitle: 7.5px;
            --fs-invno: 8.5px; --header-accent: 3px;
            --sec-gap: 10px; --sec-gap-sm: 8px; --card-pad: 8px 11px;
            --fs-label: 7.5px; --fs-body: 8.6px; --fs-table: 8.5px; --fs-small: 7.8px;
            --th-pad: 6px 8px; --td-pad: 6px 8px;
            --sig-mt: 18px; --sig-h: 34px; --sig-w: 150px;
            --footer-pad: 6px 11px; --fs-footer: 7.3px;
        }
        .spb-sheet.paper-a5.orient-landscape {
            --sheet-w: 210mm; --sheet-h: 148mm; --pad-x: 8mm; --pad-bot: 5mm;
            --header-pad: 9px 14px; --logo-size: 24px; --fs-brand: 13px;
            --fs-company: 7.8px; --fs-tagline: 6.8px; --fs-title: 14.5px; --fs-subtitle: 7px;
            --fs-invno: 8px; --header-accent: 3px;
            --sec-gap: 8px; --sec-gap-sm: 6px; --card-pad: 7px 10px;
            --fs-label: 7px; --fs-body: 8px; --fs-table: 7.8px; --fs-small: 7px;
            --th-pad: 5px 7px; --td-pad: 5px 7px;
            --sig-mt: 12px; --sig-h: 22px; --sig-w: 145px;
            --footer-pad: 5px 10px; --fs-footer: 7px;
        }
        .spb-sheet.paper-a6.orient-portrait {
            --sheet-w: 105mm; --sheet-h: 148mm; --pad-x: 5mm; --pad-bot: 4mm;
            --header-pad: 8px 10px; --logo-size: 18px; --logo-gap: 6px; --fs-brand: 10px;
            --fs-company: 6px; --fs-tagline: 5.5px; --fs-title: 11.5px; --fs-subtitle: 5.8px;
            --fs-invno: 6.5px; --header-accent: 2.5px;
            --pill-mt: 4px; --pill-pad: 2.5px 7px;
            --sec-gap: 7px; --sec-gap-sm: 5px; --card-pad: 6px 8px;
            --fs-label: 5.8px; --fs-body: 6.4px; --fs-table: 6.4px; --fs-small: 5.8px;
            --th-pad: 4px 6px; --td-pad: 4px 6px;
            --sig-mt: 12px; --sig-h: 20px; --sig-w: 110px;
            --footer-pad: 4.5px 7px; --fs-footer: 5.4px;
        }
        .spb-sheet.paper-a6.orient-landscape {
            --sheet-w: 148mm; --sheet-h: 105mm; --pad-x: 5mm; --pad-bot: 3mm;
            --header-pad: 6px 10px; --logo-size: 16px; --logo-gap: 6px; --fs-brand: 9.2px;
            --fs-company: 5.6px; --fs-tagline: 5px; --fs-title: 10px; --fs-subtitle: 5.2px;
            --fs-invno: 6px; --header-accent: 2px;
            --pill-mt: 3px; --pill-pad: 2px 6px;
            --sec-gap: 5px; --sec-gap-sm: 4px; --card-pad: 5px 7px;
            --fs-label: 5.5px; --fs-body: 5.8px; --fs-table: 5.6px; --fs-small: 5.2px;
            --th-pad: 3px 5px; --td-pad: 3px 5px;
            --sig-mt: 8px; --sig-h: 14px; --sig-w: 105px;
            --footer-pad: 3.5px 7px; --fs-footer: 5px;
        }

        @media (max-width: 768px) {
            .toolbar-inner { flex-direction: column; align-items: stretch; gap: 8px; }
            .control-label { display: none; }
            .control-group { flex: 1 1 auto; justify-content: center; }
            .seg-btn { flex: 1 1 auto; text-align: center; }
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
            .spb-sheet {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                min-height: calc(var(--print-h, 297mm) - 2mm) !important;
                height: auto !important;
                overflow: visible !important;
            }
            .inv-header, .info-card, .items-table tbody tr, .sig-section, .inv-footer {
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
                    <span class="toolbar-brand-title">TOKABE.ID &bull; Pratinjau SPB</span>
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
            </div>
        </div>
    </div>

    <div class="preview-stage" id="preview-stage">
        <div class="preview-scaler" id="preview-scaler">
            <div class="spb-sheet paper-a4 orient-portrait" id="spb-sheet">
                <div class="sheet-content">
                    {{-- HEADER BANNER (SERAGAM) --}}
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
                            <h1 class="hdr-title">SPB</h1>
                            <div class="hdr-sub-title">Tanda Terima Barang</div>
                            @if(!empty($spb->nomor_spb))
                                <div class="hdr-no-box">NO. {{ $spb->nomor_spb }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="sheet-body">
                        {{-- PENERIMA --}}
                        <div class="info-card">
                            <div class="card-kicker">KEPADA YTH.</div>
                            <table class="meta-table">
                                <tr>
                                    <td class="m-lbl">Kepada</td>
                                    <td class="m-sep">:</td>
                                    <td class="m-val">
                                        {{ $spb->customer }}
                                        @if(!empty($spb->perusahaan) && $spb->perusahaan !== '-')
                                            &mdash; {{ $spb->perusahaan }}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="m-lbl">Alamat</td>
                                    <td class="m-sep">:</td>
                                    <td class="m-val">{!! nl2br(e($spb->alamat ?: '-')) !!}</td>
                                </tr>
                                <tr>
                                    <td class="m-lbl">No. Telp</td>
                                    <td class="m-sep">:</td>
                                    <td class="m-val">{{ $spb->nomor_telepon ?: '-' }}</td>
                                </tr>
                            </table>
                        </div>

                        {{-- TABEL BARANG --}}
                        <div class="items-box">
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th style="width: 7%;" class="t-center">NO</th>
                                        <th style="width: 48%;">DESKRIPSI</th>
                                        <th style="width: 17%;" class="t-center">QTY</th>
                                        <th style="width: 28%;" class="t-center">KETERANGAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($brg_spb as $index => $brg)
                                        @foreach ($barangs[$index] as $item)
                                            @php $nomor = $index + 1; @endphp
                                            <tr>
                                                <td class="t-center">{{ $nomor }}</td>
                                                <td>{{ $item->nama_kategori }} {{ $brg->deskripsi }}</td>
                                                <td class="t-center">{{ $brg->qty }} {{ $brg->satuan }}</td>
                                                <td class="t-center">{{ $brg->keterangan }}</td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="spb-note">
                            Dokumen-dokumen / barang-barang tersebut telah diterima dengan baik.
                        </div>

                        {{-- TANDA TANGAN --}}
                        <div class="sig-section">
                            <div class="sig-box">
                                <div class="sig-date">&nbsp;</div>
                                <div class="sig-role">Diterima Oleh</div>
                                <div class="sig-space"></div>
                                <div class="sig-name">( ...................................... )</div>
                                <div class="sig-company">Tanda Tangan &amp; Nama Lengkap</div>
                            </div>

                            <div class="sig-box">
                                <div class="sig-date">Medan, {{ $formatTanggal }}</div>
                                <div class="sig-role">Hormat Kami</div>
                                <div class="sig-space"></div>
                                @if(!empty($spb->nama_penandatangan))
                                    <div class="sig-name">{{ $spb->nama_penandatangan }}</div>
                                @elseif($spb->nama_spb == 1)
                                    <div class="sig-name">{{ auth()->user()->nama ?? 'Admin' }}</div>
                                @else
                                    <div class="sig-name">Oky Irawan</div>
                                @endif
                                <div class="sig-company">PT. Total Karya Berkah</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FOOTER BAR (TENGAH) --}}
                <div class="inv-footer">
                    <div>PT. Total Karya Berkah &mdash; Member of KADIN INDONESIA</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const sheet = document.getElementById('spb-sheet');
            const scaler = document.getElementById('preview-scaler');
            const stage = document.getElementById('preview-stage');
            const pageStyle = document.getElementById('dynamic-page-style');
            const indicator = document.getElementById('format-indicator');
            const btnPrint = document.getElementById('btn-print');

            let currentPaper = 'a4';
            let currentOrient = 'portrait';

            const paperDims = {
                a4: { w: '210mm', h: '297mm', nextTop: '8mm' },
                a5: { w: '148mm', h: '210mm', nextTop: '6mm' },
                a6: { w: '105mm', h: '148mm', nextTop: '4mm' },
            };

            function updateFormat() {
                sheet.className = `spb-sheet paper-${currentPaper} orient-${currentOrient}`;
                const dim = paperDims[currentPaper] || paperDims.a4;
                const printW = currentOrient === 'landscape' ? dim.h : dim.w;
                const printH = currentOrient === 'landscape' ? dim.w : dim.h;
                document.documentElement.style.setProperty('--print-w', printW);
                document.documentElement.style.setProperty('--print-h', printH);
                pageStyle.textContent = `@page { size: ${printW} ${printH}; margin: ${dim.nextTop} 0 0 0; } @page :first { margin: 0; }`;
                indicator.textContent = `Format: ${currentPaper.toUpperCase()} • ${currentOrient.charAt(0).toUpperCase() + currentOrient.slice(1)}`;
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
