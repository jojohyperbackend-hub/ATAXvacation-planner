<?php

require_once './database/db.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$action = $_GET['action'] ?? '';
$pdo    = getDB();

try {
    switch ($action) {

        case 'get_trips':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') respondError('Method not allowed', 405);

            $stmt = $pdo->query("
                SELECT id, name, destination, start_date, end_date, budget_total, persons,
                    DATEDIFF(end_date, start_date) + 1 AS duration_days,
                    ROUND(budget_total / (DATEDIFF(end_date, start_date) + 1), 2) AS budget_per_day,
                    created_at
                FROM trips ORDER BY created_at DESC
            ");
            respond($stmt->fetchAll());
            break;

        case 'create_trip':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') respondError('Method not allowed', 405);

            $body = getBody();

            foreach (['name', 'destination', 'start_date', 'end_date', 'budget_total', 'persons'] as $field) {
                if (empty($body[$field])) respondError("Field '$field' wajib diisi", 422);
            }

            if (strtotime($body['end_date']) < strtotime($body['start_date']))
                respondError('Tanggal pulang tidak boleh sebelum tanggal berangkat', 422);

            if ((int)$body['persons'] < 1) respondError('Jumlah orang minimal 1', 422);
            if ((float)$body['budget_total'] < 0) respondError('Budget tidak boleh negatif', 422);

            $stmt = $pdo->prepare("
                INSERT INTO trips (name, destination, start_date, end_date, budget_total, persons)
                VALUES (:name, :destination, :start_date, :end_date, :budget_total, :persons)
            ");
            $stmt->execute([
                ':name'         => trim($body['name']),
                ':destination'  => trim($body['destination']),
                ':start_date'   => $body['start_date'],
                ':end_date'     => $body['end_date'],
                ':budget_total' => (float)$body['budget_total'],
                ':persons'      => (int)$body['persons'],
            ]);

            respond(['message' => 'Trip berhasil dibuat', 'id' => (int)$pdo->lastInsertId()], 201);
            break;

        case 'delete_trip':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') respondError('Method not allowed', 405);

            $body = getBody();
            $id   = (int)($body['id'] ?? 0);
            if ($id < 1) respondError('ID trip tidak valid', 422);

            $stmt = $pdo->prepare("DELETE FROM trips WHERE id = :id");
            $stmt->execute([':id' => $id]);

            if ($stmt->rowCount() === 0) respondError('Trip tidak ditemukan', 404);
            respond(['message' => 'Trip berhasil dihapus']);
            break;

        case 'get_detail':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') respondError('Method not allowed', 405);

            $id = (int)($_GET['trip_id'] ?? 0);
            if ($id < 1) respondError('trip_id tidak valid', 422);

            $stmt = $pdo->prepare("
                SELECT id, name, destination, start_date, end_date, budget_total, persons,
                    DATEDIFF(end_date, start_date) + 1 AS duration_days,
                    ROUND(budget_total / (DATEDIFF(end_date, start_date) + 1), 2) AS budget_per_day,
                    itinerary, expenses, created_at
                FROM trips WHERE id = :id
            ");
            $stmt->execute([':id' => $id]);
            $trip = $stmt->fetch();

            if (!$trip) respondError('Trip tidak ditemukan', 404);

            $trip['itinerary'] = $trip['itinerary'] ? json_decode($trip['itinerary'], true) : [];
            $trip['expenses']  = $trip['expenses']  ? json_decode($trip['expenses'],  true) : [];

            respond($trip);
            break;

        case 'save_itinerary':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') respondError('Method not allowed', 405);

            $body = getBody();
            $id   = (int)($body['trip_id'] ?? 0);
            if ($id < 1) respondError('trip_id tidak valid', 422);
            if (!isset($body['itinerary']) || !is_array($body['itinerary']))
                respondError('Field itinerary harus berupa array', 422);

            $stmt = $pdo->prepare("UPDATE trips SET itinerary = :itinerary WHERE id = :id");
            $stmt->execute([':itinerary' => json_encode($body['itinerary'], JSON_UNESCAPED_UNICODE), ':id' => $id]);

            if ($stmt->rowCount() === 0) respondError('Trip tidak ditemukan', 404);
            respond(['message' => 'Itinerary berhasil disimpan']);
            break;

        case 'save_expenses':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') respondError('Method not allowed', 405);

            $body = getBody();
            $id   = (int)($body['trip_id'] ?? 0);
            if ($id < 1) respondError('trip_id tidak valid', 422);
            if (!isset($body['expenses']) || !is_array($body['expenses']))
                respondError('Field expenses harus berupa array', 422);

            $stmt = $pdo->prepare("UPDATE trips SET expenses = :expenses WHERE id = :id");
            $stmt->execute([':expenses' => json_encode($body['expenses'], JSON_UNESCAPED_UNICODE), ':id' => $id]);

            if ($stmt->rowCount() === 0) respondError('Trip tidak ditemukan', 404);
            respond(['message' => 'Expenses berhasil disimpan']);
            break;

        default:
            respondError('Action tidak ditemukan', 404);
            break;
    }

} catch (PDOException $e) {
    respondError('Database error: ' . $e->getMessage(), 500);
}

function respond(mixed $data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

function respondError(string $message, int $code = 400): void
{
    http_response_code($code);
    echo json_encode(['success' => false, 'error' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

function getBody(): array
{
    $raw  = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE) respondError('Body request bukan JSON valid', 400);
    return $data ?? [];
}