<?php 
require_once 'config/database.php';

// Fetch published articles
$featured_query = "SELECT * FROM news_articles WHERE status = 'published' ORDER BY published_at DESC LIMIT 2";
$featured_result = $conn->query($featured_query);
$featured_articles = [];
if ($featured_result) {
    while ($row = $featured_result->fetch_assoc()) {
        $featured_articles[] = $row;
    }
}

// Fetch latest articles
$latest_query = "SELECT * FROM news_articles WHERE status = 'published' ORDER BY published_at DESC LIMIT 6 OFFSET 2";
$latest_result = $conn->query($latest_query);
$latest_articles = [];
if ($latest_result) {
    while ($row = $latest_result->fetch_assoc()) {
        $latest_articles[] = $row;
    }
}

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = 6;
$offset = ($page - 1) * $per_page + 2; // +2 to skip featured

$total_query = "SELECT COUNT(*) as total FROM news_articles WHERE status = 'published'";
$total_result = $conn->query($total_query);
$total_row = $total_result->fetch_assoc();
$total_articles = $total_row['total'] - 2; // Subtract featured articles
$total_pages = ceil($total_articles / $per_page);

include 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="page-hero section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1>News & Updates</h1>
                <p class="lead text-white">Stay informed about the latest happenings at Reverb Studios</p>
                <div class="hero-separator">
                    <span class="separator-line"></span>
                    <i class="fas fa-newspaper"></i>
                    <span class="separator-line"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured News -->
<section class="featured-news section-padding bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2>Featured Stories</h2>
            <p class="lead">Highlighted news and important announcements</p>
        </div>
        
        <?php if (!empty($featured_articles)): ?>
        <div class="row">
            <?php foreach ($featured_articles as $article): ?>
            <div class="col-lg-6">
                <article class="news-card featured">
                    <div class="news-image">
                        <?php if (!empty($article['featured_image'])): ?>
                            <img src="admin/<?php echo htmlspecialchars($article['featured_image']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>">
                        <?php else: ?>
                            <img src="assets/images/_A9A7604.jpg" alt="<?php echo htmlspecialchars($article['title']); ?>">
                        <?php endif; ?>
                        <span class="news-badge featured-badge">Featured</span>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span><i class="fas fa-calendar"></i> <?php echo date('F j, Y', strtotime($article['published_at'] ?? $article['created_at'])); ?></span>
                            <span><i class="fas fa-tag"></i> <?php echo ucfirst($article['category']); ?></span>
                        </div>
                        <h3><a href="news/<?php echo $article['id']; ?>/<?php echo $article['slug']; ?>"><?php echo htmlspecialchars($article['title']); ?></a></h3>
                        <p><?php echo htmlspecialchars($article['excerpt'] ?? substr(strip_tags($article['content']), 0, 200) . '...'); ?></p>
                        <a href="news/<?php echo $article['id']; ?>/<?php echo $article['slug']; ?>" class="read-more">Read Full Story <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <p class="text-muted">No featured articles at the moment. Check back soon!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Latest News Grid -->
<section class="latest-news section-padding">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2>Latest Updates</h2>
            <p class="lead">Recent news, announcements, and insights</p>
        </div>
        
        <?php if (!empty($latest_articles)): ?>
        <div class="row">
            <?php foreach ($latest_articles as $article): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <article class="news-card">
                    <div class="news-image">
                        <?php if (!empty($article['featured_image'])): ?>
                            <img src="admin/<?php echo htmlspecialchars($article['featured_image']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>">
                        <?php else: ?>
                            <img src="assets/images/_A9A7560.jpg" alt="<?php echo htmlspecialchars($article['title']); ?>">
                        <?php endif; ?>
                        <span class="news-badge"><?php echo ucfirst($article['category']); ?></span>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span><i class="fas fa-calendar"></i> <?php echo date('F j, Y', strtotime($article['published_at'] ?? $article['created_at'])); ?></span>
                            <span><i class="fas fa-tag"></i> <?php echo ucfirst($article['category']); ?></span>
                        </div>
                        <h3><a href="news/<?php echo $article['id']; ?>/<?php echo $article['slug']; ?>"><?php echo htmlspecialchars($article['title']); ?></a></h3>
                        <p><?php echo htmlspecialchars($article['excerpt'] ?? substr(strip_tags($article['content']), 0, 120) . '...'); ?></p>
                        <a href="news/<?php echo $article['id']; ?>/<?php echo $article['slug']; ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="row mt-5">
            <div class="col-12">
                <nav aria-label="News pagination">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo ($page - 1); ?>">Previous</a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo ($page + 1); ?>">Next</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
        <?php endif; ?>
        
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
            <p class="text-muted">No articles available at the moment. Check back soon!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Section -->
<section class="news-cta section-padding bg-dark text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2>Never Miss an Update</h2>
                <p>Subscribe to our newsletter and be the first to know about new events, special offers, and studio news.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="#newsletterForm" class="btn btn-primary btn-lg">Subscribe Now</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

