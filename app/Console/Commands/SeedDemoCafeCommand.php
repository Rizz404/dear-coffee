<?php

namespace App\Console\Commands;

use App\Models\Cafe;
use App\Models\User;
use Database\Seeders\CafeKnowledgeItemSeeder;
use Database\Seeders\CafeSeeder;
use Database\Seeders\CafeUserSeeder;
use Database\Seeders\MenuItemSeeder;
use Database\Seeders\SeatingAreaSeeder;
use Database\Seeders\SeatingImageSeeder;
use Database\Seeders\TableInventorySeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

#[Signature('cafe:seed-demo')]
#[Description('Fill an empty installation with the demo cafe, with an owner password you choose')]
class SeedDemoCafeCommand extends Command
{
    private const MIN_PASSWORD_LENGTH = 12;

    public function handle(): int
    {
        // The seeders would overwrite whatever staff have edited since.
        if (Cafe::where('name', CafeSeeder::NAME)->exists()) {
            $this->error('The demo cafe already exists. Nothing was changed.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password for '.UserSeeder::OWNER_EMAIL);

        if (mb_strlen($password) < self::MIN_PASSWORD_LENGTH) {
            $this->error('Use at least '.self::MIN_PASSWORD_LENGTH.' characters. Nothing was changed.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($password) {
            // UserSeeder is skipped on purpose: it creates accounts with a public password.
            User::updateOrCreate(
                ['email' => UserSeeder::OWNER_EMAIL],
                ['name' => 'Owner', 'password' => Hash::make($password), 'email_verified_at' => now()],
            );

            foreach ([
                CafeSeeder::class,
                CafeUserSeeder::class,
                MenuItemSeeder::class,
                SeatingAreaSeeder::class,
                SeatingImageSeeder::class,
                TableInventorySeeder::class,
                CafeKnowledgeItemSeeder::class,
            ] as $seeder) {
                $this->callSilent('db:seed', ['--class' => $seeder, '--force' => true]);
            }
        });

        $this->info('Demo cafe created. Sign in as '.UserSeeder::OWNER_EMAIL.'.');

        return self::SUCCESS;
    }
}
