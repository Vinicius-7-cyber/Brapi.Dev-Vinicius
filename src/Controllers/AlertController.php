<?php

class AlertController {

    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        // Define que todas as respostas deste Controller serão em formato JSON
        header('Content-Type: application/json; charset=utf-8');
    }

    // 📜 Método para listar todos os alertas
    public function listar(): void {
        try {
            $stmt = $this->pdo->query("SELECT * FROM alertas ORDER BY criado_em DESC");
            $alertas = $stmt->fetchAll(PDO::FETCH_ASSOC);

            http_response_code(200);
            echo json_encode([
                'sucesso' => true, 
                'dados' => $alertas
            ]);
        } catch (\PDOException $e) {
            error_log('Erro ao listar alertas: ' . $e->getMessage());

            http_response_code(500);
            echo json_encode([
                'sucesso' => false, 
                'mensagem' => 'Erro interno ao buscar alertas.'
            ]);
        }
    }

    // ➕ Método para criar um novo alerta
    public function criar(): void {
        // Lê o corpo da requisição HTTP (JSON)
        $input = file_get_contents('php://input');
        $body = json_decode($input, true) ?? [];

        $rawCodigo = $body['codigo_ativo'] ?? $body['ticker'] ?? '';
        $rawPreco  = $body['preco_alvo']   ?? $body['preco']  ?? null;
        $rawTipo   = $body['tipo']         ?? $body['tipo_alerta'] ?? 'COMPRA';

        // Validação: verifica se a string está vazia e se o preço é um número válido
        if (trim($rawCodigo) === '' || $rawPreco === null || !is_numeric($rawPreco) || (float)$rawPreco <= 0) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'mensagem' => 'Preencha um código de ativo válido e um preço alvo maior que zero.'
            ]);
            return;
        }

        $codigoAtivo = strtoupper(trim($rawCodigo));
        $precoAlvo   = (float)$rawPreco;
        $tipoAlerta  = strtoupper(trim($rawTipo));

        if (!in_array($tipoAlerta, ['COMPRA', 'VENDA'], true)) {
            $tipoAlerta = 'COMPRA';
        }

        // Alterado "tipo" para "tipo_alerta" para corresponder com a coluna do BD
        $sql = "INSERT INTO alertas (codigo_ativo, preco_alvo, tipo_alerta, status) 
                VALUES (:codigo_ativo, :preco_alvo, :tipo_alerta, 'PENDENTE')";

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':codigo_ativo' => $codigoAtivo,
                ':preco_alvo'   => $precoAlvo,
                ':tipo_alerta'  => $tipoAlerta
            ]);

            http_response_code(201); // 201 Created
            echo json_encode([
                'sucesso' => true,
                'mensagem' => 'Alerta cadastrado com sucesso.',
                'id' => (int)$this->pdo->lastInsertId()
            ]);
        } catch (\PDOException $e) {
            error_log('Erro ao criar alerta: ' . $e->getMessage());

            http_response_code(500);
            echo json_encode([
                'sucesso' => false,
                'mensagem' => 'Erro interno ao salvar o alerta.',
                'detalhe_erro' => $e->getMessage()
            ]);
        }
    }

    // ❌ Método para deletar um alerta
    public function deletar(int $id): void {
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false, 
                'mensagem' => 'ID de alerta inválido.'
            ]);
            return;
        }

        try {
            $stmt = $this->pdo->prepare("DELETE FROM alertas WHERE id = :id");
            $stmt->execute([':id' => $id]);

            if ($stmt->rowCount() > 0) {
                http_response_code(200);
                echo json_encode([
                    'sucesso' => true, 
                    'mensagem' => 'Alerta removido com sucesso.'
                ]);
            } else {
                http_response_code(404); // 404 Not Found
                echo json_encode([
                    'sucesso' => false, 
                    'mensagem' => 'Alerta não encontrado.'
                ]);
            }
        } catch (\PDOException $e) {
            error_log('Erro ao deletar alerta ID ' . $id . ': ' . $e->getMessage());

            http_response_code(500);
            echo json_encode([
                'sucesso' => false, 
                'mensagem' => 'Erro interno ao excluir o alerta.'
            ]);
        }
    }
}