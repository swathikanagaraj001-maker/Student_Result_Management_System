<?php

include("db.php");

// Get form data
$name = $_POST['name'];
$roll_no = $_POST['roll_no'];
// $department = $_POST['department'];
$email = $_POST['email'];
$phone = $_POST['phone'];

// Insert query
$sql = "INSERT INTO students (name, roll_no, email, phone)
VALUES ('$name', '$roll_no','$email', '$phone')";                                            

// Execute query
if (mysqli_query($conn, $sql))
{
    echo "<script>
            alert('Student Added Successfully!');
            window.location='view_students.php';
          </script>";
}
else
{
    echo "Error : " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);

?>