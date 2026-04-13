<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<?php
// 1. Connection file ko yahan add karein
require 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['student_name'];
    $marks = $_POST['matric_marks'];

    try {
        // 2. Prepare and Execute
       // process.php mein query ko aise likh kar check karein:
$sql = "INSERT INTO `pu_admissions`.`students` (`name`, `matric_marks`) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt->execute([$name, $marks])) {
            echo "
            <div class='alert alert-success shadow-sm' role='alert'>
                <h4 class='alert-heading'>Success!</h4>
                <p>Admission Record Saved successfully for <strong>$name</strong>.</p>
                <hr>
                <a href='index.php' class='btn btn-outline-success btn-sm'>Add Another Student</a>
            </div>";
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

</body>
</html>