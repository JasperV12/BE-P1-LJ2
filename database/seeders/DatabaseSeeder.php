<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use PDO;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $sql = file_get_contents(database_path('create_script.sql'));

        if ($sql === false) {
            throw new RuntimeException('Unable to read database/create_script.sql.');
        }

        $this->executeSqlScript(DB::connection()->getPdo(), $sql);

        User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
                'rolename' => 'Klant',
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => 'Password',
                'rolename' => 'Admin',
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'magazijn@medewerker.com'],
            [
                'name' => 'Magazijn Medewerker',
                'password' => 'Password',
                'rolename' => 'Magazijn Medewerker',
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'klant@klant.com'],
            [
                'name' => 'Klant',
                'password' => 'Password',
                'rolename' => 'Klant',
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'manager@jamin.com'],
            [
                'name' => 'Manager',
                'password' => 'Password',
                'rolename' => 'Manager',
                'email_verified_at' => now(),
            ],
        );
    }

    private function executeSqlScript(PDO $pdo, string $sql): void
    {
        $delimiter = ';';
        $statement = '';

        foreach (preg_split('/\R/', $sql) as $line) {
            $trimmedLine = trim($line);

            if ($trimmedLine === '' || str_starts_with($trimmedLine, '--')) {
                continue;
            }

            if (preg_match('/^DELIMITER\s+(\S+)$/i', $trimmedLine, $matches)) {
                if (trim($statement) !== '') {
                    throw new RuntimeException('Unexpected delimiter directive inside a SQL statement.');
                }

                $delimiter = $matches[1];

                continue;
            }

            $statement .= $line . PHP_EOL;

            if (! str_ends_with($trimmedLine, $delimiter)) {
                continue;
            }

            $query = trim(substr(rtrim($statement), 0, -\strlen($delimiter)));
            $statement = '';

            if ($query !== '' && $pdo->exec($query) === false) {
                throw new RuntimeException('Unable to execute a statement from database/create_script.sql.');
            }
        }

        if (trim($statement) !== '') {
            throw new RuntimeException('Unterminated SQL statement in database/create_script.sql.');
        }
    }
}
