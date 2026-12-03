<?php
// Bridge of Minds — portfolio endpoint. GET api/project.php → all, ?id=N → one.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300');

$file = __DIR__ . '/../data/projects.json';
$projects = json_decode(@file_get_contents($file), true);
if (!is_array($projects)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Portfolio data unavailable']);
    exit;
}

if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    foreach ($projects as $p) {
        if ($p['index'] === $id) { echo json_encode(['ok' => true, 'project' => $p]); exit; }
    }
    http_response_code(404);
    echo json_encode(['ok' => false, 'message' => 'Project not found']);
    exit;
}
echo json_encode(['ok' => true, 'projects' => $projects]);
