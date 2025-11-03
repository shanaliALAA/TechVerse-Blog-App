<?php
require_once 'config/database.php';

$pageTitle = "Create Story - TechVerse";
$error = '';
$success = '';

if (!isLoggedIn()) {
    $_SESSION['error_message'] = "Please sign in to create a blog post";
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    
    // Debug: Check what data we're receiving
    error_log("Title: " . $title);
    error_log("Content length: " . strlen($content));
    error_log("User ID: " . getUserId());
    
    if (empty($title) || empty($content)) {
        $error = "Both title and content are required";
    } elseif (strlen($title) < 5) {
        $error = "Title must be at least 5 characters long";
    } elseif (strlen($content) < 20) {
        $error = "Content must be at least 20 characters long";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO blog_posts (user_id, title, content) VALUES (?, ?, ?)");
            $result = $stmt->execute([getUserId(), $title, $content]);
            
            if ($result) {
                $_SESSION['success_message'] = "Your story has been published successfully!";
                redirect('index.php');
                exit();
            } else {
                $error = "Failed to create blog post. Please try again.";
                error_log("Insert failed: " . print_r($stmt->errorInfo(), true));
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
            error_log("Database error: " . $e->getMessage());
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="blog-single">
        <a href="index.php" class="back-btn">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
            </svg>
            Cancel
        </a>
        
        <div class="blog-header">
            <h1>Create Your Story</h1>
            <p style="color: var(--gray); font-size: 16px; margin: 0;">Share your thoughts, experiences, and ideas with the community</p>
        </div>
        
        <?php if ($error): ?>
            <div class="message error" style="margin: 20px 0;">
                <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="message success" style="margin: 20px 0;">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="create-blog.php" id="createBlogForm">
            <div class="form-group">
                <label for="title">Story Title *</label>
                <input type="text" 
                       id="title" 
                       name="title" 
                       value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" 
                       placeholder="Give your story an engaging title" 
                       required 
                       autofocus
                       maxlength="255">
                <small>A great title captures attention and summarizes your story (minimum 5 characters)</small>
            </div>
            
            <div class="form-group">
                <label for="content">Story Content *</label>
                <textarea id="content" 
                          name="content" 
                          rows="15"
                          placeholder="Write your story here... (minimum 20 characters)"><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
                <small>Markdown supported: Use **bold**, *italic*, ## headings, and more!</small>
            </div>
            
            <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 32px;">
                <button type="submit" class="btn btn-success" id="publishBtn">
                    Publish Story
                </button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
        
        <div class="info-box" style="margin-top: 32px;">
            <h4>Writing Tips</h4>
            <ul>
                <li>Start with a compelling opening to hook your readers</li>
                <li>Break your content into paragraphs for better readability</li>
                <li>Use headings (## Heading) to organize your thoughts</li>
                <li>Be authentic and write in your own voice</li>
                <li>Proofread before publishing</li>
            </ul>
        </div>
    </div>
</div>

<script>
// Form validation
const createForm = document.getElementById('createBlogForm');
createForm.addEventListener('submit', function(e) {
    const title = document.getElementById('title').value.trim();
    let content = document.getElementById('content').value.trim();
    
    // Get content from SimpleMDE if it exists
    if (window.simplemde) {
        content = window.simplemde.value().trim();
        document.getElementById('content').value = content;
    }
    
    console.log('Form validation:');
    console.log('- Title:', title);
    console.log('- Content length:', content.length);
    
    if (title.length < 5) {
        e.preventDefault();
        alert('Title must be at least 5 characters long');
        return false;
    }
    
    if (content.length < 20) {
        e.preventDefault();
        alert('Content must be at least 20 characters long. Current length: ' + content.length);
        return false;
    }
    
    // Show loading state
    const publishBtn = document.getElementById('publishBtn');
    publishBtn.innerHTML = '<span class="loading"></span> Publishing...';
    publishBtn.disabled = true;
    
    console.log('Form submitting...');
    return true;
});
</script>

<?php include 'includes/footer.php'; ?>