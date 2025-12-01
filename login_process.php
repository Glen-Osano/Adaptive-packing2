<?php
session_start();

$host = 'localhost';
$dbname = 'adpsdb';
$username = 'root';
$password = '';


$conn = new mysqli($host, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_input = $_POST['login_input'];
    $password = $_POST['password'];

    // login input
    if (filter_var($login_input, FILTER_VALIDATE_EMAIL)) {
        $field = 'email';
    } elseif (is_numeric($login_input)) {
        $field = 'phone';
    } else {
        header("Location: login.php?error=invalid_input");
        exit;
    }

    // fetch
    $stmt = $conn->prepare("SELECT users.user_id, users.password, roles.role_name 
                            FROM users 
                            JOIN roles ON users.role_id = roles.role_id 
                            WHERE users.$field = ?");
    if (!$stmt) {
        die("Preparation failed: " . $conn->error);
    }
    $stmt->bind_param("s", $login_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        
        if (password_verify($password, $row['password'])) {
            // Securely store user ID and role in session
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['role'] = $row['role_name'];

            
            if ($row['role_name'] === 'Admin') {
                header("Location: Admin/dashboard.php");
            } else {
                header("Location: User/dashboard.php");
            }
            exit;
        } else {
            header("Location: login.php?error=invalid_password");
        }
    } else {
        header("Location: login.php?error=user_not_found");
    }

    
    $stmt->close();
}
$conn->close();
?>
