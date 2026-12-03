<?php

namespace Database\Seeders;

use App\Models\Especialidade;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['nome' => 'Medicina preventiva', 'descricao' => 'Cuidados preventivos, vacinação e acompanhamento regular para proteger a saúde dos animais.'],
            ['nome' => 'Cirurgia e ortopedia', 'descricao' => 'Avaliação cirúrgica e acompanhamento especializado da mobilidade e recuperação.'],
            ['nome' => 'Dermatologia', 'descricao' => 'Diagnóstico e tratamento de problemas de pele, pelo e alergias em animais.'],
            ['nome' => 'Medicina felina', 'descricao' => 'Cuidados clínicos adaptados às necessidades e ao bem-estar dos gatos.'],
        ] as $item) Especialidade::firstOrCreate(['nome' => $item['nome']], ['descricao' => $item['descricao']]);

        $this->call(VeterinarioSeeder::class);

        $password = env('ADMIN_PASSWORD');
        if (! $password) throw new RuntimeException('Defina ADMIN_PASSWORD antes de executar os seeders.');
        User::updateOrCreate(['email' => env('ADMIN_EMAIL', 'admin@vetcare.pt')], ['name' => env('ADMIN_NAME', 'Administrador VetCare'), 'password' => $password, 'role' => 'admin']);
    }
}
