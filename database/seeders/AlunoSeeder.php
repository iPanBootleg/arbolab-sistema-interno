<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AlunoSeeder extends Seeder
{
    public function run(): void
    {
        $alunos = [];
        $empresas = ['Construtora Silva', 'Indústria ABC', 'Transportes XYZ', 'Engenharia 123', null, null, null, 'Fábrica Premium', null, null];
        
        $nomes = [
            'João Silva', 'Maria Santos', 'Carlos Oliveira', 'Ana Costa', 'Pedro Ferreira',
            'Lucia Martins', 'Bruno Alves', 'Fernanda Rosa', 'Diego Lima', 'Patricia Sousa',
            'Ricardo Gomes', 'Marcia Barbosa', 'Felipe Castro', 'Beatriz Mendes', 'Gustavo Rocha',
            'Camila Duarte', 'Anderson Neves', 'Priscila Teixeira', 'Leonardo Campos', 'Vanessa Ribeiro',
            'Roberto Dias', 'Simone Machado', 'Thiago Monteiro', 'Juliana Cardoso', 'Marcelo Tavares',
            'Denise Rodrigues', 'William Aguiar', 'Natalia Nogueira', 'Fabio Coutinho', 'Elaine Bianchi',
            'Sergio Martini', 'Roberta Campos', 'Claudio Rossi', 'Adriana Leite', 'Alessandro Bianco',
            'Silvia Nascimento', 'Tiago Pedreira', 'Larissa Gama', 'Jeferson Moura', 'Carolina Ouro',
            'Edson Braga', 'Iris Valim', 'Cristiano Valente', 'Raquel Gimenez', 'Everton Freire',
            'Cassandra Harley', 'Vladimir Hunter', 'Geovana Mello', 'Mateus Pedroza', 'Viviane Acosta',
            'Igor Socher', 'Bianca Tavora', 'Julio Cerqueira', 'Tatiana Freitas', 'Romulo Santos',
            'Alessandra Lyra', 'Oswaldo Freitas', 'Isabela Montaña', 'Fabiano Teles', 'Emilia Cordoba',
            'Danilo Bastos', 'Fabiola Lima', 'Vitor Portela', 'Alessandra Costa', 'Mauricio Reis',
            'Cecilia Andrade', 'Henrique Moura', 'Fernanda Gama', 'Alceu Melo', 'Gabriela Sena',
            'Ronaldo Souza', 'Paulina Dias', 'Kleberson Vaz', 'Miriam Pinto', 'Ubiratan Brito',
        ];

        $cpfs = [];
        foreach ($nomes as $index => $nome) {
            do {
                $cpf = str_pad(rand(10000000000, 99999999999), 11, '0', STR_PAD_LEFT);
            } while (in_array($cpf, $cpfs));
            
            $cpfs[] = $cpf;
            $alunos[] = [
                'nome' => $nome,
                'cpf' => $cpf,
                'email' => strtolower(str_replace(' ', '.', $nome)) . '@email.com',
                'empresa' => $empresas[$index % count($empresas)],
            ];
        }

        foreach ($alunos as $aluno) {
            \App\Models\Aluno::create($aluno);
        }
    }
}
