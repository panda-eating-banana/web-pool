<?php
require __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');

function fail(int $code, string $msg): void {
    http_response_code($code);
    echo json_encode(['error' => $msg]);
    exit;
}

$method   = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['resource'] ?? '';
$id       = (int)($_GET['id'] ?? 0);
$data     = json_decode(file_get_contents('php://input') ?: '[]', true) ?: [];

try {
    if ($resource === 'profile') {
        if ($method !== 'PUT' && $method !== 'POST') fail(405, 'Method not allowed');
        $uid = (int)($data['id'] ?? 0);
        if (!$uid) fail(400, 'Missing user id');
        $stmt = db()->prepare('UPDATE users SET firstname=?, lastname=?, email=?, phone=?, picture=? WHERE id=?');
        $stmt->execute([
            $data['firstname'] ?? '',
            $data['lastname']  ?? '',
            $data['email']     ?? '',
            $data['phone']     ?? '',
            $data['picture']   ?? '',
            $uid,
        ]);
        echo json_encode(['ok' => true]);
        exit;
    }

    if (!in_array($resource, ['experiences', 'educations', 'skills'], true)) {
        fail(404, 'Unknown resource');
    }

    if ($method === 'POST') {
        $uid = (int)($data['user_id'] ?? 0);
        if (!$uid) fail(400, 'Missing user_id');
        if ($resource === 'skills') {
            $stmt = db()->prepare('INSERT INTO skills (user_id, name, level, category) VALUES (?, ?, ?, ?)');
            $stmt->execute([$uid, $data['name'] ?? '', $data['level'] ?? 'beginner', $data['category'] ?? 'technical']);
        } else {
            $stmt = db()->prepare("INSERT INTO $resource (user_id, name, description, startdate, enddate) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $uid,
                $data['name']        ?? '',
                $data['description'] ?? '',
                $data['startdate']   ?: null,
                $data['enddate']     ?: null,
            ]);
        }
        $newId = (int)db()->lastInsertId();
        if ($resource === 'experiences') {
            sync_experience_skills($newId, is_array($data['skill_ids'] ?? null) ? $data['skill_ids'] : []);
        }
        echo json_encode(['ok' => true, 'id' => $newId]);
        exit;
    }

    if ($method === 'PUT') {
        if (!$id) fail(400, 'Missing id');
        if ($resource === 'skills') {
            $stmt = db()->prepare('UPDATE skills SET name=?, level=?, category=? WHERE id=?');
            $stmt->execute([$data['name'] ?? '', $data['level'] ?? 'beginner', $data['category'] ?? 'technical', $id]);
        } else {
            $stmt = db()->prepare("UPDATE $resource SET name=?, description=?, startdate=?, enddate=? WHERE id=?");
            $stmt->execute([
                $data['name']        ?? '',
                $data['description'] ?? '',
                $data['startdate']   ?: null,
                $data['enddate']     ?: null,
                $id,
            ]);
            if ($resource === 'experiences') {
                sync_experience_skills($id, is_array($data['skill_ids'] ?? null) ? $data['skill_ids'] : []);
            }
        }
        echo json_encode(['ok' => true]);
        exit;
    }

    if ($method === 'DELETE') {
        if (!$id) fail(400, 'Missing id');
        $stmt = db()->prepare("DELETE FROM $resource WHERE id=?");
        $stmt->execute([$id]);
        echo json_encode(['ok' => true]);
        exit;
    }

    fail(405, 'Method not allowed');
} catch (Throwable $e) {
    fail(500, 'Server error');
}
