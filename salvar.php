<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include "conexao.php";

$placa = strtoupper(trim($_POST['placa'] ?? ''));
$modelo = trim($_POST['modelo'] ?? '');
$cor = trim($_POST['cor'] ?? '');
$id_prop = intval($_POST['id_prop'] ?? 0);

// Se escolher novo proprietário, captura dados
$nome = trim($_POST['nome'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email = trim($_POST['email'] ?? '');
$cpf = trim($_POST['cpf'] ?? '');
$registro = trim($_POST['registro'] ?? '');

$mensagem = '';
$tipo = 'error';

// valida placa
if ($placa === '') {
    $mensagem = 'Placa é obrigatória.';
} else {
    // verifica se placa existe
    $stmt = $conn->prepare("SELECT id_veic FROM veiculos WHERE placa = ?");
    $stmt->bind_param("s", $placa);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $mensagem = 'Placa já cadastrada.';
    } else {
        $stmt->close();
        // se id_prop não fornecido, cria novo proprietário
        if ($id_prop <= 0) {
            if ($nome === '') {
                $mensagem = 'Nome do proprietário é obrigatório quando selecionado "Novo Proprietário".';
            } else {
                $insP = $conn->prepare("INSERT INTO proprietario (nome, telefone, email, cpf, registro) VALUES (?, ?, ?, ?, ?)");
                $insP->bind_param("sssss", $nome, $telefone, $email, $cpf, $registro);
                if (!$insP->execute()) {
                    $mensagem = 'Erro ao cadastrar proprietário: ' . $insP->error;
                    $insP->close();
                } else {
                    $id_prop = $insP->insert_id;
                    $insP->close();
                }
            }
        }

        if ($mensagem === '') {
            $insV = $conn->prepare("INSERT INTO veiculos (placa, modelo, cor, id_prop) VALUES (?, ?, ?, ?)");
            $insV->bind_param("sssi", $placa, $modelo, $cor, $id_prop);
            if ($insV->execute()) {
                $mensagem = 'Veículo cadastrado com sucesso!';
                $tipo = 'success';
            } else {
                $mensagem = 'Erro ao cadastrar veículo: ' . $insV->error;
            }
            $insV->close();
        }
    }
    if ($stmt) $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="utf-8" /><title>Salvar</title>
<script>tailwind = {config: { darkMode: 'media' } };</script>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
  <div class="w-full max-w-lg">
    <div class="bg-white p-6 rounded shadow text-center">
      <?php if ($tipo === 'success'): ?>
        <p class="text-green-600 font-semibold"><?= htmlspecialchars($mensagem) ?></p>
      <?php else: ?>
        <p class="text-red-600 font-semibold"><?= htmlspecialchars($mensagem) ?></p>
      <?php endif; ?>
      <div class="mt-4">
        <a href="cadastrar.php" class="px-4 py-2 bg-blue-600 text-white rounded">Voltar</a>
        <a href="menu.php" class="px-4 py-2 ml-2 bg-gray-200 rounded">Menu</a>
      </div>
    </div>
  </div>
</body>
</html>