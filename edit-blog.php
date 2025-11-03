<?php
require_once 'config/database.php';

$pageTitle = "Edit Story - TechVerse";
$error = '';

if (!isLoggedIn()) {
    $_SESSION['error_message'] = "Please sign in to edit blog posts";
    redirect('login.php');
}

$blog_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
$stmt->execute([$blog_id]);
$blog = $stmt->fetch();

if (!$blog) {
    $_SESSION['error_message'] = "Blog post not found!";
    redirect('index.php');
}

if ($blog['user_id'] != getUserId()) {
    $_SESSION['error_message'] = "You don't have permission to edit this blog post!";
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    
    if (empty($title) || empty($content)) {
        $error = "Both title and content are required";
    } elseif (strlen($title) < 5) {
        $error = "Title must be at least 5 characters long";
    } elseif (strlen($content) < 20) {
        $error = "Content must be at least 20 characters long";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE blog_posts SET title = ?, content = ? WHERE id = ? AND user_id = ?");
            $result = $stmt->execute([$title, $content, $blog_id, getUserId()]);
            
            if ($result) {
                $_SESSION['success_message'] = "Your story has been updated successfully!";
                redirect('view-blog.php?id=' . $blog_id);
                exit();
            } else {
                $error = "Failed to update blog post. Please try again.";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
            error_log("Update error: " . $e->getMessage());
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="blog-single">
        <a href="view-blog.php?id=<?php echo $blog_id; ?>" class="back-btn">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
            </svg>
            Back to story
        </a>
        
        <div class="blog-header">
            <h1>Edit Your Story</h1>
            <p style="color: var(--gray); font-size: 16px; margin: 0;">Make changes to improve your story</p>
        </div>
        
        <?php if ($error): ?>
            <div class="message error" style="margin: 20px 0;">
                <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="edit-blog.php?id=<?php echo $blog_id; ?>" id="editBlogForm">
            <div class="form-group">
                <label for="title">Story Title *</label>
                <input type="text" 
                       id="title" 
                       name="title" 
                       value="<?php echo htmlspecialchars($_POST['title'] ?? $blog['title']); ?>" 
                       placeholder="Enter your story title" 
                       required
                       maxlength="255">
            </div>
            
            <div class="form-group">
                <label for="content">Story Content *</label>
                <textarea id="content" 
                          name="content"
                          rows="15"><?php echo htmlspecialchars($_POST['content'] ?? $blog['content']); ?></textarea>
                <small>Markdown supported: Use **bold**, *italic*, ## headings, and more!</small>
            </div>
            
            <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 32px;">
                <button type="submit" class="btn btn-success" id="updateBtn">Update Story</button>
                <a href="view-blog.php?id=<?php echo $blog_id; ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
        
        <div class="info-box" style="margin-top: 32px;">
            <h4>Story Stats</h4>
            <p>Created on <?php echo date('F j, Y', strtotime($blog['created_at'])); ?>
            <?php if ($blog['created_at'] != $blog['updated_at']): ?>
                <br>Last updated on <?php echo date('F j, Y', strtotime($blog['updated_at'])); ?>
            <?php endif; ?>
            </p>
        </div>
    </div>
</div>

<script>
// Form validation for edit
document.getElementById('editBlogForm').addEventListener('submit', function(e) {
    const title = document.getElementById('title').value.trim();
    const content = document.getElementById('content').value.trim();
    const updateBtn = document.getElementById('updateBtn');
    
    if (title.length < 5) {
        e.preventDefault();
        alert('Title must be at least 5 characters long');
        return false;
    }
    
    if (content.length < 20) {
        e.preventDefault();
        alert('Content must be at least 20 characters long');
        return false;
    }
    
    updateBtn.innerHTML = '<span class="loading"></span> Updating...';
    updateBtn.disabled = true;
    
    return true;
});
</script>

<?php include 'includes/footer.php'; ?>