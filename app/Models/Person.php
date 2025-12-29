<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Person extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'persons';

    protected $fillable = [
        'nik', 'first_name', 'last_name', 'birth_place', 'birth_date', 'gender', 'phone',
        'address', 'religion', 'education', 'profession', 'marital_status', 'nationality',
        'provinsi', 'kabupaten', 'kecamatan', 'kelurahan', 'kode_wilayah',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function babyCertificates()
    {
        return $this->hasMany(BirthCertificate::class, 'baby_id');
    }

    public function fatherCertificates()
    {
        return $this->hasMany(BirthCertificate::class, 'father_id');
    }

    public function motherCertificates()
    {
        return $this->hasMany(BirthCertificate::class, 'mother_id');
    }

    public function reporterCertificates()
    {
        return $this->hasMany(BirthCertificate::class, 'reporter_id');
    }

    public function witness1Certificates()
    {
        return $this->hasMany(BirthCertificate::class, 'witness1_id');
    }

    public function witness2Certificates()
    {
        return $this->hasMany(BirthCertificate::class, 'witness2_id');
    }

    public function husbandMarriages()
    {
        return $this->hasMany(Marriage::class, 'husband_id');
    }

    public function wifeMarriages()
    {
        return $this->hasMany(Marriage::class, 'wife_id');
    }
}