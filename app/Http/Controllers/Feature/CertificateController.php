<?php

namespace App\Http\Controllers\Feature;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BirthCertificate;
use App\Models\BirthCertificateFile;
use App\Models\Person;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\CompletedMail;
use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Facades\View;
use App\Models\User;
use Carbon\Carbon;

class CertificateController extends Controller
{
    public function certificates(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status', 'ALL');

        $baseQuery = BirthCertificate::byRole();

        $statusCounts = [
            'ALL' => (clone $baseQuery)->count(),
            'PERMOHONAN' => (clone $baseQuery)->where('status', 'PERMOHONAN')->count(),
            'REVISI' => (clone $baseQuery)->where('status', 'REVISI')->count(),
            'DISETUJUI' => (clone $baseQuery)->where('status', 'DISETUJUI')->count(),
            'DITOLAK' => (clone $baseQuery)->where('status', 'DITOLAK')->count(),
            'SELESAI' => (clone $baseQuery)->where('status', 'SELESAI')->count(),
        ];

        $query = BirthCertificate::byRole()
            ->with('baby', 'father', 'mother', 'reporter', 'witness1', 'witness2');

        $count = $query->count();

        if ($status !== 'ALL') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('certificate_number', 'like', "%{$search}%")
                ->orWhereHas('baby', fn ($q2) => $q2->where('first_name', 'like', "%{$search}%"))
                ->orWhereHas('father', fn ($q2) => $q2->where('first_name', 'like', "%{$search}%"))
                ->orWhereHas('mother', fn ($q2) => $q2->where('first_name', 'like', "%{$search}%"))
                ->orWhereHas('reporter', fn ($q2) => $q2->where('first_name', 'like', "%{$search}%"));
            });
        }

        $babyDatas = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('features.certificates.index', [
            'babyDatas' => $babyDatas,
            'search' => $search,
            'status' => $status,
            'statusCounts' => $statusCounts,
            'count' => $count,
            'page' => 'overview',
        ]);
    }

    public function addForm()
    {
        return view('features.certificates.index', [
            'page' => 'add',
        ]);
    }

    public function checkNik(Request $request)
    {
        $request->validate([
            'nik' => 'required|digits:16',
            'type' => 'required|in:father,mother,witness1,witness2,reporter'
        ]);

        $person = Person::where('nik', $request->nik)->first();

        if ($person) {
            return response()->json([
                'exists' => true,
                'person' => [
                    'first_name' => $person->first_name,
                    'last_name' => $person->last_name,
                    'full_name' => $person->first_name . ' ' . $person->last_name,
                    'nationality' => $person->nationality,
                    'gender' => $person->gender,
                    'is_editable' => true,
                    'message' => 'Data ditemukan. Anda bisa mengubah nama jika ada perubahan.'
                ]
            ]);
        }

        return response()->json([
            'exists' => false,
            'message' => 'NIK belum terdaftar, silakan isi data lengkap'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'baby_full_name'      => 'required|string|max:255',
            'gender'              => 'required|in:L,P',
            'birth_place_type'    => 'required|string|max:255',
            'birth_place'         => 'required|string|max:255',
            'birth_date'          => 'required|date',
            'birth_time'          => 'required',
            'birth_order'         => 'required|integer|min:1',
            'baby_weight'         => 'required|numeric|min:0.1',
            'baby_length'         => 'required|numeric|min:1',

            'father_full_name'    => 'required|string|max:255',
            'father_nik'          => 'required|digits:16',
            'father_nationality'  => 'required|in:WNI,WNA',
            'mother_full_name'    => 'required|string|max:255',
            'mother_nik'          => 'required|digits:16',
            'mother_nationality'  => 'required|in:WNI,WNA',
            'email_parent'        => 'required|email|max:255',
            'phone_parent'        => 'required|string|max:20',

            'witness1_full_name'    => 'required|string|max:255',
            'witness1_nik'          => 'required|digits:16',
            'witness1_nationality'  => 'required|in:WNI,WNA',
            'witness2_full_name'    => 'required|string|max:255',
            'witness2_nik'          => 'required|digits:16',
            'witness2_nationality'  => 'required|in:WNI,WNA',

            'reporter_full_name'    => 'nullable|string|max:255',
            'reporter_nik'          => 'nullable|digits:16',
            'reporter_nationality'  => 'nullable|in:WNI,WNA',

            'birth_type'          => 'required|string|max:255',
            'birth_assistant'     => 'required|string|max:255',
            'address'             => 'required|string|max:500',

            'surat_keterangan_lahir' => 'required|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
            'ktp_parent' => 'required|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
            'ktp_witness' => 'required|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
            'kartu_keluarga' => 'required|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
            'buku_nikah_1' => 'required|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
            'buku_nikah_2' => 'required|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
            
            'dokumen_lainnya' => 'nullable|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
        ]);

        $userId = Auth::id();
        $dataUser = User::findOrFail($userId);
        $profession = $dataUser->person->profession ?? 'Admin';

        $year = Carbon::now()->year;
        $last = BirthCertificate::whereYear('created_at', $year)->orderBy('id', 'desc')->first();
        $newNumber = $last ? intval(substr($last->certificate_number, -6)) + 1 : 1;
        $formattedNumber = str_pad($newNumber, 6, '0', STR_PAD_LEFT);
        $birthCertificateNumber = "AKT-$year-$formattedNumber";

        $babyNameParts = explode(' ', trim($request->baby_full_name));
        $babyFirstName = array_shift($babyNameParts);
        $babyLastName = implode(' ', $babyNameParts);

        $fatherNameParts = explode(' ', trim($request->father_full_name));
        $fatherFirstName = array_shift($fatherNameParts);
        $fatherLastName = implode(' ', $fatherNameParts);

        $motherNameParts = explode(' ', trim($request->mother_full_name));
        $motherFirstName = array_shift($motherNameParts);
        $motherLastName = implode(' ', $motherNameParts);

        $witness1NameParts = explode(' ', trim($request->witness1_full_name));
        $witness1FirstName = array_shift($witness1NameParts);
        $witness1LastName = implode(' ', $witness1NameParts);

        $witness2NameParts = explode(' ', trim($request->witness2_full_name));
        $witness2FirstName = array_shift($witness2NameParts);
        $witness2LastName = implode(' ', $witness2NameParts);

        DB::beginTransaction();

        try {
            $isReporterFather = false;
            $isReporterMother = false;
            $reporterFirstName = '';
            $reporterLastName = '';
            $reporterNik = '';
            $reporterNationality = '';

            if (empty($request->reporter_full_name) || empty($request->reporter_nik)) {
                if (!empty($request->father_full_name) && !empty($request->father_nik)) {
                    $reporterFirstName = $fatherFirstName;
                    $reporterLastName = $fatherLastName;
                    $reporterNik = $request->father_nik;
                    $reporterNationality = $request->father_nationality;
                    $isReporterFather = true;
                    $isReporterMother = false;
                } elseif (!empty($request->mother_full_name) && !empty($request->mother_nik)) {
                    $reporterFirstName = $motherFirstName;
                    $reporterLastName = $motherLastName;
                    $reporterNik = $request->mother_nik;
                    $reporterNationality = $request->mother_nationality;
                    $isReporterFather = false;
                    $isReporterMother = true;
                }
            } else {
                if ($request->reporter_full_name == $request->father_full_name || $request->reporter_nik == $request->father_nik) {
                    $reporterFirstName = $fatherFirstName;
                    $reporterLastName = $fatherLastName;
                    $reporterNik = $request->father_nik;
                    $reporterNationality = $request->father_nationality;
                    $isReporterFather = true;
                    $isReporterMother = false;
                } elseif ($request->reporter_full_name == $request->mother_full_name || $request->reporter_nik == $request->mother_nik) {
                    $reporterFirstName = $motherFirstName;
                    $reporterLastName = $motherLastName;
                    $reporterNik = $request->mother_nik;
                    $reporterNationality = $request->mother_nationality;
                    $isReporterFather = false;
                    $isReporterMother = true;
                } else {
                    $reporterNameParts = explode(' ', trim($request->reporter_full_name));
                    $reporterFirstName = array_shift($reporterNameParts);
                    $reporterLastName = implode(' ', $reporterNameParts);
                    $reporterNik = $request->reporter_nik;
                    $reporterNationality = $request->reporter_nationality;
                    $isReporterFather = false;
                    $isReporterMother = false;
                }
            }

            $baby = Person::create([
                'nik' => $birthCertificateNumber,
                'first_name' => $babyFirstName,
                'last_name' => $babyLastName,
                'gender' => $request->gender,
                'nationality' => 'WNI',
            ]);

            $father = Person::updateOrCreate(
                ['nik' => $request->father_nik],
                [
                    'first_name' => $fatherFirstName,
                    'last_name' => $fatherLastName,
                    'gender' => 'L',
                    'nationality' => $request->father_nationality,
                ]
            );

            $mother = Person::updateOrCreate(
                ['nik' => $request->mother_nik],
                [
                    'first_name' => $motherFirstName,
                    'last_name' => $motherLastName,
                    'gender' => 'P',
                    'nationality' => $request->mother_nationality,
                ]
            );

            $witness1 = Person::updateOrCreate(
                ['nik' => $request->witness1_nik],
                [
                    'first_name' => $witness1FirstName,
                    'last_name' => $witness1LastName,
                    'nationality' => $request->witness1_nationality,
                ]
            );

            $witness2 = Person::updateOrCreate(
                ['nik' => $request->witness2_nik],
                [
                    'first_name' => $witness2FirstName,
                    'last_name' => $witness2LastName,
                    'nationality' => $request->witness2_nationality,
                ]
            );

            if (!$isReporterFather && !empty($reporterNik)) {
                $reporter = Person::updateOrCreate(
                    ['nik' => $reporterNik],
                    [
                        'first_name' => $reporterFirstName,
                        'last_name' => $reporterLastName,
                        'nationality' => $reporterNationality,
                    ]
                );
                $reporterId = $reporter->id;
            } else {
                $reporterId = $father->id;
            }

            $birthCertificate = BirthCertificate::create([
                'reporter_id' => $reporterId,
                'certificate_number' => $birthCertificateNumber,
                'baby_id' => $baby->id,
                'father_id' => $father->id,
                'mother_id' => $mother->id,
                'email_parent' => $request->email_parent,
                'phone_parent' => $request->phone_parent,
                'witness1_id' => $witness1->id,
                'witness2_id' => $witness2->id,
                'birth_location_type' => $request->birth_place_type,
                'birth_location_name' => $request->birth_place,
                'birth_address' => $request->address,
                'birth_date' => $request->birth_date,
                'birth_time' => $request->birth_time,
                'birth_type' => $request->birth_type,
                'birth_order' => $request->birth_order,
                'birth_assistant' => $request->birth_assistant,
                'birth_assistant_name' => $profession,
                'baby_weight' => $request->baby_weight,
                'baby_length' => $request->baby_length,
                'additional_notes' => '-',
                'status' => 'PERMOHONAN',
                'submitted_by' => $userId,
                'submitted_at' => now(),
            ]);

            $certificateDir = 'birth-certificates/' . $birthCertificateNumber;
            $documents = [];
            
            $docTypes = [
                'surat_keterangan_lahir' => '/surat-keterangan-lahir',
                'ktp_parent' => '/ktp-parent',
                'ktp_witness' => '/ktp-witness',
                'kartu_keluarga' => '/kartu-keluarga',
                'buku_nikah_1' => '/buku-nikah-1',
                'buku_nikah_2' => '/buku-nikah-2',
                'dokumen_lainnya' => '/dokumen-lainnya'
            ];
            
            foreach ($docTypes as $field => $subDir) {
                if ($request->hasFile($field)) {
                    $documents[$field] = $request->file($field)
                        ->store($certificateDir . $subDir, 'public');
                }
            }

            BirthCertificateFile::create([
                'birth_certificate_id' => $birthCertificate->id,
                'birth_certificate_path' => $documents['surat_keterangan_lahir'] ?? null,
                'ktp_parent_path' => $documents['ktp_parent'] ?? null,
                'ktp_witness_path' => $documents['ktp_witness'] ?? null,
                'kartu_keluarga_path' => $documents['kartu_keluarga'] ?? null,
                'buku_nikah_1_path' => $documents['buku_nikah_1'] ?? null,
                'buku_nikah_2_path' => $documents['buku_nikah_2'] ?? null,
                'other_document_path' => $documents['dokumen_lainnya'] ?? null,
            ]);

            DB::commit();
            
            return back()->with('success', 'Akta berhasil dibuat dengan nomor: ' . $birthCertificateNumber);

        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('Error creating birth certificate: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->withErrors('Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function editForm($id)
    {
        // Tambahkan byRole() untuk kontrol akses
        $birthCertificate = BirthCertificate::byRole()
            ->with([
                'baby',
                'father', 
                'mother',
                'witness1',
                'witness2',
                'reporter',
                'files' 
            ])->findOrFail($id);

        $isReporterFather = ($birthCertificate->reporter_id == $birthCertificate->father_id);

        $formData = [
            'baby_full_name' => $birthCertificate->baby->first_name . ' ' . $birthCertificate->baby->last_name,
            'gender' => $birthCertificate->baby->gender,
            'birth_place_type' => $birthCertificate->birth_location_type,
            'birth_place' => $birthCertificate->birth_location_name,
            'birth_date' => $birthCertificate->birth_date,
            'birth_time' => $birthCertificate->birth_time,
            'birth_order' => $birthCertificate->birth_order,
            'baby_weight' => $birthCertificate->baby_weight,
            'baby_length' => $birthCertificate->baby_length,

            'father_full_name' => $birthCertificate->father->first_name . ' ' . $birthCertificate->father->last_name,
            'father_nik' => $birthCertificate->father->nik,
            'father_nationality' => $birthCertificate->father->nationality,
            'mother_full_name' => $birthCertificate->mother->first_name . ' ' . $birthCertificate->mother->last_name,
            'mother_nik' => $birthCertificate->mother->nik,
            'mother_nationality' => $birthCertificate->mother->nationality,
            
            'email_parent' => $birthCertificate->email_parent ?? '',
            'phone_parent' => $birthCertificate->phone_parent ?? '',

            'witness1_full_name' => $birthCertificate->witness1->first_name . ' ' . $birthCertificate->witness1->last_name,
            'witness1_nik' => $birthCertificate->witness1->nik,
            'witness1_nationality' => $birthCertificate->witness1->nationality,
            'witness2_full_name' => $birthCertificate->witness2->first_name . ' ' . $birthCertificate->witness2->last_name,
            'witness2_nik' => $birthCertificate->witness2->nik,
            'witness2_nationality' => $birthCertificate->witness2->nationality,

            'reporter_full_name' => $birthCertificate->reporter->first_name . ' ' . $birthCertificate->reporter->last_name,
            'reporter_nik' => $birthCertificate->reporter->nik,
            'reporter_nationality' => $birthCertificate->reporter->nationality,
            
            'is_reporter_father' => $isReporterFather,

            'birth_type' => $birthCertificate->birth_type,
            'birth_assistant' => $birthCertificate->birth_assistant,
            'address' => $birthCertificate->birth_address,
        ];

        $fileRecord = $birthCertificate->files->first();

        return view('features.certificates.index', [
            'birthCertificate' => $birthCertificate,
            'formData' => $formData,
            'fileRecord' => $fileRecord,
            'page' => 'edit',
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'baby_full_name'      => 'required|string|max:255',
            'gender'              => 'required|in:L,P',
            'birth_place_type'    => 'required|string|max:255',
            'birth_place'         => 'required|string|max:255',
            'birth_date'          => 'required|date',
            'birth_time'          => 'required',
            'birth_order'         => 'required|integer|min:1',
            'baby_weight'         => 'required|numeric|min:0.1',
            'baby_length'         => 'required|numeric|min:1',

            'father_full_name'    => 'required|string|max:255',
            'father_nik'          => 'required|digits:16',
            'father_nationality'  => 'required|in:WNI,WNA',
            'mother_full_name'    => 'required|string|max:255',
            'mother_nik'          => 'required|digits:16',
            'mother_nationality'  => 'required|in:WNI,WNA',
            'email_parent'        => 'required|email|max:255',
            'phone_parent'        => 'required|string|max:20',

            'witness1_full_name'    => 'required|string|max:255',
            'witness1_nik'          => 'required|digits:16',
            'witness1_nationality'  => 'required|in:WNI,WNA',
            'witness2_full_name'    => 'required|string|max:255',
            'witness2_nik'          => 'required|digits:16',
            'witness2_nationality'  => 'required|in:WNI,WNA',

            'reporter_full_name'    => 'nullable|string|max:255',
            'reporter_nik'          => 'nullable|digits:16',
            'reporter_nationality'  => 'nullable|in:WNI,WNA',

            'birth_type'          => 'required|string|max:255',
            'birth_assistant'     => 'required|string|max:255',
            'address'             => 'required|string|max:500',

            'surat_keterangan_lahir' => 'nullable|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
            'ktp_parent' => 'nullable|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
            'ktp_witness' => 'nullable|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
            'kartu_keluarga' => 'nullable|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
            'buku_nikah_1' => 'nullable|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
            'buku_nikah_2' => 'nullable|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
            
            'dokumen_lainnya' => 'nullable|image|mimes:jpg,jpeg,jpeg,jpe,jfif,pjpeg,pjp,png,bmp,gif,webp|max:5120',
        ]);

        DB::beginTransaction();

        try {
            // Tambahkan byRole() untuk kontrol akses
            $birthCertificate = BirthCertificate::byRole()
                ->with([
                    'baby', 'father', 'mother', 'witness1', 'witness2', 'reporter', 'files'
                ])->findOrFail($id);

            $babyNameParts = explode(' ', trim($request->baby_full_name));
            $babyFirstName = array_shift($babyNameParts);
            $babyLastName = implode(' ', $babyNameParts);

            $fatherNameParts = explode(' ', trim($request->father_full_name));
            $fatherFirstName = array_shift($fatherNameParts);
            $fatherLastName = implode(' ', $fatherNameParts);

            $motherNameParts = explode(' ', trim($request->mother_full_name));
            $motherFirstName = array_shift($motherNameParts);
            $motherLastName = implode(' ', $motherNameParts);

            $witness1NameParts = explode(' ', trim($request->witness1_full_name));
            $witness1FirstName = array_shift($witness1NameParts);
            $witness1LastName = implode(' ', $witness1NameParts);

            $witness2NameParts = explode(' ', trim($request->witness2_full_name));
            $witness2FirstName = array_shift($witness2NameParts);
            $witness2LastName = implode(' ', $witness2NameParts);

            $isReporterFather = false;
            $isReporterMother = false;
            $reporterFirstName = '';
            $reporterLastName = '';
            $reporterNik = '';
            $reporterNationality = '';

            if (empty($request->reporter_full_name) || empty($request->reporter_nik)) {
                if (!empty($request->father_full_name) && !empty($request->father_nik)) {
                    $reporterFirstName = $fatherFirstName;
                    $reporterLastName = $fatherLastName;
                    $reporterNik = $request->father_nik;
                    $reporterNationality = $request->father_nationality;
                    $isReporterFather = true;
                    $isReporterMother = false;
                } elseif (!empty($request->mother_full_name) && !empty($request->mother_nik)) {
                    $reporterFirstName = $motherFirstName;
                    $reporterLastName = $motherLastName;
                    $reporterNik = $request->mother_nik;
                    $reporterNationality = $request->mother_nationality;
                    $isReporterFather = false;
                    $isReporterMother = true;
                }
            } else {
                if ($request->reporter_full_name == $request->father_full_name || $request->reporter_nik == $request->father_nik) {
                    $reporterFirstName = $fatherFirstName;
                    $reporterLastName = $fatherLastName;
                    $reporterNik = $request->father_nik;
                    $reporterNationality = $request->father_nationality;
                    $isReporterFather = true;
                    $isReporterMother = false;
                } elseif ($request->reporter_full_name == $request->mother_full_name || $request->reporter_nik == $request->mother_nik) {
                    $reporterFirstName = $motherFirstName;
                    $reporterLastName = $motherLastName;
                    $reporterNik = $request->mother_nik;
                    $reporterNationality = $request->mother_nationality;
                    $isReporterFather = false;
                    $isReporterMother = true;
                } else {
                    $reporterNameParts = explode(' ', trim($request->reporter_full_name));
                    $reporterFirstName = array_shift($reporterNameParts);
                    $reporterLastName = implode(' ', $reporterNameParts);
                    $reporterNik = $request->reporter_nik;
                    $reporterNationality = $request->reporter_nationality;
                    $isReporterFather = false;
                    $isReporterMother = false;
                }
            }

            $baby = Person::updateOrCreate(
                ['id' => $birthCertificate->baby_id],
                [
                    'first_name' => $babyFirstName,
                    'last_name' => $babyLastName,
                    'gender' => $request->gender,
                    'nationality' => 'WNI',
                ]
            );

            $father = Person::updateOrCreate(
                ['nik' => $request->father_nik],
                [
                    'first_name' => $fatherFirstName,
                    'last_name' => $fatherLastName,
                    'gender' => 'L',
                    'nationality' => $request->father_nationality,
                ]
            );

            $mother = Person::updateOrCreate(
                ['nik' => $request->mother_nik],
                [
                    'first_name' => $motherFirstName,
                    'last_name' => $motherLastName,
                    'gender' => 'P',
                    'nationality' => $request->mother_nationality,
                ]
            );

            $witness1 = Person::updateOrCreate(
                ['nik' => $request->witness1_nik],
                [
                    'first_name' => $witness1FirstName,
                    'last_name' => $witness1LastName,
                    'nationality' => $request->witness1_nationality,
                ]
            );

            $witness2 = Person::updateOrCreate(
                ['nik' => $request->witness2_nik],
                [
                    'first_name' => $witness2FirstName,
                    'last_name' => $witness2LastName,
                    'nationality' => $request->witness2_nationality,
                ]
            );

            if (!$isReporterFather && !empty($reporterNik)) {
                $reporter = Person::updateOrCreate(
                    ['nik' => $reporterNik],
                    [
                        'first_name' => $reporterFirstName,
                        'last_name' => $reporterLastName,
                        'nationality' => $reporterNationality,
                    ]
                );
                $reporterId = $reporter->id;
            } else {
                $reporterId = $father->id;
            }

            $currentStatus = $birthCertificate->status;
            $newStatus = $currentStatus;
            
            if (in_array($currentStatus, ['DITOLAK', 'DISETUJUI'])) {
                $newStatus = 'REVISI';
            } elseif ($currentStatus === 'PERMOHONAN') {
                $newStatus = 'PERMOHONAN';
            }

            $birthCertificate->update([
                'reporter_id' => $reporterId,
                'baby_id' => $baby->id,
                'father_id' => $father->id,
                'mother_id' => $mother->id,
                'witness1_id' => $witness1->id,
                'witness2_id' => $witness2->id,
                'status' => $newStatus,
                'birth_location_type' => $request->birth_place_type,
                'birth_location_name' => $request->birth_place,
                'birth_address' => $request->address,
                'birth_date' => $request->birth_date,
                'birth_time' => $request->birth_time,
                'birth_type' => $request->birth_type,
                'birth_order' => $request->birth_order,
                'birth_assistant' => $request->birth_assistant,
                'email_parent' => $request->email_parent,
                'phone_parent' => $request->phone_parent,
                'baby_weight' => $request->baby_weight,
                'baby_length' => $request->baby_length,
                'updated_at' => now(),
            ]);

            $fileRecord = $birthCertificate->files->first();
            
            if (!$fileRecord) {
                $fileRecord = BirthCertificateFile::create([
                    'birth_certificate_id' => $birthCertificate->id,
                ]);
            }

            $certificateDir = 'birth-certificates/' . $birthCertificate->certificate_number;
            $documents = [];
            
            $docTypes = [
                'surat_keterangan_lahir' => 'birth_certificate_path',
                'ktp_parent' => 'ktp_parent_path',
                'ktp_witness' => 'ktp_witness_path',
                'kartu_keluarga' => 'kartu_keluarga_path',
                'buku_nikah_1' => 'buku_nikah_1_path',
                'buku_nikah_2' => 'buku_nikah_2_path',
                'dokumen_lainnya' => 'other_document_path'
            ];
            
            $folderMapping = [
                'surat_keterangan_lahir' => 'surat-keterangan-lahir',
                'ktp_parent' => 'ktp-parent',
                'ktp_witness' => 'ktp-witness',
                'kartu_keluarga' => 'kartu-keluarga',
                'buku_nikah_1' => 'buku-nikah-1',
                'buku_nikah_2' => 'buku-nikah-2',
                'dokumen_lainnya' => 'dokumen-lainnya'
            ];
            
            foreach ($docTypes as $field => $dbField) {
                if ($request->hasFile($field)) {
                    if ($fileRecord->{$dbField}) {
                        \Storage::disk('public')->delete($fileRecord->{$dbField});
                    }
                    
                    $documents[$dbField] = $request->file($field)
                        ->store($certificateDir . '/' . $folderMapping[$field], 'public');
                }
            }
            
            if (!empty($documents)) {
                $fileRecord->update($documents);
            }

            DB::commit();

            return back()->with('success', 'Data akta berhasil diperbarui! Status: ' . $newStatus);

        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('Error updating birth certificate: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return back()
                ->withInput()
                ->withErrors('Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function detail($id)
    {
        // Tambahkan byRole() untuk kontrol akses
        $birthCertificate = BirthCertificate::byRole()
            ->with('baby', 'father', 'mother', 'reporter', 'witness1', 'witness2', 'submittedBy', 'processedBy', 'files')
            ->findOrFail($id);

        return view('features.certificates.index', [
            'birthCertificate' => $birthCertificate,
            'page' => 'detail',
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:DISETUJUI,DITOLAK,SELESAI',
            'rejection_reason' => 'required_if:status,DITOLAK',
            'registration_number' => 'required_if:status,SELESAI',
        ]);

        // Tambahkan byRole() untuk kontrol akses
        $birthCertificate = BirthCertificate::byRole()->findOrFail($id);
        $emailParent = $birthCertificate->email_parent;

        if($request->status === 'SELESAI'){
            Mail::to($emailParent)->send(new CompletedMail($id));
        }

        $birthCertificate->processed_by = Auth::id();

        if ($request->status === 'DISETUJUI') {
            $birthCertificate->status = 'DISETUJUI';
            $birthCertificate->rejection_reason = null;
            $birthCertificate->approved_at = now();
        }elseif ($request->status === 'SELESAI') {
            $birthCertificate->status = 'SELESAI';
            $birthCertificate->rejection_reason = null;
            $birthCertificate->registration_number = $request->registration_number;
            $birthCertificate->completed_at = now();
        } elseif ($request->status === 'DITOLAK') {
            $birthCertificate->status = 'DITOLAK';
            $birthCertificate->rejection_reason = $request->rejection_reason;
            $birthCertificate->processed_at = now();
        } else {
            $birthCertificate->status = $request->status;
        }

        $birthCertificate->save();

        return back()->with('success', 'Status berhasil diperbaharui!');
    }

    public function delete($id)
    {
        DB::beginTransaction();

        try {
            // Tambahkan byRole() untuk kontrol akses
            $birthCertificate = BirthCertificate::byRole()
                ->with([
                    'baby', 
                    'father', 
                    'mother', 
                    'witness1', 
                    'witness2', 
                    'reporter',
                    'files'
                ])->findOrFail($id);

            $personIds = [
                $birthCertificate->baby_id,
                $birthCertificate->father_id,
                $birthCertificate->mother_id,
                $birthCertificate->witness1_id,
                $birthCertificate->witness2_id,
                $birthCertificate->reporter_id
            ];

            $this->deletePhysicalFiles($birthCertificate);

            $this->deleteFileRecords($birthCertificate);

            $birthCertificate->forceDelete();

            $this->deleteOrphanedPersons($personIds);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Akta kelahiran berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus akta kelahiran: ' . $e->getMessage()
            ], 500);
        }
    }

    private function deletePhysicalFiles($birthCertificate)
    {
        if ($birthCertificate->files) {
            foreach ($birthCertificate->files as $file) {
                if (!empty($file->family_card_path) && Storage::disk('public')->exists($file->family_card_path)) {
                    Storage::disk('public')->delete($file->family_card_path);
                    \Log::info('Deleted family card file: ' . $file->family_card_path);
                }
                
                if (!empty($file->marriage_certificate_path) && Storage::disk('public')->exists($file->marriage_certificate_path)) {
                    Storage::disk('public')->delete($file->marriage_certificate_path);
                    \Log::info('Deleted marriage certificate file: ' . $file->marriage_certificate_path);
                }
                
                if (!empty($file->parent_ktp_path) && Storage::disk('public')->exists($file->parent_ktp_path)) {
                    Storage::disk('public')->delete($file->parent_ktp_path);
                    \Log::info('Deleted parent KTP file: ' . $file->parent_ktp_path);
                }
            }
        }
    }

    private function deleteFileRecords($birthCertificate)
    {
        BirthCertificateFile::where('birth_certificate_id', $birthCertificate->id)->delete();
    }

    private function deleteOrphanedPersons($personIds)
    {
        foreach ($personIds as $personId) {

            if (!$personId) continue;

            $usedByUser = User::where('person_id', $personId)->exists();
            if ($usedByUser) {
                continue;
            }

            if ($this->isPersonOrphaned($personId)) {
                Person::where('id', $personId)->forceDelete();
            }
        }
    }

    private function isPersonOrphaned($personId)
    {
        $exists = BirthCertificate::where('baby_id', $personId)
            ->orWhere('father_id', $personId)
            ->orWhere('mother_id', $personId)
            ->orWhere('witness1_id', $personId)
            ->orWhere('witness2_id', $personId)
            ->orWhere('reporter_id', $personId)
            ->exists();

        return !$exists;
    }

    public function archive($id)
    {
        // Tambahkan byRole() untuk kontrol akses
        $birthCertificate = BirthCertificate::byRole()
            ->with([
                'baby', 'father', 'mother', 'reporter', 
                'witness1', 'witness2', 'submittedBy', 
                'processedBy', 'files'
            ])->findOrFail($id);

        $html = View::make('templates.archive', [
            'birthCertificate' => $birthCertificate,
            'formData' => $this->getFormData($birthCertificate)
        ])->render();

        $fileName = 'ARSIP-KELAHIRAN-' . $birthCertificate->certificate_number . '-' . time() . '.jpg';

        $imagePath = storage_path('app/public/archives/' . $fileName);
        
        $browsershot = Browsershot::html($html)
            // --no-sandbox & --disable-dev-shm-usage dibutuhkan agar Chromium berjalan di dalam container
            ->setOption('args', ['--disable-web-security', '--no-sandbox', '--disable-dev-shm-usage'])
            ->windowSize(794, 1123)
            ->deviceScaleFactor(2)
            ->fullPage();

        // Di container, path Chromium diisi lewat PUPPETEER_EXECUTABLE_PATH (di XAMPP dibiarkan default)
        if ($chromePath = getenv('PUPPETEER_EXECUTABLE_PATH')) {
            $browsershot->setChromePath($chromePath);
        }

        $browsershot->save($imagePath);

        return response()->download($imagePath, $fileName)->deleteFileAfterSend(true);
    }

    private function getFormData($birthCertificate)
    {
        return [
            'provinsi' => $birthCertificate->submittedBy->person->provinsi ?? '',
            'kabupaten' => $birthCertificate->submittedBy->person->kabupaten ?? '',
            'kecamatan' => $birthCertificate->submittedBy->person->kecamatan ?? '',
            'kelurahan' => $birthCertificate->submittedBy->person->kelurahan ?? '',
            'kode_wilayah' => $birthCertificate->submittedBy->person->kode_wilayah ?? '',
            
            'pelapor_nama' => $birthCertificate->reporter->first_name . ' ' . $birthCertificate->reporter->last_name,
            'pelapor_nik' => $birthCertificate->reporter->nik,
            'pelapor_no_dok_perjalanan' => '',
            'pelapor_no_kk' => '',
            'pelapor_kewarganegaraan' => $birthCertificate->reporter->nationality,
            'pelapor_no_hp' => $birthCertificate->phone_parent,
            'pelapor_email' => $birthCertificate->email_parent,
            
            'saksi1_nama' => $birthCertificate->witness1->first_name . ' ' . $birthCertificate->witness1->last_name,
            'saksi1_nik' => $birthCertificate->witness1->nik,
            'saksi1_no_kk' => '',
            'saksi1_kewarganegaraan' => $birthCertificate->witness1->nationality,
            
            'saksi2_nama' => $birthCertificate->witness2->first_name . ' ' . $birthCertificate->witness2->last_name,
            'saksi2_nik' => $birthCertificate->witness2->nik,
            'saksi2_no_kk' => '',
            'saksi2_kewarganegaraan' => $birthCertificate->witness2->nationality,
            
            'ayah_nama' => $birthCertificate->father->first_name . ' ' . $birthCertificate->father->last_name,
            'ayah_nik' => $birthCertificate->father->nik,
            'ayah_tempat_lahir' => '',
            'ayah_tanggal_lahir' => '',
            'ayah_kewarganegaraan' => $birthCertificate->father->nationality,
            
            'ibu_nama' => $birthCertificate->mother->first_name . ' ' . $birthCertificate->mother->last_name,
            'ibu_nik' => $birthCertificate->mother->nik,
            'ibu_tempat_lahir' => '',
            'ibu_tanggal_lahir' => '',
            'ibu_kewarganegaraan' => $birthCertificate->mother->nationality,
            
            'anak_nama' => $birthCertificate->baby->first_name . ' ' . $birthCertificate->baby->last_name,
            'anak_jenis_kelamin' => $birthCertificate->baby->gender === 'L' ? 'Laki-laki' : 'Perempuan',
            'anak_tempat_dilahirkan' => $birthCertificate->birth_location_type,
            'anak_tempat_kelahiran' => $birthCertificate->birth_location_name,
            'anak_hari_tanggal_lahir' => \Carbon\Carbon::parse($birthCertificate->birth_date)->translatedFormat('l, j F Y'),
            'anak_pukul_lahir' => \Carbon\Carbon::parse($birthCertificate->birth_time)->format('H:i'),
            'anak_jenis_kelahiran' => $birthCertificate->birth_type,
            'anak_kelahiran_ke' => $birthCertificate->birth_order,
            'anak_penolong_kelahiran' => $birthCertificate->birth_assistant,
            'anak_berat_bayi' => $birthCertificate->baby_weight . ' Kg',
            'anak_panjang_bayi' => $birthCertificate->baby_length . ' Cm',
        ];
    }
}
