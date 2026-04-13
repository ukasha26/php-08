<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PU Admissions Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Student Admission Form</h4>
                </div>
                <div class="card-body p-4">
                    <form action="process.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Student Full Name</label>
                            <input type="text" name="student_name" class="form-control" placeholder="Enter name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Matric Marks</label>
                            <input type="number" name="matric_marks" class="form-control" placeholder="e.g. 1050" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Submit Application</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>