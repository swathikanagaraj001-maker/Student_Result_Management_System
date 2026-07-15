<?php

include("db.php");

// Get updated form data
$id = $_POST['id'];
$name = $_POST['name'];
$roll_no = $_POST['roll_no'];
// $department = $_POST['department'];
$email = $_POST['email'];
$phone = $_POST['phone'];

// Update query
$sql = "UPDATE students SET
        name='$name',
        roll_no='$roll_no',
        -- department='$department',
        email='$email',
        phone='$phone'
        WHERE id='$id'";

// Execute query
if(mysqli_query($conn, $sql))
{
    echo "<script>
            alert('Student Updated Successfully!');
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