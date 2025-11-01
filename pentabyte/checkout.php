<?php
// checkout.php
// --------------------------------------
// Script de processamento do pedido
// Recebe os dados do carrinho enviados via POST
// Gera um resumo do pedido e salva em um arquivo
// --------------------------------------

// Ativa sessões e verifica autenticação
session_start();
// Se usuário não estiver logado, redireciona para login
// Suporta duas formas de sessão (novo sistema com $_SESSION['user'] ou antigo com $_SESSION['usuario_id'])
if (!isset($_SESSION['user']) && !isset($_SESSION['usuario_id']) && !isset($_SESSION['usuario'])) {
    header('Location: login.html');
    exit;
}

// Configura o timezone (opcional, para datas corretas)
date_default_timezone_set('America/Sao_Paulo');

// Verifica se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Verifica se o campo cartData existe
    if (isset($_POST['cartData']) && !empty($_POST['cartData'])) {
        // Decodifica o JSON recebido do carrinho
        $cartData = json_decode($_POST['cartData'], true);

        // Verifica se a decodificação foi bem-sucedida
        if (is_array($cartData) && count($cartData) > 0) {
            
            // Calcula o total e prepara o resumo
            $total = 0;
            $pedido = "🧾 Pedido recebido em " . date('d/m/Y H:i:s') . "\n";
            $pedido .= "----------------------------------\n";

            foreach ($cartData as $item) {
                $nome = htmlspecialchars($item['name']);
                $preco = floatval($item['price']);
                $total += $preco;

                $pedido .= "Produto: $nome\n";
                $pedido .= "Preço: R$ " . number_format($preco, 2, ',', '.') . "\n";
                $pedido .= "----------------------------------\n";
            }

            $pedido .= "TOTAL: R$ " . number_format($total, 2, ',', '.') . "\n";
            $pedido .= "==================================\n\n";

            // Salva o pedido em um arquivo texto
            $arquivo = 'pedidos.txt';
            file_put_contents($arquivo, $pedido, FILE_APPEND);

            // Mostra o resumo na tela (resposta ao usuário)
            echo "<!DOCTYPE html>
            <html lang='pt-br'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Resumo do Pedido</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        background-color: #f5f5f5;
                        color: #333;
                        padding: 40px;
                        line-height: 1.6;
                    }
                    .container {
                        background: #fff;
                        padding: 30px;
                        border-radius: 10px;
                        box-shadow: 0 0 10px rgba(0,0,0,0.1);
                        max-width: 600px;
                        margin: auto;
                    }
                    h1 {
                        text-align: center;
                        color: #2c3e50;
                    }
                    ul {
                        list-style: none;
                        padding: 0;
                    }
                    li {
                        margin: 8px 0;
                        border-bottom: 1px solid #eee;
                        padding-bottom: 5px;
                    }
                    .total {
                        font-weight: bold;
                        margin-top: 15px;
                        font-size: 18px;
                    }
                    a {
                        display: inline-block;
                        margin-top: 20px;
                        text-decoration: none;
                        background: #3498db;
                        color: white;
                        padding: 10px 20px;
                        border-radius: 5px;
                        transition: 0.3s;
                    }
                    a:hover {
                        background: #2980b9;
                    }
                </style>
            </head>
            <body>
                <div class='container'>
                    <h1>Resumo do Pedido</h1>
                    <ul>";

            // Exibe os itens do carrinho
            foreach ($cartData as $item) {
                echo "<li>" . htmlspecialchars($item['name']) . " - R$ " . number_format($item['price'], 2, ',', '.') . "</li>";
            }

            echo "</ul>
                    <p class='total'>Total: R$ " . number_format($total, 2, ',', '.') . "</p>
                    <p>✅ Pedido processado com sucesso!</p>
                    <a href='index.html'>Voltar à loja</a>
                </div>
            </body>
            </html>";

        } else {
            echo "<p>❌ O carrinho está vazio ou os dados são inválidos.</p>";
        }
    } else {
        echo "<p>❌ Nenhum dado foi recebido.</p>";
    }

} else {
    echo "<p>⚠️ Acesso inválido. Por favor, volte à <a href='index.html'>página inicial</a>.</p>";
}
?>
