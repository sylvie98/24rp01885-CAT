<?php
session_start();
include 'connection.php';

$fname=$_POST['firstname'];
$lname=$_POST['lastname'];
$gender=$_POST['gender'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$department=$_POST['department'];
$gross_salary=$_POST['gross_salary'];
$deductions=$_POST['deductions'];
$net_salary=$gross_salary-$deductions;

 

$insert="INSERT INTO employee SET firstname='$fname', lastname='$lname', gender='$gender', phone='$phone', email='$email', department='$department', gross='$gross_salary', net='$net_salary', deduction='$deductions', degree_certificate='$file'";
$result=mysqli_query($conn,$insert);

if($result){
    header("Location: employee.php");
    exit();
} else {
    echo "Insertion Failed";
}

?>