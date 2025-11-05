<?php
function paginate(int $total, int $perPage = 5): array {
    $page = max(1, (int)($_GET['page'] ?? 1));
    $pages = max(1, (int)ceil($total / $perPage));
    if ($page > $pages) $page = $pages;
    $offset = ($page - 1) * $perPage;
    return ['page' => $page, 'pages' => $pages, 'perPage' => $perPage, 'offset' => $offset];
}
