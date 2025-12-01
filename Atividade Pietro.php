<?php

$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "atividade";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$sql = "CALL listar_vendedor()";
$result = $conn->query($sql);

echo "<h2>Lista de Vendedores</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Nome</th><th>Salario</th></tr>";

if ($result->num_rows > 0) {
   
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["nome"]) . "</td>";
        echo "<td>R$ " . number_format($row["salario"], 2, ',', '.') . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='2'>Nenhum vendedor encontrado</td></tr>";
}

echo "</table>";

$conn->close();
?>