<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class Income extends Model
    {
        use HasFactory;

        protected $fillable = [
            'jumlah',
            'metode_pembayaran',
            'tanggal_pemasukan',
            'keterangan',
        ];

        // Ubah relasi menjadi belongsToMany
        public function categories()
        {
            return $this->belongsToMany(Category::class);
        }
    }
    