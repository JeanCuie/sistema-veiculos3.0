<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: login.php'); exit; }
include 'conexao.php';
$res = $conn->query("SELECT * FROM proprietario ORDER BY nome");
$props = [];
while ($r = $res->fetch_assoc()) $props[] = $r;
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="utf-8" /><title>Proprietários</title>

<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
  <div class="w-full max-w-3xl bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-4">
      <h1 class="text-2xl font-bold">Proprietários</h1>
      <div class="flex gap-2">
        <a href="cadastrar_proprietario.php" class="px-3 py-2 bg-green-600 text-white rounded">Adicionar</a>
        <a href="menu.php" class="px-3 py-2 bg-gray-200 rounded">Menu</a>
      </div>
    </div>
    <table class="w-full table-auto">
      <thead><tr class="text-left"><th class="py-2">Nome</th><th class="py-2">Telefone</th><th class="py-2">E-mail</th><th></th></tr></thead>
      <tbody>
        <?php foreach($props as $p): ?>
          <tr class="border-t">
            <td class="py-2"><?=htmlspecialchars($p['nome'])?></td>
            <td class="py-2 small"><?=htmlspecialchars($p['telefone'])?></td>
            <td class="py-2 small"><?=htmlspecialchars($p['email'])?></td>
            <td class="py-2"><a href="proprietarios.php?id=<?=intval($p['id_prop'])?>" class="px-2 py-1 bg-gray-100 rounded">Ver veículos</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php
    // se id na query, mostrar veículos do proprietário
    if (isset($_GET['id'])) {
      $id = intval($_GET['id']);
      include 'conexao.php';
      $stmt = $conn->prepare("SELECT * FROM proprietario WHERE id_prop = ?");
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $owner = $stmt->get_result()->fetch_assoc();
      $stmt = $conn->prepare("SELECT * FROM veiculos WHERE id_prop = ?");
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $veics = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
      $stmt->close();
      $conn->close();
      echo '<hr class="my-4"><h2 class="text-lg font-semibold">Veículos de '.htmlspecialchars($owner['nome']).'</h2>';
      if (count($veics)===0) echo '<p class="small">Nenhum veículo cadastrado.</p>';
      else {
        echo '<table class="w-full table-auto mt-2"><thead><tr><th class="py-2">Placa</th><th class="py-2">Modelo</th><th class="py-2">Cor</th></tr></thead><tbody>';
        foreach($veics as $v){
          echo '<tr class="border-t"><td class="py-2">'.htmlspecialchars($v['placa']).'</td><td class="py-2">'.htmlspecialchars($v['modelo']).'</td><td class="py-2">'.htmlspecialchars($v['cor']).'</td></tr>';
        }
        echo '</tbody></table>';
      }
    }
    ?>
  </div>
</body>
</html>