<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('segarin:make-admin {email? : Alamat email akun pengguna yang akan dijadikan Administrator}')]
#[Description('Menetapkan role Admin secara aman kepada akun pengguna yang dipilih')]
class AssignAdminRoleCommand extends Command
{
    /**
     * Jalankan perintah CLI untuk menetapkan role Admin.
     */
    public function handle(): int
    {
        $rawEmail = $this->argument('email') ?? $this->ask('Masukkan alamat email akun yang ingin ditetapkan sebagai Admin');
        $email = Str::lower(trim((string) $rawEmail));

        if ($email === '') {
            $this->error('Alamat email tidak boleh kosong.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("Akun pengguna dengan email [{$email}] tidak ditemukan dalam database.");
            $this->line('Silakan daftarkan akun tersebut terlebih dahulu melalui menu pendaftaran.');

            return self::FAILURE;
        }

        if ($user->isAdmin()) {
            $this->warn("Pengguna [{$user->name}] ({$user->email}) sudah memiliki hak akses Admin.");

            return self::SUCCESS;
        }

        $confirm = $this->confirm("Apakah Anda yakin ingin menetapkan akun [{$user->name}] ({$user->email}) sebagai Administrator SegarIn?", true);

        if (! $confirm) {
            $this->info('Operasi dibatalkan.');

            return self::SUCCESS;
        }

        $user->role = 'admin';
        $user->save();

        $this->info("Sukses! Pengguna [{$user->name}] ({$user->email}) telah berhasil ditetapkan sebagai Administrator.");

        return self::SUCCESS;
    }
}
