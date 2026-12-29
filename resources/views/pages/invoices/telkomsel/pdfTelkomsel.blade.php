<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $penjualan->nomor_invoice ?? 'Invoice Telkomsel' }} - {{ $penjualan->customer ?? 'Telkomsel' }}</title>
    @php
        $paperKey = ($paper ?? 'a4') . '-' . ($orientation ?? 'portrait');

        $presets = [
            'a4-portrait' => [
                'pagePadX' => '12mm', 'pagePadTop' => '8mm', 'pagePadBot' => '14mm', 'footerH' => '9.5mm',
                'headerPad' => '18px 22px', 'logoSize' => '36px', 'brandFont' => '18px',
                'companyFont' => '10.5px', 'taglineFont' => '9.2px', 'titleFont' => '23px',
                'invNoFont' => '10.5px',
                'secGap' => '16px', 'secGapLg' => '22px', 'secGapXl' => '28px', 'itemsMt' => '14px',
                'partyMb' => '10px', 'compCenterFont' => '12px',
                'bodyFont' => '11px', 'tableFont' => '10.5px', 'tdPad' => '5.5px 8px', 'blankH' => '20px',
                'footerFont' => '9.2px', 'wmSize' => '108px',
            ],
            'a4-landscape' => [
                'pagePadX' => '12mm', 'pagePadTop' => '7mm', 'pagePadBot' => '12mm', 'footerH' => '8mm',
                'headerPad' => '13px 20px', 'logoSize' => '32px', 'brandFont' => '17px',
                'companyFont' => '9.8px', 'taglineFont' => '8.8px', 'titleFont' => '21px',
                'invNoFont' => '10px',
                'secGap' => '10px', 'secGapLg' => '12px', 'secGapXl' => '14px', 'itemsMt' => '10px',
                'partyMb' => '6px', 'compCenterFont' => '11px',
                'bodyFont' => '10px', 'tableFont' => '9.8px', 'tdPad' => '4.5px 7px', 'blankH' => '15px',
                'footerFont' => '8.8px', 'wmSize' => '94px',
            ],
            'a5-portrait' => [
                'pagePadX' => '8mm', 'pagePadTop' => '6mm', 'pagePadBot' => '10mm', 'footerH' => '7mm',
                'headerPad' => '12px 15px', 'logoSize' => '26px', 'brandFont' => '14px',
                'companyFont' => '8.2px', 'taglineFont' => '7.2px', 'titleFont' => '16.5px',
                'invNoFont' => '8.5px',
                'secGap' => '10px', 'secGapLg' => '13px', 'secGapXl' => '16px', 'itemsMt' => '9px',
                'partyMb' => '6px', 'compCenterFont' => '9.5px',
                'bodyFont' => '8.6px', 'tableFont' => '8.2px', 'tdPad' => '4px 6px', 'blankH' => '14px',
                'footerFont' => '7.3px', 'wmSize' => '72px',
            ],
            'a5-landscape' => [
                'pagePadX' => '8mm', 'pagePadTop' => '5mm', 'pagePadBot' => '9mm', 'footerH' => '6.5mm',
                'headerPad' => '9px 14px', 'logoSize' => '24px', 'brandFont' => '13px',
                'companyFont' => '7.8px', 'taglineFont' => '6.8px', 'titleFont' => '15px',
                'invNoFont' => '8px',
                'secGap' => '7px', 'secGapLg' => '8px', 'secGapXl' => '10px', 'itemsMt' => '7px',
                'partyMb' => '4px', 'compCenterFont' => '8.8px',
                'bodyFont' => '8px', 'tableFont' => '7.6px', 'tdPad' => '3px 5.5px', 'blankH' => '11px',
                'footerFont' => '7px', 'wmSize' => '64px',
            ],
            'a6-portrait' => [
                'pagePadX' => '5mm', 'pagePadTop' => '4mm', 'pagePadBot' => '7.5mm', 'footerH' => '5.5mm',
                'headerPad' => '8px 10px', 'logoSize' => '18px', 'brandFont' => '10px',
                'companyFont' => '6px', 'taglineFont' => '5.5px', 'titleFont' => '12px',
                'invNoFont' => '6.5px',
                'secGap' => '6px', 'secGapLg' => '8px', 'secGapXl' => '10px', 'itemsMt' => '6px',
                'partyMb' => '4px', 'compCenterFont' => '7px',
                'bodyFont' => '6.4px', 'tableFont' => '6px', 'tdPad' => '2.5px 4px', 'blankH' => '10px',
                'footerFont' => '5.4px', 'wmSize' => '46px',
            ],
            'a6-landscape' => [
                'pagePadX' => '5mm', 'pagePadTop' => '3.5mm', 'pagePadBot' => '6.5mm', 'footerH' => '4.8mm',
                'headerPad' => '6px 10px', 'logoSize' => '16px', 'brandFont' => '9.2px',
                'companyFont' => '5.6px', 'taglineFont' => '5px', 'titleFont' => '10.5px',
                'invNoFont' => '6px',
                'secGap' => '4px', 'secGapLg' => '5px', 'secGapXl' => '6px', 'itemsMt' => '4.5px',
                'partyMb' => '2.5px', 'compCenterFont' => '6.5px',
                'bodyFont' => '5.8px', 'tableFont' => '5.5px', 'tdPad' => '2px 3.5px', 'blankH' => '8px',
                'footerFont' => '5px', 'wmSize' => '38px',
            ],
        ];
        $c = $presets[$paperKey] ?? $presets['a4-portrait'];
        $isCopy = strtolower(trim($type ?? 'asli')) === 'copy';
        $invDateText = $invoiceDateSlash ?? \Carbon\Carbon::parse($penjualan->tgl_penjualan)->format('d/m/Y');
        $delivDateText = $deliveryDateShort ?? ($penjualan->tgl_selesai ? \Carbon\Carbon::parse($penjualan->tgl_selesai)->format('d/m/y') : \Carbon\Carbon::parse($penjualan->tgl_penjualan)->format('d/m/y'));
        $blankRowsCount = count($items) <= 3 ? max(0, 4 - count($items)) : 0;

        $clr = $isCopy ? [
            'text' => '#1A1A1A', 'muted' => '#555555', 'link' => '#1A1A1A',
            'headerBg' => '#2B2B2B', 'accent' => '#666666', 'accentText' => '#D4D4D4',
            'tagline' => '#CCCCCC', 'pillBg' => '#3D3D3D', 'pillBorder' => '#888888', 'pillText' => '#F0F0F0',
            'tableBorder' => '#222222',
            'footerBg' => '#F2F2F2', 'wmColor' => 'rgba(0, 0, 0, 0.09)',
        ] : [
            'text' => '#162A20', 'muted' => '#3D5448', 'link' => '#1D4ED8',
            'headerBg' => '#008F40', 'accent' => '#00A84E', 'accentText' => '#D1FAE5',
            'tagline' => '#D1F2DF', 'pillBg' => '#006B30', 'pillBorder' => '#A7F3D0', 'pillText' => '#FFFFFF',
            'tableBorder' => '#162A20',
            'footerBg' => '#F4FAF6', 'wmColor' => 'rgba(0, 143, 64, 0.055)',
        ];
    @endphp
    @php
        $fontDirUrl = str_replace('\\', '/', public_path('fonts'));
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
            color: {{ $clr['text'] }};
            background: #FFFFFF;
            font-size: {{ $c['bodyFont'] }};
            line-height: 1.45;
        }
        .page-wrap { padding: 0; }
        .content-body { padding: 0 {{ $c['pagePadX'] }}; }
        .watermark {
            position: fixed;
            top: 47%;
            left: 50%;
            margin-left: -180px;
            margin-top: -50px;
            width: 360px;
            text-align: center;
            font-size: {{ $c['wmSize'] }};
            font-weight: 700;
            color: {{ $clr['wmColor'] }};
            letter-spacing: 10px;
            transform: rotate(-28deg);
            z-index: -1;
        }

        /* HEADER FULL-BLEED (INVOICE UMUM) */
        .header-box {
            margin-top: -{{ $c['pagePadTop'] }};
            background-color: {{ $clr['headerBg'] }};
            border-bottom: 3.5px solid {{ $clr['accent'] }};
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
        .company-name { font-size: {{ $c['companyFont'] }}; font-weight: 700; color: {{ $clr['accentText'] }}; letter-spacing: 0.6px; margin-top: 2px; }
        .company-tagline { font-size: {{ $c['taglineFont'] }}; color: {{ $clr['tagline'] }}; margin-top: 3px; line-height: 1.35; }
        .inv-title { font-size: {{ $c['titleFont'] }}; font-weight: 700; color: #FFFFFF; letter-spacing: 2px; margin: 0; line-height: 1.1; }
        .inv-no-pill {
            display: inline-block;
            margin-top: 6px;
            padding: 4px 10px;
            border: 1px solid {{ $clr['pillBorder'] }};
            background-color: {{ $clr['pillBg'] }};
            border-radius: 5px;
            font-size: {{ $c['invNoFont'] }};
            font-weight: 700;
            color: {{ $clr['pillText'] }};
            letter-spacing: 0.4px;
        }

        /* COMPANY INFO CENTERED (FORMAT TELKOMSEL) */
        .telk-company-center {
            text-align: center;
            margin-top: {{ $c['secGap'] }};
            line-height: 1.5;
            font-size: {{ $c['bodyFont'] }};
            color: {{ $clr['text'] }};
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .telk-company-center .comp-title {
            font-weight: 700;
            font-size: {{ $c['compCenterFont'] }};
            margin-bottom: 2px;
        }
        .telk-company-center .comp-email {
            color: {{ $clr['link'] }};
            text-decoration: underline;
        }

        /* INVOICE DATE & BILL TO / PAY TO */
        .telk-date-row {
            margin-top: {{ $c['secGapLg'] }};
            text-align: right;
            font-size: {{ $c['bodyFont'] }};
            color: {{ $clr['text'] }};
        }
        .parties-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .parties-table td {
            vertical-align: top;
            padding: 0;
            font-size: {{ $c['bodyFont'] }};
            line-height: 1.45;
            color: {{ $clr['text'] }};
        }
        .party-heading {
            font-weight: 700;
            margin-bottom: {{ $c['partyMb'] }};
        }
        .party-name {
            font-weight: 700;
        }

        /* METADATA & ITEMS TABLES */
        .telk-meta-section {
            margin-top: {{ $c['secGapXl'] }};
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .telk-section-title {
            font-size: {{ $c['bodyFont'] }};
            font-weight: 700;
            margin-bottom: 3px;
            color: {{ $clr['text'] }};
        }
        .telk-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: {{ $c['tableFont'] }};
            color: {{ $clr['text'] }};
        }
        .telk-table th,
        .telk-table td {
            border: 1px solid {{ $clr['tableBorder'] }};
            padding: {{ $c['tdPad'] }};
            vertical-align: middle;
            word-wrap: break-word;
        }
        .telk-table thead { display: table-header-group; }
        .telk-table th {
            font-weight: 600;
            text-align: center;
            background-color: #FFFFFF;
        }
        .telk-meta-table td {
            text-align: center;
        }

        .telk-items-section {
            margin-top: {{ $c['itemsMt'] }};
        }
        .telk-items-table tbody tr {
            page-break-inside: avoid;
            break-inside: avoid;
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
            height: {{ $c['blankH'] }};
            padding-top: 2px;
            padding-bottom: 2px;
        }
        .telk-items-table td.bank-cell {
            vertical-align: top;
            text-align: left;
            line-height: 1.45;
        }
        .telk-items-table td.sum-lbl-cell {
            font-weight: 700;
            text-align: left;
            white-space: nowrap;
        }
        .idr-table {
            width: 100%;
            border-collapse: collapse;
        }
        .idr-table td {
            border: none !important;
            padding: 0 !important;
            font-size: {{ $c['tableFont'] }};
        }
        .idr-table td.idr-cur {
            text-align: left;
            width: 30%;
        }
        .idr-table td.idr-num {
            text-align: right;
            width: 70%;
            white-space: nowrap;
        }
        .fw-bold { font-weight: 700; }

        /* LAST-PAGE FOOTER FULL-BLEED (INVOICE UMUM) */
        .footer-bar {
            position: fixed;
            left: 0;
            right: 0;
            bottom: -{{ $c['pagePadBot'] }};
            height: {{ $c['footerH'] }};
            background-color: {{ $clr['footerBg'] }};
            border-top: 2px solid {{ $clr['accent'] }};
            padding: 0 {{ $c['pagePadX'] }};
        }
        .footer-table { width: 100%; height: 100%; border-collapse: collapse; }
        .footer-table td { font-size: {{ $c['footerFont'] }}; color: {{ $clr['muted'] }}; padding: 0; vertical-align: middle; }
    </style>
</head>
<body>
    @if(!empty($type) && $type !== 'none')
        <div class="watermark">{{ strtoupper($type) }}</div>
    @endif
    <div class="page-wrap">
        {{-- HEADER (INVOICE UMUM) --}}
        <div class="header-box">
            <table class="header-table">
                <tr>
                    <td style="width: 60%;">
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
                            <span>totalkaryaberkah@gmail.com | info@tokabe.id</span><br>
                            {{ $penjualan->npwp ?: '40.705.203.4-124.000' }}
                        </div>
                    </td>
                    <td style="width: 40%; text-align: right;">
                        <div class="inv-title">INVOICE</div>
                        <div><span class="inv-no-pill">NO. {{ $penjualan->nomor_invoice }}</span></div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="content-body">
           

            {{-- INVOICE DATE --}}
            <div class="telk-date-row">
                Invoice Date : {{ $invDateText }}
            </div>

            {{-- BILL TO & PAY TO --}}
            <table class="parties-table">
                <tr>
                    <td style="width: 50%; padding-right: 14px;">
                        <div class="party-heading">Bill To</div>
                        <div class="party-name">{{ $penjualan->customer }}</div>
                        @if(!empty($penjualan->bill_to_address))
                            <div>{!! nl2br(e($penjualan->bill_to_address)) !!}</div>
                        @elseif(!empty($penjualan->no_telepon))
                            <div>Tel: {{ $penjualan->no_telepon }}</div>
                        @endif
                    </td>
                    <td style="width: 50%; padding-left: 14px;">
                        <div class="party-heading">Pay To</div>
                        <div class="party-name">{{ $payToName ?? 'PT. Total Karya Berkah' }}</div>
                        <div>
                            {!! nl2br(e($payToAddress ?? "Jl Setia Budi Komplek Setia Budi Point No D-10 Kelurahan Tanjungsari, Kec. Medan Selayang\n20132")) !!}
                            @if(!empty($payToEmail))
                                <br>{{ $payToEmail }}
                            @endif
                        </div>
                    </td>
                </tr>
            </table>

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
                                    <table class="idr-table">
                                        <tr>
                                            <td class="idr-cur">IDR</td>
                                            <td class="idr-num">{{ number_format($item->jumlah_harga, 0, ',', '.') }}</td>
                                        </tr>
                                    </table>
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

                        {{-- BANK & SUMMARY MENYATU --}}
                        <tr>
                            <td colspan="3" rowspan="{{ ($pphAmount ?? 0) > 0 ? 4 : 3 }}" class="bank-cell">
                                <div>{{ $rekAn ?: 'PT. Total Karya Berkah' }}</div>
                                <div>{{ $rekBank ?: 'Bank Mandiri' }}</div>
                                <div>{{ $rekNo ?: '1050009589999' }}</div>
                            </td>
                            <td class="sum-lbl-cell">Gross Amount</td>
                            <td>
                                <table class="idr-table">
                                    <tr>
                                        <td class="idr-cur">IDR</td>
                                        <td class="idr-num">{{ number_format($grossAmount, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td class="sum-lbl-cell">
                                VAT{{ !empty($isWapu) ? ' (WAPU ' . ($kodePpn ?: '03') . ')' : '' }}
                                @if(!empty($isWapu))
                                    <div style="font-size: 0.7em; font-weight: 400; color: #555;">Dipungut Pemungut</div>
                                @endif
                            </td>
                            <td>
                                <table class="idr-table">
                                    <tr>
                                        <td class="idr-cur">IDR</td>
                                        <td class="idr-num">{{ number_format($vatAmount, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        @if(($pphAmount ?? 0) > 0)
                        <tr>
                            <td class="sum-lbl-cell">PPh 23 ({{ $pphPct }}%)</td>
                            <td>
                                <table class="idr-table">
                                    <tr>
                                        <td class="idr-cur">IDR</td>
                                        <td class="idr-num">- {{ number_format($pphAmount, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <td class="sum-lbl-cell">Net Amount</td>
                            <td>
                                <table class="idr-table">
                                    <tr>
                                        <td class="idr-cur fw-bold">IDR</td>
                                        <td class="idr-num fw-bold">{{ number_format($netAmount, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- LAST-PAGE FOOTER (INVOICE UMUM) --}}
    <div class="footer-bar">
        <table class="footer-table">
            <tr>
                <td style="text-align: center;">PT. Total Karya Berkah &mdash; Member of KADIN INDONESIA</td>
            </tr>
        </table>
    </div>
</body>
</html>
