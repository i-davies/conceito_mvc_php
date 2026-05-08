<?php

require_once __DIR__ . "/controllers/LoginController.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha = trim($_POST["senha"] ?? "");

    $controller = new LoginController();
    $resultado = $controller->autenticar($email, $senha);
    $mensagem = $resultado["mensagem"];
}

require_once __DIR__ . "/views/login_view.php";