<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/**
 * Create (or promote) the RaceDay Journal admin account.
 *
 * Run once on the server after deploying:
 *   php artisan raceday:create-admin
 * The password is prompted for interactively and never stored in plain text.
 */
class CreateAdminUser extends Command
{
    protected $signature = 'raceday:create-admin
        {--name= : Admin display name}
        {--email= : Admin email address}';

    protected $description = 'Create or promote a RaceDay Journal admin user';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Admin name');
        $email = $this->option('email') ?: $this->ask('Admin email');
        $password = $this->secret('Admin password (min. 12 characters)');
        $confirmation = $this->secret('Confirm admin password');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:12'],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        if ($password !== $confirmation) {
            $this->error('Passwords do not match.');

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => $password, 'is_admin' => true]
        );

        $this->info("Admin user ready: {$user->email}");
        $this->line('Log in at /admin/login');

        return self::SUCCESS;
    }
}
