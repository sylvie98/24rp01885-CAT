<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .welcome-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            text-align: center;
        }
        h1 {
            color: #031217;
            margin-bottom: 10px;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .logout-btn:hover {
            background: #c82333;
        }
        form {
            background-color: #fff;
            padding: 25px 40px;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            gap: 15px;
            width: 90%;
            max-width: 500px;
            margin: 0 auto;
        }
        input, select {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: 0.3s;
            font-size: 14px;
        }
        input:focus, select:focus {
            border-color: #0B5165;
            outline: none;
            box-shadow: 0 0 5px rgba(11, 81, 101, 0.4);
        }
        .gender-box {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 10px 0;
        }
        .gender-box label {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }
        button[type="submit"] {
            padding: 12px;
            border: none;
            border-radius: 8px;
            background-color: #06032f;
            color: white;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
            margin-top: 10px;
        }
        button[type="submit"]:hover {
            background-color: #07313e;
            transform: scale(1.03);
        }
    </style>
</head>
<body>
    <?php include 'header.php';
     ?>
    
    <div class="container">
        <div class="welcome-box">
            <h1>Welcome, <?= htmlspecialchars($_SESSION['firstname']) . " " . htmlspecialchars($_SESSION['lastname']); ?></h1>
           
        </div>

        <form action="insert.php" method="POST">
            <input type="text" name="firstname" placeholder="First Name" required>
            <input type="text" name="lastname" placeholder="Last Name" required>
            <div class="gender-box">
                <label><input type="radio" name="gender" value="male" required> Male</label>
                <label><input type="radio" name="gender" value="female"> Female</label>
            </div>
            <input type="tel" name="phone" placeholder="Phone Number" required>
            <input type="email" name="email" placeholder="Email" required>
            <select name="department" required>
                <option value="">Select Department</option>
                <option value="hr">HR</option>
                <option value="it">IT</option>
                <option value="finance">Finance</option>
                <option value="marketing">Marketing</option>
            </select>
            <input type="number" name="gross_salary" placeholder="Gross Salary" required>
            <input type="number" name="deductions" placeholder="Deductions" required>
            <input type="file" name="degree_certificate" accept=".pdf,.doc,.docx" required>
            <button type="submit">Submit</button>
        </form>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>