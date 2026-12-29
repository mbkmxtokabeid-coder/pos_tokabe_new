<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>SPL - {{ $spl->nomor_spl ?? 'Surat Penawaran Lokasi' }}</title>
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
        $pdfBaseUrl = route('spl.pdf', ['id' => $spl->id]);
        $kepadaLines = preg_split('/\r\n|\r|\n/', trim((string) $spl->kepada_yth));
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
            --tkb-footer-bg: #F4FAF6;
            --tkb-text: #162A20;
            --tkb-muted: #3D5448;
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
        .btn-back { background: rgba(255, 255, 255, 0.12); color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.35); }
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
        .spl-sheet {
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
        .sheet-content { position: relative; z-index: 1; flex: 1 1 auto; display: flex; flex-direction: column; }
        .sheet-body { padding: 0 var(--pad-x, 12mm) var(--pad-bot, 10mm); }

        /* HEADER BANNER (SERAGAM INVOICE UMUM) */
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
        .hdr-left { flex: 1 1 62%; }
        .hdr-brand { display: flex; align-items: center; gap: var(--logo-gap, 10px); margin-bottom: var(--brand-mb, 6px); }
        .hdr-logo {
            background: #FFFFFF; border-radius: 50%; padding: 0; border: none; width: var(--logo-size, 36px); height: var(--logo-size, 36px); border-radius: 50%; }
        .hdr-brand-name { font-size: var(--fs-brand, 18px); font-weight: 800; letter-spacing: 0.8px; color: #FFFFFF; }
        .hdr-company { font-size: var(--fs-company, 10.5px); font-weight: 700; color: var(--tkb-gold-light); letter-spacing: 0.7px; text-transform: uppercase; }
        .hdr-tagline { font-size: var(--fs-tagline, 9.2px); color: #D1F2DF; margin-top: 3px; line-height: 1.38; }
        .hdr-right { flex: 0 0 auto; text-align: right; }
        .hdr-title { margin: 0; font-size: var(--fs-title, 22px); font-weight: 800; letter-spacing: 1.6px; color: #FFFFFF; line-height: 1.1; }
        .hdr-sub-title { font-size: var(--fs-subtitle, 9.2px); font-weight: 600; color: var(--tkb-gold-light); letter-spacing: 0.5px; margin-top: 2px; text-transform: uppercase; }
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

        /* SURAT META (TANGGAL KANAN, NOMOR & HAL KIRI) */
        .spl-date-right {
            margin-top: var(--sec-gap, 16px);
            text-align: right;
            font-size: var(--fs-body, 11px);
        }
        .spl-meta-table {
            border-collapse: collapse;
            margin-top: 2px;
            font-size: var(--fs-body, 11px);
        }
        .spl-meta-table td {
            padding: 1.5px 0;
            vertical-align: top;
        }
        .spl-meta-table td.m-lbl { width: 64px; }
        .spl-meta-table td.m-sep { width: 14px; text-align: center; }

        /* KEPADA YTH */
        .spl-kepada {
            margin-top: var(--sec-gap, 16px);
            font-size: var(--fs-body, 11px);
            line-height: 1.48;
        }
        .spl-kepada .k-bold { font-weight: 700; }

        /* RICH TEXT CONTENT & TABLE */
        .spl-rich-content {
            margin-top: var(--sec-gap, 14px);
            font-size: var(--fs-body, 11px);
            line-height: 1.52;
            text-align: justify;
        }
        .spl-rich-content p {
            margin: 0 0 10px 0;
        }
        .spl-rich-content figure.table {
            margin: 12px 0;
            width: 100%;
        }
        .spl-rich-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: var(--fs-table, 9.6px);
            text-align: center;
        }
        .spl-rich-content table thead {
            display: table-header-group;
        }
        .spl-rich-content table th,
        .spl-rich-content table td {
            border: 1px solid #1E293B;
            padding: var(--td-pad, 4.5px 6px);
            vertical-align: middle;
            word-wrap: break-word;
            overflow-wrap: break-word;
            text-align: center;
        }
        .spl-rich-content table thead th,
        .spl-rich-content table tr:first-child th {
            background-color: #9BC2E6;
            font-weight: 700;
            color: #0F172A;
        }
        .spl-rich-content table tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        /* TANDA TANGAN (KIRI BAWAH) */
        .sig-section {
            margin-top: var(--sig-mt, 26px);
            display: flex;
            justify-content: flex-start;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .sig-box {
            min-width: var(--sig-w, 200px);
            text-align: left;
        }
        .sig-closing {
            font-size: var(--fs-body, 11px);
            color: var(--tkb-text);
        }
        .sig-space {
            height: var(--sig-h, 58px);
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding: 4px 0;
        }
        .sig-stamp {
            max-height: var(--stamp-h, 46px);
            width: auto;
            object-fit: contain;
            opacity: 0.92;
        }
        .sig-name {
            display: inline-block;
            border-bottom: 1.2px solid var(--tkb-text);
            padding-bottom: 1.5px;
            font-size: var(--fs-body, 11px);
            font-weight: 800;
            color: var(--tkb-text);
        }
        .sig-jabatan {
            font-size: var(--fs-small, 10px);
            color: var(--tkb-muted);
            margin-top: 3px;
            font-weight: 600;
        }

        /* FOOTER BAR (TENGAH, SERAGAM INVOICE) */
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
        .spl-sheet.paper-a4.orient-portrait {
            --sheet-w: 210mm; --sheet-h: 297mm; --pad-x: 12mm; --pad-bot: 10mm;
            --header-pad: 18px 22px; --logo-size: 36px; --fs-brand: 18px;
            --fs-company: 10.5px; --fs-tagline: 9.2px; --fs-title: 22px; --fs-subtitle: 9.2px;
            --fs-invno: 10.5px; --header-accent: 4px;
            --sec-gap: 15px; --fs-body: 11px; --fs-table: 9.4px; --fs-small: 10px;
            --td-pad: 4.5px 6px; --sig-mt: 26px; --sig-h: 58px; --sig-w: 205px;
            --footer-pad: 9px 16px; --fs-footer: 9.2px;
        }
        .spl-sheet.paper-a4.orient-landscape {
            --sheet-w: 297mm; --sheet-h: 210mm; --pad-x: 12mm; --pad-bot: 7mm;
            --header-pad: 13px 20px; --logo-size: 32px; --fs-brand: 17px;
            --fs-company: 9.8px; --fs-tagline: 8.8px; --fs-title: 20px; --fs-subtitle: 8.8px;
            --fs-invno: 10px; --header-accent: 3.5px;
            --sec-gap: 11px; --fs-body: 10.2px; --fs-table: 9.2px; --fs-small: 9.2px;
            --td-pad: 4px 6px; --sig-mt: 18px; --sig-h: 42px; --sig-w: 195px;
            --footer-pad: 7px 14px; --fs-footer: 8.8px;
        }
        .spl-sheet.paper-a5.orient-portrait {
            --sheet-w: 148mm; --sheet-h: 210mm; --pad-x: 8mm; --pad-bot: 6mm;
            --header-pad: 12px 15px; --logo-size: 26px; --fs-brand: 14px;
            --fs-company: 8.2px; --fs-tagline: 7.2px; --fs-title: 16px; --fs-subtitle: 7.5px;
            --fs-invno: 8.5px; --header-accent: 3px;
            --sec-gap: 10px; --fs-body: 8.6px; --fs-table: 7.4px; --fs-small: 7.8px;
            --td-pad: 3px 4.5px; --sig-mt: 18px; --sig-h: 36px; --sig-w: 155px;
            --footer-pad: 6px 11px; --fs-footer: 7.3px;
        }
        .spl-sheet.paper-a5.orient-landscape {
            --sheet-w: 210mm; --sheet-h: 148mm; --pad-x: 8mm; --pad-bot: 5mm;
            --header-pad: 9px 14px; --logo-size: 24px; --fs-brand: 13px;
            --fs-company: 7.8px; --fs-tagline: 6.8px; --fs-title: 14.5px; --fs-subtitle: 7px;
            --fs-invno: 8px; --header-accent: 3px;
            --sec-gap: 8px; --fs-body: 8px; --fs-table: 7.2px; --fs-small: 7.2px;
            --td-pad: 2.8px 4.5px; --sig-mt: 14px; --sig-h: 28px; --sig-w: 145px;
            --footer-pad: 5px 10px; --fs-footer: 7px;
        }
        .spl-sheet.paper-a6.orient-portrait {
            --sheet-w: 105mm; --sheet-h: 148mm; --pad-x: 5mm; --pad-bot: 4mm;
            --header-pad: 8px 10px; --logo-size: 18px; --logo-gap: 6px; --fs-brand: 10px;
            --fs-company: 6px; --fs-tagline: 5.5px; --fs-title: 11.5px; --fs-subtitle: 5.8px;
            --fs-invno: 6.5px; --header-accent: 2.5px;
            --pill-mt: 4px; --pill-pad: 2.5px 7px;
            --sec-gap: 7px; --fs-body: 6.4px; --fs-table: 5.5px; --fs-small: 5.8px;
            --td-pad: 2px 3px; --sig-mt: 12px; --sig-h: 22px; --sig-w: 115px;
            --footer-pad: 4.5px 7px; --fs-footer: 5.4px;
        }
        .spl-sheet.paper-a6.orient-landscape {
            --sheet-w: 148mm; --sheet-h: 105mm; --pad-x: 5mm; --pad-bot: 3mm;
            --header-pad: 6px 10px; --logo-size: 16px; --logo-gap: 6px; --fs-brand: 9.2px;
            --fs-company: 5.6px; --fs-tagline: 5px; --fs-title: 10px; --fs-subtitle: 5.2px;
            --fs-invno: 6px; --header-accent: 2px;
            --pill-mt: 3px; --pill-pad: 2px 6px;
            --sec-gap: 5px; --fs-body: 5.8px; --fs-table: 5.2px; --fs-small: 5.2px;
            --td-pad: 1.8px 3px; --sig-mt: 8px; --sig-h: 16px; --sig-w: 105px;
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
            .spl-sheet {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                min-height: calc(var(--print-h, 297mm) - 2mm) !important;
                height: auto !important;
                overflow: visible !important;
            }
            .inv-header, .spl-kepada, .spl-rich-content table tr, .sig-section, .inv-footer {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            .spl-rich-content table thead {
                display: table-header-group !important;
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
                    <span class="toolbar-brand-title">TOKABE.ID &bull; Pratinjau SPL</span>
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
            <div class="spl-sheet paper-a4 orient-portrait" id="spl-sheet">
                <div class="sheet-content">
                    {{-- HEADER BANNER (SERAGAM INVOICE UMUM) --}}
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
                            <h1 class="hdr-title">SPL</h1>
                            <div class="hdr-sub-title">Surat Penawaran Lokasi</div>
                        </div>
                    </div>

                    <div class="sheet-body">
                        {{-- TANGGAL DI KANAN --}}
                        <div class="spl-date-right">
                            Medan, {{ $tanggalIndo }}
                        </div>

                        {{-- NOMOR & HAL DI KIRI --}}
                        <table class="spl-meta-table">
                            <tr>
                                <td class="m-lbl">Nomor</td>
                                <td class="m-sep">:</td>
                                <td>{{ $spl->nomor_spl }}</td>
                            </tr>
                            <tr>
                                <td class="m-lbl">Hal</td>
                                <td class="m-sep">:</td>
                                <td>{{ $spl->hal }}</td>
                            </tr>
                        </table>

                        {{-- KEPADA YTH --}}
                        <div class="spl-kepada">
                            <div>Kepada Yth,</div>
                            @foreach($kepadaLines as $idx => $line)
                                <div class="{{ ($idx < 2 && strtolower(trim($line)) !== 'ditempat' && strtolower(trim($line)) !== 'di tempat') ? 'k-bold' : '' }}">
                                    {{ $line }}
                                </div>
                            @endforeach
                        </div>

                        {{-- ISI SURAT & TABEL LOKASI (RICH TEXT) --}}
                        <div class="spl-rich-content">
                            {!! $spl->isi_surat !!}
                        </div>

                        {{-- TANDA TANGAN (KIRI BAWAH) --}}
                        @if(!empty($signerName))
                        <div class="sig-section">
                            <div class="sig-box">
                                <div class="sig-closing">Hormat kami,</div>
                                <div class="sig-space">
                                    <img src="{{ asset('images/stempel-tkb.jpg') }}" alt="Stempel PT Total Karya Berkah" class="sig-stamp">
                                </div>
                                <div class="sig-name">{{ $signerName }}</div>
                                @if(!empty($signerPosition))
                                    <div class="sig-jabatan">{{ $signerPosition }}</div>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- FOOTER BAR (TENGAH, SERAGAM INVOICE) --}}
                <div class="inv-footer">
                    <div>PT. Total Karya Berkah &mdash; Member of KADIN INDONESIA</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const sheet = document.getElementById('spl-sheet');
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
                sheet.className = `spl-sheet paper-${currentPaper} orient-${currentOrient}`;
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
