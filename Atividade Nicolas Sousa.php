<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "atividade";

try {
   
  $conexao = mysqli_connect($servername, $username, $password, $dbname);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conexao->prepare("CALL atividade()");
    $stmt->execute();
    $vendedores = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Vendedores</title>
</head>
<body>

<h2>Lista de Vendedores</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Salário</th>
    </tr>
    <?php foreach ($vendedores as $v): ?>
        <tr>
            <td><?= htmlspecialchars($v['id']) ?></td>
            <td><?= htmlspecialchars($v['nome']) ?></td>
            <td>R$ <?= number_format($v['salario'], 2, ',', '.') ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>