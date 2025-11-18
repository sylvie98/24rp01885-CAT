<?php
include 'connection.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=employee_report.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'First Name', 'Last Name', 'Department', 'Status', 'Gross Salary', 'Deduction', 'Net Salary']);

$where = [];
if (!empty($_POST['department'])) $where[] = "department='{$_POST['department']}'";
if (!empty($_POST['status'])) $where[] = "status='{$_POST['status']}'";
$filter = $where ? "WHERE " . implode(" AND ", $where) : "";

$query = "SELECT * FROM employees $filter ORDER BY id DESC";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['id'], $row['firstname'], $row['lastname'],
        $row['department'], 
        $row['gross'], $row['deduction'], $row['net']
    ]);
}
fclose($output);
exit;
?>
