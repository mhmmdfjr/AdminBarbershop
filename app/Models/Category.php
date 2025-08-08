<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class Category extends Model
    {
        use HasFactory;

        protected $fillable = [
            'nama',
            'biaya',
        ];

        // Tambahkan relasi ini
        public function incomes()
        {
            return $this->belongsToMany(Income::class);
        }
    }
    