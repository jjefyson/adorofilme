<?php

include 'conexao.php'; 


$titulo_dinamico = "Filme não encontrado";
$link_dinamico = "#";
$capa_dinamica = "link_capa"; 


$sql = "SELECT titulo, link_filme, link_capa FROM filmes WHERE id = 1";
$result = $conn->query($sql);


if ($result && $result->num_rows > 0) {
    $filme = $result->fetch_assoc();
    
    $titulo_dinamico = htmlspecialchars($filme['titulo']);
    $link_dinamico = htmlspecialchars($filme['link_filme']);
     $capa_do_banco = $filme['link_capa'];
   
    
    if (!empty($capa_do_banco) && $capa_do_banco !== 'C:\xampp\htdocs\adoroFilme\imagem') {
        $capa_dinamica = htmlspecialchars($capa_do_banco);
        
    } 
    
}

$conn->close(); 
?>
