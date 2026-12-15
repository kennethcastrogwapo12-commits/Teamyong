<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('TEAM_LEADER_PASSWORD');

        if ($password) {
            User::firstOrCreate(
                ['email' => 'leader@example.com'],
                [
                    'name' => 'Kenneth Castro',
                    'password' => Hash::make($password)
                ]
            );
        }

        $members = [
            'Kenneth Castro',
            'Shanice Lumen',
            'Alexzah Gwen Giangan',
            'Rey Steven Mediana',
            'Vincent Colorada'
        ];

        foreach ($members as $i => $name) {
            Member::firstOrCreate(
                ['fullname' => $name],
                [
                    'position' => $i === 0 ? 'Group Leader' : 'Member',
                    'course' => 'BSIT',
                    'email' => null
                ]
            );
        }
    }
}