<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\BirthCertificate;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ViewServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::composer('components.admin.header', function ($view) {
            $userId = Auth::id();
            $draftCount = BirthCertificate::where('status', 'PERMOHONAN')->count();
            $revisionCount = BirthCertificate::where('status', 'REVISI')->count();

            $view->with([
                'userId' => $userId,
                'draftCount' => $draftCount,
                'revisionCount' => $revisionCount,
            ]);
        });

        View::composer('components.admin.sidebar', function ($view) {
            $userId = Auth::id();
            $draftCount = BirthCertificate::get();
            $userCount = User::get();

            $view->with([
                'userId' => $userId,
                'draftCount' => $draftCount,
                'userCount' => $userCount,
            ]);
        });

        View::composer('components.user.header', function ($view) {
            $userId = Auth::id();
            $draftCount = BirthCertificate::where('status', 'DITOLAK')->where('id', $userId)->count();
            $revisionCount = BirthCertificate::where('status', 'REVISI')->where('id', $userId)->count();

            $view->with([
                'userId' => $userId,
                'draftCount' => $draftCount,
                'revisionCount' => $revisionCount,
            ]);
        });

        View::composer('components.user.sidebar', function ($view) {
            $userId = Auth::id();
            $draftCount = BirthCertificate::get();
            $userCount = User::get();

            $view->with([
                'userId' => $userId,
                'draftCount' => $draftCount,
                'userCount' => $userCount,
            ]);
        });
        
        Carbon::setLocale('id');
    }

}