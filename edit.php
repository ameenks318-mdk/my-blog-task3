<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db.php';

$id = $_GET['id'];

// Fetch existing post
$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

// Save updated post
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
    $stmt->bind_param("ssi", $title, $content, $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Post</title></head>
<body>
    <h2>Edit Post</h2>
    <form method="POST" action="edit.php?id=<?php echo $id; ?>">
        <input type="text" name="title"
               value="<?php echo $post['title']; ?>" required><br><br>
        <textarea name="content" rows="5" cols="40"><?php echo $post['content']; ?></textarea><br><br>
        <button type="submit">Update Post</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>