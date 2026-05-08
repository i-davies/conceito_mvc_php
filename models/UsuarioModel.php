<?php

class UsuarioModel {

    private array $usuarios = [
        ["email" => "admin@escola.com", "senha" => "123456"],
        ["email" => "aluno@escola.com", "senha" => "654321"],
    ];

    public function validarLogin(string $email, string $senha): bool {

        foreach ($this->usuarios as $usuario) {
            if ($usuario["email"] === $email && $usuario["senha"] === $senha) {
                return true;
            }
        }

        return false;
    }
}