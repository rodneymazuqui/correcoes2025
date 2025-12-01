<?php
$host = 'localhost';
$usuario = 'root';
$senha = '';
$banco = 'atividade';
$procedure = 'selecionar_vendedores';

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Erro de Conexão com o Banco de Dados: " . $conn->connect_error);
}

$resultado = $conn->query("CALL $procedure()");

if ($resultado && $resultado->num_rows > 0) {
    echo "<h1>Sistema de Seleção de Dados - Tabela de Vendedores</h1>";
    echo "<table border='1' style='width: 50%; border-collapse: collapse; text-align: left;'>";
    echo "<thead>";
    echo "<tr style='background-color: #f2f2f2;'>";
    echo "<th style='padding: 8px;'>Nome</th>";
    echo "<th style='padding: 8px;'>Salário</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

    while ($linha = $resultado->fetch_assoc()) {
        echo "<tr>";
        $salario_formatado = number_format($linha['salario'], 2, ',', '.') . " €"; 
        
        echo "<td style='padding: 8px;'>" . htmlspecialchars($linha['nome']) . "</td>";
        echo "<td style='padding: 8px;'>" . htmlspecialchars($salario_formatado) . "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
    
    $resultado->close();
} else {
    echo "Não foram encontrados vendedores ou houve um erro na execução da Stored Procedure.";
}

$conn->close();

?>