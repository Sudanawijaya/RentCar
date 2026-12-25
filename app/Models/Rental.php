<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    // Tentukan primary key jika berbeda dengan default (id)
    protected $primaryKey = 'id_rentals';

    // Tentukan apakah primary key auto increment atau tidak
    public $incrementing = true;  // Defaultnya adalah true, bisa disesuaikan jika diperlukan

    // Tentukan atribut yang bisa diisi (fillable)
    protected $fillable = [
        'id_users', 'id_cars', 'name_car', 'plat', 'tanggal_disewa', 'tanggal_kembali', 'name', 'price', 'status', 'payment'
    ];

    // Relasi ke model Cars (Setiap rental memiliki satu mobil)
    public function car()
    {
        return $this->belongsTo(Cars::class, 'id_cars', 'id_cars'); // Pastikan kolom id_cars sesuai
    }

    // Relasi ke model User (Setiap rental memiliki satu pengguna)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id'); // 'id' adalah kolom default primary key untuk tabel users
    }

    // Optional: jika Anda ingin membuat accessor untuk harga
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, ',', '.');
    }
}
