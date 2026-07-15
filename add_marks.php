<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student Marks</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning text-dark">
            <h3>Add Student Marks</h3>
        </div>

        <div class="card-body">

            <form action="save_marks.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Student ID</label>
                    <input type="number" name="student_id" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tamil</label>
                    <input type="number" name="tamil" class="form-control" min="0" max="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">English</label>
                    <input type="number" name="english" class="form-control" min="0" max="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Maths</label>
                    <input type="number" name="maths" class="form-control" min="0" max="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Science</label>
                    <input type="number" name="science" class="form-control" min="0" max="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Social</label>
                    <input type="number" name="social" class="form-control" min="0" max="100" required>
                </div>

                <button type="submit" class="btn btn-success">
                    Save Marks
                </button>

                <a href="dashboard.php" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>