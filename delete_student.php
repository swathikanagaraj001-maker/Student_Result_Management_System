<?php

include("db.php");

// Get student ID
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM marks WHERE student_id='$id'");

// Delete query
$sql = "DELETE FROM students WHERE id='$id'";

// Execute query
if(mysqli_query($conn, $sql))
{
    echo "<script>
            alert('Student Deleted Successfully!');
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