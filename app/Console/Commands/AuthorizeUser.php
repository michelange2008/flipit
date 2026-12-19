<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class AuthorizeUser extends Command
{
    protected $signature = 'flipit:user {email} {--name=Michel}';

    protected $description = 'Autoriser une adresse email à se connecter à Flipit';

    public function handle(): int
    {
        $email = mb_strtolower(trim($this->argument('email')));
        if (Validator::make(['email' => $email], ['email' => 'required|email|max:255'])->fails()) {
            $this->error('Adresse email invalide.');

            return self::FAILURE;
        }
        User::updateOrCreate(['email' => $email], ['name' => $this->option('name')]);
        $this->info('Le compte est autorisé. Aucun email n’a été envoyé.');

        return self::SUCCESS;
    }
}
