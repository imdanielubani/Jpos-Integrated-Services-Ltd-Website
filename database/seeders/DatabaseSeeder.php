<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Sets up a fresh installation: roles and permissions, the website's
 * existing content, navigation, page content and email templates. Every
 * seeder skips records that already exist, so it is safe to run again.
 * No administrator accounts or sample enquiries are created.
 */
final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            ContentSeeder::class,
        ]);
    }
}
