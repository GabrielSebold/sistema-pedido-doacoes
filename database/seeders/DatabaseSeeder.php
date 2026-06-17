<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Doacao;
use App\Models\Necessidade;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $categorias = collect([
            ['nome' => 'Alimentos', 'unidade' => 'kg', 'descricao' => 'Cestas basicas, alimentos secos e itens de cozinha.'],
            ['nome' => 'Roupas', 'unidade' => 'pecas', 'descricao' => 'Roupas, agasalhos, calcados e cobertores.'],
            ['nome' => 'Higiene', 'unidade' => 'kits', 'descricao' => 'Produtos de higiene pessoal e limpeza.'],
            ['nome' => 'Voluntariado', 'unidade' => 'horas', 'descricao' => 'Apoio presencial, oficinas e servicos voluntarios.'],
        ])->mapWithKeys(fn ($dados) => [$dados['nome'] => Categoria::create($dados)]);

        $ong = User::create([
            'name' => 'Casa Esperanca',
            'email' => 'ong@solidariza.test',
            'tipo' => 'ong',
            'cnpj' => '12.345.678/0001-90',
            'telefone' => '(47) 99999-0101',
            'cidade' => 'Rio do Sul',
            'descricao' => 'ONG que atende familias em situacao de vulnerabilidade social.',
            'password' => Hash::make('123456'),
        ]);

        $segundaOng = User::create([
            'name' => 'Projeto Maos Unidas',
            'email' => 'maosunidas@solidariza.test',
            'tipo' => 'ong',
            'cnpj' => '98.765.432/0001-10',
            'telefone' => '(47) 99999-0202',
            'cidade' => 'Ituporanga',
            'descricao' => 'Instituicao com foco em acoes comunitarias e oficinas para jovens.',
            'password' => Hash::make('123456'),
        ]);

        $doador = User::create([
            'name' => 'Ana Doadora',
            'email' => 'doador@solidariza.test',
            'tipo' => 'doador',
            'cpf' => '123.456.789-00',
            'telefone' => '(47) 98888-0101',
            'cidade' => 'Rio do Sul',
            'descricao' => 'Pessoa interessada em contribuir com campanhas locais.',
            'password' => Hash::make('123456'),
        ]);

        $voluntario = User::create([
            'name' => 'Carlos Voluntario',
            'email' => 'voluntario@solidariza.test',
            'tipo' => 'doador',
            'cpf' => '987.654.321-00',
            'telefone' => '(47) 98888-0202',
            'cidade' => 'Presidente Getulio',
            'descricao' => 'Voluntario para apoio em eventos e oficinas.',
            'password' => Hash::make('123456'),
        ]);

        $marina = User::create([
            'name' => 'Marina Souza',
            'email' => 'marina@solidariza.test',
            'tipo' => 'doador',
            'cpf' => '111.222.333-44',
            'telefone' => '(47) 98888-0303',
            'cidade' => 'Rio do Sul',
            'descricao' => 'Doadora recorrente de alimentos e itens de higiene.',
            'password' => Hash::make('123456'),
        ]);

        $joao = User::create([
            'name' => 'Joao Pereira',
            'email' => 'joao@solidariza.test',
            'tipo' => 'doador',
            'cpf' => '222.333.444-55',
            'telefone' => '(47) 98888-0404',
            'cidade' => 'Lontras',
            'descricao' => 'Pode ajudar com transporte e entrega de doacoes.',
            'password' => Hash::make('123456'),
        ]);

        $beatriz = User::create([
            'name' => 'Beatriz Lima',
            'email' => 'beatriz@solidariza.test',
            'tipo' => 'doador',
            'cpf' => '333.444.555-66',
            'telefone' => '(47) 98888-0505',
            'cidade' => 'Ibirama',
            'descricao' => 'Interessada em voluntariado e oficinas comunitarias.',
            'password' => Hash::make('123456'),
        ]);

        $rafael = User::create([
            'name' => 'Rafael Martins',
            'email' => 'rafael@solidariza.test',
            'tipo' => 'doador',
            'cpf' => '444.555.666-77',
            'telefone' => '(47) 98888-0606',
            'cidade' => 'Laurentino',
            'descricao' => 'Doador de roupas, cobertores e calcados.',
            'password' => Hash::make('123456'),
        ]);

        $patricia = User::create([
            'name' => 'Patricia Alves',
            'email' => 'patricia@solidariza.test',
            'tipo' => 'doador',
            'cpf' => '555.666.777-88',
            'telefone' => '(47) 98888-0707',
            'cidade' => 'Trombudo Central',
            'descricao' => 'Disponivel para doacoes pontuais e campanhas de fim de semana.',
            'password' => Hash::make('123456'),
        ]);

        $necessidadeAlimentos = Necessidade::create([
            'usuario_id' => $ong->id,
            'categoria_id' => $categorias['Alimentos']->id,
            'titulo' => 'Cestas basicas para 25 familias',
            'descricao' => 'Precisamos reforcar o estoque de alimentos nao pereciveis para distribuicao quinzenal.',
            'quantidade_necessaria' => 250,
            'quantidade_recebida' => 60,
            'prazo' => now()->addDays(18)->toDateString(),
            'endereco_entrega' => 'Rua Central, 120, Rio do Sul',
        ]);

        $necessidadeHigiene = Necessidade::create([
            'usuario_id' => $ong->id,
            'categoria_id' => $categorias['Higiene']->id,
            'titulo' => 'Kits de higiene para acolhimento',
            'descricao' => 'Itens prioritarios: sabonete, creme dental, escova de dentes, absorventes e shampoo.',
            'quantidade_necessaria' => 80,
            'quantidade_recebida' => 15,
            'prazo' => now()->addDays(12)->toDateString(),
            'endereco_entrega' => 'Rua Central, 120, Rio do Sul',
        ]);

        $necessidadeVoluntariado = Necessidade::create([
            'usuario_id' => $segundaOng->id,
            'categoria_id' => $categorias['Voluntariado']->id,
            'titulo' => 'Voluntarios para oficina de informatica',
            'descricao' => 'Buscamos apoio para acompanhar jovens durante oficinas introdutorias de informatica.',
            'quantidade_necessaria' => 24,
            'quantidade_recebida' => 0,
            'prazo' => now()->addMonth()->toDateString(),
            'endereco_entrega' => 'Centro Comunitario, Ituporanga',
        ]);

        $necessidadeRoupas = Necessidade::create([
            'usuario_id' => $segundaOng->id,
            'categoria_id' => $categorias['Roupas']->id,
            'titulo' => 'Campanha de agasalhos',
            'descricao' => 'Campanha atendida com roupas de inverno para familias cadastradas.',
            'quantidade_necessaria' => 120,
            'quantidade_recebida' => 120,
            'status' => 'atendida',
            'prazo' => now()->subDays(5)->toDateString(),
            'endereco_entrega' => 'Centro Comunitario, Ituporanga',
        ]);

        Doacao::create([
            'necessidade_id' => $necessidadeAlimentos->id,
            'usuario_id' => $doador->id,
            'quantidade' => 60,
            'status' => 'recebida',
            'mensagem' => 'Entrega realizada no periodo da manha.',
            'recebida_em' => now()->subDays(2),
        ]);

        Doacao::create([
            'necessidade_id' => $necessidadeRoupas->id,
            'usuario_id' => $doador->id,
            'quantidade' => 120,
            'status' => 'recebida',
            'mensagem' => 'Roupas higienizadas e separadas por tamanho.',
            'recebida_em' => now()->subDays(7),
        ]);

        Doacao::create([
            'necessidade_id' => $necessidadeHigiene->id,
            'usuario_id' => $voluntario->id,
            'quantidade' => 10,
            'status' => 'prometida',
            'mensagem' => 'Consigo entregar no fim da tarde.',
        ]);

        Doacao::create([
            'necessidade_id' => $necessidadeAlimentos->id,
            'usuario_id' => $marina->id,
            'quantidade' => 35,
            'status' => 'prometida',
            'mensagem' => 'Posso separar arroz, feijao e macarrao para entregar amanha.',
        ]);

        Doacao::create([
            'necessidade_id' => $necessidadeAlimentos->id,
            'usuario_id' => $joao->id,
            'quantidade' => 25,
            'status' => 'recebida',
            'mensagem' => 'Itens entregues na recepcao.',
            'recebida_em' => now()->subDay(),
        ]);

        Doacao::create([
            'necessidade_id' => $necessidadeHigiene->id,
            'usuario_id' => $patricia->id,
            'quantidade' => 12,
            'status' => 'prometida',
            'mensagem' => 'Tenho kits completos para doar no sabado.',
        ]);

        Doacao::create([
            'necessidade_id' => $necessidadeVoluntariado->id,
            'usuario_id' => $beatriz->id,
            'quantidade' => 8,
            'status' => 'prometida',
            'mensagem' => 'Posso apoiar nas oficinas de quarta-feira.',
        ]);

        Doacao::create([
            'necessidade_id' => $necessidadeVoluntariado->id,
            'usuario_id' => $rafael->id,
            'quantidade' => 4,
            'status' => 'recebida',
            'mensagem' => 'Participei da primeira oficina.',
            'recebida_em' => now()->subDays(3),
        ]);
    }
}
