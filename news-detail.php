<?php 
require_once 'config/database.php';

// Get the news ID and slug from URL segments
$uri = $_SERVER['REQUEST_URI'];
$segments = explode('/', trim($uri, '/'));

// Find the news ID (should be after 'news' in the URL)
$news_id = null;
$found_news = false;
foreach ($segments as $segment) {
    if ($found_news && is_numeric($segment)) {
        $news_id = intval($segment);
        break;
    }
    if ($segment === 'news') {
        $found_news = true;
    }
}

// Fallback to GET parameter
if (!$news_id && isset($_GET['id'])) {
    $news_id = intval($_GET['id']);
}

// Redirect to news page if no ID found
if (!$news_id) {
    header('Location: news.php');
    exit;
}

// Fetch the article from database
$stmt = $conn->prepare("SELECT * FROM news_articles WHERE id = ? AND status = 'published'");
$stmt->bind_param("i", $news_id);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();

// If article not found, redirect to news page
if (!$article) {
    header('Location: news.php');
    exit;
}

// Fetch related articles (same category)
$related_stmt = $conn->prepare("SELECT * FROM news_articles WHERE category = ? AND id != ? AND status = 'published' ORDER BY published_at DESC LIMIT 3");
$related_stmt->bind_param("si", $article['category'], $news_id);
$related_stmt->execute();
$related_result = $related_stmt->get_result();
$related_articles = [];
while ($row = $related_result->fetch_assoc()) {
    $related_articles[] = $row;
}

// Fetch recent articles for sidebar
$recent_stmt = $conn->prepare("SELECT * FROM news_articles WHERE id != ? AND status = 'published' ORDER BY published_at DESC LIMIT 4");
$recent_stmt->bind_param("i", $news_id);
$recent_stmt->execute();
$recent_result = $recent_stmt->get_result();
$recent_articles = [];
while ($row = $recent_result->fetch_assoc()) {
    $recent_articles[] = $row;
}

// Fetch category counts
$categories_query = "SELECT category, COUNT(*) as count FROM news_articles WHERE status = 'published' GROUP BY category ORDER BY count DESC";
$categories_result = $conn->query($categories_query);
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}

include 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="page-hero news-detail-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="news-detail-header text-center">
                    <div class="news-meta mb-3">
                        <span class="badge bg-primary me-2"><i class="fas fa-tag"></i> <?php echo ucfirst($article['category']); ?></span>
                        <span class="text-white"><i class="fas fa-calendar"></i> <?php echo date('F j, Y', strtotime($article['published_at'] ?? $article['created_at'])); ?></span>
                    </div>
                    <h1 class="text-white mb-0"><?php echo htmlspecialchars($article['title']); ?></h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Image -->
<?php if (!empty($article['featured_image'])): ?>
<section class="featured-image section-padding pt-0">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="featured-image-container">
                    <img src="admin/<?php echo htmlspecialchars($article['featured_image']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Article Content -->
<section class="article-content section-padding pt-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <article class="news-article">
                    <?php if (!empty($article['excerpt'])): ?>
                        <p class="lead"><?php echo htmlspecialchars($article['excerpt']); ?></p>
                    <?php endif; ?>
                    
                    <div class="article-body">
                        <?php echo $article['content']; ?>
                    </div>
                    
                    <!-- Share Buttons -->
                    <div class="share-buttons mt-5">
                        <h5>Share This Article</h5>
                        <div class="social-share">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="share-btn facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($article['title']); ?>" target="_blank" class="share-btn twitter"><i class="fab fa-twitter"></i> Twitter</a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="share-btn linkedin"><i class="fab fa-linkedin-in"></i> LinkedIn</a>
                            <a href="https://wa.me/?text=<?php echo urlencode($article['title'] . ' - ' . 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="share-btn whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                        </div>
                    </div>
                </article>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <aside class="news-sidebar">
                    <!-- Newsletter Widget -->
                    <div class="sidebar-widget newsletter-widget">
                        <h4><i class="fas fa-envelope"></i> Newsletter</h4>
                        <p>Subscribe for updates</p>
                        <form class="sidebar-newsletter-form" action="#newsletterForm" method="post">
                            <input type="email" class="form-control mb-2" placeholder="Your email" required>
                            <button type="submit" class="btn btn-primary w-100">Subscribe</button>
                        </form>
                    </div>
                    
                    <!-- Recent News Widget -->
                    <?php if (!empty($recent_articles)): ?>
                    <div class="sidebar-widget">
                        <h4><i class="fas fa-newspaper"></i> Recent News</h4>
                        <div class="recent-news-list">
                            <?php foreach($recent_articles as $recent): ?>
                            <div class="recent-news-item">
                                <?php if (!empty($recent['featured_image'])): ?>
                                <div class="recent-news-image">
                                    <img src="admin/<?php echo htmlspecialchars($recent['featured_image']); ?>" alt="<?php echo htmlspecialchars($recent['title']); ?>">
                                </div>
                                <?php endif; ?>
                                <div class="recent-news-content">
                                    <h6><a href="news/<?php echo $recent['id']; ?>/<?php echo $recent['slug']; ?>"><?php echo htmlspecialchars($recent['title']); ?></a></h6>
                                    <small><i class="fas fa-calendar"></i> <?php echo date('M j, Y', strtotime($recent['published_at'] ?? $recent['created_at'])); ?></small>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Categories Widget -->
                    <?php if (!empty($categories)): ?>
                    <div class="sidebar-widget">
                        <h4><i class="fas fa-folder"></i> Categories</h4>
                        <ul class="category-list">
                            <?php foreach($categories as $cat): ?>
                            <li><a href="news.php?category=<?php echo urlencode($cat['category']); ?>"><?php echo ucfirst($cat['category']); ?> <span>(<?php echo $cat['count']; ?>)</span></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </aside>
            </div>
        </div>
    </div>
</section>

<!-- Related News -->
<?php if (!empty($related_articles)): ?>
<section class="related-news section-padding bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2>Related Articles</h2>
            <p>Continue reading about Reverb Studios</p>
        </div>
        
        <div class="row">
            <?php foreach($related_articles as $related): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <article class="news-card">
                    <div class="news-image">
                        <?php if (!empty($related['featured_image'])): ?>
                            <img src="admin/<?php echo htmlspecialchars($related['featured_image']); ?>" alt="<?php echo htmlspecialchars($related['title']); ?>">
                        <?php else: ?>
                            <img src="assets/images/_A9A7560.jpg" alt="<?php echo htmlspecialchars($related['title']); ?>">
                        <?php endif; ?>
                        <span class="news-badge"><?php echo ucfirst($related['category']); ?></span>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span><i class="fas fa-calendar"></i> <?php echo date('F j, Y', strtotime($related['published_at'] ?? $related['created_at'])); ?></span>
                        </div>
                        <h3><a href="news/<?php echo $related['id']; ?>/<?php echo $related['slug']; ?>"><?php echo htmlspecialchars($related['title']); ?></a></h3>
                        <p><?php echo htmlspecialchars($related['excerpt'] ?? substr(strip_tags($related['content']), 0, 120) . '...'); ?></p>
                        <a href="news/<?php echo $related['id']; ?>/<?php echo $related['slug']; ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="news.php" class="btn btn-primary btn-lg">View All News</a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
