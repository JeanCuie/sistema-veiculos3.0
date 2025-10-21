<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="utf-8" /><title>Procurar Veículo</title>
<script>tailwind = {config: { darkMode: 'media' } };</script>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
  <div class="max-w-md w-full bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Procurar por Placa ou Proprietário</h1>
    <form action="resultado.php" method="get" class="space-y-4">
      <input type="text" name="q" required placeholder="Digite a placa" class="w-full p-2 border rounded" />
      <div class="flex gap-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Buscar</button>
        <a href="menu.php" class="px-4 py-2 bg-gray-200 rounded">Menu</a>
      </div>
    </form>
  </div>
</body>
</html>