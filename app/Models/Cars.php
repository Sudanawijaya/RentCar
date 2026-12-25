<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Cars extends Model
{
    use HasFactory;

    protected $table = 'cars'; // Sesuaikan dengan nama tabel Anda
    protected $primaryKey = 'id_cars';
    
    // Tentukan atribut yang bisa diisi (fillable)
    protected $fillable = [
        'name_car',
        'plat',
        'speed',
        'seats',
        'description',
        'image',
        'price_perday', // Pastikan nama ini sesuai dengan database
    ];

    /**
     * Menghitung total harga sewa berdasarkan durasi sewa
     */
    public function calculateRentalPrice(Carbon $startDate, Carbon $endDate)
    {
        // Hitung jumlah hari sewa
        $days = $startDate->diffInDays($endDate);
        return $this->price_perday * $days; // Pastikan sesuai dengan kolom database
    }
}    
