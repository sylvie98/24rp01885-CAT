
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>
    <style>
        nav {
            background: #eee9e9ff;
            text-align: center;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        .nav-buttons {
            display: flex;
        }
        button {
            background: #030b39ff;
            margin: 10px 16px;
            height: 30px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }
        a {
            text-decoration: none;
            padding: 10px;
            color: white;
            font-size: 15px;
        }
        .profile-container {
            position: relative;
            display: inline-block;
        }
        .profile-picture {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid #030b39ff;
            object-fit: cover;
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            border-radius: 5px;
            overflow: hidden;
        }
        .dropdown-menu a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }
        .dropdown-menu a:hover {
            background-color: #f1f1f1;
        }
        .profile-container:hover .dropdown-menu {
            display: block;
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav-buttons">
            <button><a href="dashboard.php">Home</a></button>
            <!-- <button><a href="register.php">Register</a></button> -->
            <button><a href="employee.php">All employee</a></button>
            <button><a href="report.php">report</a></button>
        </div>
        
        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
        <div class="profile-container">
            <img src="uploads/<?= $_SESSION['profile_picture'] ?? 'default.png' ?>" 
                 alt="Profile Picture" 
                 class="profile-picture"
                 onerror="this.src='uploads/default.png'">
            <div class="dropdown-menu">
                <a href="profile.php">Profile</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
        <?php endif; ?>
    </nav>
</body>
</html>