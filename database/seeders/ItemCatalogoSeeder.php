<?php

namespace Database\Seeders;

use App\Models\ItemCatalogo;
use Faker\Generator;
use Illuminate\Database\Seeder;

class ItemCatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $produtos = [
            ['nome' => 'Ração para cães', 'descricao' => 'Ração seca para cães adultos.', 'categoria' => 'Alimentação', 'preco' => 60, 'estoque' => 10],
            ['nome' => 'Shampoo neutro', 'descricao' => 'Shampoo para uso durante o banho.', 'categoria' => 'Higiene', 'preco' => 25, 'estoque' => 15],
            ['nome' => 'Escova para pets', 'descricao' => 'Escova para cuidados com a pelagem.', 'categoria' => 'Acessórios', 'preco' => 30, 'estoque' => 8],
            ['nome' => 'Ração para gatos', 'descricao' => 'Ração seca para gatos adultos.', 'categoria' => 'Alimentação', 'preco' => 54.90, 'estoque' => 12],
            ['nome' => 'Petiscos para cães', 'descricao' => 'Biscoitos para oferecer como recompensa.', 'categoria' => 'Alimentação', 'preco' => 16.90, 'estoque' => 20],
            ['nome' => 'Areia sanitária para gatos', 'descricao' => 'Granulado absorvente para a caixa sanitária.', 'categoria' => 'Higiene', 'preco' => 29.90, 'estoque' => 14],
            ['nome' => 'Tapete higiênico', 'descricao' => 'Pacote de tapetes absorventes para cães.', 'categoria' => 'Higiene', 'preco' => 34.90, 'estoque' => 10],
            ['nome' => 'Coleira ajustável', 'descricao' => 'Coleira de náilon com ajuste e fecho de encaixe.', 'categoria' => 'Acessórios', 'preco' => 24.90, 'estoque' => 12],
            ['nome' => 'Bola de borracha', 'descricao' => 'Brinquedo para atividades supervisionadas com cães.', 'categoria' => 'Brinquedos', 'preco' => 19.90, 'estoque' => 16],
            ['nome' => 'Comedouro de inox', 'descricao' => 'Tigela de 500 ml com base antiderrapante.', 'categoria' => 'Acessórios', 'preco' => 32.90, 'estoque' => 14],
            ['nome' => 'Arranhador de sisal', 'descricao' => 'Poste com base acolchoada para gatos.', 'categoria' => 'Brinquedos', 'preco' => 89.90, 'estoque' => 5],
            ['nome' => 'Guia de passeio', 'descricao' => 'Guia de nylon de 1,5 m com mosquetão.', 'categoria' => 'Acessórios', 'preco' => 39.90, 'estoque' => 11],
        ];

        $servicos = [
            ['nome' => 'Banho', 'descricao' => 'Banho básico com secagem e escovação.', 'preco' => 45, 'duracao_minutos' => 40],
            ['nome' => 'Tosa higiênica', 'descricao' => 'Aparagem das áreas de higiene.', 'preco' => 30, 'duracao_minutos' => 20],
            ['nome' => 'Tosa na tesoura', 'descricao' => 'Corte com tesoura e acabamento na pelagem.', 'preco' => 75, 'duracao_minutos' => 60],
            ['nome' => 'Hidratação', 'descricao' => 'Hidratação da pelagem após o banho.', 'preco' => 25, 'duracao_minutos' => 15],
            ['nome' => 'Corte de unhas', 'descricao' => 'Corte e acabamento das unhas.', 'preco' => 20, 'duracao_minutos' => 15],
            ['nome' => 'Desembolo de pelos', 'descricao' => 'Escovação para remover nós da pelagem.', 'preco' => 35, 'duracao_minutos' => 30],
        ];

        $itens = [];
        foreach ($produtos as $produto) {
            $itens[] = class_exists(Generator::class)
                ? ItemCatalogo::factory()->raw($produto)
                : $produto + ['tipo' => 'produto', 'status' => 'ativo'];
        }
        foreach ($servicos as $servico) {
            $itens[] = class_exists(Generator::class)
                ? ItemCatalogo::factory()->servico()->raw($servico)
                : $servico + ['tipo' => 'servico', 'categoria' => 'Estética', 'status' => 'ativo'];
        }

        foreach ($itens as $dados) {
            ItemCatalogo::firstOrCreate([
                'nome' => $dados['nome'],
                'tipo' => $dados['tipo'],
            ], $dados);
        }
    }
}
