<?php
	require_once(__DIR__ . "/CarregarEnv.php");
    require_once(__DIR__ . "/GuardarToken.php");

    $caminho = __DIR__ . "/../.env";

    $Env = new CarregarEnv($caminho);
    $Env->carregar();

    $tokenUsuario = $argv[1] ?? null;

    $Guardiao = new GuardarToken($tokenUsuario);
    $Guardiao->autenticar();
    die();

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proteja o arquivo .env</title>
</head>
<body>
    <h1>Proteja o arquivo .env do seu projeto PHP como um PRO!</h1>
    <p>O erro grave de segurança com .env que todo Junior comete!</p>
</body>
</html>

