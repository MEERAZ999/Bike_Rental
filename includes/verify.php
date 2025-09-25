<?php
session_start();

// Check if the parameters are set
if (!isset($_GET['email']) || !isset($_GET['code'])) {
    die('Invalid request.');
}

// Get from link
$email = $_GET['email'];
$code = $_GET['code'];

// Include the configuration file and check if it exists
$config_path = 'config.php';

if (!file_exists($config_path)) {
    die('Configuration file not found.');
}

include($config_path);

// Check if $dbh is set and is a valid PDO object
if (!isset($dbh) || !$dbh instanceof PDO) {
    die('Database connection not established.');
}

try {
    // Use prepared statements to avoid SQL injection
    $stmt = $dbh->prepare("SELECT * FROM tblusers WHERE EmailId = :email AND code = :code");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':code', $code, PDO::PARAM_STR);
    $stmt->execute();

    // Check the number of rows in the result set
    if ($stmt->rowCount() > 0) {
        // Update the user status
        $stmt = $dbh->prepare("UPDATE tblusers SET status = 1, code = 0 WHERE EmailId = :email");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            header('Location: ../index.php');
            exit(); // Ensure no further code is executed
        } else {
            die('Failed to update the status.');
        }
    } else {
        $_SESSION['msg'] = "Your email has not been verified";
        header('Location: registration.php');
        exit(); // Ensure no further code is executed
    }
} catch (PDOException $e) {
    die('Database error: ' . $e->getMessage());
}
?>
