<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'nama',
        'nim',
        'email',
        'jurusan',
        'angkatan',
    ];

    /**
     * Get validation rules for Mahasiswa.
     *
     * @param int|null $id
     * @return array
     */
    public static function rules($id = null): array
    {
        return [
            'nim'      => 'required|string|max:20|unique:mahasiswas,nim,' . $id,
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|unique:mahasiswas,email,' . $id,
            'jurusan'  => 'required|string|max:100',
            'angkatan' => 'required|integer|min:2000|max:' . (date('Y') + 1),
        ];
    }
}
