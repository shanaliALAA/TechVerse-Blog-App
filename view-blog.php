<?php
require_once 'config/database.php';

// Get blog ID
$blog_id = $_GET['id'] ?? 0;

// Fetch blog post
$stmt = $pdo->prepare("
    SELECT bp.*, u.username 
    FROM blog_posts bp
    JOIN users u ON bp.user_id = u.id
    WHERE bp.id = ?
");
$stmt->execute([$blog_id]);
$blog = $stmt->fetch();

// Redirect if not found
if (!$blog) {
    $_SESSION['error_message'] = "Blog post not found!";
    header("Location: index.php");
    exit;
}

$pageTitle = htmlspecialchars($blog['title']) . " - ";
include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="blog-single">

        <!-- Back to stories -->
        <a href="index.php" class="back-btn d-inline-flex align-items-center mb-3 text-decoration-none">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 6px;">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
            </svg>
            Back to all stories
        </a>

        <!-- Blog Header -->
        <div class="blog-header mb-4">
            <h1><?php echo htmlspecialchars($blog['title']); ?></h1>
            <div class="blog-meta text-muted mt-2">
                <span>👤 <?php echo htmlspecialchars($blog['username']); ?></span>
                <span class="ms-3">📅 <?php echo date('F j, Y', strtotime($blog['created_at'])); ?></span>
                <?php if ($blog['created_at'] != $blog['updated_at']): ?>
                    <span class="ms-3">✏️ Updated <?php echo date('M j, Y', strtotime($blog['updated_at'])); ?></span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Blog Content -->
        <div class="blog-content mb-4">
            <?php 
            $content = htmlspecialchars($blog['content']);
            $content = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $content);
            $content = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $content);
            $content = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $content);
            $content = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $content);
            $paragraphs = explode("\n\n", $content);
            foreach ($paragraphs as $p) {
                if (trim($p) !== '') {
                    if (strpos($p, '<h2>') === false && strpos($p, '<h3>') === false) {
                        echo '<p>' . nl2br(trim($p)) . '</p>';
                    } else {
                        echo trim($p);
                    }
                }
            }
            ?>
        </div>

        <!-- Edit/Delete Buttons -->
        <?php if (isLoggedIn() && getUserId() == $blog['user_id']): ?>
            <div class="d-flex gap-2 mt-4 pt-3 border-top">
                <a href="edit-blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-primary btn-sm">✏️ Edit Story</a>
                <a href="delete-blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-danger btn-sm delete-btn" onclick="return confirm('Delete this story?')">🗑️ Delete Story</a>
            </div>
        <?php endif; ?>

        <!-- Author Info -->
        <div class="info-box mt-5 p-4 border rounded">
            <h4>About the Author</h4>
            <p><strong><?php echo htmlspecialchars($blog['username']); ?></strong> is a member of the TechVerse community.</p>
        </div>

        <!-- Comments Section -->
        <?php
        $stmt = $pdo->prepare("
            SELECT c.*, u.username 
            FROM comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.post_id = ?
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$blog_id]);
        $comments = $stmt->fetchAll();
        ?>

        <div class="comments-section mt-5">
            <h4>💬 Comments (<?php echo count($comments); ?>)</h4>

            <?php if (isLoggedIn()): ?>
                <form action="add-comment.php" method="POST" class="mt-3">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="post_id" value="<?php echo $blog_id; ?>">
                    <textarea name="comment" class="form-control mb-2" rows="3" placeholder="Write a comment..." required></textarea>
                    <button type="submit" class="btn btn-primary btn-sm">Post Comment</button>
                </form>
            <?php else: ?>
                <p class="text-muted mt-3">Please <a href="login.php">log in</a> to comment.</p>
            <?php endif; ?>

            <div class="mt-4">
                <?php if ($comments): ?>
                    <?php foreach ($comments as $c): ?>
                        <div class="border rounded p-2 mb-2 bg-light" style="font-size: 0.9rem;">
                            <strong><?php echo htmlspecialchars($c['username']); ?></strong>
                            <small class="text-muted ms-2"><?php echo date('M d, Y H:i', strtotime($c['created_at'])); ?></small>
                            <p class="mt-2 mb-2"><?php echo nl2br(htmlspecialchars($c['comment'])); ?></p>

                            <?php if (isLoggedIn() && $c['user_id'] == $_SESSION['user_id']): ?>
                                <div class="d-flex gap-1">
                                    <!-- Edit Button -->
                                    <button type="button" class="btn btn-sm btn-outline-secondary edit-comment-btn" data-id="<?php echo $c['id']; ?>" title="Edit">
                                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.632a.5.5 0 0 1 .707 0l1.293 1.294zM13.468 4.64L11.41 2.582l-5.698 5.698 2 2 5.698-5.698zM5.195 9.773l-4.48 4.48A.5.5 0 0 0 1 15h4a.5.5 0 0 0 .354-.146l4.48-4.48-2-2z"/>
                                        </svg>
                                    </button>

                                    <!-- Delete Button -->
                                    <form action="add-comment.php" method="POST" class="d-inline">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="comment_id" value="<?php echo $c['id']; ?>">
                                        <input type="hidden" name="post_id" value="<?php echo $blog_id; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this comment?')" title="Delete">
                                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                                <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1z"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>

                                <!-- Hidden Edit Form -->
                                <form action="add-comment.php" method="POST" class="edit-comment-form mt-2" style="display:none;">
                                    <input type="hidden" name="action" value="edit">
                                    <input type="hidden" name="comment_id" value="<?php echo $c['id']; ?>">
                                    <input type="hidden" name="post_id" value="<?php echo $blog_id; ?>">
                                    <textarea name="comment" class="form-control mb-2" rows="2"><?php echo htmlspecialchars($c['comment']); ?></textarea>
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-sm btn-success">Save</button>
                                        <button type="button" class="btn btn-sm btn-secondary cancel-edit-btn">Cancel</button>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No comments yet. Be the first to comment!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Inline Edit Script -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".edit-comment-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            const commentCard = btn.closest(".border");
            const form = commentCard.querySelector(".edit-comment-form");
            form.style.display = form.style.display === "none" ? "block" : "none";
        });
    });

    document.querySelectorAll(".cancel-edit-btn").forEach(btn => {
        btn.addEventListener("click", e => {
            const form = e.target.closest(".edit-comment-form");
            form.style.display = "none";
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
