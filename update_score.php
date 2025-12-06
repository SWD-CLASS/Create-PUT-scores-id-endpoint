
<?php
header("Content-Type: application/json");
require "db.php";

$id = $_GET["id"] ?? null;
$data = json_decode(file_get_contents("php://input"), true);

if (!$id || !isset($data["score"])) {
    echo json_encode(["error" => "Missing id or score"]);
    exit;
}

$score = $data["score"];

if ($score < 0 || $score > 100) {
    echo json_encode(["error" => "Score must be between 0 and 100"]);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE scores SET score = :score WHERE id = :id");
    $stmt->execute(["score" => $score, "id" => $id]);
    echo json_encode(["message" => "Score updated"]);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>
