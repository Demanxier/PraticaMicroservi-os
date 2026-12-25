<html>
<head>
<title>Exemplo PHP - Load Balancer Docker</title>
</head>
<body>
<?php
ini_set("display_errors", 1);
header('Content-Type: text/html; charset=utf-8');

echo 'Versão Atual do PHP: ' . phpversion() . '<br>';

$servername = getenv('DB_HOST') ?: 'mysql';
$username   = getenv('DB_USER') ?: 'root';
$password   = getenv('DB_PASSWORD') ?: '';
$database   = getenv('DB_NAME') ?: 'meubanco';

$link = new mysqli($servername, $username, $password, $database);

if ($link->connect_errno) {
    printf("Connect failed: %s
", $link->connect_error);
    exit();
}

$valor_rand1 = rand(1, 999);
$valor_rand2 = strtoupper(substr(bin2hex(random_bytes(4)), 1));
$host_name   = gethostname();

$stmt = $link->prepare("INSERT INTO dados (AlunoID, Nome, Sobrenome, Endereco, Cidade, Host) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssss", $valor_rand1, $valor_rand2, $valor_rand2, $valor_rand2, $valor_rand2, $host_name);

if ($stmt->execute()) {
    echo "Registro inserido com sucesso pelo container: " . htmlspecialchars($host_name);
} else {
    echo "Erro ao inserir registro: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$link->close();
?>
</body>
</html>
