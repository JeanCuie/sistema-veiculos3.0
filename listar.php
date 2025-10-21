<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include "conexao.php";

$sql = "SELECT v.id_veic, v.placa, v.modelo, v.cor, p.id_prop, p.nome, p.telefone
        FROM veiculos v
        INNER JOIN proprietario p ON v.id_prop = p.id_prop
        ORDER BY v.id_veic DESC";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="utf-8" /><title>Listar Veículos</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-50 p-6">
  <div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Veículos Cadastrados</h1>
    <a href="menu.php" class="inline-block mb-4 px-4 py-2 bg-gray-200 rounded">Voltar</a>
    <div class="overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-gray-100">
          <tr>
            <th class="p-2">ID</th><th class="p-2">Placa</th><th class="p-2">Modelo</th><th class="p-2">Cor</th><th class="p-2">Proprietário</th><th class="p-2">Telefone</th><th class="p-2">Ações</th>
          </tr>
        </thead>
        <tbody>
        <?php while($row = $res->fetch_assoc()): ?>
          <tr class="border-t">
            <td class="p-2"><?= $row['id_veic'] ?></td>
            <td class="p-2"><?= htmlspecialchars($row['placa']) ?></td>
            <td class="p-2"><?= htmlspecialchars($row['modelo']) ?></td>
            <td class="p-2"><?= htmlspecialchars($row['cor']) ?></td>
            <td class="p-2"><?= htmlspecialchars($row['nome']) ?></td>
            <td class="p-2"><?= htmlspecialchars($row['telefone']) ?></td>
            <td class="p-2">
              <a href="editar.php?id=<?= $row['id_veic'] ?>" class="text-blue-600 mr-2">Editar</a>
              <a href="excluir.php?id=<?= $row['id_veic'] ?>" onclick="return confirm('Deseja excluir?');" class="text-red-600">Excluir</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>