<?php declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['email' => 'admin@order-hub.loc', 'name' => 'Admin', 'password' => 'secret'],
            ['email' => 'manager@order-hub.loc', 'name' => 'Manager', 'password' => 'secret'],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                ['name' => $user['name'], 'password' => $user['password']],
            );
        }
    }
}
