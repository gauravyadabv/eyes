<?php
require_once 'auth.php';
require_once __DIR__ . '/../../config.php';

// Handle Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $title = $_POST['title'];
    $image = $_POST['image']; // In real app, handle file upload. URL for now.
    $date = $_POST['date'];
    $author = $_POST['author'];
    $content = $_POST['content'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE blogs SET title=?, image=?, date=?, author=?, content=? WHERE id=?");
        $stmt->execute([$title, $image, $date, $author, $content, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO blogs (title, image, date, author, content) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $image, $date, $author, $content]);
    }
    header('Location: blogs.php');
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM blogs WHERE id = ?")->execute([(int)$_GET['delete']]);
    header('Location: blogs.php');
    exit;
}

// Handle Edit Fetch
$editBlog = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editBlog = $stmt->fetch(PDO::FETCH_ASSOC);
}

$blogs = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blogs - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-main">
        <div class="admin-header">
            <h2>Manage Blogs</h2>
        </div>

        <div class="admin-table-container" style="margin-bottom: 30px;">
            <form method="POST">
                <h3 style="margin-bottom: 20px; color: var(--primary-dark);"><?php echo $editBlog ? 'Edit Blog' : 'Add New Blog'; ?></h3>
                <input type="hidden" name="id" value="<?php echo $editBlog['id'] ?? ''; ?>">
                
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars($editBlog['title'] ?? ''); ?>">
                </div>
                <div class="form-row-2">
                    <div class="form-group">
                        <label>Image URL</label>
                        <input type="text" name="image" class="form-control" required value="<?php echo htmlspecialchars($editBlog['image'] ?? 'https://images.unsplash.com/photo-1582719478250-c89402eb156a?q=80&w=800&auto=format&fit=crop'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Author</label>
                        <input type="text" name="author" class="form-control" required value="<?php echo htmlspecialchars($editBlog['author'] ?? 'Admin'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Date (e.g. 12 Oct 2023)</label>
                        <input type="text" name="date" class="form-control" required value="<?php echo htmlspecialchars($editBlog['date'] ?? date('d M Y')); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Content</label>
                    <textarea name="content" class="form-control" required><?php echo htmlspecialchars($editBlog['content'] ?? ''); ?></textarea>
                </div>
                <button type="submit" class="submit-btn-premium"><?php echo $editBlog ? 'Update Blog' : 'Save Blog'; ?></button>
                <?php if($editBlog): ?>
                    <a href="blogs.php" class="admin-btn" style="background:#6c757d; padding:14px 28px; margin-left:10px;">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($blogs as $blog): ?>
                    <tr>
                        <td><img src="<?php echo htmlspecialchars($blog['image']); ?>" width="60" style="border-radius:6px; object-fit:cover; height:40px;"></td>
                        <td><strong><?php echo htmlspecialchars($blog['title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($blog['author']); ?></td>
                        <td><?php echo htmlspecialchars($blog['date']); ?></td>
                        <td>
                            <a href="?edit=<?php echo $blog['id']; ?>" class="admin-btn btn-edit"><i class="fas fa-edit"></i></a>
                            <a href="?delete=<?php echo $blog['id']; ?>" class="admin-btn btn-delete" onclick="return confirm('Are you sure?');"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
