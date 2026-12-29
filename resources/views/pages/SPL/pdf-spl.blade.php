<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>SPL - {{ $spl->nomor_spl ?? 'Surat Penawaran Lokasi' }}</title>
    @php
        $paperKey = ($paper ?? 'a4') . '-' . ($orientation ?? 'portrait');
        $presets = [
            'a4-portrait' => [
                'pagePadX' => '12mm', 'pagePadTop' => '8mm', 'pagePadBot' => '14mm', 'footerH' => '9.5mm',
                'headerPad' => '18px 22px', 'logoSize' => '36px', 'brandFont' => '18px',
                'companyFont' => '10.5px', 'taglineFont' => '9.2px', 'titleFont' => '22px', 'subTitleFont' => '9.2px',
                'invNoFont' => '10.5px', 'secGap' => '14px',
                'bodyFont' => '10.8px', 'tableFont' => '9.2px', 'smallFont' => '9.8px', 'tdPad' => '4px 5.5px',
                'sigMt' => '24px', 'sigH' => '54px', 'footerFont' => '9.2px',
            ],
            'a4-landscape' => [
                'pagePadX' => '12mm', 'pagePadTop' => '7mm', 'pagePadBot' => '12mm', 'footerH' => '8mm',
                'headerPad' => '13px 20px', 'logoSize' => '32px', 'brandFont' => '17px',
                'companyFont' => '9.8px', 'taglineFont' => '8.8px', 'titleFont' => '20px', 'subTitleFont' => '8.8px',
                'invNoFont' => '10px', 'secGap' => '11px',
                'bodyFont' => '10px', 'tableFont' => '9px', 'smallFont' => '9px', 'tdPad' => '3.5px 5.5px',
                'sigMt' => '18px', 'sigH' => '40px', 'footerFont' => '8.8px',
            ],
            'a5-portrait' => [
                'pagePadX' => '8mm', 'pagePadTop' => '6mm', 'pagePadBot' => '10mm', 'footerH' => '7mm',
                'headerPad' => '12px 15px', 'logoSize' => '26px', 'brandFont' => '14px',
                'companyFont' => '8.2px', 'taglineFont' => '7.2px', 'titleFont' => '16px', 'subTitleFont' => '7.5px',
                'invNoFont' => '8.5px', 'secGap' => '10px',
                'bodyFont' => '8.5px', 'tableFont' => '7.2px', 'smallFont' => '7.6px', 'tdPad' => '3px 4px',
                'sigMt' => '16px', 'sigH' => '34px', 'footerFont' => '7.3px',
            ],
            'a5-landscape' => [
                'pagePadX' => '8mm', 'pagePadTop' => '5mm', 'pagePadBot' => '9mm', 'footerH' => '6.5mm',
                'headerPad' => '9px 14px', 'logoSize' => '24px', 'brandFont' => '13px',
                'companyFont' => '7.8px', 'taglineFont' => '6.8px', 'titleFont' => '14.5px', 'subTitleFont' => '7px',
                'invNoFont' => '8px', 'secGap' => '8px',
                'bodyFont' => '8px', 'tableFont' => '7px', 'smallFont' => '7px', 'tdPad' => '2.5px 4px',
                'sigMt' => '12px', 'sigH' => '26px', 'footerFont' => '7px',
            ],
            'a6-portrait' => [
                'pagePadX' => '5mm', 'pagePadTop' => '4mm', 'pagePadBot' => '7.5mm', 'footerH' => '5.5mm',
                'headerPad' => '8px 10px', 'logoSize' => '18px', 'brandFont' => '10px',
                'companyFont' => '6px', 'taglineFont' => '5.5px', 'titleFont' => '11.5px', 'subTitleFont' => '5.8px',
                'invNoFont' => '6.5px', 'secGap' => '7px',
                'bodyFont' => '6.4px', 'tableFont' => '5.4px', 'smallFont' => '5.8px', 'tdPad' => '2px 3px',
                'sigMt' => '10px', 'sigH' => '20px', 'footerFont' => '5.4px',
            ],
            'a6-landscape' => [
                'pagePadX' => '5mm', 'pagePadTop' => '3.5mm', 'pagePadBot' => '6.5mm', 'footerH' => '4.8mm',
                'headerPad' => '6px 10px', 'logoSize' => '16px', 'brandFont' => '9.2px',
                'companyFont' => '5.6px', 'taglineFont' => '5px', 'titleFont' => '10px', 'subTitleFont' => '5.2px',
                'invNoFont' => '6px', 'secGap' => '5px',
                'bodyFont' => '5.8px', 'tableFont' => '5px', 'smallFont' => '5.2px', 'tdPad' => '1.8px 2.5px',
                'sigMt' => '8px', 'sigH' => '15px', 'footerFont' => '5px',
            ],
        ];
        $c = $presets[$paperKey] ?? $presets['a4-portrait'];
        $fontDirUrl = str_replace('\\', '/', public_path('fonts'));
        $kepadaLines = preg_split('/\r\n|\r|\n/', trim((string) $spl->kepada_yth));
    @endphp
    <style>
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ $fontDirUrl }}/PlusJakartaSans-Regular.ttf') format('truetype');
            font-weight: 400;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ $fontDirUrl }}/PlusJakartaSans-Medium.ttf') format('truetype');
            font-weight: 500;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ $fontDirUrl }}/PlusJakartaSans-SemiBold.ttf') format('truetype');
            font-weight: 600;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ $fontDirUrl }}/PlusJakartaSans-Bold.ttf') format('truetype');
            font-weight: 700;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ $fontDirUrl }}/PlusJakartaSans-ExtraBold.ttf') format('truetype');
            font-weight: 800;
            font-style: normal;
        }
        @page {
            margin: {{ $c['pagePadTop'] }} 0 {{ $c['pagePadBot'] }} 0;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', 'DejaVu Sans', sans-serif;
            color: #162A20;
            background: #FFFFFF;
            font-size: {{ $c['bodyFont'] }};
            line-height: 1.48;
        }
        .content-body { padding: 0 {{ $c['pagePadX'] }}; }

        /* HEADER FULL-BLEED */
        .header-box {
            margin-top: -{{ $c['pagePadTop'] }};
            background-color: #008F40;
            border-bottom: 3.5px solid #00A84E;
            padding: {{ $c['headerPad'] }};
            padding-left: {{ $c['pagePadX'] }};
            padding-right: {{ $c['pagePadX'] }};
            color: #FFFFFF;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { vertical-align: top; padding: 0; }
        .brand-row { border-collapse: collapse; margin-bottom: 4px; }
        .brand-row td { vertical-align: middle; padding: 0; }
        .logo-img {
            background: #FFFFFF; border-radius: 50%; padding: 0; border: none; width: {{ $c['logoSize'] }}; height: {{ $c['logoSize'] }}; margin-right: 8px; }
        .brand-name { font-size: {{ $c['brandFont'] }}; font-weight: 700; letter-spacing: 0.8px; color: #FFFFFF; }
        .company-name { font-size: {{ $c['companyFont'] }}; font-weight: 700; color: #D1FAE5; letter-spacing: 0.6px; margin-top: 2px; }
        .company-tagline { font-size: {{ $c['taglineFont'] }}; color: #D1F2DF; margin-top: 3px; line-height: 1.35; }
        .inv-title { font-size: {{ $c['titleFont'] }}; font-weight: 700; color: #FFFFFF; letter-spacing: 1.6px; margin: 0; line-height: 1.1; }
        .inv-subtitle { font-size: {{ $c['subTitleFont'] }}; font-weight: 600; color: #D1FAE5; letter-spacing: 0.5px; margin-top: 2px; text-transform: uppercase; }
        .inv-no-pill {
            display: inline-block;
            margin-top: 6px;
            padding: 4px 10px;
            border: 1px solid #A7F3D0;
            background-color: #006B30;
            border-radius: 5px;
            font-size: {{ $c['invNoFont'] }};
            font-weight: 700;
            color: #FFFFFF;
        }

        .spl-date-right {
            margin-top: {{ $c['secGap'] }};
            text-align: right;
            font-size: {{ $c['bodyFont'] }};
        }
        .spl-meta-table {
            border-collapse: collapse;
            margin-top: 2px;
            font-size: {{ $c['bodyFont'] }};
        }
        .spl-meta-table td { padding: 1.5px 0; vertical-align: top; }
        .spl-meta-table td.m-lbl { width: 58px; }
        .spl-meta-table td.m-sep { width: 12px; text-align: center; }

        .spl-kepada {
            margin-top: {{ $c['secGap'] }};
            font-size: {{ $c['bodyFont'] }};
            line-height: 1.45;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .k-bold { font-weight: 700; }

        .spl-rich-content {
            margin-top: {{ $c['secGap'] }};
            font-size: {{ $c['bodyFont'] }};
            line-height: 1.5;
            text-align: justify;
        }
        .spl-rich-content p { margin: 0 0 9px 0; }
        .spl-rich-content figure.table { margin: 10px 0; width: 100%; }
        .spl-rich-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: {{ $c['tableFont'] }};
            text-align: center;
        }
        .spl-rich-content table thead { display: table-header-group; }
        .spl-rich-content table th,
        .spl-rich-content table td {
            border: 1px solid #1E293B;
            padding: {{ $c['tdPad'] }};
            vertical-align: middle;
            word-wrap: break-word;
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
            margin-top: {{ $c['sigMt'] }};
            text-align: left;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .sig-space {
            height: {{ $c['sigH'] }};
            padding: 4px 0;
        }
        .sig-stamp {
            max-height: 42px;
            width: auto;
        }
        .sig-name {
            display: inline-block;
            border-bottom: 1.2px solid #162A20;
            padding-bottom: 1.5px;
            font-size: {{ $c['bodyFont'] }};
            font-weight: 700;
            color: #162A20;
        }
        .sig-jabatan {
            font-size: {{ $c['smallFont'] }};
            color: #3D5448;
            margin-top: 3px;
            font-weight: 600;
        }

        /* LAST-PAGE FOOTER FULL-BLEED (TENGAH) */
        .footer-bar {
            position: fixed;
            left: 0;
            right: 0;
            bottom: -{{ $c['pagePadBot'] }};
            height: {{ $c['footerH'] }};
            background-color: #F4FAF6;
            border-top: 2px solid #00A84E;
            padding: 0 {{ $c['pagePadX'] }};
        }
        .footer-table { width: 100%; height: 100%; border-collapse: collapse; }
        .footer-table td { font-size: {{ $c['footerFont'] }}; color: #3D5448; padding: 0; vertical-align: middle; text-align: center; }
    </style>
</head>
<body>
    <div class="header-box">
        <table class="header-table">
            <tr>
                <td style="width: 62%;">
                    <table class="brand-row">
                        <tr>
                            @if(!empty($logoBase64))
                                <td><img src="{{ $logoBase64 }}" alt="Logo TKB" class="logo-img"></td>
                            @endif
                            <td><div class="brand-name">TOKABE.ID</div></td>
                        </tr>
                    </table>
                    <div class="company-name">PT. TOTAL KARYA BERKAH</div>
                    <div class="company-tagline">
                        Advertising Agency Solutions &bull; Videotron (DOOH) &bull; Billboard (OOH) &bull; Event &amp; Brand Activation
                    </div>
                    <div class="company-tagline">
                        +62 811-5239-999<br>
                        Komplek Setiabudi Point No. D-10, Kel. Tanjung Sari, Medan 20132<br>
                        totalkaryaberkah@gmail.com | info@tokabe.id
                    </div>
                </td>
                <td style="width: 38%; text-align: right;">
                    <div class="inv-title">SPL</div>
                    <div class="inv-subtitle">Surat Penawaran Lokasi</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="content-body">
        <div class="spl-date-right">
            Medan, {{ $tanggalIndo }}
        </div>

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

        <div class="spl-kepada">
            <div>Kepada Yth,</div>
            @foreach($kepadaLines as $idx => $line)
                <div class="{{ ($idx < 2 && strtolower(trim($line)) !== 'ditempat' && strtolower(trim($line)) !== 'di tempat') ? 'k-bold' : '' }}">
                    {{ $line }}
                </div>
            @endforeach
        </div>

        <div class="spl-rich-content">
            {!! $spl->isi_surat !!}
        </div>

        @if(!empty($signerName))
        <div class="sig-section">
            <div>Hormat kami,</div>
            <div class="sig-space">
                @if(!empty($stempelBase64))
                    <img src="{{ $stempelBase64 }}" alt="Stempel PT Total Karya Berkah" class="sig-stamp">
                @endif
            </div>
            <div class="sig-name">{{ $signerName }}</div>
            @if(!empty($signerPosition))
                <div class="sig-jabatan">{{ $signerPosition }}</div>
            @endif
        </div>
        @endif
    </div>

    <div class="footer-bar">
        <table class="footer-table">
            <tr>
                <td>PT. Total Karya Berkah &mdash; Member of KADIN INDONESIA</td>
            </tr>
        </table>
    </div>
</body>
</html>
