<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Console\Command;

class MakeAdminCommand extends Command
{
    protected $signature = 'sahaja:make-admin {email : Email Google pengguna yang sudah terdaftar}';

    protected $description = 'Promosikan pengguna SAHAJA ID menjadi administrator berdasarkan email Google';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("User belum login via Google ({$email} tidak ditemukan).");

            return self::FAILURE;
        }

        if ($user->is_admin) {
            $this->info("Pengguna {$user->name} ({$user->email}) sudah menjadi administrator.");

            return self::SUCCESS;
        }

        $user->is_admin = true;
        $user->save();

        AuditLogger::adminPromoted($user, $user);

        $this->info("Berhasil mempromosikan {$user->name} ({$user->email}) menjadi administrator SAHAJA ID.");

        return self::SUCCESS;
    }
}

