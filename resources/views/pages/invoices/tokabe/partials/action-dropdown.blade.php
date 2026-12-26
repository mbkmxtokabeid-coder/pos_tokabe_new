@php
    $isOwnerTkb = Auth::check() && Auth::user()->isOwner();
    $isAdminTkb = Auth::check() && Auth::user()->isAdmin();
    $waTargetTkb = '628116029999';

    $labelJenis = $isCustom ? 'invoice custom' : 'invoice';
    $msgEditTkb = urlencode("Halo, saya ingin mengajukan permintaan perubahan data (Edit) untuk {$labelJenis} *#{$inv->nomor_invoice}* atas nama *{$inv->customer}*. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman approval:\n" . url("/tokabe-approval/{$inv->id}"));
    $msgUnlockTkb = urlencode("Halo, saya ingin meminta approval untuk membuka akses invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}* guna pengisian Nomor Faktur Pajak. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman approval:\n" . url("/tokabe-approval/{$inv->id}"));
    $msgLunasTkb = urlencode("Halo, saya ingin Request perubahan status pelunasan untuk invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}*. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman ubah status pelunasan:\n" . url("/tokabe-pelunasan/{$inv->id}"));
    $msgBatalTkb = urlencode("Halo, saya ingin Request pembatalan untuk invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}*. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman pembatalan invoice:\n" . url("/tokabe-batal/{$inv->id}"));
    $msgHapusTkb = urlencode("Halo, saya ingin meminta persetujuan untuk MENGHAPUS {$labelJenis} *#{$inv->nomor_invoice}* atas nama *{$inv->customer}*. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman konfirmasi hapus invoice:\n" . url("/tokabe-delete/{$inv->id}"));

    $no_hp_cust = preg_replace('/[^0-9]/', '', (string) ($inv->no_telepon ?? ''));
    if (substr($no_hp_cust, 0, 1) === '0') {
        $no_hp_cust = '62' . substr($no_hp_cust, 1);
    }

    $link_khusus_customer = url('/view/download/invoiceTKB/' . $inv->id);
    $pesan_cust = "Invoice : " . $inv->nomor_invoice . "\n";
    $pesan_cust .= "Link Download Invoice:\n";
    $pesan_cust .= $link_khusus_customer . "\n\n";
    $pesan_cust .= "Total Rp " . number_format($inv->total_harga, 0, ',', '.') . "\n";
    if ($inv->ppn > 0) {
        $nominal_ppn = $inv->total_harga * $inv->ppn / 100;
        $pesan_cust .= "PPN (" . $inv->ppn . "%) Rp " . number_format($nominal_ppn, 0, ',', '.') . "\n";
        $pesan_cust .= "-------------------------------------------\n";
        $pesan_cust .= "*Total Pembayaran Rp " . number_format($inv->total_pembayaran, 0, ',', '.') . "*\n\n";
    } else {
        $pesan_cust .= "\n";
    }

    if ($inv->status !== 'Lunas' && $inv->sisa_pembayaran > 0) {
        $pesan_cust .= "Mohon transfer ke:\n";
        $rekDetail = null;
        if (is_numeric($inv->no_rek)) {
            $rekDetail = isset($rekenings) ? ($rekenings[$inv->no_rek] ?? null) : \App\Models\Rekening::find($inv->no_rek);
        }
        if ($rekDetail) {
            $pesan_cust .= $rekDetail->formatted . "\n";
        } elseif ($inv->no_rek == 'BNI') {
            $pesan_cust .= "BNI | A/N : Yusni Kurniasih | No. Rek : 8331119999\n";
        } elseif ($inv->no_rek == 'TKBBNI') {
            $pesan_cust .= "BNI | A/N : PT. Total Karya Berkah | No. Rek : 3528289999\n";
        } else {
            $pesan_cust .= "BSI | A/N : PT. Total Karya Berkah | No. Rek : 3557999999\n";
        }
        $pesan_cust .= "**\n\nApabila sudah melakukan transaksi pembayaran mohon dikirim bukti transfernya";
    } else {
        $pesan_cust .= "Status : Lunas\n**\n\nTerima kasih,\ntokabe.id";
    }

    $canManageTkb = ($isOwnerTkb || !$isAdminTkb || $inv->approval === 'Unlock') && $inv->status !== 'Batal';
    $isTelkomsel = !empty($inv->is_telkomsel);
@endphp

<div class="dropdown d-inline-block">
    <button type="button" class="btn-table-action" aria-label="Aksi invoice" data-bs-toggle="dropdown" aria-expanded="false" data-bs-boundary="window" data-bs-popper-config='{"strategy":"fixed"}'>
        <i class="ri-more-2-fill" style="font-size:16px;"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end" style="background:var(--bg-surface,#0F172A);border:1px solid var(--border-subtle,#1E293B);border-radius:12px;box-shadow:var(--shadow-md,0 4px 12px rgb(0 0 0/0.5));padding:4px;min-width:210px;">
        <li>
            <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ $isTelkomsel ? route('cetak.inv.telkomsel', ['id' => $inv->id, 'type' => 'asli']) : route('cetak.inv.tkb', ['id' => $inv->id, 'type' => 'asli']) }}" target="_blank">
                <i class="ri-printer-line" style="font-size:16px;color:var(--brand,#6366F1);flex-shrink:0;"></i>Cetak Invoice (Asli)
            </a>
        </li>
        <li>
            <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ $isTelkomsel ? route('cetak.inv.telkomsel', ['id' => $inv->id, 'type' => 'copy']) : route('cetak.inv.tkb', ['id' => $inv->id, 'type' => 'copy']) }}" target="_blank">
                <i class="ri-printer-line" style="font-size:16px;color:var(--danger,#EF4444);flex-shrink:0;"></i>Cetak Invoice (Copy)
            </a>
        </li>
        <li>
            <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ $isTelkomsel ? route('cetak.inv.telkomsel', ['id' => $inv->id]) : route('download.inv.tkb', ['id' => $inv->id]) }}" target="_blank">
                <i class="ri-download-line" style="font-size:16px;color:var(--text-tertiary,#94A3B8);flex-shrink:0;"></i>Download
            </a>
        </li>
        <li>
            <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="https://web.whatsapp.com/send?phone={{ $no_hp_cust }}&text={{ urlencode($pesan_cust) }}" target="_blank" rel="noopener noreferrer">
                <i class="ri-whatsapp-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Kirim Invoice (WA)
            </a>
        </li>

        <li style="height:1px;margin:4px 0;background:var(--border-subtle,#1E293B);"></li>

        @if($canManageTkb)
        <li>
            <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ $isTelkomsel ? route('edit.inv.telkomsel', $inv->id) : route('edit.inv.tkb', $inv->id) }}">
                <i class="ri-pencil-line" style="font-size:16px;color:var(--text-tertiary,#94A3B8);flex-shrink:0;"></i>Edit
            </a>
        </li>
        @endif

        @if($isOwnerTkb && $inv->approval === 'Unlock')
        <li>
            <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ route('tokabe.lock', $inv->id) }}">
                <i class="ri-lock-line" style="font-size:16px;color:var(--warning,#F59E0B);flex-shrink:0;"></i>Lock Invoice
            </a>
        </li>
        @endif

        @if($isOwnerTkb && $inv->approval !== 'Unlock')
        <li>
            <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--success-text,#86EFAC);" href="{{ route('tokabe.unlock', $inv->id) }}">
                <i class="ri-lock-unlock-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Unlock Invoice
            </a>
        </li>
        <li>
            <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ route('tokabe.approval.page', $inv->id) }}">
                <i class="ri-shield-check-line" style="font-size:16px;color:var(--info,#06B6D4);flex-shrink:0;"></i>Halaman Approval
            </a>
        </li>
        @endif

        @if($isAdminTkb && !$isOwnerTkb && $inv->approval !== 'Unlock')
        <li>
            <a class="dropdown-item invoice-request invoice-request--edit" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--warning-text,#FCD34D);font-weight:500;" href="https://web.whatsapp.com/send?phone={{ $waTargetTkb }}&text={{ $msgEditTkb }}" target="_blank" rel="noopener noreferrer">
                <i class="ri-whatsapp-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Request Edit (WA)
            </a>
        </li>
        <li>
            <a class="dropdown-item invoice-request invoice-request--unlock" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--warning-text,#FCD34D);font-weight:500;" href="https://web.whatsapp.com/send?phone={{ $waTargetTkb }}&text={{ $msgUnlockTkb }}" target="_blank" rel="noopener noreferrer">
                <i class="ri-whatsapp-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Request Unlock (WA)
            </a>
        </li>
        @endif

        @if($isAdminTkb && !$isOwnerTkb && $inv->status !== 'Lunas' && $inv->status !== 'Batal')
        <li>
            <a class="dropdown-item invoice-request invoice-request--settlement" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--success,#10B981);font-weight:500;" href="https://web.whatsapp.com/send?phone={{ $waTargetTkb }}&text={{ $msgLunasTkb }}" target="_blank" rel="noopener noreferrer">
                <i class="ri-whatsapp-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Request Pelunasan (WA)
            </a>
        </li>
        @endif

        @if($isAdminTkb && !$isOwnerTkb && $inv->status !== 'Batal')
        <li>
            <a class="dropdown-item invoice-request invoice-request--cancel" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--danger,#EF4444);font-weight:500;" href="https://web.whatsapp.com/send?phone={{ $waTargetTkb }}&text={{ $msgBatalTkb }}" target="_blank" rel="noopener noreferrer">
                <i class="ri-whatsapp-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Request Batal (WA)
            </a>
        </li>
        @endif

        @if($isAdminTkb && !$isOwnerTkb)
        <li>
            <a class="dropdown-item invoice-request invoice-request--delete" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--danger,#EF4444);font-weight:500;" href="https://web.whatsapp.com/send?phone={{ $waTargetTkb }}&text={{ $msgHapusTkb }}" target="_blank" rel="noopener noreferrer">
                <i class="ri-whatsapp-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Request Hapus (WA)
            </a>
        </li>
        @endif

        @if($isOwnerTkb && $inv->status == 'Belum Lunas')
        <li>
            <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ route('tokabe.pelunasan.page', $inv->id) }}">
                <i class="ri-money-dollar-circle-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Pelunasan
            </a>
        </li>
        @endif

        @if($isOwnerTkb && $inv->status !== 'Batal')
        <li>
            <button type="button" class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" onclick="confirmBatalTkb('{{ $inv->id }}', '{{ e($inv->nomor_invoice) }}')">
                <i class="ri-folder-reduce-line" style="font-size:16px;color:var(--danger,#EF4444);flex-shrink:0;"></i>Invoice Batal
            </button>
            <form id="form-batal-tkb-{{ $inv->id }}" action="{{ route('tokabe.status.batal', $inv->id) }}" method="POST" style="display:none;">
                @csrf
                <input type="hidden" name="alasan_batal" id="input-alasan-tkb-{{ $inv->id }}">
            </form>
        </li>
        @endif

        @if($isOwnerTkb)
        <li>
            <a class="dropdown-item text-danger" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--danger,#EF4444);" href="{{ route('tokabe.delete.page', $inv->id) }}">
                <i class="ri-delete-bin-line" style="font-size:16px;color:var(--danger,#EF4444);flex-shrink:0;"></i>Hapus Invoice
            </a>
        </li>
        @endif
    </ul>
</div>
