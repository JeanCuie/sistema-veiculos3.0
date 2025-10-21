<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include "conexao.php";

$id_veic = intval($_POST['id_veic'] ?? 0);
$id_prop = intval($_POST['id_prop'] ?? 0);
$nome = trim($_POST['nome'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email = trim($_POST['email'] ?? '');
$cpf = trim($_POST['cpf'] ?? '');
$registro = trim($_POST['registro'] ?? '');
$placa = strtoupper(trim($_POST['placa'] ?? ''));
$modelo = trim($_POST['modelo'] ?? '');
$cor = trim($_POST['cor'] ?? '');

$mens = '';
$ok = false;

if ($id_veic > 0) {
    // Atualiza proprietario selecionado
    $stmtP = $conn->prepare("UPDATE proprietario SET nome=?, telefone=?, email=?, cpf=?, registro=? WHERE id_prop=?");
    $stmtP->bind_param("sssssi", $nome, $telefone, $email, $cpf, $registro, $id_prop);
    $stmtP->execute();
    $stmtP->close();

    // Atualiza veículo
    $stmtV = $conn->prepare("UPDATE veiculos SET placa=?, modelo=?, cor=?, id_prop=? WHERE id_veic=?");
    $stmtV->bind_param("sssii", $placa, $modelo, $cor, $id_prop, $id_veic);
    if ($stmtV->execute()) {
        $mens = 'Dados atualizados com sucesso.';
        $ok = true;
    } else {
        $mens = 'Erro ao atualizar: ' . $stmtV->error;
    }
    $stmtV->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="utf-8" /><title>Atualizar</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
  <div class="max-w-lg w-full">
    <div class="bg-white p-6 rounded shadow text-center">
      <?php if ($ok): ?>
        <p class="text-green-600 font-semibold"><?= htmlspecialchars($mens) ?></p>
      <?php else: ?>
        <p class="text-red-600 font-semibold"><?= htmlspecialchars($mens) ?></p>
      <?php endif; ?>
      <div class="mt-4">
        <a href="listar.php" class="px-4 py-2 bg-blue-600 text-white rounded">Voltar</a>
        <a href="menu.php" class="px-4 py-2 ml-2 bg-gray-200 rounded">Menu</a>
      </div>
    </div>
  </div>
</body>
</html>