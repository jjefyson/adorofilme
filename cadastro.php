<?php

include 'conexao.php';


$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];


$verifica = $conn->query("SELECT * FROM usuarios WHERE email = '$email'");
if ($verifica->num_rows > 0) {
    echo "Este email já está cadastrado. <a href='cadastro.html'>Tentar novamente</a>";
    exit();
}


 
$sql = "INSERT INTO usuarios (nome, email, senha)
        VALUES ('$nome', '$email', '$senha')";


if ($conn->query($sql)) {
    echo "Cadastro realizado com sucesso. <a href='loguin_adoraFilme.html'>Fazer login</a>";
} else {
    echo "Erro ao cadastrar: " . $conn->error;
}
?>

