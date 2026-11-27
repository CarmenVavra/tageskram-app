<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * Legt das Login-Konto an oder setzt das Passwort eines bestehenden Kontos neu.
 * Eine öffentliche Registrierung gibt es bewusst nicht.
 */
class CreateUserCommand extends Command
{
    protected $signature = 'tageskram:user {email? : E-Mail-Adresse} {--name= : Anzeigename}';

    protected $description = 'Login-Konto anlegen oder dessen Passwort neu setzen';

    public function handle(): int
    {
        $email = (string) ($this->argument('email') ?: text('E-Mail-Adresse', required: true));
        $user = User::firstWhere('email', $email);
        $name = (string) ($this->option('name') ?: $user?->name ?: text('Name', default: 'Tageskram', required: true));
        $password = password('Passwort (mind. 8 Zeichen)', required: true);
        $confirmation = password('Passwort wiederholen', required: true);

        $validator = Validator::make(
            ['email' => $email, 'name' => $name, 'password' => $password, 'password_confirmation' => $confirmation],
            [
                'email' => ['required', 'email', 'max:255'],
                'name' => ['required', 'string', 'max:255'],
                'password' => ['required', 'confirmed', Password::min(8)],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user ??= new User(['email' => $email]);
        $existed = $user->exists;
        $user->fill(['name' => $name, 'password' => $password])->save();

        $this->info($existed ? "Passwort für {$email} wurde neu gesetzt." : "Konto {$email} wurde angelegt.");

        return self::SUCCESS;
    }
}
