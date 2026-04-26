<?php
// php/get_entries.php
// Returns entries for the logged-in user as JSON (used by dashboard.php via fetch)
session_start();
header('Content-Type: application/json');
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in.']);
    exit;
}

$user_id  = (int) $_SESSION['user_id'];
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
$search   = isset($_GET['search'])   ? mysqli_real_escape_string($conn, $_GET['search'])   : '';

$where = "WHERE user_id = $user_id";
if (!empty($category) && $category !== 'All') {
    $where .= " AND category = '$category'";
}
if (!empty($search)) {
    $where .= " AND (title LIKE '%$search%' OR tags LIKE '%$search%' OR description LIKE '%$search%')";
}

$sql    = "SELECT * FROM entries $where ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

$entries = [];
while ($row = mysqli_fetch_assoc($result)) {
    $entries[] = $row;
}

echo json_encode(['success' => true, 'entries' => $entries]);
mysqli_close($conn);
?>
