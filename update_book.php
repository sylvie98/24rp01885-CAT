<?php
session_start();
include 'connection.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

$message = "";
if (!isset($_GET['id'])) {
    header("Location: view_books.php");
    exit();
}

$id = intval($_GET['id']);
$book = mysqli_query($con, "SELECT * FROM books WHERE id=$id");
$row = mysqli_fetch_assoc($book);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $author = mysqli_real_escape_string($con, $_POST['author']);
    $category = mysqli_real_escape_string($con, $_POST['category']);
    $status = mysqli_real_escape_string($con, $_POST['status']);

    $update = mysqli_query($con, "UPDATE books SET title='$title', author='$author', category='$category', status='$status' WHERE id=$id");
    if ($update) {
        $message = "<div class='alert alert-success'>Book updated successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Failed to update book.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Book</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container mt-4">
<h2>Update Book</h2>
<?php echo $message; ?>
<form method="POST" action="">
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="<?php echo $row['title']; ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Author</label>
        <input type="text" name="author" class="form-control" value="<?php echo $row['author']; ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" value="<?php echo $row['category']; ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control" required>
            <option value="available" <?php if($row['status']=='available') echo 'selected'; ?>>Available</option>
            <option value="borrowed" <?php if($row['status']=='borrowed') echo 'selected'; ?>>Borrowed</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Update Book</button>
</form>
</div>

<?php include 'footer.php'; ?>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
