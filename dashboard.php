<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">Student Result Management System</a>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>
    </div>
</nav>

<!-- Dashboard -->
<div class="container mt-5">

    <h2 class="text-center mb-4">Admin Dashboard</h2>

    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h4>Add Student</h4>
                    <a href="add_student.php" class="btn btn-primary">
                        Open
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h4>View Students</h4>
                    <a href="view_students.php" class="btn btn-success">
                        Open
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h4>Add Marks</h4>
                    <a href="add_marks.php" class="btn btn-warning">
                        Open
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>