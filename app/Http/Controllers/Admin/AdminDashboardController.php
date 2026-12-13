<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminDashboardService;
use App\Services\FoodPhotoStorageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    /**
     * Tampilkan antarmuka Dashboard Administrator SegarIn.
     */
    public function index(Request $request, AdminDashboardService $dashboardService): View
    {
        $userSearch = mb_substr(trim((string) $request->query('user_search', '')), 0, 100);
        $galleryStatus = trim((string) $request->query('gallery_status', 'all'));

        return view('admin.dashboard', array_merge(
            ['admin' => $request->user()],
            $dashboardService->getDashboardViewData($userSearch, $galleryStatus)
        ));
    }

    /**
     * Ubah role pengguna (toggle admin / user).
     */
    public function toggleUserRole(Request $request, User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        $previousRole = $user->role;
        $newRole = $previousRole === 'admin' ? 'user' : 'admin';

        $user->forceFill([
            'role' => $newRole,
            'remember_token' => Str::random(60),
        ])->save();

        if ($newRole === 'user') {
            $this->invalidateUserSessions($user->id);
        }

        Log::info('Admin updated user role', [
            'admin_id' => auth()->id(),
            'target_user_id' => $user->id,
            'from_role' => $previousRole,
            'to_role' => $newRole,
            'ip' => $request->ip(),
        ]);

        return back()->with('status', "Peran pengguna {$user->name} berhasil diubah menjadi ".strtoupper($newRole).'.');
    }

    /**
     * Hapus akun pengguna beserta foto inventaris terkait.
     */
    public function destroyUser(Request $request, User $user, FoodPhotoStorageService $photoStorage): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $photoPaths = $user->foodItems()
            ->whereNotNull('photo_path')
            ->pluck('photo_path');

        foreach ($photoPaths as $path) {
            $photoStorage->delete($path);
        }

        $targetId = $user->id;
        $name = $user->name;

        $this->invalidateUserSessions($targetId);
        $user->delete();

        Log::info('Admin deleted user account', [
            'admin_id' => auth()->id(),
            'target_user_id' => $targetId,
            'ip' => $request->ip(),
        ]);

        return back()->with('status', "Pengguna {$name} berhasil dihapus dari sistem.");
    }

    /**
     * Hapus sesi database aktif milik pengguna yang dicabut aksesnya atau dihapus.
     */
    private function invalidateUserSessions(int $userId): void
    {
        $sessionTable = (string) config('session.table', 'sessions');

        if (Schema::hasTable($sessionTable)) {
            DB::table($sessionTable)->where('user_id', $userId)->delete();
        }
    }
}
