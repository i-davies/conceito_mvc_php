<?php

require_once __DIR__ . "/../models/UsuarioModel.php";

class LoginController {
    public function autenticar(string $email, string $senha): array {
        $model = new UsuarioModel();
        $valido = $model->validarLogin($email, $senha);

        if ($valido) {
            return [
                "sucesso" => true,
                "mensagem" => "Login realizado com sucesso."
            ];
        }

        return [
            "sucesso" => false,
            "mensagem" => "E-mail ou senha inválidos."
        ];
    }
}