<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DefaultUsers extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
        User::factory()->create([
			"id" => 0,
			'name' => 'anon',
			'email' => 'anon@narniabiz.com'
		]);
    }
}
