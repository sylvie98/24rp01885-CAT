<?php
session_start();


if (isset($_SESSION['user_id']) && $_SESSION['logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}

session_unset();

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = mysqli_connect("localhost","root","","school");
    
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $select = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($conn,$select);
    $row = mysqli_fetch_array($result);

    if($row){
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['firstname'] = $row['firstname'];
        $_SESSION['lastname'] = $row['lastname'];
        $_SESSION['profile_picture'] = $row['profile_picture'];
        $_SESSION['logged_in'] = true;
        $_SESSION['session_token'] = uniqid();
        
        header("Location: dashboard.php");
        exit();
    } else {
        $error_message = "Login Failed";

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f0f0;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 20px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        button {
            padding: 10px;
            border: none;
            border-radius: 3px;
            background-color: #070430ff;
            color: white;
            cursor: pointer;
        }
        a {
            text-align: center;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <form action="" method="POST">
        <h2>Login Form</h2>
        <?php if (!empty($error_message)): ?>
            <div class="error"><?= $error_message ?></div>
        <?php endif; ?>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <a href="register.php">Register</a>
    </form>
</body>
</html>

