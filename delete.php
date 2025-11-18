<?php
include 'connection.php';

// Get the employee ID from URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $delete = "DELETE FROM employee WHERE id='$id'";
    $result = mysqli_query($conn, $delete);

    if ($result) {
        echo "<script>
                alert('Employee deleted successfully!');
                window.location.href='employee.php';
              </script>";
    } else {
        echo "<script>
                alert('Error deleting record: " . mysqli_error($conn) . "');
                window.location.href='employee.php';
              </script>";
    }
} else {
    header("Location: employee.php"); 
}
?>
