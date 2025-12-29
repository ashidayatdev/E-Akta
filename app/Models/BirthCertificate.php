<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BirthCertificate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'certificate_number', 'baby_id', 'father_id', 'mother_id', 'email_parent',
        'reporter_id', 'witness1_id', 'witness2_id', 'birth_location_type',
        'birth_location_name', 'birth_address', 'birth_date', 'birth_time',
        'birth_type', 'birth_order', 'birth_assistant', 'birth_assistant_name',
        'baby_weight', 'baby_length', 'additional_notes', 'status',
        'rejection_reason', 'revision_notes', 'submitted_by', 'processed_by',
        'submitted_at', 'processed_at', 'approved_at', 'completed_at', 'phone_parent',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'birth_time' => 'datetime:H:i',
        'baby_weight' => 'decimal:2',
        'baby_length' => 'decimal:2',
        'submitted_at' => 'datetime',
        'processed_at' => 'datetime',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Relationships
    public function baby()
    {
        return $this->belongsTo(Person::class, 'baby_id');
    }

    public function father()
    {
        return $this->belongsTo(Person::class, 'father_id');
    }

    public function mother()
    {
        return $this->belongsTo(Person::class, 'mother_id');
    }

    public function reporter()
    {
        return $this->belongsTo(Person::class, 'reporter_id');
    }

    public function witness1()
    {
        return $this->belongsTo(Person::class, 'witness1_id');
    }

    public function witness2()
    {
        return $this->belongsTo(Person::class, 'witness2_id');
    }

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function files()
    {
        return $this->hasOne(BirthCertificateFile::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(BirthCertificateStatusHistory::class);
    }

    public function marriage()
    {
        return $this->hasOneThrough(
            Marriage::class,
            Person::class,
            'id',
            'husband_id',
            'father_id',
            'id'
        )->orWhere(function ($query) {
            $query->whereColumn('marriages.wife_id', 'birth_certificates.mother_id');
        });
    }

    public function scopeByRole($query)
    {
        if (auth()->check() && auth()->user()->role === 'user') {
            $query->where('submitted_by', auth()->id());
        }

        return $query;
    }

}