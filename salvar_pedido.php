<?php
require_once __DIR__ . '/conexao.php';
header('Content-Type: application/json; charset=utf-8');

$dados = json_decode(file_get_contents('php://input'), true);
if (!$dados || empty($dados['itens'])) {
    http_response_code(400);
    echo json_encode(['erro' => 'Carrinho vazio']);
    exit;
}

$cliente = trim($dados['cliente'] ?? 'Cliente Web');
$obs     = trim($dados['observacoes'] ?? '');
$total   = (float) ($dados['total'] ?? 0);
$resumoItens = [];

$pdo->beginTransaction();
try {
    $stmtEstoque = $pdo->prepare("UPDATE produtos SET estoque = GREATEST(0, estoque - :qtd) WHERE id = :id");

    foreach ($dados['itens'] as $item) {
        $id  = (int) $item['id'];
        $qtd = (int) $item['quantity'];
        $resumoItens[] = "{$qtd}x {$item['name']}";
        $stmtEstoque->execute([':qtd' => $qtd, ':id' => $id]);
    }

    $stmtPedido = $pdo->prepare("INSERT INTO pedidos (cliente_nome, observacoes, itens, valor_total) VALUES (:cli, :obs, :itens, :total)");
    $stmtPedido->execute([
        ':cli'   => $cliente ?: 'Cliente Web',
        ':obs'   => $obs,
        ':itens' => implode("\n", $resumoItens),
        ':total' => $total
    ]);

    $pdo->commit();
    echo json_encode(['ok' => true]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['erro' => 'Erro ao registrar pedido']);
}