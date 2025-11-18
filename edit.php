<?php
include 'connection.php';


// Get the employee ID
if (!isset($_GET['id'])) {
    header("Location: employee.php");
    exit();
}

$id = $_GET['id'];

// Fetch current employee data
$select = "SELECT * FROM employee WHERE id='$id'";
$result = mysqli_query($conn, $select);
$row = mysqli_fetch_assoc($result);

// Update record when form is submitted
if (isset($_POST['update'])) {
$fname=$_POST['firstname'];
$lname=$_POST['lastname'];
$gender=$_POST['gender'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$department=$_POST['department'];
$gross=$_POST['gross'];
$deduction=$_POST['deduction'];
$net = $gross - $deduction; // calculate net
$degree_certificate = $_FILES['degree_certificate']['name'];

    $update = "UPDATE employee 
               SET firstname='$fname', lastname='$lname', gender='$gender', phone='$phone', 
                   email='$email', department='$department', gross='$gross', deduction='$deduction', 
                   net='$net', degree_certificate='$degree_certificate' 
               WHERE id='$id'";

    $res = mysqli_query($conn, $update);

    if ($res) {
        header("Location: employee.php");
    } else {
        echo "fail";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        form {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background-color: #02162bff;
            border: none;
            color: white;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #030d17ff;
        }
    </style>
</head>
<body>

<form method="POST">
    <h2>Edit Employee</h2>

    <input type="text" name="firstname" value="<?php echo $row['firstname']; ?>" required placeholder="First Name">
    <input type="text" name="lastname" value="<?php echo $row['lastname']; ?>" required placeholder="Last Name">
    <input type="text" name="gender" value="<?php echo $row['gender']; ?>" required placeholder="Gender">
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required placeholder="Phone">
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required placeholder="Email">
    <input type="text" name="department" value="<?php echo $row['department']; ?>" required placeholder="Department">
    <input type="number" step="0.01" name="gross" value="<?php echo $row['gross']; ?>" required placeholder="Gross Salary">
    <input type="number" step="0.01" name="deduction" value="<?php echo $row['deduction']; ?>" required placeholder="Deduction">
    <input type="file" name="degree_certificate" required placeholder="Degree Certificate">

    <button type="submit" name="update">Update Employee</button>
</form>

</body>
</html>
<?php
include 'footer.php';  
?>