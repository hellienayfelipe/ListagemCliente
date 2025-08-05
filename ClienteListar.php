<!DOCTYPE html>
<html lang="pt-br">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
    <link rel="stylesheet" href="style.css">
</head>
 
<body>
    <h1>Listagem de Clientes</h1>
    <a href="ClienteFormularioInserir.php">Adicionar novo cliente</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Ações</th>
        </tr>
        <?php
        include "conexao.php";
        $sql = "select *from tb_clientes";
        $resultado = mysqli_query($conexao, $sql);
 
        while ($cliente = mysqli_fetch_assoc($resultado)) {
            echo "<tr>";
            echo "<td>{$cliente['id']}</td>";
            echo "<td>{$cliente['nome']}</td>";
            echo "<td>{$cliente['email']}</td>";
            echo "<td>";
            echo "<a href='ClienteFormularioAlterar.php?idalterar={$cliente['id']}'><img src='edit.png' alt='Editar' width=20 ></a>";
            echo "<a href='ClienteExcluir.php?idexcluir={$cliente['id']}' onclick=\"return confirm('Tem certeza que deseja excluir este cliente?');\"><img src='delete.png' width=20></a>";            echo "</td>";
            echo "</tr>";
        }
        mysqli_close($conexao);
        ?>
 
    </table>
</body>
 
</html>