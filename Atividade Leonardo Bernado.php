<?php
$host = "localhost";
$user = "root";
$password = ""; 
$database = "atividade";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$sql = "CALL listar_vendedores()";
$result = $conn->query($sql);

echo "<h2>Lista de Vendedores</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>Nome</th><th>Salário</th></tr>";

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
        echo "<td>R$ " . number_format($row['salario'], 2, ',', '.') . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='2'>Nenhum vendedor encontrado.</td></tr>";
}

echo "</table>";

$conn->close();
?>
