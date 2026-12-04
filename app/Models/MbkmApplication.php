<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MbkmApplication extends Model
{
    use HasFactory;

    public const MAX_CONVERSION_SKS = 20;

    protected $guarded = ['id'];

    protected $casts = [
        'converted_courses' => 'array',
        'approved_at' => 'datetime',
        'advisor_approved_at' => 'datetime',
    ];

    /**
     * Full catalog of 20 MBKM conversion courses (each 2 or 3 SKS).
     *
     * @return array<int, array{code: string, name: string, sks: int}>
     */
    public static function conversionCatalog(): array
    {
        return [
            ['code' => 'MBKM501', 'name' => 'Praktik Industri Telekomunikasi & Komputasi Awan', 'sks' => 3],
            ['code' => 'MBKM502', 'name' => 'Proyek Rekayasa Perangkat Lunak Industri', 'sks' => 3],
            ['code' => 'MBKM503', 'name' => 'Analisis & Arsitektur Sistem Enterprise', 'sks' => 3],
            ['code' => 'MBKM504', 'name' => 'Komunikasi Profesional & Budaya Kerja TI', 'sks' => 2],
            ['code' => 'MBKM505', 'name' => 'Etika Profesi & Tata Kelola Digital', 'sks' => 2],
            ['code' => 'MBKM506', 'name' => 'Pengembangan Aplikasi Web Terdistribusi', 'sks' => 3],
            ['code' => 'MBKM507', 'name' => 'Pengembangan Aplikasi Mobile Industri', 'sks' => 3],
            ['code' => 'MBKM508', 'name' => 'Rekayasa Data & Pipeline Analitik', 'sks' => 3],
            ['code' => 'MBKM509', 'name' => 'Penerapan Pembelajaran Mesin Terapan', 'sks' => 3],
            ['code' => 'MBKM510', 'name' => 'Operasi DevOps & Otomasi Infrastruktur', 'sks' => 3],
            ['code' => 'MBKM511', 'name' => 'Keamanan Siber & Audit Aplikasi', 'sks' => 3],
            ['code' => 'MBKM512', 'name' => 'Desain Pengalaman Pengguna (UI/UX) Industri', 'sks' => 2],
            ['code' => 'MBKM513', 'name' => 'Pengujian & Penjaminan Mutu Perangkat Lunak', 'sks' => 2],
            ['code' => 'MBKM514', 'name' => 'Manajemen Proyek Agile & Kolaborasi Tim', 'sks' => 2],
            ['code' => 'MBKM515', 'name' => 'Pengelolaan Basis Data Skala Besar', 'sks' => 3],
            ['code' => 'MBKM516', 'name' => 'Integrasi API & Layanan Mikro', 'sks' => 3],
            ['code' => 'MBKM517', 'name' => 'Sistem Tertanam & Internet of Things Industri', 'sks' => 3],
            ['code' => 'MBKM518', 'name' => 'Transformasi Digital & Strategi Produk TI', 'sks' => 2],
            ['code' => 'MBKM519', 'name' => 'Kepemimpinan Teknis & Pemangku Kepentingan', 'sks' => 2],
            ['code' => 'MBKM520', 'name' => 'Pelaporan Ilmiah & Seminar Praktik Lapangan', 'sks' => 2],
        ];
    }

    /**
     * Default 20-SKS conversion subset used when no specific subset is provided.
     *
     * @return array<int, array{code: string, name: string, sks: int}>
     */
    public static function defaultConversions(): array
    {
        $defaultCodes = ['MBKM501', 'MBKM502', 'MBKM503', 'MBKM504', 'MBKM505', 'MBKM506', 'MBKM512', 'MBKM513']; // 3+3+3+2+2+3+2+2 = 20 SKS

        return array_values(array_filter(
            self::conversionCatalog(),
            fn (array $item) => in_array($item['code'], $defaultCodes, true)
        ));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function advisorApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advisor_approved_by');
    }
}
