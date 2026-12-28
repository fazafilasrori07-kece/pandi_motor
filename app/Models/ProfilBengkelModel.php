<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilBengkelModel extends Model
{
    protected $table            = 'profil_bengkel';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'nama_pemilik',
        'jabatan',
        'no_hp',
        'instagram',
        'tiktok',
        'alamat',
        'jam_operasional',
        'deskripsi',
        'foto',
        'updated_at',
    ];
    protected $useTimestamps    = false;
    protected $returnType       = 'array';

    /**
     * Ambil satu-satunya baris data profil bengkel.
     * Mengembalikan array kosong jika belum pernah diisi sama sekali.
     */
    public function getProfil(): array
    {
        return $this->first() ?? [];
    }
}