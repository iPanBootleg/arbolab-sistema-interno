<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CursoSeeder extends Seeder
{
    public function run(): void
    {
        $cursos = [
            [
                'nome' => 'NR 12 - Segurança em Máquinas',
                'descricao' => 'Norma reguladora que estabelece requisitos mínimos para proteção da integridade física de trabalhadores.',
                'thumbnail_path' => 'https://via.placeholder.com/300x200?text=NR12',
                'validade_certificado_meses' => 24,
                'norma' => 'NR 12',
            ],
            [
                'nome' => 'NR 35 - Trabalho em Altura',
                'descricao' => 'Treinamento obrigatório para trabalhadores que realizam trabalhos em altura.',
                'thumbnail_path' => 'https://via.placeholder.com/300x200?text=NR35',
                'validade_certificado_meses' => 24,
                'norma' => 'NR 35',
            ],
            [
                'nome' => 'NR 10 - Segurança em Eletricidade',
                'descricao' => 'Capacitação em procedimentos e dispositivos de segurança em instalações elétricas.',
                'thumbnail_path' => 'https://via.placeholder.com/300x200?text=NR10',
                'validade_certificado_meses' => 24,
                'norma' => 'NR 10',
            ],
            [
                'nome' => 'NR 33 - Espaço Confinado',
                'descricao' => 'Treinamento para autorização de entrada em espaços confinados.',
                'thumbnail_path' => 'https://via.placeholder.com/300x200?text=NR33',
                'validade_certificado_meses' => 12,
                'norma' => 'NR 33',
            ],
            [
                'nome' => 'Operador de Empilhadeira',
                'descricao' => 'Capacitação teórica e prática para operadores de empilhadeira.',
                'thumbnail_path' => 'https://via.placeholder.com/300x200?text=Empilhadeira',
                'validade_certificado_meses' => 24,
                'norma' => 'ABNT',
            ],
            [
                'nome' => 'Primeiros Socorros',
                'descricao' => 'Curso de primeiros socorros em ambiente de trabalho.',
                'thumbnail_path' => 'https://via.placeholder.com/300x200?text=Socorros',
                'validade_certificado_meses' => 24,
                'norma' => 'Diversos',
            ],
            [
                'nome' => 'GHS - Classificação de Perigos',
                'descricao' => 'Treinamento sobre o Sistema Globalmente Harmonizado de Classificação e Rotulagem de Produtos Químicos.',
                'thumbnail_path' => 'https://via.placeholder.com/300x200?text=GHS',
                'validade_certificado_meses' => 12,
                'norma' => 'GHS',
            ],
            [
                'nome' => 'NR 6 - Equipamento de Proteção Individual',
                'descricao' => 'Treinamento sobre uso, cuidado, inspeção e armazenamento de EPI.',
                'thumbnail_path' => 'https://via.placeholder.com/300x200?text=NR6',
                'validade_certificado_meses' => 12,
                'norma' => 'NR 6',
            ],
            [
                'nome' => 'Inspetor de Segurança',
                'descricao' => 'Formação de inspetores de segurança do trabalho.',
                'thumbnail_path' => 'https://via.placeholder.com/300x200?text=Inspetor',
                'validade_certificado_meses' => 36,
                'norma' => 'Diversos',
            ],
            [
                'nome' => 'NR 23 - Proteção Contra Incêndios',
                'descricao' => 'Treinamento para prevenção e combate a incêndios em ambientes de trabalho.',
                'thumbnail_path' => 'https://via.placeholder.com/300x200?text=NR23',
                'validade_certificado_meses' => 12,
                'norma' => 'NR 23',
            ],
        ];

        foreach ($cursos as $curso) {
            \App\Models\Curso::create($curso);
        }
    }
}
