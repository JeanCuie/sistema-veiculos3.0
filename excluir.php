<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include "conexao.php";
$id = intval($_GET['id'] ?? 0);
$ok = false;
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM veiculos WHERE id_veic = ?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="utf-8" /><title>Excluir</title>
<script>tailwind = {config: { darkMode: 'media' } };</script>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
  <div class="max-w-md w-full">
    <div class="bg-white p-6 rounded shadow text-center">
      <?php if ($ok): ?>
        <p class="text-green-600 font-semibold">Veículo excluído com sucesso.</p>
      <?php else: ?>
        <p class="text-red-600 font-semibold">Erro ao excluir veículo.</p>
      <?php endif; ?>
      <div class="mt-4">
        <a href="listar.php" class="px-4 py-2 bg-blue-600 text-white rounded">Voltar</a>
      </div>
    </div>
  </div>
</body>
</html>