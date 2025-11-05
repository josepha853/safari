<?php
require_once __DIR__ . '/../config/db.php';

function get_voter_by_user(int $userId): ?array {
    $s = db()->prepare('SELECT * FROM voters WHERE user_id = ? LIMIT 1');
    $s->execute([$userId]);
    $v = $s->fetch();
    return $v ?: null;
}

function get_positions_with_candidates(): array {
    // positions with candidates
    $positions = db()->query('SELECT * FROM positions ORDER BY id ASC')->fetchAll();
    if (!$positions) return [];
    $posIds = array_column($positions, 'id');
    $in = implode(',', array_fill(0, count($posIds), '?'));
    $stmt = db()->prepare("SELECT c.*, u.firstname, u.lastname FROM candidates c JOIN users u ON u.id=c.user_id WHERE c.position_id IN ($in) ORDER BY c.position_id ASC, u.lastname ASC, u.firstname ASC");
    $stmt->execute($posIds);
    $rows = $stmt->fetchAll();
    $byPos = [];
    foreach ($positions as $p) { $byPos[$p['id']] = ['position'=>$p, 'candidates'=>[]]; }
    foreach ($rows as $r) { $byPos[$r['position_id']]['candidates'][] = $r; }
    return array_values($byPos);
}
