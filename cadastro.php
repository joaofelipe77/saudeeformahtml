<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nome = $_POST['nome'] ?? '';
  $email = $_POST['email'] ?? '';
  $senha = $_POST['senha'] ?? '';

  if ($nome && $email && $senha) {
    $linha = "$nome | $email | $senha\n";
    file_put_contents("usuarios.txt", $linha, FILE_APPEND);
    echo "Cadastro realizado com sucesso!";
  } else {
    echo "Por favor, preencha todos os campos.";
  }
}
?>