<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include "conexao.php";
$q = trim($_GET['q'] ?? '');
$dados = null;
$veiculos = [];
if ($q !== '') {
    // busca por placa exata ou por nome do proprietário (LIKE)
    $q_upper = strtoupper($q);
    // tentativa por placa
    $stmt = $conn->prepare("SELECT v.*, p.nome, p.telefone, p.email, p.cpf, p.registro
                            FROM veiculos v
                            INNER JOIN proprietario p ON v.id_prop = p.id_prop
                            WHERE v.placa = ?");
    $stmt->bind_param("s", $q_upper);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $veiculos = $res->fetch_all(MYSQLI_ASSOC);
    } else {
        // buscar por nome do proprietário
        $like = '%' . $q . '%';
        $stmt = $conn->prepare("SELECT v.*, p.nome, p.telefone, p.email, p.cpf, p.registro
                                FROM veiculos v
                                INNER JOIN proprietario p ON v.id_prop = p.id_prop
                                WHERE p.nome LIKE ?");
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res) $veiculos = $res->fetch_all(MYSQLI_ASSOC);
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="utf-8" /><title>Resultado</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
  <div class="max-w-3xl w-full bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Resultado da busca</h1>
    <?php if (count($veiculos) > 0): ?>
      <?php $first = $veiculos[0]; ?>
      <h2 class="text-lg font-semibold mb-2">Proprietário: <?= htmlspecialchars($first['nome']) ?></h2>
      <p class="small mb-4">Telefone: <?= htmlspecialchars($first['telefone']) ?> — E-mail: <?= htmlspecialchars($first['email']) ?></p>
      <table class="w-full table-auto border-collapse">
        <thead><tr class="text-left"><th class="py-2">Placa</th><th class="py-2">Modelo</th><th class="py-2">Cor</th><th></th></tr></thead>
        <tbody>
        <?php foreach($veiculos as $v): ?>
          <tr class="border-t">
            <td class="py-2"><?= htmlspecialchars($v['placa']) ?></td>
            <td class="py-2"><?= htmlspecialchars($v['modelo']) ?></td>
            <td class="py-2"><?= htmlspecialchars($v['cor']) ?></td>
            <td class="py-2"><a href="editar.php?id=<?=intval($v['id_veic'])?>" class="px-2 py-1 bg-gray-100 rounded">Editar</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-red-600">Nenhum veículo encontrado para a busca informada.</p>
    <?php endif; ?>
    <div class="mt-4">
      <a href="procurar.php" class="px-4 py-2 bg-blue-600 text-white rounded">Nova busca</a>
      <a href="menu.php" class="px-4 py-2 ml-2 bg-gray-200 rounded">Menu</a>
    </div>
  </div>
</body>
</html>
