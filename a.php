<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "Zk862839@";
$dbname = "ZH";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Login POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // FORM POST values
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepared SQL Query (secure)
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email=? AND password=?");
    mysqli_stmt_bind_param($stmt, "ss", $email, $password);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($result->num_rows > 0) {
        echo '<script>alert("ТА АМЖИЛТТАЙ НЭВТЭРЛЭЭ!");</script>';
        header("Location: index.php");
        exit();
    } else {
        echo '<script>alert("ТАНЫ НЭВТРЭХ НЭР ЭСВЭЛ НУУЦ ҮГ БУРУУ БАЙНА!!!");</script>';
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>
