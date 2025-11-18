<?php
include 'connection.php';
include 'header.php';

$filter = "";
if (isset($_POST['department']) && $_POST['department'] != "") {
    $department = $_POST['department'];
    $filter = "WHERE department='$department'";
}

if (isset($_POST['status']) && $_POST['status'] != "") {
    $status = $_POST['status'];
    $filter = ($filter ? $filter . " AND " : "WHERE ") . "status='$status'";
}

$query = "SELECT * FROM employee $filter ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employee Report</title>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f5f7fa;
    padding: 20px;
}
h2 {
    color: #06032f;
    text-align: center;
}
form {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: center;
    background: #fff;
    padding: 10px;
    border-radius: 6px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    justify-content: center;
}
button, select {
    padding: 8px 15px;
    border-radius: 5px;
    border: none;
}
button {
    background-color: #06032f;
    color: white;
    cursor: pointer;
}
button:hover { background-color: #07313e; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}
th {
    background-color: #06032f;
    color: white;
}
.back-btn {
    display: inline-block;
    margin-top: 25px;
    padding: 10px 20px;
    background-color: #06032f;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.back-btn:hover {
    background-color: #07313e;
}
</style>
</head>
<body>

<h2>Employee Report</h2>

<form method="POST" action="">
    <label>Department:</label>
    <select name="department">
        <option value="">All</option>
        <option value="IT">IT</option>
        <option value="HR">HR</option>
        <option value="Finance">Finance</option>
        <option value="Marketing">Marketing</option>
    </select>

    <label>Status:</label>
    <select name="status">
        <option value="">All</option>
        <option value="High">High</option>
        <option value="Middle">Middle</option>
        <option value="Low">Low</option>
    </select>

    <button type="submit">Filter</button>
    <button formaction="export_pdf.php" formmethod="POST">Export PDF</button>
    <button formaction="export.php" formmethod="POST">Export CSV</button>
</form>

<table>
<tr>
    <th>ID</th><th>First Name</th><th>Last Name</th><th>Department</th>
    <th>Status</th><th>Gross Salary</th><th>Deduction</th><th>Net Salary</th>
</tr>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['firstname']}</td>
            <td>{$row['lastname']}</td>
            <td>{$row['department']}</td>
         
            <td>{$row['gross']}</td>
            <td>{$row['deduction']}</td>
            <td>{$row['net']}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='8'>No records found</td></tr>";
}
?>
</table>

<!-- ✅ Back to Dashboard Button -->
<div style="text-align:center;">
    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>
<?php
include 'footer.php';
?>