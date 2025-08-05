<?php
include 'conexao.php';
$nome = $_POST['nome'];
$email = $_POST['email'];
$sql = "insert into tb_clientes(nome, email) value ('$nome', '$email')" ;
 
 
 
$resultado = mysqli_query($conexao, $sql);
 
mysqli_close($conexao);
 
header('Location:ClienteListar.php')
?>