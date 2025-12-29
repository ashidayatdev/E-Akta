<?php

namespace App\Http\Controllers\Feature;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BirthCertificate;
use App\Models\Person;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Mail;
use App\Mail\ActivatedMail;
use App\Mail\NonActivatedMail;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function users(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');
        $is_active = $request->input('is_active');
        $non_active_reason_filter = $request->input('non_active_reason');

        // Set default values - DEFAULT: Admin Aktif
        if (!$role && !$is_active && !$non_active_reason_filter) {
            $role = 'admin';
            $is_active = 'true';
        }

        $counts = [
            'admin_active' => User::where('role','admin')->where('is_active',true)->count(),
            'admin_inactive_admin' => User::where('role','admin')->where('is_active',false)->whereNotNull('non_active_reason')->count(),
            'admin_inactive_pending' => User::where('role','admin')->where('is_active',false)->whereNull('non_active_reason')->count(),
            'user_active' => User::where('role','user')->where('is_active',true)->count(),
            'user_inactive_admin' => User::where('role','user')->where('is_active',false)->whereNotNull('non_active_reason')->count(),
            'user_inactive_pending' => User::where('role','user')->where('is_active',false)->whereNull('non_active_reason')->count(),
        ];

        $query = User::with('person');

        // Filter role
        if ($role) {
            $query->where('role', $role);
        }

        // Filter is_active
        if (isset($is_active) && $is_active !== 'ALL') {
            // Convert string to boolean
            $activeValue = ($is_active === 'true' || $is_active === true);
            $query->where('is_active', $activeValue);
        }

        // Filter non_active_reason
        if ($non_active_reason_filter && $non_active_reason_filter !== 'ALL') {
            if ($non_active_reason_filter === 'NULL') {
                $query->whereNull('non_active_reason');
            } elseif ($non_active_reason_filter === 'not_null') {
                $query->whereNotNull('non_active_reason');
            }
        }

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('license_number','like',"%{$search}%")
                ->orWhereHas('person', fn($q2) => $q2->where('first_name','like',"%{$search}%"));
            });
        }

        // Hitung jumlah hasil filter
        $count = $query->count();

        $users = $query->orderBy('created_at','desc')->paginate(10)->withQueryString();

        return view('features.users.index', [
            'counts' => $counts,
            'count' => $count,
            'users' => $users,
            'search' => $search,
            'role' => $role,
            'is_active' => $is_active,
            'non_active_reason_filter' => $non_active_reason_filter,
            'page' => 'overview',
        ]);
    }

    public function detail($id){
        //Data User
        $userDatas = User::with('person')->findOrFail($id);

        // Untuk menghitung data user, gunakan byRole() agar user biasa hanya melihat data mereka sendiri
        // Tapi untuk admin view user detail, kita ingin melihat semua data user tersebut
        $countQuery = BirthCertificate::where('submitted_by', $id);
        
        // Jika yang login adalah user biasa, tambahkan byRole() untuk keamanan
        if (auth()->check() && auth()->user()->role === 'user') {
            // User biasa hanya bisa melihat detail dirinya sendiri
            if ($id != auth()->id()) {
                abort(403, 'Unauthorized action.');
            }
            $countQuery->byRole();
        }
        
        $countDraft = (clone $countQuery)->count();
        $countApproved = (clone $countQuery)->where('status', 'DISETUJUI')->count();
        $countRevision = (clone $countQuery)->where('status', 'REVISI')->count();
        $countRejected = (clone $countQuery)->where('status', 'DITOLAK')->count();

        // Cek jika ada data sebelum menghitung success rate
        if ($countDraft > 0) {
            $successRate = ($countApproved / $countDraft) * 100;
            $successRate = round($successRate, 2);
        } else {
            $successRate = 0;
        }

        return view('features.users.index', [
            'userDatas' => $userDatas,
            'countDraft' => $countDraft,
            'countApproved' => $countApproved,
            'countRevision' => $countRevision,
            'countRejected' => $countRejected,
            'successRate' => $successRate ?? 0,
            'page' => 'detail',
        ]);
    }

    public function resetPassword(Request $request, $id)
    {
        // Pastikan hanya admin atau user itu sendiri yang bisa reset password
        if (auth()->check() && auth()->user()->role === 'user' && $id != auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'password' => 'required|min:8|confirmed'
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password berhasil direset');
    }

    public function changeActivate(Request $request, $id)
    {
        // Hanya admin yang bisa mengubah status aktivasi
        if (auth()->check() && auth()->user()->role === 'user') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'is_active' => 'required|in:0,1',
            'non_active_reason' => 'nullable|string|max:500'
        ]);

        $user = User::findOrFail($id);
        $user->is_active = (int) $request->is_active;
        $user->non_active_reason = $request->non_active_reason;
        $user->save();

        if ((int)$request->is_active === 1) {
            Mail::to($user->email)->send(new ActivatedMail($user));
        }

        if ((int)$request->is_active === 0) {
            Mail::to($user->email)->send(new NonActivatedMail($user));
        }

        return back()->with('success', 'Status berhasil diperbaharui!');
    }

    public function edit($id){
        // Pastikan hanya admin atau user itu sendiri yang bisa edit
        if (auth()->check() && auth()->user()->role === 'user' && $id != auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $user = User::with('person')->findOrFail($id);
        $userDatas = User::with('person')->findOrFail($id);
        
        // Untuk menghitung data user, gunakan byRole() jika user biasa
        $countQuery = BirthCertificate::where('submitted_by', $id);
        
        if (auth()->check() && auth()->user()->role === 'user') {
            $countQuery->byRole();
        }
        
        $countDraft = (clone $countQuery)->count();
        $countApproved = (clone $countQuery)->where('status', 'DISETUJUI')->count();
        $countRevision = (clone $countQuery)->where('status', 'REVISI')->count();
        $countRejected = (clone $countQuery)->where('status', 'DITOLAK')->count();

        return view('features.users.index', [
            'user' => $user,
            'userDatas' => $userDatas,
            'countDraft' => $countDraft,
            'countApproved' => $countApproved,
            'countRevision' => $countRevision,
            'countRejected' => $countRejected,
            'page' => 'edit',
        ]);
    }

    public function update(Request $request, $id)
    {
        // Pastikan hanya admin atau user itu sendiri yang bisa update
        if (auth()->check() && auth()->user()->role === 'user' && $id != auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            // User data
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,user',
            'institution' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:50',
            
            // Person data
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:L,P',
            'birth_date' => 'nullable|date',
            'birth_place' => 'nullable|string|max:255',
            'profession' => 'nullable|string|max:255',
            'nationality' => 'required|string|max:100',
            'address' => 'nullable|string|max:500',
            'provinsi' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kelurahan' => 'nullable|string|max:255',
            'kode_wilayah' => 'nullable|string|max:100'
        ]);

        DB::beginTransaction();

        try {
            $user = User::with('person')->findOrFail($id);

            // Update user data
            $user->update([
                'email' => $validated['email'],
                'role' => $validated['role'],
                'institution' => $validated['institution'],
                'license_number' => $validated['license_number'],
            ]);

            // Update person data
            $user->person->update([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'phone' => $validated['phone'],
                'gender' => $validated['gender'],
                'birth_date' => $validated['birth_date'],
                'birth_place' => $validated['birth_place'],
                'profession' => $validated['profession'],
                'nationality' => $validated['nationality'],
                'address' => $validated['address'],
                'provinsi' => $validated['provinsi'],
                'kabupaten' => $validated['kabupaten'],
                'kecamatan' => $validated['kecamatan'],
                'kelurahan' => $validated['kelurahan'],
                'kode_wilayah' => $validated['kode_wilayah'],
            ]);

            DB::commit();

            return redirect()->route( Auth::user()->role === 'admin' ? 'admin.users.detail' : 'user.settings', $id)
                ->with('success', 'Data pengguna berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->withErrors('Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function addForm()
    {
        // Hanya admin yang bisa menambah user baru
        if (auth()->check() && auth()->user()->role === 'user') {
            abort(403, 'Unauthorized action.');
        }

        return view('features.users.index', [
            'page' => 'add',
        ]);
    }

    public function store(Request $request)
    {
        // Hanya admin yang bisa menambah user baru
        if (auth()->check() && auth()->user()->role === 'user') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            // Data Pribadi
            'nik'             => 'required|string|max:255',
            'first_name'      => 'required|string|max:255',
            'last_name'       => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email',
            'profession'      => 'required|string|max:255',
            'license_number'  => 'required|string|size:16|unique:users,license_number',
            'institution'     => 'required|string|max:255',
            'no_hp'           => 'required|string|min:10|max:15|regex:/^[0-9]+$/',
            'password'        => 'required|confirmed|min:6',
            'provinsi'       => 'required|string|max:255',
            'kabupaten'      => 'required|string|max:255',
            'kecamatan'      => 'required|string|max:255',
            'kelurahan'      => 'required|string|max:255',
            'kode_wilayah'   => 'required|string|max:10',
            'birth_date'    => 'nullable|date', 
            'birth_place'   => 'nullable|string|max:255',
            'address'       => 'nullable|string|max:500',
            'gender'        => 'required|string|max:255',
            'nationality'   => 'required|string|max:100',
            
            // Akun & Akses
            'is_active' => 'required|in:0,1',
            'role' => 'required|string|max:255',
        ]);

        // Create person record
        $person = Person::create([
            'nik' => $request->nik,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->no_hp,
            'gender' => $request->gender,
            'profession' => $request->profession,
            'nationality' => $request->nationality,
            'address' => $request->address,
            'provinsi' => $request->provinsi,
            'kabupaten' => $request->kabupaten,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'kode_wilayah' => $request->kode_wilayah,
        ]);

        // Create user record
        $user = User::create([
            'person_id' => $person->id,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'license_number' => $request->license_number,
            'institution' => $request->institution,
            'email_verified_at' => now(),
            'role' => $request->role,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'Pengguna berhasil ditambahkan!');
    }
}
