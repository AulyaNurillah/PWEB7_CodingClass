<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model {
    use HasFactory;
    protected $table = 'transaksi';
    protected $fillable = ['pengguna_id','paket_id','tanggal','status'];

    public function pengguna() {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }
    public function paket() {
        return $this->belongsTo(Paket::class, 'paket_id');
    }
}
