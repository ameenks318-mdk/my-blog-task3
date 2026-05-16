<?php
require_once 'db.php';
include 'header.php';

// Search
$q = isset($_GET['q']) ? $_GET['q'] : '';
$search = "%$q%";

// Pagination
$posts_per_page = 3;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $posts_per_page;

// Count total posts
$count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM posts WHERE title LIKE ? OR content LIKE ?");
$count_stmt->bind_param("ss", $search, $search);
$count_stmt->execute();
$total_posts = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_posts / $posts_per_page);

// Fetch posts
$stmt = $conn->prepare("SELECT * FROM posts WHERE title LIKE ? OR content LIKE ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ssii", $search, $search, $posts_per_page, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container mt-4">

    <!-- Search -->
    <form method="GET" class="d-flex mb-4">
        <input type="text" name="q" class="form-control me-2"
               placeholder="Search posts..." value="<?php echo $q; ?>">
        <button type="submit" class="btn btn-dark">🔍 Search</button>
    </form>

    <a href="create.php" class="btn btn-success mb-4">+ New Post</a>

    <!-- Posts -->
    <?php if ($result->num_rows == 0): ?>
        <div class="alert alert-warning">No posts found.</div>
    <?php else: ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="post-card">
                <h2><?php echo $row['title']; ?></h2>
                <p><?php echo $row['content']; ?></p>
                <a href="edit.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-primary btn-sm">✏️ Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure?')">🗑️ Delete</a>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>&q=<?php echo $q; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>