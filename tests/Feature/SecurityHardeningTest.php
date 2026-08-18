<?php

namespace Tests\Feature;

use App\Livewire\GrowthAudit;
use App\Models\User;
use App\Services\Growth\GrowthAuditService;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\AuditCategorySeeder;
use Database\Seeders\AuditQuestionSeeder;
use Database\Seeders\IndustrySeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_untrusted_mass_assignment_cannot_grant_admin(): void
    {
        $user = User::query()->create([
            'name' => 'Member',
            'email' => 'member@example.com',
            'password' => 'secret-password',
            'is_admin' => true,
        ]);

        $this->assertFalse($user->is_admin);
        $this->assertFalse($user->canAccessPanel(filament()->getDefaultPanel()));

        $user->fill(['is_admin' => true])->save();
        $this->assertFalse($user->fresh()->is_admin);

        $user->update(['is_admin' => true]);
        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_trusted_assignment_can_grant_admin(): void
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        $this->assertTrue($user->fresh()->is_admin);
    }

    public function test_admin_factory_still_creates_admins(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertTrue($admin->is_admin);
    }

    public function test_admin_seeder_refuses_a_weak_password_outside_local(): void
    {
        $this->app['env'] = 'production';
        config(['app.admin_password' => 'password']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('ADMIN_PASSWORD is too weak for this environment.');

        (new AdminUserSeeder)->run();
    }

    public function test_admin_seeder_refuses_a_missing_password_outside_local(): void
    {
        $this->app['env'] = 'production';
        config(['app.admin_password' => null]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Set ADMIN_PASSWORD to a strong value before seeding this environment.');

        (new AdminUserSeeder)->run();
    }

    public function test_admin_seeder_accepts_a_strong_password_in_production(): void
    {
        $this->app['env'] = 'production';
        config([
            'app.admin_email' => 'ops@example.com',
            'app.admin_password' => 'a-strong-admin-pass',
        ]);

        (new AdminUserSeeder)->run();

        $user = User::query()->where('email', 'ops@example.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->is_admin);
        $this->assertNotSame('a-strong-admin-pass', $user->getRawOriginal('password'));
    }

    public function test_admin_seeder_allows_a_development_fallback_in_testing(): void
    {
        config([
            'app.admin_email' => 'dev-admin@example.com',
            'app.admin_password' => null,
        ]);

        (new AdminUserSeeder)->run();

        $user = User::query()->where('email', 'dev-admin@example.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->is_admin);
    }

    public function test_audit_ip_hash_is_hidden_from_serialization(): void
    {
        $this->seed([IndustrySeeder::class, AuditCategorySeeder::class, AuditQuestionSeeder::class]);

        $audit = app(GrowthAuditService::class)->start([
            'ip_hash' => 'hashed-ip-value',
        ]);
        $this->withAuditSession($audit);

        $this->assertSame('hashed-ip-value', $audit->ip_hash);
        $this->assertArrayNotHasKey('ip_hash', $audit->toArray());
        $this->assertArrayNotHasKey('ip_hash', json_decode($audit->toJson(), true));
        $this->assertStringNotContainsString('hashed-ip-value', Livewire::test(GrowthAudit::class, ['audit' => $audit])->html());
    }

    public function test_livewire_audit_requires_a_matching_session(): void
    {
        $this->seed([IndustrySeeder::class, AuditCategorySeeder::class, AuditQuestionSeeder::class]);

        $audit = app(GrowthAuditService::class)->start();

        Livewire::test(GrowthAudit::class, ['audit' => $audit])
            ->assertNotFound();
    }

    public function test_foreign_session_cannot_mutate_an_audit(): void
    {
        $this->seed([IndustrySeeder::class, AuditCategorySeeder::class, AuditQuestionSeeder::class]);

        $audits = app(GrowthAuditService::class);
        $owned = $audits->start();
        $foreign = $audits->start();

        $this->withAuditSession($owned);

        Livewire::test(GrowthAudit::class, ['audit' => $foreign])
            ->assertNotFound();

        $component = Livewire::test(GrowthAudit::class, ['audit' => $owned])
            ->assertOk();

        $this->withAuditSession($foreign);

        $component->call('chooseIndustry', 'professional-services')
            ->assertNotFound();
    }

    public function test_locked_audit_property_cannot_be_swapped(): void
    {
        $this->seed([IndustrySeeder::class, AuditCategorySeeder::class, AuditQuestionSeeder::class]);

        $audits = app(GrowthAuditService::class);
        $audit = $audits->start();
        $other = $audits->start();

        $this->withAuditSession($audit);

        $this->expectException(CannotUpdateLockedPropertyException::class);

        Livewire::test(GrowthAudit::class, ['audit' => $audit])
            ->set('audit', $other);
    }
}
