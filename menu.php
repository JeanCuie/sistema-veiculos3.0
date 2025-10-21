<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8" />
<title>Menu - Sistema Veículos</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-200 flex items-center justify-center">
  <div class="w-full max-w-3xl p-8">
    <div class="bg-white shadow-xl rounded-2xl p-8 text-center">
      <h1 class="text-3xl font-bold mb-6">Painel - Sistema de Veículos</h1>
      <p class="mb-6">Olá, <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong></p>
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-6">
        <a href="cadastrar.php" class="block p-6 rounded-xl bg-white hover:shadow-md border">
          <h2 class="text-xl font-semibold">➕ Cadastrar Veículo</h2>
          <p class="text-sm text-gray-500 mt-2">Cadastrar veículo vinculado a um proprietário existente ou criar novo.</p>
        </a>
        <a href="cadastrar_proprietario.php" class="block p-6 rounded-xl bg-white hover:shadow-md border">
          <h2 class="text-xl font-semibold">➕ Cadastrar Proprietarios</h2>
          <p class="text-sm text-gray-500 mt-2">Procure veículos pela placa.</p>
        </a>
        <a href="procurar.php" class="block p-6 rounded-xl bg-white hover:shadow-md border">
          <h2 class="text-xl font-semibold">🔍 Procurar Placa ou Proprietarios</h2>
          <p class="text-sm text-gray-500 mt-2">Procure veículos pela placa ou proprietarios.</p>
        </a>
        <a href="listar.php" class="block p-6 rounded-xl bg-white hover:shadow-md border">
          <h2 class="text-xl font-semibold">📋 Listar Veículos</h2>
          <p class="text-sm text-gray-500 mt-2">Ver todos os veículos e detalhes do proprietário.</p>
        </a>
        <a href="proprietarios.php" class="block p-6 rounded-xl bg-white hover:shadow-md border">
          <h2 class="text-xl font-semibold">📋 Listar Proprietarios</h2>
          <p class="text-sm text-gray-500 mt-2">Ver todos os detalhes dos proprietários.</p>
        </a>
        <a href="logout.php" class="block p-6 rounded-xl bg-white hover:shadow-md border">
          <h2 class="text-xl font-semibold">🚪 Sair</h2>
          <p class="text-sm text-gray-500 mt-2">Encerra a sessão.</p>
        </a>
      </div>
    </div>
  </div>
</body>
</html>