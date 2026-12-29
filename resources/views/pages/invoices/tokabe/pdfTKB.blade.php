<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $penjualan->nomor_invoice ?? 'Invoice Tokabe' }} - {{ $penjualan->customer ?? 'Tokabe' }}</title>
    @php
        $katSettings = optional($penjualan->kategoriInvoice)->template_settings ?? [];
        $judulInv = !empty($katSettings['judul_invoice']) ? $katSettings['judul_invoice'] : 'INVOICE';
        $subjudulInv = $katSettings['subjudul_invoice'] ?? '';
        $labelPenerima = !empty($katSettings['label_penerima']) ? $katSettings['label_penerima'] : 'KEPADA YTH.';
        $showNpwp = isset($katSettings['tampilkan_npwp']) ? (bool)$katSettings['tampilkan_npwp'] : true;
        $catatanKaki = $katSettings['catatan_kaki'] ?? '';

        $paperKey = ($paper ?? 'a4') . '-' . ($orientation ?? 'portrait');

        // Proporsi presisi pada 96 DPI untuk 6 kombinasi ukuran & orientasi agar pas 1 halaman tanpa terpotong / berlebih
        $presets = [
            'a4-portrait' => [
                'pagePadX' => '10mm', 'pagePadTop' => '8mm', 'pagePadBot' => '14mm', 'footerH' => '9.5mm',
                'headerPad' => '18px 22px', 'logoSize' => '38px', 'brandFont' => '18px',
                'companyFont' => '10.5px', 'taglineFont' => '9px', 'titleFont' => '24px',
                'invNoFont' => '10.5px', 'statusFont' => '9px',
                'sectionGap' => '16px', 'cardPad' => '14px 16px', 'labelFont' => '9px',
                'bodyFont' => '11px', 'customerFont' => '14px', 'smallFont' => '9.5px',
                'thPad' => '10px 11px', 'tdPad' => '10px 11px', 'tableFont' => '10.5px',
                'sumPad' => '7px 13px', 'sumFont' => '10.5px', 'sisaFont' => '12px',
                'sigGap' => '48px', 'sigTop' => '24px', 'sigWidth' => '185px',
                'footerFont' => '9px', 'footerPad' => '9px 16px', 'wmSize' => '98px',
                'rekLblW' => '48px',
            ],
            'a4-landscape' => [
                'pagePadX' => '10mm', 'pagePadTop' => '7mm', 'pagePadBot' => '12mm', 'footerH' => '8mm',
                'headerPad' => '13px 20px', 'logoSize' => '32px', 'brandFont' => '16px',
                'companyFont' => '9.5px', 'taglineFont' => '8.5px', 'titleFont' => '20px',
                'invNoFont' => '9.5px', 'statusFont' => '8.5px',
                'sectionGap' => '11px', 'cardPad' => '10px 14px', 'labelFont' => '8.5px',
                'bodyFont' => '10px', 'customerFont' => '12.5px', 'smallFont' => '8.8px',
                'thPad' => '8px 10px', 'tdPad' => '8px 10px', 'tableFont' => '9.8px',
                'sumPad' => '5.5px 11px', 'sumFont' => '9.8px', 'sisaFont' => '11px',
                'sigGap' => '28px', 'sigTop' => '14px', 'sigWidth' => '165px',
                'footerFont' => '8.5px', 'footerPad' => '7px 14px', 'wmSize' => '88px',
                'rekLblW' => '44px',
            ],
            'a5-portrait' => [
                'pagePadX' => '6.5mm', 'pagePadTop' => '6mm', 'pagePadBot' => '10mm', 'footerH' => '7mm',
                'headerPad' => '12px 15px', 'logoSize' => '26px', 'brandFont' => '13.5px',
                'companyFont' => '8px', 'taglineFont' => '7px', 'titleFont' => '16.5px',
                'invNoFont' => '8px', 'statusFont' => '7px',
                'sectionGap' => '10px', 'cardPad' => '9px 11px', 'labelFont' => '7.2px',
                'bodyFont' => '8.5px', 'customerFont' => '10.5px', 'smallFont' => '7.4px',
                'thPad' => '7px 8px', 'tdPad' => '7px 8px', 'tableFont' => '8.2px',
                'sumPad' => '5px 9px', 'sumFont' => '8.2px', 'sisaFont' => '9.2px',
                'sigGap' => '30px', 'sigTop' => '14px', 'sigWidth' => '135px',
                'footerFont' => '7px', 'footerPad' => '6px 11px', 'wmSize' => '66px',
                'rekLblW' => '38px',
            ],
            'a5-landscape' => [
                'pagePadX' => '6.5mm', 'pagePadTop' => '5mm', 'pagePadBot' => '9mm', 'footerH' => '6.5mm',
                'headerPad' => '9px 14px', 'logoSize' => '23px', 'brandFont' => '12.5px',
                'companyFont' => '7.5px', 'taglineFont' => '6.6px', 'titleFont' => '15px',
                'invNoFont' => '7.8px', 'statusFont' => '6.8px',
                'sectionGap' => '8px', 'cardPad' => '7px 10px', 'labelFont' => '6.8px',
                'bodyFont' => '8px', 'customerFont' => '9.8px', 'smallFont' => '6.8px',
                'thPad' => '5.5px 7px', 'tdPad' => '5px 7px', 'tableFont' => '7.8px',
                'sumPad' => '4px 8px', 'sumFont' => '7.8px', 'sisaFont' => '8.8px',
                'sigGap' => '18px', 'sigTop' => '8px', 'sigWidth' => '125px',
                'footerFont' => '6.8px', 'footerPad' => '5px 10px', 'wmSize' => '58px',
                'rekLblW' => '36px',
            ],
            'a6-portrait' => [
                'pagePadX' => '4mm', 'pagePadTop' => '4mm', 'pagePadBot' => '7.5mm', 'footerH' => '5.5mm',
                'headerPad' => '8px 10px', 'logoSize' => '18px', 'brandFont' => '9.8px',
                'companyFont' => '6px', 'taglineFont' => '5.4px', 'titleFont' => '11.5px',
                'invNoFont' => '6.2px', 'statusFont' => '5.5px',
                'sectionGap' => '6.5px', 'cardPad' => '6px 7.5px', 'labelFont' => '5.6px',
                'bodyFont' => '6.4px', 'customerFont' => '7.8px', 'smallFont' => '5.6px',
                'thPad' => '4.5px 5.5px', 'tdPad' => '4.5px 5.5px', 'tableFont' => '6.2px',
                'sumPad' => '3.2px 6px', 'sumFont' => '6.2px', 'sisaFont' => '7px',
                'sigGap' => '18px', 'sigTop' => '8px', 'sigWidth' => '95px',
                'footerFont' => '5.3px', 'footerPad' => '4px 7px', 'wmSize' => '44px',
                'rekLblW' => '30px',
            ],
            'a6-landscape' => [
                'pagePadX' => '3.5mm', 'pagePadTop' => '3.5mm', 'pagePadBot' => '6.5mm', 'footerH' => '4.8mm',
                'headerPad' => '5px 8px', 'logoSize' => '15px', 'brandFont' => '8.5px',
                'companyFont' => '5.2px', 'taglineFont' => '4.8px', 'titleFont' => '10px',
                'invNoFont' => '5.8px', 'statusFont' => '5px',
                'sectionGap' => '4px', 'cardPad' => '4px 6px', 'labelFont' => '5px',
                'bodyFont' => '5.5px', 'customerFont' => '6.8px', 'smallFont' => '4.8px',
                'thPad' => '3px 4.5px', 'tdPad' => '3px 4.5px', 'tableFont' => '5.5px',
                'sumPad' => '2px 5px', 'sumFont' => '5.5px', 'sisaFont' => '6.2px',
                'sigGap' => '9px', 'sigTop' => '4px', 'sigWidth' => '80px',
                'footerFont' => '4.8px', 'footerPad' => '3px 6px', 'wmSize' => '36px',
                'rekLblW' => '26px',
            ],
        ];
        $c = $presets[$paperKey] ?? $presets['a4-portrait'];

        $isLunas = strtolower(trim($penjualan->status ?? '')) === 'lunas';
        $isCopy = strtolower(trim($type ?? '')) === 'copy';

        // Palet warna: penuh warna untuk ASLI, hitam-putih / fotocopy untuk COPY
        $clr = $isCopy ? [
            'text'         => '#1A1A1A',
            'textSub'      => '#333333',
            'muted'        => '#555555',
            'headerBg'     => '#2B2B2B',
            'accent'       => '#666666',
            'accentText'   => '#D4D4D4',
            'tagline'      => '#CCCCCC',
            'pillBg'       => '#3D3D3D',
            'pillBorder'   => '#888888',
            'pillText'     => '#F0F0F0',
            'statusLunasBg'=> '#3D3D3D',
            'statusLunasBd'=> '#BDBDBD',
            'statusLunasTx'=> '#FFFFFF',
            'statusBelumBg'=> '#3D3D3D',
            'statusBelumBd'=> '#BDBDBD',
            'statusBelumTx'=> '#FFFFFF',
            'cardBg'       => '#F5F5F5',
            'border'       => '#CFCFCF',
            'divider'      => '#D4D4D4',
            'rowBorder'    => '#E2E2E2',
            'kicker'       => '#333333',
            'thBg'         => '#2B2B2B',
            'thText'       => '#FFFFFF',
            'payTitle'     => '#222222',
            'sisaLunasBg'  => '#EAEAEA',
            'sisaLunasTx'  => '#1A1A1A',
            'sisaLunasBd'  => '#BDBDBD',
            'sisaBelumBg'  => '#EAEAEA',
            'sisaBelumTx'  => '#1A1A1A',
            'sisaBelumBd'  => '#BDBDBD',
            'footerBg'     => '#F2F2F2',
            'wmColor'      => 'rgba(0, 0, 0, 0.09)',
        ] : [
            'text'         => '#162A20',
            'textSub'      => '#2E4539',
            'muted'        => '#536B5E',
            'headerBg'     => '#008F40',
            'accent'       => '#34D399',
            'accentText'   => '#E6F9EE',
            'tagline'      => '#D1F2DF',
            'pillBg'       => '#007534',
            'pillBorder'   => '#A7F3D0',
            'pillText'     => '#FFFFFF',
            'statusLunasBg'=> '#FFFFFF',
            'statusLunasBd'=> '#A7F3D0',
            'statusLunasTx'=> '#006B30',
            'statusBelumBg'=> '#FEF2F2',
            'statusBelumBd'=> '#FCA5A5',
            'statusBelumTx'=> '#B91C1C',
            'cardBg'       => '#F4FAF6',
            'border'       => '#D6E6DC',
            'divider'      => '#D6E6DC',
            'rowBorder'    => '#E5EFE9',
            'kicker'       => '#007534',
            'thBg'         => '#008F40',
            'thText'       => '#FFFFFF',
            'payTitle'     => '#006B30',
            'sisaLunasBg'  => '#E6F7EE',
            'sisaLunasTx'  => '#006B30',
            'sisaLunasBd'  => '#A7F3D0',
            'sisaBelumBg'  => '#FEF2F2',
            'sisaBelumTx'  => '#DC2626',
            'sisaBelumBd'  => '#FECACA',
            'footerBg'     => '#F4FAF6',
            'wmColor'      => 'rgba(0, 143, 64, 0.055)',
        ];

        // Parse $norek ("BSI | A/N : PT. Total Karya Berkah | No. Rek : 3557999999")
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

        // Hitung PPN/Diskon/PPH/Potongan/Layanan/Pengantaran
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
    <style>
        @page {
            margin: {{ $c['pagePadTop'] }} 0 {{ $c['pagePadBot'] }} 0;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'DejaVu Sans', sans-serif;
            color: {{ $clr['text'] }};
            background: #FFFFFF;
            font-size: {{ $c['bodyFont'] }};
            line-height: 1.4;
        }
        .page-wrap {
            padding: 0;
        }
        .content-body {
            padding: 0 {{ $c['pagePadX'] }};
        }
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
        /* HEADER (margin-top negatif menarik header mentok ke tepi atas halaman 1, sementara halaman 2+ tetap punya margin-top dari @page) */
        .header-box {
            margin-top: -{{ $c['pagePadTop'] }};
            background-color: {{ $clr['headerBg'] }};
            border-bottom: 3.5px solid {{ $clr['accent'] }};
            padding: {{ $c['headerPad'] }};
            color: #FFFFFF;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: top;
            padding: 0;
        }
        .brand-row {
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        .brand-row td {
            vertical-align: middle;
            padding: 0;
        }
        .logo-img {
            width: {{ $c['logoSize'] }};
            height: {{ $c['logoSize'] }};
            margin-right: 8px;
            border-radius: 50%;
            background: #FFFFFF;
            padding: 0;
            border: none;
        }
        .brand-name {
            font-size: {{ $c['brandFont'] }};
            font-weight: 700;
            letter-spacing: 0.8px;
            color: #FFFFFF;
        }
        .company-name {
            font-size: {{ $c['companyFont'] }};
            font-weight: 700;
            color: {{ $clr['accentText'] }};
            letter-spacing: 0.6px;
            margin-top: 2px;
        }
        .company-tagline {
            font-size: {{ $c['taglineFont'] }};
            color: {{ $clr['tagline'] }};
            margin-top: 3px;
            line-height: 1.35;
        }
        .inv-title {
            font-size: {{ $c['titleFont'] }};
            font-weight: 700;
            color: #FFFFFF;
            letter-spacing: 2px;
            margin: 0;
            line-height: 1.1;
        }
        .inv-subtitle {
            font-size: {{ $c['taglineFont'] }};
            color: {{ $clr['accentText'] }};
            margin-top: 2px;
        }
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
        .status-badge {
            display: inline-block;
            margin-top: 5px;
            padding: 2.5px 10px;
            border-radius: 999px;
            font-size: {{ $c['statusFont'] }};
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }
        .status-lunas {
            background-color: {{ $clr['statusLunasBg'] }};
            border: 1px solid {{ $clr['statusLunasBd'] }};
            color: {{ $clr['statusLunasTx'] }};
        }
        .status-belum {
            background-color: {{ $clr['statusBelumBg'] }};
            border: 1px solid {{ $clr['statusBelumBd'] }};
            color: {{ $clr['statusBelumTx'] }};
        }

        /* INFO CARDS */
        .info-grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: {{ $c['sectionGap'] }};
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .info-card {
            background-color: {{ $clr['cardBg'] }};
            border: 1px solid {{ $clr['border'] }};
            border-radius: 7px;
            padding: {{ $c['cardPad'] }};
            vertical-align: top;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .info-card-label {
            font-size: {{ $c['labelFont'] }};
            font-weight: 700;
            color: {{ $clr['kicker'] }};
            text-transform: uppercase;
            letter-spacing: 0.7px;
            padding-bottom: 5px;
            margin-bottom: 7px;
            border-bottom: 1px solid {{ $clr['divider'] }};
        }
        .customer-name {
            font-size: {{ $c['customerFont'] }};
            font-weight: 700;
            color: {{ $clr['text'] }};
            margin-bottom: 3px;
        }
        .info-text {
            font-size: {{ $c['bodyFont'] }};
            color: {{ $clr['textSub'] }};
            margin: 1.5px 0;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 1.5px 0;
            font-size: {{ $c['bodyFont'] }};
        }
        .meta-key {
            color: {{ $clr['muted'] }};
        }
        .meta-val {
            text-align: right;
            font-weight: 700;
            color: {{ $clr['text'] }};
        }
        .card-divider {
            border-top: 1px solid {{ $clr['divider'] }};
            margin: 7px 0 6px 0;
        }
        .office-text {
            font-size: {{ $c['smallFont'] }};
            color: {{ $clr['muted'] }};
            line-height: 1.45;
        }
        .gold-link {
            color: {{ $clr['kicker'] }};
            font-weight: 700;
            text-decoration: none;
        }

        /* ITEMS TABLE */
        .items-wrap {
            margin-top: {{ $c['sectionGap'] }};
            border: 1px solid {{ $clr['border'] }};
            border-radius: 7px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .items-table thead {
            display: table-header-group;
        }
        .items-table tbody tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .items-table thead tr {
            background-color: {{ $clr['thBg'] }};
            border-bottom: 2.5px solid {{ $clr['accent'] }};
        }
        .items-table th {
            color: {{ $clr['thText'] }};
            font-size: {{ $c['labelFont'] }};
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: {{ $c['thPad'] }};
            text-align: left;
        }
        .items-table td {
            padding: {{ $c['tdPad'] }};
            font-size: {{ $c['tableFont'] }};
            color: {{ $clr['text'] }};
            border-bottom: 1px solid {{ $clr['rowBorder'] }};
            vertical-align: top;
        }
        .items-table tbody tr:last-child td {
            border-bottom: none;
        }
        .item-title {
            font-weight: 700;
            color: {{ $clr['text'] }};
        }
        .item-desc {
            font-size: {{ $c['smallFont'] }};
            color: {{ $clr['muted'] }};
            margin-top: 2px;
        }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .fw-bold { font-weight: 700; }

        /* BOTTOM SECTION */
        .bottom-grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: {{ $c['sectionGap'] }};
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .payment-card {
            background-color: {{ $clr['cardBg'] }};
            border: 1px solid {{ $clr['border'] }};
            border-left: 3.5px solid {{ $clr['accent'] }};
            border-radius: 6px;
            padding: {{ $c['cardPad'] }};
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .payment-title {
            font-size: {{ $c['labelFont'] }};
            font-weight: 700;
            color: {{ $clr['payTitle'] }};
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 4px;
        }
        .payment-rek {
            font-size: {{ $c['bodyFont'] }};
            font-weight: 700;
            color: {{ $clr['text'] }};
            line-height: 1.45;
        }
        .rek-table {
            width: 100%;
            border-collapse: collapse;
        }
        .rek-table td {
            padding: 1px 0;
            font-size: {{ $c['bodyFont'] }};
            color: {{ $clr['text'] }};
            vertical-align: top;
            line-height: 1.38;
        }
        .rek-table td.rek-lbl {
            width: {{ $c['rekLblW'] }};
            font-weight: 700;
            color: {{ $clr['muted'] }};
            white-space: nowrap;
        }
        .rek-table td.rek-sep {
            width: 10px;
            font-weight: 700;
            color: {{ $clr['muted'] }};
            text-align: center;
        }
        .rek-table td.rek-val {
            font-weight: 700;
            color: {{ $clr['text'] }};
        }
        .payment-note {
            font-size: {{ $c['smallFont'] }};
            font-style: italic;
            color: {{ $clr['muted'] }};
            margin-top: 6px;
            line-height: 1.4;
        }

        /* SUMMARY CARD */
        .summary-card {
            border: 1px solid {{ $clr['border'] }};
            border-radius: 7px;
            overflow: hidden;
            background: #FFFFFF;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: {{ $c['sumPad'] }};
            font-size: {{ $c['sumFont'] }};
            border-bottom: 1px solid {{ $clr['rowBorder'] }};
        }
        .summary-table tr:last-child td {
            border-bottom: none;
        }
        .sum-label {
            color: {{ $clr['muted'] }};
        }
        .sum-val {
            text-align: right;
            font-weight: 700;
            color: {{ $clr['text'] }};
        }
        .sum-total-row td {
            border-top: 1.5px solid {{ $clr['accent'] }};
            font-weight: 700;
            color: {{ $clr['text'] }};
        }
        .sum-sisa-lunas td {
            background-color: {{ $clr['sisaLunasBg'] }};
            color: {{ $clr['sisaLunasTx'] }};
            font-weight: 700;
            font-size: {{ $c['sisaFont'] }};
            border-top: 1px solid {{ $clr['sisaLunasBd'] }};
        }
        .sum-sisa-belum td {
            background-color: {{ $clr['sisaBelumBg'] }};
            color: {{ $clr['sisaBelumTx'] }};
            font-weight: 700;
            font-size: {{ $c['sisaFont'] }};
            border-top: 1px solid {{ $clr['sisaBelumBd'] }};
        }

        /* SIGNATURE */
        .sig-block {
            margin-top: {{ $c['sigTop'] }};
            width: {{ $c['sigWidth'] }};
            text-align: center;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .sig-date {
            font-size: {{ $c['smallFont'] }};
            color: {{ $clr['textSub'] }};
        }
        .sig-space {
            height: {{ $c['sigGap'] }};
        }
        .sig-line {
            border-top: 1px solid {{ $clr['text'] }};
            padding-top: 4px;
            font-size: {{ $c['bodyFont'] }};
            font-weight: 700;
            color: {{ $clr['text'] }};
        }
        .sig-company {
            font-size: {{ $c['smallFont'] }};
            color: {{ $clr['muted'] }};
            margin-top: 1px;
        }

        /* FIXED FOOTER (full-bleed tepat di tepi bawah setiap halaman, tidak menimpa konten) */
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
        .footer-table {
            width: 100%;
            height: 100%;
            border-collapse: collapse;
        }
        .footer-table td {
            font-size: {{ $c['footerFont'] }};
            color: {{ $clr['muted'] }};
            padding: 0;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    @if(!empty($type) && $type !== 'none')
        <div class="watermark">{{ strtoupper($type) }}</div>
    @endif

    <div class="page-wrap">
        {{-- HEADER (full-bleed tanpa margin putih) --}}
        <div class="header-box" style="padding-left: {{ $c['pagePadX'] }}; padding-right: {{ $c['pagePadX'] }};">
            <table class="header-table">
                <tr>
                    <td style="width: 60%;">
                        <table class="brand-row">
                            <tr>
                                @if(!empty($logoBase64))
                                <td>
                                    <img src="{{ $logoBase64 }}" alt="Logo TKB" class="logo-img">
                                </td>
                                @endif
                                <td>
                                    <div class="brand-name">TOKABE.ID</div>
                                </td>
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
                    <td style="width: 40%; text-align: right;">
                        <div class="inv-title">{{ strtoupper($judulInv) }}</div>
                        @if(!empty($subjudulInv))
                            <div class="inv-subtitle">{{ $subjudulInv }}</div>
                        @endif
                        <div>
                            <span class="inv-no-pill">NO. {{ $penjualan->nomor_invoice }}</span>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        {{-- INFO CARDS --}}
        <div class="content-body">
        <table class="info-grid">
            <tr>
                <td class="info-card" style="width: 49%;">
                    <div class="info-card-label">{{ strtoupper($labelPenerima) }}</div>
                    <div class="customer-name">{{ $penjualan->customer }}</div>
                    @if(!empty($penjualan->perusahaan) && $penjualan->perusahaan !== '-')
                        <div class="info-text">Perusahaan: <strong>{{ $penjualan->perusahaan }}</strong></div>
                    @endif
                    <div class="info-text">Telepon: {{ $penjualan->no_telepon }}</div>
                    @if($showNpwp)
                        @php $jenisIdentitasPdf = $penjualan->effective_jenis_identitas_pajak; @endphp
                        @if($jenisIdentitasPdf === 'Non-PKP')
                            <div class="info-text">Status Pajak: <strong>Non-PKP</strong></div>
                        @elseif(!empty($penjualan->npwp))
                            <div class="info-text">{{ $jenisIdentitasPdf === 'NIK' ? 'NIK' : 'NPWP' }}: <strong>{{ $penjualan->npwp }}</strong></div>
                        @endif
                    @endif
                </td>
                <td style="width: 2%;"></td>
                <td class="info-card" style="width: 49%;">
                    <div class="info-card-label">INFORMASI TRANSAKSI</div>
                    <table class="meta-table">
                        <tr>
                            <td class="meta-key">Tanggal</td>
                            <td class="meta-val">{{ $formatTanggal }}</td>
                        </tr>
                        <tr>
                            <td class="meta-key">Pembayaran</td>
                            <td class="meta-val">{{ $penjualan->jenis_pembayaran ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="meta-key">Layanan</td>
                            <td class="meta-val">{{ $layananLabel }}</td>
                        </tr>
                        <tr>
                            <td class="meta-key">Pengantaran</td>
                            <td class="meta-val">{{ $pengantaranLabel }}</td>
                        </tr>
                        @if(!empty($penjualan->no_faktur_pajak))
                        <tr>
                            <td class="meta-key">No. Faktur Pajak</td>
                            <td class="meta-val">{{ $penjualan->no_faktur_pajak }}</td>
                        </tr>
                        @endif
                    </table>
                    @if(!empty($alamatPengiriman))
                    <div style="margin-top: 6px; padding-top: 5px; border-top: 1px dashed {{ $clr['divider'] }}; text-align: left;">
                        <div style="color: {{ $clr['muted'] }}; font-weight: 400; margin-bottom: 2px;">Alamat Pengiriman:</div>
                        <div style="color: {{ $clr['text'] }}; font-weight: 700; line-height: 1.4;">{!! nl2br(e($alamatPengiriman)) !!}</div>
                    </div>
                    @endif
                </td>
            </tr>
        </table>

        {{-- ITEMS TABLE --}}
        <div class="items-wrap">
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 6%;" class="text-center">#</th>
                        <th style="width: 46%;">DESKRIPSI BARANG / LAYANAN</th>
                        <th style="width: 17%;" class="text-right">HARGA</th>
                        <th style="width: 13%;" class="text-center">QTY</th>
                        <th style="width: 18%;" class="text-right">JUMLAH</th>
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
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>
                                @if(!empty($namaBarang))
                                    <div class="item-title">{{ $namaBarang }}</div>
                                @endif
                                @if(!empty($jual->deskripsi_item))
                                    <div class="item-desc">{{ $jual->deskripsi_item }}</div>
                                @endif
                            </td>
                            <td class="text-right">Rp {{ $hargaFormatted }}</td>
                            <td class="text-center">{{ $jual->qty }} {{ $jual->satuan ?? '' }}</td>
                            <td class="text-right fw-bold">Rp {{ $jumlahFormatted }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center" style="color: #8C7A6E; padding: 14px;">
                                <em>(Tidak ada rincian item barang pada invoice ini)</em>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAYMENT INFO & SUMMARY --}}
        <table class="bottom-grid">
            <tr>
                <td style="width: 52%; vertical-align: top;">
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
                        <div class="sig-line">{{ $admin }}</div>
                        <div class="sig-company">PT. Total Karya Berkah</div>
                    </div>
                </td>
                <td style="width: 3%;"></td>
                <td style="width: 45%; vertical-align: top;">
                    <div class="summary-card">
                        <table class="summary-table">
                            <tr>
                                <td class="sum-label">Total Harga</td>
                                <td class="sum-val">Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                            </tr>
                            @if ($hasDiskon)
                            <tr>
                                <td class="sum-label">Diskon ({{ $penjualan->diskon }}%)</td>
                                <td class="sum-val">- Rp {{ number_format(($penjualan->diskon / 100) * $penjualan->total_harga, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            @if ($hasPotongan)
                            <tr>
                                <td class="sum-label">Spesial Diskon</td>
                                <td class="sum-val">- Rp {{ number_format($penjualan->potongan, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            @if ($hasPpn)
                            @php
                                $ppnVal = !empty($penjualan->ppn) ? $penjualan->ppn : $autoPpnPersen;
                                $ppnAmount = !empty($penjualan->ppn) ? (($penjualan->ppn / 100) * $penjualan->total_harga) : $autoPpnNominal;
                                $isWapuPpn = $penjualan->is_wapu;
                            @endphp
                            <tr>
                                <td class="sum-label">PPN ({{ $ppnVal }}%){{ $isWapuPpn ? ' (WAPU ' . $penjualan->kode_ppn . ')' : '' }}</td>
                                <td class="sum-val">{{ $isWapuPpn ? 'Rp ' . number_format($ppnAmount, 0, ',', '.') . ' (Dipungut Pemungut)' : '+ Rp ' . number_format($ppnAmount, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            @if ($hasPph)
                            <tr>
                                <td class="sum-label">PPH ({{ $penjualan->pph }}%)</td>
                                <td class="sum-val">- Rp {{ number_format($penjualan->pph_nominal_calc, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            @if ($hasBiayaExpress)
                            <tr>
                                <td class="sum-label">Biaya Express</td>
                                <td class="sum-val">+ Rp {{ number_format($biayaExpress, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            @if ($hasOngkir)
                            <tr>
                                <td class="sum-label">Ongkir</td>
                                <td class="sum-val">+ Rp {{ number_format($biayaOngkir, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            <tr class="sum-total-row">
                                <td>Total Pembayaran</td>
                                <td class="text-right">Rp {{ number_format($penjualan->total_pembayaran, 0, ',', '.') }}</td>
                            </tr>
                            @if (!empty($penjualan->dp) && (float)$penjualan->dp > 0)
                            <tr>
                                <td class="sum-label">DP / Panjar</td>
                                <td class="sum-val">- Rp {{ number_format($penjualan->dp, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            <tr class="{{ $isLunas ? 'sum-sisa-lunas' : 'sum-sisa-belum' }}">
                                <td>Sisa Pembayaran</td>
                                <td class="text-right">Rp {{ $sisaBayarMod }}</td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>
        </div>
    </div>

    {{-- FOOTER BAR (diletakkan di akhir body agar DomPDF hanya menampilkannya di bagian bawah halaman terakhir) --}}
    <div class="footer-bar">
        <table class="footer-table">
            <tr>
                <td style="text-align: center; padding-top: 5px;">
                    PT. Total Karya Berkah &mdash; Member of KADIN INDONESIA
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
