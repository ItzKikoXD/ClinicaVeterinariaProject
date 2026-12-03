<?php

namespace Database\Seeders;

use App\Models\Especialidade;
use Illuminate\Database\Seeder;

class EspecialidadeSeeder extends Seeder
{
    public function run(): void { foreach ([['Medicina preventiva','Cuidados preventivos, vacinação e acompanhamento regular para proteger a saúde dos animais.'], ['Cirurgia e ortopedia','Avaliação cirúrgica e acompanhamento especializado da mobilidade e recuperação.'], ['Dermatologia','Diagnóstico e tratamento de problemas de pele, pelo e alergias em animais.'], ['Medicina felina','Cuidados clínicos adaptados às necessidades e ao bem-estar dos gatos.']] as [$nome,$descricao]) Especialidade::firstOrCreate(['nome'=>$nome], ['descricao'=>$descricao]); }
}
