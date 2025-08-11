<?php

namespace Database\Seeders;

use App\Models\Bairro;
use Illuminate\Database\Seeder;

class BairroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1º DISTRITO – CENTRO (SEDE)
        $centroBairros = [
            'Araçatiba',
            'Barra de Maricá',
            'Camburi',
            'Caxito',
            'Centro',
            'Condado de Maricá',
            'Flamengo',
            'Itapeba',
            'Jacaroá',
            'Lagarto',
            'Marquês de Maricá',
            'Mumbuca',
            'Parque Nanci',
            'Pilar',
            'Pindobas',
            'Ponta Grossa',
            'Restinga de Maricá',
            'Retiro',
            'São José do Imbassaí',
            'Silvado',
            'Ubatiba',
            'Zacarias'
        ];

        // 2º DISTRITO – PONTA NEGRA
        $pontaNegraBairros = [
            'Ponta Negra',
            'Balneário Bambuí',
            'Bananal',
            'Caju',
            'Cordeirinho',
            'Espraiado',
            'Guaratiba',
            'Jaconé',
            'Jardim Interlagos',
            'Manoel Ribeiro',
            'Pindobal',
            'Vale da Figueira'
        ];

        // 3º DISTRITO – INOÃ
        $inoaBairros = [
            'Inoã',
            'Chácaras de Inoã',
            'Calaboca',
            'Spar',
            'Santa Paula',
            'Cassorotiba'
        ];

        // 4º DISTRITO – ITAIPUAÇU
        $itaipuacuBairros = [
            'Recanto de Itaipuaçu',
            'Praia de Itaipuaçu',
            'Morada das Águias',
            'Rincão Mimoso',
            'Barroco',
            'Jardim Atlântico Oeste',
            'Jardim Atlântico Central',
            'Jardim Atlântico Leste',
            'Cajueiros',
            'Itaocaia Valley'
        ];

        // Coordenadas aproximadas de Maricá (centro da cidade)
        $coordenadasCentro = ['lat' => -22.9189, 'lng' => -42.8186];
        $coordenadasPontaNegra = ['lat' => -22.9500, 'lng' => -42.8500];
        $coordenadasInoa = ['lat' => -22.8900, 'lng' => -42.7800];
        $coordenadasItaipuacu = ['lat' => -22.9300, 'lng' => -42.8700];

        // Criar bairros do 1º Distrito - Centro
        foreach ($centroBairros as $index => $nome) {
            Bairro::create([
                'nome' => $nome,
                'habitantes' => rand(1000, 5000), // População estimada
                'coordenadas' => [
                    'lat' => $coordenadasCentro['lat'] + (rand(-50, 50) / 1000),
                    'lng' => $coordenadasCentro['lng'] + (rand(-50, 50) / 1000)
                ],
                'area_km2' => rand(1, 5),
                'densidade_populacional' => rand(500, 2000),
                'regiao' => '1º Distrito - Centro (Sede)',
                'observacoes' => 'Bairro do 1º Distrito de Maricá'
            ]);
        }

        // Criar bairros do 2º Distrito - Ponta Negra
        foreach ($pontaNegraBairros as $index => $nome) {
            Bairro::create([
                'nome' => $nome,
                'habitantes' => rand(800, 4000), // População estimada
                'coordenadas' => [
                    'lat' => $coordenadasPontaNegra['lat'] + (rand(-50, 50) / 1000),
                    'lng' => $coordenadasPontaNegra['lng'] + (rand(-50, 50) / 1000)
                ],
                'area_km2' => rand(1, 4),
                'densidade_populacional' => rand(400, 1800),
                'regiao' => '2º Distrito - Ponta Negra',
                'observacoes' => 'Bairro do 2º Distrito de Maricá'
            ]);
        }

        // Criar bairros do 3º Distrito - Inoã
        foreach ($inoaBairros as $index => $nome) {
            Bairro::create([
                'nome' => $nome,
                'habitantes' => rand(600, 3000), // População estimada
                'coordenadas' => [
                    'lat' => $coordenadasInoa['lat'] + (rand(-50, 50) / 1000),
                    'lng' => $coordenadasInoa['lng'] + (rand(-50, 50) / 1000)
                ],
                'area_km2' => rand(1, 3),
                'densidade_populacional' => rand(300, 1500),
                'regiao' => '3º Distrito - Inoã',
                'observacoes' => 'Bairro do 3º Distrito de Maricá'
            ]);
        }

        // Criar bairros do 4º Distrito - Itaipuaçu
        foreach ($itaipuacuBairros as $index => $nome) {
            Bairro::create([
                'nome' => $nome,
                'habitantes' => rand(500, 2500), // População estimada
                'coordenadas' => [
                    'lat' => $coordenadasItaipuacu['lat'] + (rand(-50, 50) / 1000),
                    'lng' => $coordenadasItaipuacu['lng'] + (rand(-50, 50) / 1000)
                ],
                'area_km2' => rand(1, 3),
                'densidade_populacional' => rand(250, 1200),
                'regiao' => '4º Distrito - Itaipuaçu',
                'observacoes' => 'Bairro do 4º Distrito de Maricá'
            ]);
        }

        $this->command->info('Seeder de bairros de Maricá executado com sucesso!');
        $this->command->info('Total de bairros criados: ' . (count($centroBairros) + count($pontaNegraBairros) + count($inoaBairros) + count($itaipuacuBairros)));
    }
} 