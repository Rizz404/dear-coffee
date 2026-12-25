<?php

namespace Tests\Feature;

use App\Models\Cafe;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeedDemoCafeCommandTest extends TestCase
{
    use RefreshDatabase;

    private const QUESTION = 'Password for '.UserSeeder::OWNER_EMAIL;

    public function test_it_creates_the_demo_cafe_with_only_the_owner_and_the_chosen_password(): void
    {
        $this->artisan('cafe:seed-demo')->expectsQuestion(self::QUESTION, 'a-long-secret-phrase')->assertSuccessful();

        $owner = User::sole();
        $this->assertTrue(Hash::check('a-long-secret-phrase', $owner->password));
        $this->assertSame('owner', Cafe::sole()->users()->sole()->pivot->role);
    }

    public function test_a_short_password_changes_nothing(): void
    {
        $this->artisan('cafe:seed-demo')->expectsQuestion(self::QUESTION, 'password')->assertFailed();

        $this->assertSame(0, User::count());
        $this->assertSame(0, Cafe::count());
    }

    public function test_it_refuses_to_run_twice(): void
    {
        $this->artisan('cafe:seed-demo')->expectsQuestion(self::QUESTION, 'a-long-secret-phrase')->assertSuccessful();

        $this->artisan('cafe:seed-demo')->assertFailed();
    }
}
