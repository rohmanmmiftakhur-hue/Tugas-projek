<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

use App\Models\Karyawan;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $table = 'admins';

    protected $primaryKey = 'id';

    protected $fillable = [
        'karyawan_id',
        'nik',
        'nama',
        'email',
        'password',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
