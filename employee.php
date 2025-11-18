<?php
include 'header.php';
include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Records</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        div.table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background-color: #06021bff;
            color: white;
            text-align: left;
            padding: 12px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            vertical-align: middle;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* Flex container for action buttons */
        .action-container {
            display: flex;
            gap: 8px;        /* space between buttons */
            justify-content: center; /* center horizontally */
        }

        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            color: white;
            font-weight: 500;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            flex: 1;         /* optional: equal width */
        }

        .edit-btn {
            background-color: #10062eff;
        }

        .edit-btn:hover {
            background-color: #040820ff;
        }

        .delete-btn {
            background-color: #dc3545;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        /* Responsive for mobile */
        @media (max-width: 600px) {
            .action-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<h1>Employee Records</h1>
<div class="table-container">
    <table>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Department</th>
            <th>Gross Salary</th>
            <th>Deductions</th>
            <th>Net Salary</th>
            <th>Degree Certificate</th>
            <th>Actions</th>
        </tr>

        <?php
        $select = "SELECT * FROM employee";
        $result = mysqli_query($conn, $select);

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['firstname']}</td>
                <td>{$row['lastname']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['email']}</td>
                <td>{$row['department']}</td>
                <td>{$row['gross']}</td>
                <td>{$row['deduction']}</td>
                <td>{$row['net']}</td>
                <td>{$row['degree_certificate']}</td>
                <td>
                    <div class='action-container'>
                        <a class='action-btn edit-btn' href='edit.php?id={$row['id']}'>Edit</a>
                        <a class='action-btn delete-btn' href='delete.php?id={$row['id']}'
                           onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                    </div>
                </td>
            </tr>";
        }
        ?>
    </table>
</div>

<?php
include 'footer.php';
?>
</body>
</html>
