<?php
$host = "localhost";
$dbname = "pu_admissions"; // Ye wahi naam hai jo aapne database ko diya
$username = "root";        // XAMPP ka default username
$password = "";            // XAMPP ka default password (khali)

try {
    // Ye line VS Code mein likhe gaye code ko XAMPP ke SQL se jorti hai
// db.php mein ye line check karein
$conn = new PDO("mysql:host=localhost;dbname=pu_admissions", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create table if it doesn't exist
    $createTable = "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        matric_marks INT NOT NULL
    )";
    $conn->exec($createTable);
    
    // Agar yahan tak code chal gaya, matlab link ho gaya!
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>