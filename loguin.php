<?php

session_start();
include 'conexao.php';

$email = $_POST['email'];
$senha = $_POST['senha'];


$sql = "SELECT * FROM usuarios WHERE email = ? AND senha = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $senha);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    $_SESSION['usuario_id'] = $user['id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['tipo'] = $user['tipo'];

if ($user ['tipo'] === 'cliente'){
    header('Location: adoroFilme.php');
} else {
    header('location:cadastroadd.html');
}
} else {

echo "Login inválido. <a href='loguin_adoraFilme.html'>Tentar novamente</a>";

}

$stmt->close();
$conn->close();
?>

