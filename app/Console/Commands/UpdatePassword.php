<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UpdatePassword extends Command
{
    protected $signature = 'user:update-password {email} {password}';
    protected $description = 'Update user password';

    public function handle()
    {
        $email = $this->argument('email');
        $password = $this->argument('password');

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User {$email} not found!");
            return;
        }

        $user->update([
            'password' => Hash::make($password)
        ]);

        $this->info("Password for {$email} updated successfully!");
    }
} 