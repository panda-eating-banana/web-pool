<?php
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $host = getenv('DB_HOST') ?: 'db';
        $name = getenv('DB_NAME') ?: 'webpool';
        $user = getenv('DB_USER') ?: 'webpool';
        $pass = getenv('DB_PASS') ?: 'webpool_pass';
        $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

function get_user(int $id): ?array {
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function get_list(string $table, int $user_id): array {
    $order = $table === 'skills' ? 'category, name' : 'startdate DESC';
    $stmt = db()->prepare("SELECT * FROM $table WHERE user_id = ? ORDER BY $order");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function get_experience_skills_map(array $experience_ids): array {
    if (!$experience_ids) return [];
    $placeholders = implode(',', array_fill(0, count($experience_ids), '?'));
    $stmt = db()->prepare(
        "SELECT es.experience_id, s.id, s.name, s.level, s.category
         FROM experience_skills es
         JOIN skills s ON s.id = es.skill_id
         WHERE es.experience_id IN ($placeholders)
         ORDER BY s.name"
    );
    $stmt->execute($experience_ids);
    $map = [];
    foreach ($stmt->fetchAll() as $row) {
        $map[$row['experience_id']][] = $row;
    }
    return $map;
}

function sync_experience_skills(int $experience_id, array $skill_ids): void {
    db()->prepare('DELETE FROM experience_skills WHERE experience_id = ?')->execute([$experience_id]);
    if (!$skill_ids) return;
    $stmt = db()->prepare('INSERT INTO experience_skills (experience_id, skill_id) VALUES (?, ?)');
    foreach ($skill_ids as $sid) {
        $stmt->execute([$experience_id, (int)$sid]);
    }
}

function require_user_id(): int {
    $id = (int)($_GET['user_id'] ?? 0);
    if (!$id) {
        http_response_code(400);
        exit('Missing or invalid user_id');
    }
    return $id;
}

function h(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}
