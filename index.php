<?php
session_start();
include 'db.php';

// Check if logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Search
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

// Pagination setup
$limit = 5; 
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

if ($search) {
    $sql = "SELECT * FROM posts 
            WHERE title LIKE '%$search%' OR content LIKE '%$search%' 
            ORDER BY created_at DESC 
            LIMIT $start, $limit";
    $countSql = "SELECT COUNT(*) as total FROM posts 
                 WHERE title LIKE '%$search%' OR content LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM posts ORDER BY created_at DESC LIMIT $start, $limit";
    $countSql = "SELECT COUNT(*) as total FROM posts";
}

$result = $conn->query($sql);

// Total posts for pagination
$totalResult = $conn->query($countSql);
$totalPosts = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalPosts / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2 class="mb-4">Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>

    <a href="add_post.php" class="btn btn-success mb-3">+ Add New Post</a>
    <a href="logout.php" class="btn btn-danger mb-3">Logout</a>

    <!-- Search Form -->
    <form method="GET" action="index.php" class="mb-3 d-flex" style="max-width:400px;">
        <input type="text" name="search" class="form-control me-2" 
               placeholder="Search posts..." 
               value="<?php echo $search; ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <!-- Posts Table -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Content</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo substr($row['content'], 0, 50) . "..."; ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <a href="edit_post.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete_post.php?id=<?php echo $row['id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this post?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
      <ul class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?php if($i == $page) echo 'active'; ?>">
            <a class="page-link" href="index.php?page=<?php echo $i; ?><?php if($search) echo '&search='.$search; ?>">
              <?php echo $i; ?>
            </a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>

</body>
</html>
