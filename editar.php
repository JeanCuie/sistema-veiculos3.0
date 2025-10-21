<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include "conexao.php";
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) header('Location: listar.php');

$stmt = $conn->prepare("SELECT v.*, p.id_prop, p.nome, p.telefone, p.email, p.cpf, p.registro
                        FROM veiculos v
                        INNER JOIN proprietario p ON v.id_prop = p.id_prop
                        WHERE v.id_veic = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    $stmt->close();
    $conn->close();
    header('Location: listar.php');
    exit;
}
$dados = $res->fetch_assoc();
$stmt->close();

$props = [];
$r2 = $conn->query("SELECT id_prop, nome FROM proprietario ORDER BY nome");
while ($p = $r2->fetch_assoc()) $props[] = $p;
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="utf-8" /><title>Editar Veículo</title><script>tailwind = {config: { darkMode: 'media' } };</script>
<script>tailwind = {config: { darkMode: 'media' } };</script>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-50 p-6">
  <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Editar Veículo</h1>
    <form method="post" action="update.php">
      <input type="hidden" name="id_veic" value="<?= $dados['id_veic'] ?>">
      <input type="hidden" name="id_prop_orig" value="<?= $dados['id_prop'] ?>">

      <div class="mb-4">
        <label class="block font-medium">Proprietário (vincular a outro proprietário)</label>
        <select name="id_prop" class="w-full p-2 border rounded">
          <?php foreach($props as $p): ?>
            <option value="<?= $p['id_prop'] ?>" <?= $p['id_prop'] == $dados['id_prop'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nome']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-4">
        <label class="block font-medium">Nome (do proprietário)</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($dados['nome']) ?>" class="w-full p-2 border rounded">
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mb-4">
        <input type="text" name="telefone" value="<?= htmlspecialchars($dados['telefone']) ?>" class="p-2 border rounded" placeholder="Telefone">
        <input type="email" name="email" value="<?= htmlspecialchars($dados['email']) ?>" class="p-2 border rounded" placeholder="E-mail">
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mb-4">
        <input type="text" name="cpf" value="<?= htmlspecialchars($dados['cpf']) ?>" class="p-2 border rounded" placeholder="CPF">
        <input type="text" name="registro" value="<?= htmlspecialchars($dados['registro']) ?>" class="p-2 border rounded" placeholder="Registro">
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
        <input type="text" name="placa" value="<?= htmlspecialchars($dados['placa']) ?>" class="p-2 border rounded" required>
        <input type="text" name="modelo" value="<?= htmlspecialchars($dados['modelo']) ?>" class="p-2 border rounded" placeholder="Modelo">
      </div>

      <div class="mt-4 flex gap-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Salvar</button>
        <a href="listar.php" class="px-4 py-2 bg-gray-200 rounded">Cancelar</a>
      </div>
    </form>
  </div>
</body>
</html>