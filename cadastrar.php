<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include "conexao.php";

// buscar proprietarios
$proprietarios = [];
$res = $conn->query("SELECT id_prop, nome FROM proprietario ORDER BY nome ASC");
while ($r = $res->fetch_assoc()) $proprietarios[] = $r;
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8" />
<title>Cadastrar Veículo</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
  <div class="w-full max-w-2xl bg-white p-6 rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-4">Cadastrar Veículo</h1>
    <form action="salvar.php" method="post" id="formCad">
      <div class="mb-4">
        <label class="block mb-2 font-medium">Proprietário</label>
        <select id="id_prop" name="id_prop" class="w-full p-2 border rounded">
          <option value="">-- Novo Proprietário --</option>
          <?php foreach($proprietarios as $p): ?>
            <option value="<?= $p['id_prop'] ?>"><?= htmlspecialchars($p['nome']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div id="novoProp" class="space-y-2 mb-4">
        <label class="block font-medium">Nome do Proprietário</label>
        <input type="text" name="nome" class="w-full p-2 border rounded" placeholder="Nome completo">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
          <input type="text" name="telefone" class="p-2 border rounded" placeholder="Telefone">
          <input type="email" name="email" class="p-2 border rounded" placeholder="E-mail">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2">
          <input type="text" name="cpf" class="p-2 border rounded" placeholder="CPF">
          <input type="text" name="registro" class="p-2 border rounded" placeholder="Registro">
        </div>
      </div>

      <hr class="my-4">

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block font-medium">Placa</label>
          <input type="text" name="placa" required class="w-full p-2 border rounded" maxlength="8" placeholder="ABC1234">
        </div>
        <div>
          <label class="block font-medium">Modelo</label>
          <input type="text" name="modelo" class="w-full p-2 border rounded" placeholder="Modelo">
        </div>
        <div>
          <label class="block font-medium">Cor</label>
          <input type="text" name="cor" class="w-full p-2 border rounded" placeholder="Cor">
        </div>
      </div>

      <div class="mt-4 flex gap-3">
        <button class="bg-green-600 text-white px-4 py-2 rounded">Salvar</button>
        <a href="menu.php" class="px-4 py-2 rounded bg-gray-200">Cancelar</a>
      </div>
    </form>
  </div>

<script>
const idProp = document.getElementById('id_prop');
const novoProp = document.getElementById('novoProp');

function toggleNovo() {
  if (idProp.value === '') {
    novoProp.style.display = 'block';
  } else {
    novoProp.style.display = 'none';
  }
}
idProp.addEventListener('change', toggleNovo);
toggleNovo();
</script>
</body>
</html>