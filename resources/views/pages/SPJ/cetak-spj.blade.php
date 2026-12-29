<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Cetak SPJ Tokabe - {{ $spj->nomor_spj ?? '' }}</title>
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
        .spj-sheet {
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

        /* HEADER BANNER (INVOICE UMUM / TELKOMSEL) */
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
        .hdr-title { margin: 0; font-size: var(--fs-title, 22px); font-weight: 800; letter-spacing: 1.6px; color: #FFFFFF; line-height: 1.1; }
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

        /* SPJ TITLE */
        .spj-doc-heading {
            text-align: center;
            margin-top: var(--sec-gap, 18px);
            margin-bottom: var(--sec-gap-sm, 12px);
        }
        .spj-doc-heading h2 {
            margin: 0;
            font-size: var(--fs-doc-title, 15px);
            font-weight: 800;
            letter-spacing: 0.8px;
            color: var(--tkb-dark);
            text-transform: uppercase;
            display: inline-block;
            padding-bottom: 4px;
            border-bottom: 2px solid var(--tkb-gold);
        }

        /* SPJ DATA TABLE */
        .spj-table-wrap {
            border: 1px solid var(--tkb-border);
            border-radius: 8px;
            overflow: hidden;
            background: #FFFFFF;
        }
        .spj-table {
            width: 100%;
            border-collapse: collapse;
        }
        .spj-table tr:nth-child(even) {
            background: var(--tkb-cream);
        }
        .spj-table td {
            padding: var(--td-pad, 8px 12px);
            font-size: var(--fs-table, 11px);
            border-bottom: 1px solid #D6E6DC;
            vertical-align: top;
            line-height: 1.45;
        }
        .spj-table tr:last-child td {
            border-bottom: none;
        }
        .spj-table td.lbl-col {
            width: 34%;
            font-weight: 700;
            color: #3D5448;
        }
        .spj-table td.sep-col {
            width: 3%;
            text-align: center;
            font-weight: 700;
            color: #536B5E;
        }
        .spj-table td.val-col {
            width: 63%;
            font-weight: 600;
            color: var(--tkb-text);
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: var(--fs-small, 9.5px);
            font-weight: 700;
            letter-spacing: 0.4px;
        }
        .status-terbayar {
            background: #ECFDF5;
            color: #059669;
            border: 1px solid #A7F3D0;
        }
        .status-belum {
            background: #FEF2F2;
            color: #DC2626;
            border: 1px solid #FECACA;
        }

        /* SIGNATURE BLOCK (KURIR / PETUGAS) */
        .sig-section {
            margin-top: var(--sig-mt, 26px);
            display: flex;
            justify-content: flex-end;
            align-items: flex-end;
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
            font-size: var(--fs-small, 9.5px);
            color: var(--tkb-muted);
            margin-top: 1px;
        }

        /* FOOTER BAR (INVOICE UMUM / TELKOMSEL) */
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
        .spj-sheet.paper-a4.orient-portrait {
            --sheet-w: 210mm; --sheet-h: 297mm; --pad-x: 12mm; --pad-bot: 10mm;
            --header-pad: 18px 22px; --logo-size: 36px; --fs-brand: 18px;
            --fs-company: 10.5px; --fs-tagline: 9.2px; --fs-title: 22px; --fs-subtitle: 9.5px;
            --fs-invno: 10.5px; --header-accent: 4px;
            --sec-gap: 18px; --sec-gap-sm: 12px; --fs-doc-title: 15px;
            --fs-body: 11px; --fs-table: 11px; --fs-small: 9.8px; --td-pad: 8px 12px;
            --sig-mt: 28px; --sig-h: 54px; --sig-w: 205px;
            --footer-pad: 9px 16px; --fs-footer: 9.2px;
        }
        .spj-sheet.paper-a4.orient-landscape {
            --sheet-w: 297mm; --sheet-h: 210mm; --pad-x: 12mm; --pad-bot: 7mm;
            --header-pad: 13px 20px; --logo-size: 32px; --fs-brand: 17px;
            --fs-company: 9.8px; --fs-tagline: 8.8px; --fs-title: 20px; --fs-subtitle: 8.8px;
            --fs-invno: 10px; --header-accent: 3.5px;
            --sec-gap: 11px; --sec-gap-sm: 8px; --fs-doc-title: 13.5px;
            --fs-body: 10px; --fs-table: 10px; --fs-small: 9px; --td-pad: 5.5px 10px;
            --sig-mt: 14px; --sig-h: 34px; --sig-w: 190px;
            --footer-pad: 7px 14px; --fs-footer: 8.8px;
        }
        .spj-sheet.paper-a5.orient-portrait {
            --sheet-w: 148mm; --sheet-h: 210mm; --pad-x: 8mm; --pad-bot: 6mm;
            --header-pad: 12px 15px; --logo-size: 26px; --fs-brand: 14px;
            --fs-company: 8.2px; --fs-tagline: 7.2px; --fs-title: 16px; --fs-subtitle: 7.5px;
            --fs-invno: 8.5px; --header-accent: 3px;
            --sec-gap: 10px; --sec-gap-sm: 8px; --fs-doc-title: 11.5px;
            --fs-body: 8.6px; --fs-table: 8.5px; --fs-small: 7.8px; --td-pad: 5.5px 9px;
            --sig-mt: 16px; --sig-h: 34px; --sig-w: 150px;
            --footer-pad: 6px 11px; --fs-footer: 7.3px;
        }
        .spj-sheet.paper-a5.orient-landscape {
            --sheet-w: 210mm; --sheet-h: 148mm; --pad-x: 8mm; --pad-bot: 5mm;
            --header-pad: 9px 14px; --logo-size: 24px; --fs-brand: 13px;
            --fs-company: 7.8px; --fs-tagline: 6.8px; --fs-title: 14.5px; --fs-subtitle: 7px;
            --fs-invno: 8px; --header-accent: 3px;
            --sec-gap: 7px; --sec-gap-sm: 6px; --fs-doc-title: 10.5px;
            --fs-body: 8px; --fs-table: 7.8px; --fs-small: 7px; --td-pad: 4px 8px;
            --sig-mt: 10px; --sig-h: 22px; --sig-w: 145px;
            --footer-pad: 5px 10px; --fs-footer: 7px;
        }
        .spj-sheet.paper-a6.orient-portrait {
            --sheet-w: 105mm; --sheet-h: 148mm; --pad-x: 5mm; --pad-bot: 4mm;
            --header-pad: 8px 10px; --logo-size: 18px; --logo-gap: 6px; --fs-brand: 10px;
            --fs-company: 6px; --fs-tagline: 5.5px; --fs-title: 11.5px; --fs-subtitle: 5.8px;
            --fs-invno: 6.5px; --header-accent: 2.5px;
            --pill-mt: 4px; --pill-pad: 2.5px 7px;
            --sec-gap: 7px; --sec-gap-sm: 5px; --fs-doc-title: 8.5px;
            --fs-body: 6.4px; --fs-table: 6.4px; --fs-small: 5.8px; --td-pad: 3.5px 6px;
            --sig-mt: 10px; --sig-h: 20px; --sig-w: 110px;
            --footer-pad: 4.5px 7px; --fs-footer: 5.4px;
        }
        .spj-sheet.paper-a6.orient-landscape {
            --sheet-w: 148mm; --sheet-h: 105mm; --pad-x: 5mm; --pad-bot: 3mm;
            --header-pad: 6px 10px; --logo-size: 16px; --logo-gap: 6px; --fs-brand: 9.2px;
            --fs-company: 5.6px; --fs-tagline: 5px; --fs-title: 10px; --fs-subtitle: 5.2px;
            --fs-invno: 6px; --header-accent: 2px;
            --pill-mt: 3px; --pill-pad: 2px 6px;
            --sec-gap: 5px; --sec-gap-sm: 4px; --fs-doc-title: 7.8px;
            --fs-body: 5.8px; --fs-table: 5.6px; --fs-small: 5.2px; --td-pad: 2.5px 5.5px;
            --sig-mt: 7px; --sig-h: 14px; --sig-w: 105px;
            --footer-pad: 3.5px 7px; --fs-footer: 5px;
        }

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
            .spj-sheet {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                min-height: calc(var(--print-h, 297mm) - 2mm) !important;
                height: auto !important;
                overflow: visible !important;
            }
            .inv-header, .spj-doc-heading, .spj-table tr, .sig-section, .inv-footer {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar-wrap no-print">
        <div class="toolbar-inner">
            <div class="toolbar-brand">
                <img src="{{ asset('images/LogoTKB.png') }}" alt="Logo TKB">
                <div class="toolbar-brand-text">
                    <span class="toolbar-brand-title">TOKABE.ID &bull; Pratinjau SPJ</span>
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
            <div class="spj-sheet paper-a4 orient-portrait" id="spj-sheet">
                <div class="sheet-content">
                    {{-- HEADER BANNER (INVOICE UMUM / TELKOMSEL) --}}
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
                            <h1 class="hdr-title">SPJ</h1>
                            <div class="hdr-sub-title">Surat Perintah Jalan</div>
                        </div>
                    </div>

                    <div class="sheet-body">
                        <div class="spj-doc-heading">
                            <h2>SPJ (Surat Perintah Jalan)</h2>
                        </div>

                        <div class="spj-table-wrap">
                            <table class="spj-table">
                                <tr>
                                    <td class="lbl-col">SPJ</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{{ $spj->perusahaan }}</td>
                                </tr>
                                <tr>
                                    <td class="lbl-col">Tanggal</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{{ $current_date }}</td>
                                </tr>
                                <tr>
                                    <td class="lbl-col">Nomor SPJ</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{{ $spj->nomor_spj }}</td>
                                </tr>
                                <tr>
                                    <td class="lbl-col">Nama Pemberi Tugas</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{{ $spj->nama_pemberi_tugas }}</td>
                                </tr>
                                <tr>
                                    <td class="lbl-col">Nama Kurir/Petugas</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{{ $spj->nama_kurir }}</td>
                                </tr>
                                <tr>
                                    <td class="lbl-col">Tanggal Tugas</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{{ $spj->tanggal_tugas }}</td>
                                </tr>
                                <tr>
                                    <td class="lbl-col">Waktu Berangkat</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{{ $spj->waktu_berangkat !== '-' ? $spj->waktu_berangkat . ' WIB' : '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="lbl-col">Tujuan</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{{ $spj->tujuan }}</td>
                                </tr>
                                <tr>
                                    <td class="lbl-col">Biaya Bahan Bakar</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">Rp. {{ $spj->biaya_bahan_bakar }}</td>
                                </tr>
                                <tr>
                                    <td class="lbl-col">Jarak Tempuh</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{{ $spj->jarak_tempuh }} Km</td>
                                </tr>
                                <tr>
                                    <td class="lbl-col">Deskripsi Barang</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{!! nl2br(e($spj->deskripsi_barang ?: '-')) !!}</td>
                                </tr>
                                <tr>
                                    <td class="lbl-col">Deskripsi Tugas</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{!! nl2br(e($spj->deskripsi_tugas ?: '-')) !!}</td>
                                </tr>
                                @if(!empty($spj->keterangan_tambahan))
                                <tr>
                                    <td class="lbl-col">Keterangan Tambahan</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{!! nl2br(e($spj->keterangan_tambahan)) !!}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td class="lbl-col">Jam Kembali</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">{{ $spj->jam_kembali !== '-' ? $spj->jam_kembali . ' WIB' : '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="lbl-col">Status</td>
                                    <td class="sep-col">:</td>
                                    <td class="val-col">
                                        @php $isTerbayar = strtolower(trim($spj->status ?? '')) === 'terbayar'; @endphp
                                        <span class="status-badge {{ $isTerbayar ? 'status-terbayar' : 'status-belum' }}">
                                            {{ $spj->status }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        {{-- TANDA TANGAN KURIR / PETUGAS --}}
                        <div class="sig-section">
                            <div class="sig-box">
                                <div class="sig-date">Medan, {{ $currentDateIndo ?? $current_date }}</div>
                                <div class="sig-role">Kurir / Petugas</div>
                                <div class="sig-space"></div>
                                <div class="sig-name">&nbsp;</div>
                                <div class="sig-company">PT. Total Karya Berkah</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FOOTER BAR (INVOICE UMUM / TELKOMSEL) --}}
                <div class="inv-footer">
                    <div>PT. Total Karya Berkah &mdash; Member of KADIN INDONESIA</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const sheet = document.getElementById('spj-sheet');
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
                sheet.className = `spj-sheet paper-${currentPaper} orient-${currentOrient}`;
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
