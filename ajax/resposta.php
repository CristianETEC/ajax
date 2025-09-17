<?php
  // Verifica se o valor foi enviado via POST
  if (isset($_POST['nome'])) {
    
    $nome = htmlspecialchars($_POST['nome']);

    // Retorna a resposta
    echo "Olá, $nome! Seja bem-vindo";
  } else {
    echo "Nenhum nome foi enviado.";
  }
?>
