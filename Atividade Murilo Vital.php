<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "atividade";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$sql = "CALL listar_vendedores()";
$result = $conn->query($sql);

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nome do Vendedor</th><th>Salário</th></tr>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>{$row['nome_vendedor']}</td><td>{$row['salario']}</td></tr>";
    }
} else {
    echo "<tr><td colspan='3'>Perdão, nenhum dado encontrado!</td></tr>";
}

echo "</table>";

$conn->close();
?>
