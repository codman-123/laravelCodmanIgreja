<?php

namespace Database\Seeders;

use App\Models\Status;
use GuzzleHttp\Promise\Create;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Status::create(["nome" => "activo"]);
        Status::create(["nome" => "inactivo"]);
        Status::create(["nome" => "pausado"]);
    }
}
