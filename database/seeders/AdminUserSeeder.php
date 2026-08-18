<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * @var list<string>
     */
    private const WEAK_PASSWORDS = [
        'password',
        'admin',
        '123456',
        'secret',
    ];

    public function run(): void
    {
        $password = $this->adminPassword();

        $user = User::query()->firstOrNew([
            'email' => config('app.admin_email'),
        ]);

        $user->name = 'Administrator';
        $user->password = $password;
        $user->email_verified_at = now();
        $user->is_admin = true;
        $user->save();
    }

    private function adminPassword(): string
    {
        $password = config('app.admin_password');

        if (is_string($password) && $this->isUsable($password)) {
            $this->guardProductionPassword($password);

            return $password;
        }

        if ($this->allowsDevelopmentFallback()) {
            return 'password';
        }

        throw new RuntimeException('Set ADMIN_PASSWORD to a strong value before seeding this environment.');
    }

    private function guardProductionPassword(string $password): void
    {
        if ($this->allowsDevelopmentFallback()) {
            return;
        }

        if ($this->isWeak($password) || strlen($password) < 12) {
            throw new RuntimeException('ADMIN_PASSWORD is too weak for this environment.');
        }
    }

    private function allowsDevelopmentFallback(): bool
    {
        return app()->environment(['local', 'testing']);
    }

    private function isUsable(string $password): bool
    {
        return $password !== '';
    }

    private function isWeak(string $password): bool
    {
        return in_array(mb_strtolower($password), self::WEAK_PASSWORDS, true);
    }
}
