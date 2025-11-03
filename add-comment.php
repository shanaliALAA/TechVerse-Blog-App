<?php
session_start();
require_once 'config/database.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Add Comment
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $post_id = $_POST['post_id'];
    $comment = trim($_POST['comment']);

    if (!empty($comment)) {
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, comment) VALUES (?, ?, ?)");
        $stmt->execute([$post_id, $user_id, $comment]);
    }

    header("Location: view-blog.php?id=" . $post_id);
    exit;
}

// Edit Comment
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $comment_id = $_POST['comment_id'];
    $post_id = $_POST['post_id'];
    $comment = trim($_POST['comment']);

    // Verify that the comment belongs to the logged-in user
    $check = $pdo->prepare("SELECT user_id FROM comments WHERE id = ?");
    $check->execute([$comment_id]);
    $owner = $check->fetchColumn();

    if ($owner == $user_id && !empty($comment)) {
        $stmt = $pdo->prepare("UPDATE comments SET comment = ? WHERE id = ?");
        $stmt->execute([$comment, $comment_id]);
    }

    header("Location: view-blog.php?id=" . $post_id);
    exit;
}

// Delete Comment
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $comment_id = $_POST['comment_id'];
    $post_id = $_POST['post_id'];

    // Verify that the comment belongs to the logged-in user
    $check = $pdo->prepare("SELECT user_id FROM comments WHERE id = ?");
    $check->execute([$comment_id]);
    $owner = $check->fetchColumn();

    if ($owner == $user_id) {
        $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->execute([$comment_id]);
    }

    header("Location: view-blog.php?id=" . $post_id);
    exit;
}

header("Location: index.php");
exit;
?>
