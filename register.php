<?php
include "connection.php";

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; // student or admin

    $insert = "INSERT INTO user (username, email, password, role)
               VALUES ('$username', '$email', '$password', '$role')";
    $result = mysqli_query($con, $insert);

    if ($result) {
        $message = "<div class='alert alert-success text-center'>Registration successful! ";
    } else {
        $message = "<div class='alert alert-danger text-center'>Failed to register</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Page</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #6610f2, #6f42c1);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .register-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      padding: 2rem;
      width: 100%;
      max-width: 450px;
    }
    .register-card h2 {
      text-align: center;
      color: #333;
      margin-bottom: 1.5rem;
    }
  </style>
</head>
<body>

  <div class="register-card">
    <h2>Create Account</h2>
    <?php echo $message; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Enter username" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="Enter email" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Select Role</label>
        <select name="role" class="form-control" required>
          <option value="student">Student</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary w-100">Register</button>

      <p class="text-center mt-3">
        Already have an account? <a href="index.php" class="text-decoration-none">Login</a>
      </p>
    </form>
  </div>

  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
