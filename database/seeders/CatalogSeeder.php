<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalogo = [
            'Pães (demo)' => [
                'Pão francês' => 90,
                'Pão de leite' => 180,
                'Pão integral' => 250,
                'Pão de milho' => 230,
                'Pão australiano' => 320,
                'Pão de batata' => 300,
                'Brioche' => 350,
                'Mini ciabatta' => 380,
                'Pão de queijo' => 220,
                'Pão de fermentação natural' => 550,
            ],
            'Bolos (demo)' => [
                'Fatia de bolo de cenoura' => 650,
                'Fatia de bolo de fubá' => 500,
                'Fatia de bolo de laranja' => 550,
                'Fatia de bolo de banana' => 600,
                'Fatia de bolo de coco' => 650,
                'Fatia de bolo de chocolate' => 750,
                'Fatia de bolo de limão' => 650,
                'Fatia de bolo formigueiro' => 600,
                'Fatia de bolo de maçã' => 700,
                'Fatia de bolo de maracujá' => 750,
            ],
            'Salgados (demo)' => [
                'Coxinha de frango' => 550,
                'Esfiha de carne' => 500,
                'Esfiha de queijo' => 500,
                'Empada de palmito' => 600,
                'Empada de frango' => 600,
                'Quibe assado' => 500,
                'Enroladinho de salsicha' => 450,
                'Croquete de carne' => 550,
                'Bolinha de queijo' => 400,
                'Pastel assado de frango' => 650,
            ],
            'Doces (demo)' => [
                'Brigadeiro tradicional' => 300,
                'Beijinho de coco' => 300,
                'Cajuzinho' => 300,
                'Pão de mel' => 450,
                'Brownie de chocolate' => 600,
                'Sonho de creme' => 500,
                'Sonho de doce de leite' => 550,
                'Quindim' => 550,
                'Mini pudim' => 650,
                'Trufa de maracujá' => 450,
            ],
            'Biscoitos (demo)' => [
                'Biscoito amanteigado' => 150,
                'Biscoito de polvilho' => 100,
                'Biscoito de goiabada' => 180,
                'Biscoito de coco' => 150,
                'Biscoito de limão' => 150,
                'Biscoito de aveia' => 180,
                'Biscoito de canela' => 160,
                'Sequilho de baunilha' => 120,
                'Cookie de chocolate' => 350,
                'Cookie de castanhas' => 400,
            ],
        ];

        $quantidadesPorEmbalagem = [1, 2, 3, 4, 5, 6, 8, 10, 12, 15];

        DB::transaction(function () use ($catalogo, $quantidadesPorEmbalagem): void {
            $numeroProduto = 0;

            foreach ($catalogo as $nomeCategoria => $produtos) {
                $categoria = Category::firstOrCreate(['category_name' => $nomeCategoria]);

                foreach ($produtos as $nomeProduto => $precoUnitarioEmCentavos) {
                    foreach ($quantidadesPorEmbalagem as $quantidade) {
                        $numeroProduto++;
                        $embalagem = $quantidade === 1 ? 'unidade' : "{$quantidade} un.";
                        $precoEmCentavos = $precoUnitarioEmCentavos * $quantidade;
                        $estoque = $numeroProduto % 10 === 0 ? 0 : 10 + ($numeroProduto % 50);

                        Product::firstOrCreate(
                            ['product_code' => sprintf('DEMO-%04d', $numeroProduto)],
                            [
                                'name' => "{$nomeProduto} ({$embalagem})",
                                'stock' => sprintf('%d.000', $estoque),
                                'price' => number_format($precoEmCentavos / 100, 2, '.', ''),
                                'active' => $numeroProduto % 7 !== 0,
                                'category_id' => $categoria->id,
                            ],
                        );
                    }
                }
            }
        });
    }
}
