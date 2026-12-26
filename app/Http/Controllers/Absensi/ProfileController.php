<?php

namespace App\Http\Controllers\Absensi;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProfileController extends Controller
{
    private const PHOTO_DISK = 'local';

    private const PHOTO_DIRECTORY = 'profile-photos';

    /**
     * Show the simple account profile page for photo and password updates.
     */
    public function show(Request $request): View
    {
        $user = $this->currentUser($request);
        $prefix = $this->isAdminRoute($request) ? 'admin.' : 'karyawan.';
        $version = (int) ($request->session()->get('auth_user.profile_photo_v') ?? 1);

        $photoUrl = $user->profile_photo !== null && $user->profile_photo !== ''
            ? route($prefix.'profil.photo.show', ['v' => $version])
            : null;

        return view('absensi.profile', [
            'user' => $user,
            'photoUrl' => $photoUrl,
            'updatePhotoRoute' => route($prefix.'profil.photo'),
            'deletePhotoRoute' => route($prefix.'profil.photo.delete'),
            'updatePasswordRoute' => route($prefix.'profil.password'),
            'backRoute' => route($prefix.'dashboard'),
        ]);
    }

    /**
     * Store a new profile photo and remove the previous file when present.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $user = $this->currentUser($request);

        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.required' => 'Pilih berkas foto terlebih dahulu.',
            'photo.image' => 'Berkas harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $newPath = $request->file('photo')->store(self::PHOTO_DIRECTORY, self::PHOTO_DISK);

        $oldPath = $user->profile_photo;
        if (is_string($oldPath) && $oldPath !== '' && $oldPath !== $newPath) {
            Storage::disk(self::PHOTO_DISK)->delete($oldPath);
        }

        $user->update(['profile_photo' => $newPath]);

        $this->syncSessionPhoto($request, $newPath);

        return back()->with('profile_success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Remove the current profile photo and revert to initials avatar.
     */
    public function deletePhoto(Request $request): RedirectResponse
    {
        $user = $this->currentUser($request);

        if (is_string($user->profile_photo) && $user->profile_photo !== '') {
            Storage::disk(self::PHOTO_DISK)->delete($user->profile_photo);
        }

        $user->update(['profile_photo' => null]);

        $this->syncSessionPhoto($request, null);

        return back()->with('profile_success', 'Foto profil berhasil dihapus.');
    }

    /**
     * Stream the authenticated user's profile photo from private local storage.
     */
    public function showPhoto(Request $request): BinaryFileResponse
    {
        $user = $this->currentUser($request);
        $path = $user->profile_photo;

        abort_if(! is_string($path) || $path === '' || ! Storage::disk(self::PHOTO_DISK)->exists($path), 404);

        return response()->file(
            Storage::disk(self::PHOTO_DISK)->path($path),
            ['Cache-Control' => 'private, max-age=3600']
        );
    }

    /**
     * Verify current password and update the user's account password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $this->currentUser($request);

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Masukkan kata sandi saat ini.',
            'password.required' => 'Masukkan kata sandi baru.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check($validated['current_password'], (string) $user->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi saat ini tidak sesuai.',
            ]);
        }

        $user->update(['password' => $validated['password']]);

        return back()->with('profile_success', 'Kata sandi akun berhasil diperbarui.');
    }

    private function currentUser(Request $request): User
    {
        $id = $request->session()->get('auth_user.id');
        if (is_numeric($id)) {
            $user = User::query()->with('lokasi')->find((int) $id);
            if ($user !== null) {
                return $user;
            }
        }

        $nik = $request->session()->get('auth_user.nik');
        if (is_string($nik) && $nik !== '') {
            $user = User::query()->with('lokasi')->where('nik', $nik)->first();
            if ($user !== null) {
                return $user;
            }
        }

        $email = $request->session()->get('auth_user.email');
        if (is_string($email) && $email !== '') {
            $user = User::query()->with('lokasi')->where('email', $email)->first();
            if ($user !== null) {
                return $user;
            }
        }

        $authUser = $request->user();
        if ($authUser instanceof User) {
            return $authUser->loadMissing('lokasi');
        }

        abort(403, 'Akun pengguna tidak ditemukan.');
    }

    private function isAdminRoute(Request $request): bool
    {
        return $request->routeIs('admin.*');
    }

    private function syncSessionPhoto(Request $request, ?string $photoPath): void
    {
        $request->session()->put('auth_user.profile_photo', $photoPath);
        $request->session()->put('auth_user.profile_photo_v', time());
    }
}
