<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CriarUsuario extends Command
{
    protected $signature = 'app:criar-usuario';

    protected $description = 'Cria um usuário para o painel e a API do Patinhas Felizes';

    public function handle(): int
    {
        $dados = [
            'name' => trim((string) $this->ask('Nome')),
            'email' => Str::lower(trim((string) $this->ask('E-mail'))),
            'password' => $this->secret('Senha (pelo menos 8 caracteres)'),
            'password_confirmation' => $this->secret('Confirme a senha'),
        ];

        $validacao = Validator::make($dados, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:72|confirmed',
        ], [
            'name.required' => 'Informe o nome.',
            'name.max' => 'O nome deve ter até 255 caracteres.',
            'email.required' => 'Informe o e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'email.max' => 'O e-mail deve ter até 255 caracteres.',
            'email.unique' => 'Já existe um usuário com esse e-mail.',
            'password.required' => 'Informe a senha.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.max' => 'A senha deve ter até 72 caracteres.',
            'password.confirmed' => 'As senhas precisam ser iguais.',
        ]);

        if ($validacao->fails()) {
            foreach ($validacao->errors()->all() as $erro) {
                $this->error($erro);
            }

            return self::FAILURE;
        }

        if (strlen($dados['password']) > 72) {
            $this->error('A senha deve ter no máximo 72 bytes.');

            return self::FAILURE;
        }

        User::create($validacao->validated());
        $this->info('Usuário criado com sucesso.');

        return self::SUCCESS;
    }
}
