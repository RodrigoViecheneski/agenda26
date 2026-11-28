<?php
session_start();
require 'classes/usuarios.class.php';

if (!empty($_POST['email'])) {
    $email = addslashes($_POST['email']);
    $senha = md5($_POST['senha']);

    $usuarios = new Usuarios();
    if ($usuarios->fazerLogin($email, $senha)) {
        header("location: /");
        exit;
    } else {
        echo '<span style="color: red">' . "Usuário e/ou senha incorretos!" . '</span>';
    }
}
?>


<h1>Login</h1>

<form method="POST">
    EMAIL: <br>
    <input type="email" name="email"><br><br>
    SENHA: <br>
    <input type="password" name="senha"><br><br>
    <a href="esqueceuSenha.php">ESQUECEU SUA SENHA? CLICK AQUI</a><br>
    <input type="submit" value="Entrar">
</form>