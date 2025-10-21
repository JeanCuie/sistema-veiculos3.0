<?php
// login.php - mostra form e processa POST
session_start();
include "conexao.php";

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if ($usuario === '' || $senha === '') {
        $erro = 'Preencha usuário e senha.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows > 0) {
            $user = $res->fetch_assoc();
            $ok = false;
            if (password_verify($senha, $user['senha'])) $ok = true;
            if ($user['senha'] === md5($senha)) $ok = true; // compatibilidade com MD5 antigo
            if ($ok) {
                $_SESSION['usuario'] = $user['usuario'];
                $_SESSION['nivel'] = $user['nivel'];
                header('Location: menu.php');
                exit;
            }
        }
        $stmt->close();
        $erro = 'Usuário ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8" />
<title>Login - Sistema Veículos</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-100 to-slate-200 min-h-screen flex items-center justify-center">
  <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
    <h1 class="text-2xl font-bold mb-4 text-center">Entrar no Sistema</h1>
    <?php if ($erro): ?>
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <form method="post" class="space-y-4">
      <div>
        <label class="block text-sm font-medium">Usuário</label>
        <input name="usuario" required class="w-full p-2 border rounded" />
      </div>
      <div>
        <label class="block text-sm font-medium">Senha</label>
        <input name="senha" type="password" required class="w-full p-2 border rounded" />
      </div>
      <div class="flex items-center justify-between">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Entrar</button>
      </div>
    </form>
  </div>
</body>
</html>