<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PenjualanTokabe extends Model
{
    use HasFactory;
    use SoftDeletes;


    protected $table = "penjualan_tokabe";
    protected $guarded = [];
    protected $fillable = [
        'invoice',
        'nomor_invoice',
        'tgl_penjualan',
        'customer',
        'perusahaan',
        'no_telepon',
        'admin',
        'order_by',
        'nama_sales',
        'tgl_selesai',
        'layanan',
        'biaya_express',
        'pengantaran',
        'ongkir',
        'alamat_pengiriman',
        'jumlah_item',
        'dp',
        'potongan',
        'jenis_pembayaran',
        'no_rek',
        'total_harga',
        'status',
        'diskon',
        'ppn',
        'kode_ppn',
        'total_pembayaran',
        'sisa_pembayaran',
        'approval',
        'approved_at',
        'approved_by',
        'alasan_batal',
        'is_custom',
        'is_telkomsel',
        'is_padi_umkm',
        'kategori_invoice_id',
        'npwp',
        'jenis_identitas_pajak',
        'no_faktur_pajak',
        'no_bukti_potong_pph',
        'no_po',
        'no_bast',
        'reference_buyer',
        'bill_to_address',
        'pay_to_name',
        'pay_to_address',
        'pay_to_email',
        'faktur_pajak_status',
    ];

    protected $casts = [
        'is_padi_umkm' => 'boolean',
        'is_telkomsel' => 'boolean',
    ];

    public function kategoriInvoice()
    {
        return $this->belongsTo(KategoriInvoice::class, 'kategori_invoice_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'admin');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_by');
    }

    public function penjualanBarang()
    {
        return $this->hasMany(PenjualanJasaTokabe::class, 'penjualan_id');
    }

    public function approvalRequests()
    {
        return $this->hasMany(InvoiceApprovalRequest::class, 'invoice_id');
    }

    public function latestApprovalRequest()
    {
        return $this->hasOne(InvoiceApprovalRequest::class, 'invoice_id')->latestOfMany();
    }

    /**
     * Resolve effective tax identity type for legacy and new invoices
     */
    public function getEffectiveJenisIdentitasPajakAttribute(): string
    {
        $jenis = trim((string) ($this->jenis_identitas_pajak ?? ''));
        if (in_array($jenis, ['NPWP', 'NIK', 'Non-PKP'], true)) {
            return $jenis;
        }
        return !empty($this->npwp) ? 'NPWP' : 'Non-PKP';
    }

    /**
     * Helper to check if faktur pajak is already completed
     */
    public function isFakturPajakLengkap(): bool
    {
        return !empty($this->no_faktur_pajak);
    }

    /**
     * PPN dipungut oleh Pemungut (WAPU) — Kode Faktur 02 / 03: PPN tidak ditagihkan ke kas.
     * Aman untuk instance model Eloquent maupun stdClass dari DB::table().
     */
    public static function isWapuInvoice(object $inv): bool
    {
        return (float) ($inv->ppn ?? 0) > 0
            && in_array((string) ($inv->kode_ppn ?? ''), ['02', '03'], true);
    }

    /**
     * Nominal PPh (Rupiah) yang benar-benar dipotong. Mendukung PPh khusus item jasa
     * dengan menurunkannya dari total tersimpan; fallback ke persen × DPP untuk data lama.
     * Aman untuk instance model Eloquent maupun stdClass dari DB::table().
     */
    public static function calcPphNominal(object $inv): int
    {
        $pct = (float) ($inv->pph ?? 0);
        if ($pct <= 0) {
            return 0;
        }

        $totalHarga = (float) ($inv->total_harga ?? 0);
        $fullPph = (int) round($totalHarga * $pct / 100);
        $hasLegacyAdj = (float) ($inv->diskon ?? 0) > 0 || (float) ($inv->potongan ?? 0) > 0;
        if ($hasLegacyAdj) {
            return $fullPph;
        }

        $ppnPct = (float) ($inv->ppn ?? 0);
        $ppnNom = $ppnPct > 0 ? (int) round($totalHarga * $ppnPct / 100) : 0;
        $ppnTagih = self::isWapuInvoice($inv) ? 0 : $ppnNom;
        $derived = (int) round(
            $totalHarga + $ppnTagih
            + (float) ($inv->biaya_express ?? 0) + (float) ($inv->ongkir ?? 0)
            - (float) ($inv->total_pembayaran ?? 0)
        );

        return ($derived > 0 && $derived <= $fullPph + 1) ? $derived : $fullPph;
    }

    /**
     * PPN dipungut oleh Pemungut (WAPU) — Kode Faktur 02 / 03: PPN tidak ditagihkan ke kas.
     */
    public function getIsWapuAttribute(): bool
    {
        return self::isWapuInvoice($this);
    }

    /**
     * Nominal PPN (Rupiah) dari persentase × DPP.
     */
    public function getPpnNominalCalcAttribute(): int
    {
        $pct = (float) ($this->ppn ?? 0);
        return $pct > 0 ? (int) round($this->total_harga * $pct / 100) : 0;
    }

    /**
     * Nominal PPh (Rupiah) yang benar-benar dipotong. Mendukung PPh khusus item jasa
     * dengan menurunkannya dari total tersimpan; fallback ke persen × DPP untuk data lama.
     */
    public function getPphNominalCalcAttribute(): int
    {
        return self::calcPphNominal($this);
    }

    /**
     * Accessor for status_faktur_pajak
     */
    public function getStatusFakturPajakAttribute(): string
    {
        return $this->isFakturPajakLengkap() ? 'Selesai' : 'Belum Diisi';
    }

    /**
     * Check if invoice is currently locked for admin
     */
    public function isLockedForAdmin(): bool
    {
        return $this->approval !== 'Unlock';
    }
}
