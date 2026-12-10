<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('inovasi_daerahs')]
#[Fillable([
    'judul_inovasi',
    'slug',
    'nama_perangkat_daerah',
    'nama_inovator',
    'tahapan_inovasi',
    'inisiator_inovasi',
    'jenis_inovasi',
    'bentuk_inovasi',
    'urusan_pemerintahan',
    'waktu_uji_coba',
    'waktu_penerapan',
    'tahun_inovasi',
    'rancang_bangun',
    'tujuan_inovasi',
    'manfaat_inovasi',
    'hasil_inovasi',
    'gambar_cover',
    'dokumen_pedoman',
    'link_video',
    'link_aplikasi',
    'is_published',
    'views_count',
    'user_id',
])]
class InovasiDaerah extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'waktu_uji_coba' => 'date',
            'waktu_penerapan' => 'date',
            'tahun_inovasi' => 'integer',
            'is_published' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}