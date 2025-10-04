<?php
// Conectar ao banco
$conn = new mysqli("localhost", "root", "", "adoroFilme");
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Selecionar o filme que você quer (ex: id = 1)
$sql = "SELECT titulo, link_filme FROM filmes WHERE id = 1";
$result = $conn->query($sql);

// Se encontrar o filme
if ($result && $result->num_rows > 0) {
    $filme = $result->fetch_assoc();
    $titulo = htmlspecialchars($filme['titulo']);
    $link = htmlspecialchars($filme['link_filme']);

    echo "<a href='$link' target='_blank' style='color: inherit; text-decoration: none;'>$titulo</a>";
} else {
    echo "Filme não encontrado";
}

$conn->close();
?>