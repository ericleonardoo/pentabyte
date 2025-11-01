<?php
session_start();
// Aceita ambos formatos de sessão
if (!isset($_SESSION['user']) && !isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}

// Normaliza os dados do usuário
if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
    $nome = htmlspecialchars($user['nome']);
    $email = htmlspecialchars($user['email']);
} else {
    $nome = isset($_SESSION['usuario_nome']) ? htmlspecialchars($_SESSION['usuario_nome']) : 'Usuário';
    $email = isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : '';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Minha Conta - Mini Loja</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
    .account-card{max-width:900px;margin:40px auto;background:#fff;padding:24px;border-radius:10px;box-shadow:0 8px 30px rgba(2,6,23,0.06)}
    .account-card h1{color:#0056b3}
    .account-info{display:flex;gap:20px;align-items:center}
    .account-info .avatar{width:72px;height:72px;border-radius:12px;background:linear-gradient(135deg,#00a0ff,#0056b3);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.2rem}
    .account-actions{margin-top:18px}
    .btn-logout{background:#ff4d4f;color:#fff;padding:10px 14px;border-radius:8px;border:none;cursor:pointer}
    .btn-store{background:#00a0ff;color:#082032;padding:10px 14px;border-radius:8px;border:none;cursor:pointer;margin-left:10px}
    </style>
</head>
<body>
    <div class="account-card">
        <h1>Olá, <?php echo $nome; ?> 👋</h1>
        <div class="account-info">
            <div class="avatar"><?php echo strtoupper(substr($nome,0,1)); ?></div>
            <div>
                <div><strong>Nome:</strong> <?php echo $nome; ?></div>
                <div><strong>E-mail:</strong> <?php echo $email; ?></div>
            </div>
        </div>
        <div class="account-actions">
            <form action="logout.php" method="post" style="display:inline">
                <button class="btn-logout" type="submit">Sair</button>
            </form>
            <a href="miniloja.html"><button class="btn-store">Voltar à loja</button></a>
        </div>
    </div>
</body>
</html>