<?php

namespace Database\Seeders;

use App\Models\Especialidade;
use App\Models\Veterinario;
use Illuminate\Database\Seeder;

class VeterinarioSeeder extends Seeder
{
    public function run(): void
    {
        $perfis = [
            ['nome'=>'Dra. Mariana Costa','email'=>'mariana@vetcare.pt','telefone'=>'+351 291 000 101','biografia'=>'A Mariana acompanha cães e gatos em consultas de rotina, vacinação e aconselhamento preventivo. Defende um cuidado próximo e tranquilo, adaptado à idade e ao estilo de vida de cada animal.','especialidade'=>'Medicina preventiva'],
            ['nome'=>'Dr. Tiago Almeida','email'=>'tiago@vetcare.pt','telefone'=>'+351 291 000 102','biografia'=>'O Tiago dedica-se à cirurgia e ortopedia veterinária. Acompanha cada família desde a avaliação inicial até à recuperação, com atenção ao conforto e à mobilidade do paciente.','especialidade'=>'Cirurgia e ortopedia'],
            ['nome'=>'Dra. Inês Ferreira','email'=>'ines@vetcare.pt','telefone'=>'+351 291 000 103','biografia'=>'A Inês trabalha em dermatologia veterinária e ajuda a identificar alergias, irritações e outras alterações da pele e do pelo, com planos de tratamento acompanhados.','especialidade'=>'Dermatologia'],
            ['nome'=>'Dr. Miguel Sousa','email'=>'miguel@vetcare.pt','telefone'=>'+351 291 000 104','biografia'=>'O Miguel dedica a sua prática à medicina felina. Presta cuidados serenos e preventivos, respeitando o comportamento e as necessidades específicas de cada gato.','especialidade'=>'Medicina felina'],
        ];
        foreach ($perfis as $perfil) { $esp = Especialidade::where('nome',$perfil['especialidade'])->first(); Veterinario::firstOrCreate(['email'=>$perfil['email']], ['nome'=>$perfil['nome'],'telefone'=>$perfil['telefone'],'biografia'=>$perfil['biografia'],'imagem_url'=>'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=900&q=85','especialidade_id'=>$esp->id]); }
    }
}
