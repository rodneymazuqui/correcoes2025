<?php
// Dados de conexão com o banco
$servername = "localhost";
$username = "root";
$password = "";
$database = "atividade";

// Criar conexão
$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Chama a Stored Procedure
$sql = "CALL sp_listar_vendedores()";
$result = $conn->query($sql);

// Exibe os resultados
echo "<h2>Lista de Vendedores</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>Nome</th><th>Salário</th></tr>";

if ($result->num_rows > 0) {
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

// Fecha a conexão
$conn->close();
?>
