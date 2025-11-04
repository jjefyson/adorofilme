<?php

include 'conexao.php'; 


$acao       = $_POST['acao'] ?? ''; 
$id         = $_POST['id'] ?? null;
$titulo     = $_POST['titulo'];
$genero     = $_POST['genero'];
$link_filme = $_POST['link_filme'];
$link_capa  = $_POST['link_capa'];


if ($acao === 'inserir') {
   
    $sql = "INSERT INTO filmes (titulo, genero, link_filme, link_capa)
            VALUES (?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $titulo, $genero, $link_filme, $link_capa);
    $mensagem_sucesso = "✅ Novo filme inserido com sucesso!";
    $mensagem_erro    = "❌ Erro ao inserir novo filme: ";

} elseif ($acao === 'atualizar' && !empty($id)) {
   
    $sql = "UPDATE filmes SET titulo = ?, genero = ?, link_filme = ?, link_capa = ?
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
   
    $stmt->bind_param("ssssi", $titulo, $genero, $link_filme, $link_capa, $id);
    $mensagem_sucesso = "✅ Filme ID: $id atualizado com sucesso!";
    $mensagem_erro    = "❌ Erro ao atualizar filme ID: $id: ";

} else {
    echo "⚠️ Ação inválida ou ID de filme ausente para atualização.";
    exit;
}


if (isset($stmt)) {
    if ($stmt->execute()) {
        echo $mensagem_sucesso;
        echo "<br><a href='cadastroadd.html'>Cadastrar/Atualizar outro filme</a>";
        echo "<br><a href='adoroFilme.php'>Voltar para o site</a>";
    } else {
        echo $mensagem_erro . $stmt->error;
    }

    $stmt->close();
}

$conn->close();

?>
