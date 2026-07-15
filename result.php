<?php
include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Result</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3>Check Student Result</h3>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Enter Roll Number</label>
                    <input type="text" name="roll_no" class="form-control" required>
                </div>

                <button type="submit" name="search" class="btn btn-primary">
                    Search Result
                </button>

            </form>

            <hr>

<?php

if(isset($_POST['search']))
{
    $roll_no = $_POST['roll_no'];

    $sql = "SELECT students.*, marks.*
            FROM students
            INNER JOIN marks
            ON students.id = marks.student_id
            WHERE students.roll_no='$roll_no'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        echo "<h4>Student Details</h4>";

        echo "<p><strong>Name :</strong> ".$row['name']."</p>";
        echo "<p><strong>Roll No :</strong> ".$row['roll_no']."</p>";
        // echo "<p><strong>Department :</strong> ".$row['department']."</p>";

        echo "<hr>";

        echo "<h4>Marks</h4>";

        echo "<p>Tamil : ".$row['tamil']."</p>";
        echo "<p>English : ".$row['english']."</p>";
        echo "<p>Maths : ".$row['maths']."</p>";
        echo "<p>Science : ".$row['science']."</p>";
        echo "<p>Social : ".$row['social']."</p>";

        echo "<hr>";

        echo "<h4>Total : ".$row['total']."</h4>";
        echo "<h4>Average : ".$row['average']."</h4>";
        echo "<h4>Grade : ".$row['grade']."</h4>";
        // echo "<h4>STATUS : ".$row['STATUS']."</h4>";

    }
    else
    {
        echo "<div class='alert alert-danger'>
                Result Not Found!
              </div>";
    }
}

?>

        </div>

    </div>

</div>

</body>
</html>