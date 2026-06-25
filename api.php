<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

function jsonResponse(mixed $data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function getJsonBody(): array
{
    $body = file_get_contents('php://input');
    if (!$body) {
        return [];
    }
    $data = json_decode($body, true);
    return is_array($data) ? $data : [];
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'getServicos':
            $stmt = $pdo->query('SELECT * FROM servicos ORDER BY nome');
            jsonResponse($stmt->fetchAll());

        case 'getCategorias':
            $stmt = $pdo->query('SELECT * FROM categorias_servicos ORDER BY nome');
            jsonResponse($stmt->fetchAll());

        case 'getFuncionarios':
            $stmt = $pdo->query('SELECT * FROM funcionarios WHERE ativo = 1 ORDER BY nome');
            jsonResponse($stmt->fetchAll());

        case 'getProdutos':
            $stmt = $pdo->query('SELECT * FROM produtos WHERE ativo = 1 ORDER BY nome');
            jsonResponse($stmt->fetchAll());

        case 'getPagamentos':
            $stmt = $pdo->query(
                'SELECT p.*, a.cliente_nome, h.data, h.horario
                 FROM pagamentos p
                 JOIN agendamentos a ON p.agendamento_id = a.id
                 JOIN horarios h ON a.horario_id = h.id
                 ORDER BY p.pago_em DESC'
            );
            jsonResponse($stmt->fetchAll());

        case 'getHorariosDisponiveis':
            $data = $_GET['data'] ?? null;
            if (!$data) {
                jsonResponse(['success' => false, 'message' => 'Data é obrigatória'], 400);
            }
            $stmt = $pdo->prepare('SELECT * FROM horarios WHERE data = ? AND disponivel = 1 ORDER BY horario');
            $stmt->execute([$data]);
            jsonResponse($stmt->fetchAll());

        case 'gerarHorarios':
            $body = getJsonBody();
            $data = $body['data'] ?? null;
            if (!$data) {
                jsonResponse(['success' => false, 'message' => 'Data é obrigatória'], 400);
            }
            $inicio = 8 * 60;
            $fim = 18 * 60;
            $intervalo = 20;
            $stmt = $pdo->prepare('INSERT IGNORE INTO horarios (`data`, horario, disponivel, criado_em, atualizado_em) VALUES (?, ?, 1, NOW(), NOW())');
            for ($min = $inicio; $min < $fim; $min += $intervalo) {
                $horario = sprintf('%02d:%02d:00', intdiv($min, 60), $min % 60);
                $stmt->execute([$data, $horario]);
            }
            jsonResponse(['success' => true]);

        case 'bloquearHorario':
            $body = getJsonBody();
            $id = $body['horarioId'] ?? null;
            if (!$id) {
                jsonResponse(['success' => false, 'message' => 'horarioId é obrigatório'], 400);
            }
            $stmt = $pdo->prepare('UPDATE horarios SET disponivel = 0, atualizado_em = NOW() WHERE id = ?');
            $stmt->execute([$id]);
            jsonResponse(['success' => true]);

        case 'liberarHorario':
            $body = getJsonBody();
            $id = $body['horarioId'] ?? null;
            if (!$id) {
                jsonResponse(['success' => false, 'message' => 'horarioId é obrigatório'], 400);
            }
            $stmt = $pdo->prepare('UPDATE horarios SET disponivel = 1, atualizado_em = NOW() WHERE id = ?');
            $stmt->execute([$id]);
            jsonResponse(['success' => true]);

        case 'criarAgendamento':
            $body = getJsonBody();
            $required = ['clienteNome', 'horarioId'];
            foreach ($required as $field) {
                if (empty($body[$field])) {
                    jsonResponse(['success' => false, 'message' => "{$field} é obrigatório"], 400);
                }
            }
            $stmt = $pdo->prepare(
                'INSERT INTO agendamentos (servico_id, horario_id, cliente_nome, cliente_email, cliente_telefone, status, observacoes, criado_em)
                 VALUES (?, ?, ?, ?, ?, ?, ?, NOW())'
            );
            $stmt->execute([
                $body['servicoId'] ?? null,
                $body['horarioId'],
                $body['clienteNome'],
                $body['clienteEmail'] ?? null,
                $body['clienteTelefone'] ?? null,
                'pendente',
                $body['observacoes'] ?? null,
            ]);
            $agendamentoId = (int) $pdo->lastInsertId();
            if (!empty($body['horarioId'])) {
                $stmt2 = $pdo->prepare('UPDATE horarios SET disponivel = 0, atualizado_em = NOW() WHERE id = ?');
                $stmt2->execute([$body['horarioId']]);
            }
            jsonResponse(['success' => true, 'id' => $agendamentoId]);

        case 'getAgendamentos':
            $data = $_GET['data'] ?? null;
            if ($data) {
                $stmt = $pdo->prepare(
                    'SELECT a.*, h.data, h.horario, s.nome AS servico_nome
                     FROM agendamentos a
                     LEFT JOIN horarios h ON a.horario_id = h.id
                     LEFT JOIN servicos s ON a.servico_id = s.id
                     WHERE h.data = ?
                     ORDER BY h.horario'
                );
                $stmt->execute([$data]);
            } else {
                $stmt = $pdo->query(
                    'SELECT a.*, h.data, h.horario, s.nome AS servico_nome
                     FROM agendamentos a
                     LEFT JOIN horarios h ON a.horario_id = h.id
                     LEFT JOIN servicos s ON a.servico_id = s.id
                     ORDER BY h.data, h.horario'
                );
            }
            jsonResponse($stmt->fetchAll());

        case 'concluirAgendamento':
            $body = getJsonBody();
            $agendamentoId = $body['agendamentoId'] ?? null;
            $horarioId = $body['horarioId'] ?? null;
            if (!$agendamentoId) {
                jsonResponse(['success' => false, 'message' => 'agendamentoId é obrigatório'], 400);
            }
            $stmt = $pdo->prepare('UPDATE agendamentos SET status = "concluido", concluido_em = NOW() WHERE id = ?');
            $stmt->execute([$agendamentoId]);
            if ($horarioId) {
                $stmt2 = $pdo->prepare('UPDATE horarios SET disponivel = 1, atualizado_em = NOW() WHERE id = ?');
                $stmt2->execute([$horarioId]);
            }
            jsonResponse(['success' => true]);

        case 'cancelarAgendamento':
            $body = getJsonBody();
            $agendamentoId = $body['agendamentoId'] ?? null;
            $horarioId = $body['horarioId'] ?? null;
            if (!$agendamentoId) {
                jsonResponse(['success' => false, 'message' => 'agendamentoId é obrigatório'], 400);
            }
            $stmt = $pdo->prepare('UPDATE agendamentos SET status = "cancelado", cancelado_em = NOW() WHERE id = ?');
            $stmt->execute([$agendamentoId]);
            if ($horarioId) {
                $stmt2 = $pdo->prepare('UPDATE horarios SET disponivel = 1, atualizado_em = NOW() WHERE id = ?');
                $stmt2->execute([$horarioId]);
            }
            jsonResponse(['success' => true]);

        case 'loginAdmin':
            $body = getJsonBody();
            $email = $body['email'] ?? '';
            $senha = $body['senha'] ?? '';
            if (!$email || !$senha) {
                jsonResponse(['success' => false, 'message' => 'Email e senha são obrigatórios'], 400);
            }
            $stmt = $pdo->prepare('SELECT id, email, password_hash FROM admin_users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            if (!$user || !password_verify($senha, $user['password_hash'])) {
                jsonResponse(['success' => false, 'message' => 'Credenciais inválidas'], 401);
            }
            $_SESSION['admin'] = ['id' => $user['id'], 'email' => $user['email']];
            jsonResponse(['success' => true, 'user' => ['email' => $user['email']]]);

        case 'logoutAdmin':
            unset($_SESSION['admin']);
            session_destroy();
            jsonResponse(['success' => true]);

        case 'checkAuth':
            jsonResponse(['authenticated' => !empty($_SESSION['admin']), 'user' => $_SESSION['admin'] ?? null]);

        default:
            jsonResponse(['success' => false, 'message' => 'Ação inválida'], 400);
    }
} catch (PDOException $exception) {
    jsonResponse(['success' => false, 'error' => $exception->getMessage()], 500);
}
