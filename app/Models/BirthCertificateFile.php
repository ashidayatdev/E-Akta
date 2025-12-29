<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BirthCertificateFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'birth_certificate_id',
        
        // Dokumen Wajib
        'birth_certificate_path',
        'ktp_parent_path',
        'ktp_witness_path',
        'kartu_keluarga_path',
        'buku_nikah_1_path',
        'buku_nikah_2_path',
        
        // Dokumen Opsional
        'other_document_path',              
    ];

    public function certificate()
    {
        return $this->belongsTo(BirthCertificate::class, 'birth_certificate_id');
    }

    // Method untuk mengecek apakah semua dokumen wajib sudah diupload
    public function allRequiredDocumentsUploaded()
    {
        return !empty($this->birth_certificate_path) &&
               !empty($this->ktp_parent_path) &&
               !empty($this->ktp_witness_path) &&
               !empty($this->kartu_keluarga_path) &&
               !empty($this->buku_nikah_1_path) &&
               !empty($this->buku_nikah_2_path);
    }

    // Method untuk mendapatkan daftar dokumen yang belum diupload
    public function getMissingDocuments()
    {
        $missing = [];
        
        $requiredDocs = [
            'Surat Keterangan Lahir' => $this->birth_certificate_path,
            'KTP Orang Tua' => $this->ktp_parent_path,
            'KTP Saksi' => $this->ktp_witness_path,
            'Kartu Keluarga' => $this->kartu_keluarga_path,
            'Buku Nikah Halaman 1' => $this->buku_nikah_1_path,
            'Buku Nikah Halaman 2' => $this->buku_nikah_2_path,
        ];
        
        foreach ($requiredDocs as $name => $path) {
            if (empty($path)) {
                $missing[] = $name;
            }
        }
        
        return $missing;
    }

    // Method untuk mendapatkan path dokumen berdasarkan tipe
    public function getDocumentPath($documentType)
    {
        $pathField = $documentType . '_path';
        
        if (in_array($pathField, $this->fillable) && !empty($this->$pathField)) {
            return $this->$pathField;
        }
        
        return null;
    }

    // Method untuk mengecek apakah dokumen tertentu sudah diupload
    public function hasDocument($documentType)
    {
        $pathField = $documentType . '_path';
        return !empty($this->$pathField);
    }

    // Method untuk mendapatkan semua dokumen sebagai array
    public function getAllDocuments()
    {
        return [
            'birth_certificate' => $this->birth_certificate_path,
            'ktp_parent' => $this->ktp_parent_path,
            'ktp_witness' => $this->ktp_witness_path,
            'kartu_keluarga' => $this->kartu_keluarga_path,
            'buku_nikah_1' => $this->buku_nikah_1_path,
            'buku_nikah_2' => $this->buku_nikah_2_path,
            'other_document' => $this->other_document_path,
        ];
    }

    // Method untuk mendapatkan URL dokumen (jika menggunakan storage link)
    public function getDocumentUrl($documentType)
    {
        $path = $this->getDocumentPath($documentType);
        
        if ($path) {
            return asset('storage/' . $path);
        }
        
        return null;
    }
}