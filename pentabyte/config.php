
<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $host = "sql302.infinityfree.com";
    $usuario = "if0_40305252";
    $senha = "xJ2M3DMnlVvuSm";
    $banco = "if0_40305252_pentabytedb";
    try {
        $conn = new mysqli($host, $usuario, $senha, $banco);
        $conn->set_charset('utf8mb4');
    } catch (mysqli_sql_exception $e) {
        die('Erro ao conectar ao banco de dados: ' . $e->getMessage());
    }
?>