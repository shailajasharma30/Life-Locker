<?php
// php/add_entry_process.php
session_start();
header('Content-Type: application/json');
require_once 'db_connect.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in first.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$user_id     = (int) $_SESSION['user_id'];
$title       = trim(mysqli_real_escape_string($conn, $_POST['title'] ?? ''));
$description = trim(mysqli_real_escape_string($conn, $_POST['description'] ?? ''));
$category    = trim(mysqli_real_escape_string($conn, $_POST['category'] ?? ''));
$tags        = trim(mysqli_real_escape_string($conn, $_POST['tags'] ?? ''));

// Validation
$allowed_cats = ['Documents', 'Finance', 'Notes', 'Contacts'];
if (empty($title)) {
    echo json_encode(['success' => false, 'message' => 'Title is required.']);
    exit;
}
if (!in_array($category, $allowed_cats)) {
    echo json_encode(['success' => false, 'message' => 'Please select a valid category.']);
    exit;
}

// Handle file upload
$file_path = null;
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $allowed_types = ['application/pdf', 'image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size      = 5 * 1024 * 1024; // 5 MB

    if (!in_array($_FILES['file']['type'], $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Only PDF and image files are allowed.']);
        exit;
    }
    if ($_FILES['file']['size'] > $max_size) {
        echo json_encode(['success' => false, 'message' => 'File size must be under 5 MB.']);
        exit;
    }

    $ext       = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $filename  = uniqid('file_', true) . '.' . $ext;
    $dest      = __DIR__ . '/../uploads/' . $filename;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
        $file_path = 'uploads/' . $filename;
    } else {
        echo json_encode(['success' => false, 'message' => 'File upload failed.']);
        exit;
    }
}

$file_val = $file_path ? "'$file_path'" : "NULL";
$sql = "INSERT INTO entries (user_id, title, description, category, tags, file_path)
        VALUES ($user_id, '$title', '$description', '$category', '$tags', $file_val)";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success'  => true,
        'message'  => 'Entry saved successfully.',
        'entry_id' => mysqli_insert_id($conn)
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save entry.']);
}

mysqli_close($conn);
?>
