<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = ['nama', 'jenis', 'icon'];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    // LOGIKA 1: switch-case buat nentuin icon
    public function getIconAttribute($value)
    {
        switch (strtolower($this->nama)) {
            case 'gaji':
                return '💰';
            case 'jajan':
            case 'makanan':
                return '🍔';
            case 'transport':
                return '🚌';
            case 'belanja':
                return '🛍️';
            case 'tabungan':
                return '🏦';
            default:
                return $value ?? '📌';
        }
    }
}