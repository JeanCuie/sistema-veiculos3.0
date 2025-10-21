<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: login.php'); exit; }
include 'conexao.php';
$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $registro = trim($_POST['registro'] ?? '');
    if ($nome === '') $mensagem = 'Nome é obrigatório.';
    else {
        $ins = $conn->prepare("INSERT INTO proprietario (nome, telefone, email, cpf, registro) VALUES (?, ?, ?, ?, ?)");
        $ins->bind_param("sssss", $nome, $telefone, $email, $cpf, $registro);
        if ($ins->execute()) {
            header('Location: proprietarios.php');
            exit;
        } else {
            $mensagem = 'Erro: ' . $ins->error;
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="utf-8" /><title>Cadastrar Proprietário</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
  <div class="w-full max-w-lg bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Cadastrar Proprietário</h1>
    <?php if ($mensagem): ?><p class="text-red-600 mb-4"><?=htmlspecialchars($mensagem)?></p><?php endif; ?>
    <form method="post">
      <label class="block font-medium">Nome</label><input name="nome" class="w-full p-2 border rounded mb-2" required>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
        <input name="telefone" class="p-2 border rounded" placeholder="Telefone">
        <input name="email" class="p-2 border rounded" placeholder="E-mail">
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2">
        <input name="cpf" class="p-2 border rounded" placeholder="CPF">
        <input name="registro" class="p-2 border rounded" placeholder="Registro">
      </div>
      <div class="mt-4 flex gap-2">
        <button class="bg-green-600 text-white px-4 py-2 rounded">Salvar</button>
        <a href="proprietarios.php" class="px-4 py-2 bg-gray-200 rounded">Voltar</a>
      </div>
    </form>
  </div>
</body>
</html>