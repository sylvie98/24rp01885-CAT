<?php
include 'connection.php';


$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $author = mysqli_real_escape_string($con, $_POST['author']);
    $category = mysqli_real_escape_string($con, $_POST['category']);
    $status = mysqli_real_escape_string($con, $_POST['status']); // get selected status

    if (!empty($title) && !empty($author) && !empty($category) && !empty($status)) {
        $insert = "INSERT INTO books (title, author, category, status) 
                   VALUES ('$title', '$author', '$category', '$status')";
        $result = mysqli_query($con, $insert);

        if ($result) {
            $message = "<div class='alert alert-success text-center'>Book added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger text-center'>Failed to add book. Please try again.</div>";
        }
    } else {
        $message = "<div class='alert alert-warning text-center'>All fields are required!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Book</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container mt-4">
    <h2>Add New Book</h2>
    <?php echo $message; ?>
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Book Title</label>
            <input type="text" name="title" class="form-control" placeholder="Enter book title" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control" placeholder="Enter author name" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control" placeholder="Enter category" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="available" selected>Available</option>
                <option value="borrowed">Borrowed</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Book</button>
    </form>
</div>

<?php include 'footer.php'; ?>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
