<?php
require_once 'config/database.php';

$pageTitle = "TechVerse - Share Your Stories";

//  Load .env variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

//  Securely load Pexels API key from .env
$pexelsApiKey = $_ENV['PEXELS_API_KEY'] ?? null;


// Function to get relevant image from Pexels based on blog title
function getBlogImage($title, $pexelsApiKey) {
    // Extract keywords from title for better search
    $keywords = extractKeywords($title);
    
    $url = "https://api.pexels.com/v1/search?query=" . urlencode($keywords) . "&per_page=1&orientation=landscape";
    
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "Authorization: $pexelsApiKey\r\n"
        ]
    ];
    
    $context = stream_context_create($opts);
    $response = @file_get_contents($url, false, $context);
    
    if ($response !== false) {
        $data = json_decode($response, true);
        if (!empty($data['photos'][0]['src']['medium'])) {
            return [
                'url' => $data['photos'][0]['src']['medium'],
                'photographer' => $data['photos'][0]['photographer'],
                'photographer_url' => $data['photos'][0]['photographer_url']
            ];
        }
    }
    
    // Fallback to Unsplash if Pexels fails
    return [
        'url' => "https://source.unsplash.com/600x400/?" . urlencode($keywords),
        'photographer' => null,
        'photographer_url' => null
    ];
}

// Function to extract relevant keywords from title
function extractKeywords($title) {
    $title = strtolower($title);
    
    // Category detection
    $categories = [
        'Information Technology' => ['tech', 'code', 'coding', 'program', 'software', 'computer', 'web', 'app', 'digital', 'javascript', 'python', 'php'],
        'Gadgets' => ['gadget', 'device', 'smartphone', 'tablet', 'wearable', 'drone', 'camera', 'headphone'],
        'AI & Machine Learning' => ['ai', 'artificial intelligence', 'machine learning', 'neural network', 'deep learning', 'automation'],
        'Cybersecurity' => ['cybersecurity', 'hacking', 'data breach', 'encryption', 'malware', 'phishing', 'firewall'],
        'Tech Trends' => ['trend', 'innovation', 'future', 'emerging', 'disruptive', 'technology', 'vr', 'ar', 'blockchain', 'crypto']


    ];
    
    // Check for category match
    foreach ($categories as $category => $keywords) {
        foreach ($keywords as $keyword) {
            if (strpos($title, $keyword) !== false) {
                return $category;
            }
        }
    }
    
    // Extract first meaningful word
    $words = explode(' ', $title);
    $stopWords = ['the', 'a', 'an', 'and', 'or', 'my', 'your', 'this', 'that'];
    
    foreach ($words as $word) {
        $word = preg_replace('/[^a-z]/', '', strtolower($word));
        if (strlen($word) > 3 && !in_array($word, $stopWords)) {
            return $word;
        }
    }
    
    return 'blog';
}

// Check if viewing all blogs
$viewAll = isset($_GET['view']) && $_GET['view'] === 'all';

// Fetch blog posts - show only latest 3 on home page, all when viewing all
if ($viewAll) {
    $stmt = $pdo->query("
        SELECT 
            blog_posts.id,
            blog_posts.title,
            blog_posts.content,
            blog_posts.created_at,
            blog_posts.user_id,
            users.username
        FROM blog_posts
        INNER JOIN users ON blog_posts.user_id = users.id
        ORDER BY blog_posts.created_at DESC
    ");
} else {
    $stmt = $pdo->query("
        SELECT 
            blog_posts.id,
            blog_posts.title,
            blog_posts.content,
            blog_posts.created_at,
            blog_posts.user_id,
            users.username
        FROM blog_posts
        INNER JOIN users ON blog_posts.user_id = users.id
        ORDER BY blog_posts.created_at DESC
        LIMIT 3
    ");
}

$blogs = $stmt->fetchAll();

// Get total count for display
$countStmt = $pdo->query("SELECT COUNT(*) as total FROM blog_posts");
$totalBlogs = $countStmt->fetch()['total'];

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="message success"><?php echo htmlspecialchars($_SESSION['success_message']); ?></div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="message error"><?php echo htmlspecialchars($_SESSION['error_message']); ?></div>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>
            
            <h1>Welcome to TechVerse</h1>
            <p>Dive into the world of technology — articles, projects, and innovations that shape tomorrow.</p>
            
            <div class="hero-buttons">
                <?php if (isLoggedIn()): ?>
                    <a href="create-blog.php" class="btn btn-primary">Start Writing</a>
                    <a href="#blogs" class="btn btn-secondary">Browse Stories</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-primary">Get Started</a>
                    <a href="login.php" class="btn btn-secondary">Sign In</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section class="blog-section" id="blogs">
    <div class="container">
        <div class="section-header">
            <h2><?php echo $viewAll ? 'All Stories' : 'Latest Stories'; ?></h2>
            <p>
                <?php if ($viewAll): ?>
                    Showing all <?php echo $totalBlogs; ?> <?php echo $totalBlogs == 1 ? 'story' : 'stories'; ?>
                <?php else: ?>
                    <?php echo min(3, $totalBlogs); ?> of <?php echo $totalBlogs; ?> <?php echo $totalBlogs == 1 ? 'story' : 'stories'; ?> published
                <?php endif; ?>
            </p>
        </div>
        
        <?php if (count($blogs) > 0): ?>
            <div class="blog-grid">
                <?php foreach ($blogs as $blog): 
                    // Get Pexels image for this blog
                    $imageData = getBlogImage($blog['title'], $pexelsApiKey);
                ?>
                
                    <div class="blog-card">
                        <div style="position: relative;">
                            <img src="<?php echo htmlspecialchars($imageData['url']); ?>" 
                                 alt="<?php echo htmlspecialchars($blog['title']); ?>" 
                                 style="width: 100%; height: 200px; object-fit: cover; display: block; border-radius: 15px 15px 0 0;"
                                 loading="lazy">
                            
                            <?php if ($imageData['photographer']): ?>
                                <div style="position: absolute; bottom: 8px; right: 8px; font-size: 10px; color: white; background: rgba(0,0,0,0.6); padding: 4px 8px; border-radius: 4px; backdrop-filter: blur(4px);">
                                    Photo by <a href="<?php echo htmlspecialchars($imageData['photographer_url']); ?>" target="_blank" rel="noopener" style="color: white; text-decoration: none;">
                                        <?php echo htmlspecialchars($imageData['photographer']); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="blog-card-content">
                            <h3><?php echo htmlspecialchars($blog['title']); ?></h3>
                            
                            <div class="blog-meta">
                                <span>
                                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                                    </svg>
                                    <?php echo htmlspecialchars($blog['username']); ?>
                                </span>
                                <span>
                                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                                    </svg>
                                    <?php echo date('M j, Y', strtotime($blog['created_at'])); ?>
                                </span>
                            </div>
                            
                            <div class="blog-excerpt">
                                <?php 
                                $content = strip_tags($blog['content']);
                                $excerpt = strlen($content) > 140 ? substr($content, 0, 140) . '...' : $content;
                                echo htmlspecialchars($excerpt);
                                ?>
                            </div>
                            
                            <div class="blog-actions">
                                <a href="view-blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-primary">Read More</a>
                                
                                <?php if (isLoggedIn() && getUserId() == $blog['user_id']): ?>
                                    <a href="edit-blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-secondary btn-icon" title="Edit">

                                     <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                     <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.632a.5.5 0 0 1 .707 0l1.293 1.294zM13.468 4.64L11.41 2.582l-5.698 5.698 2 2 5.698-5.698zM5.195 9.773l-4.48 4.48A.5.5 0 0 0 1 15h4a.5.5 0 0 0 .354-.146l4.48-4.48-2-2z"/>
                                     </svg>
                                     </a>
                                     <a href="delete-blog.php?id=<?php echo $blog['id']; ?>"class="btn btn-danger btn-icon delete-btn" title="Delete">
                                     <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                     <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                     <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4L4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                     </svg>
                                 </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- View All / View Less Button -->
            <?php if ($totalBlogs > 3): ?>
                <div style="text-align: center; margin-top: 3rem;">
                    <?php if ($viewAll): ?>
                        <a href="index.php" class="btn btn-secondary" style="padding: 14px 32px; font-size: 16px;">
                            ← Show Less
                        </a>
                    <?php else: ?>
                        <a href="index.php?view=all#blogs" class="btn btn-primary" style="padding: 14px 32px; font-size: 16px;">
                            View All Stories →
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📝</div>
                <h2>No Stories Yet</h2>
                <p>Be the first to share your amazing story with our community!</p>
                <?php if (isLoggedIn()): ?>
                    <a href="create-blog.php" class="btn btn-primary">Write Your First Story</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-primary">Get Started Free</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>