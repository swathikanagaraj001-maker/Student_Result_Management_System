<?php
include("db.php");

$student_id = $_POST['student_id'];

// $roll_no = $_POST['student_id'];

// $result = mysqli_query($conn, "SELECT id FROM students WHERE roll_no='$roll_no'");
// $row = mysqli_fetch_assoc($result);
$check = mysqli_query($conn, "SELECT * FROM students WHERE id='$student_id'");

if(mysqli_num_rows($check) == 0){
    die("Invalid Student ID");
    // echo "<script>
    // alert('Invalid ID Number!');
    // widow.location='add_marks.php';
    // </script>
    // exit();
}


$tamil = $_POST['tamil'];
$english = $_POST['english'];
$maths = $_POST['maths'];
$science = $_POST['science'];
$social = $_POST['social'];

$total = $tamil + $english + $maths + $science + $social;
$average = $total / 5;

// Status

if ($average >= 90)
    $grade = "A";
elseif ($average >= 75)
    $grade = "B";
elseif ($average >= 60)
    $grade = "C";
elseif ($average >= 50)
    $grade = "D";
elseif($average>=40)
    $grade ="Pass";
else
    $grade = "Fail";


// $total = $mark1 + $mark2 + $mark3;
// $average = $total / 3;



$sql = "INSERT INTO marks(student_id,tamil,english,maths,science,social,total,average,grade)
VALUES('$student_id','$tamil','$english','$maths','$science','$social','$total','$average',
'$grade')";

if(mysqli_query($conn,$sql))
{
    echo "<script>
    alert('Marks Added Successfully');
    window.location='dashboard.php';
    </script>";
}
else
{
    echo "Error: ".mysqli_error($conn);
}

mysqli_close($conn);
?>