<?php
require_once 'config/database.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

// Get blog ID from URL
$blog_id = $_GET['id'] ?? 0;

// Fetch blog post to verify ownership
$stmt = $pdo->prepare("SELECT user_id FROM blog_posts WHERE id = ?");
$stmt->execute([$blog_id]);
$blog = $stmt->fetch();

// If blog not found or user is not the owner, redirect
if (!$blog) {
    redirect('index.php');
}

if ($blog['user_id'] != getUserId()) {
    redirect('index.php');
}

// Delete the blog post
$stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = ? AND user_id = ?");

if ($stmt->execute([$blog_id, getUserId()])) {
    // Redirect to home page with success message
    $_SESSION['success_message'] = "Blog post deleted successfully!";
    redirect('index.php');
} else {
    // Redirect with error message
    $_SESSION['error_message'] = "Failed to delete blog post.";
    redirect('index.php');
}
?>