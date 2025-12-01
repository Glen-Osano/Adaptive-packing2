<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
	<link href="logo1.png" rel="icon" sizes="16x16" type="image/gif" />
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header Styles */
        header {
            background-color: #013378;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .header-left img {
            width: 50px;
            height: auto;
        }
        .header-left h1 {
            margin: 0;
            font-size: 1.5rem;
        }
        nav {
            display: flex;
            gap: 1rem;
        }
        nav a {
            text-decoration: none;
            color: #dd9933;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        nav a:hover {
            background-color: #ffcc00;
            color: #333;
        }

        /* Footer Styles */
        footer {
            background-color: #013378;
            color: #fff;
            text-align: center;
            position: fixed;
            width: 100%;
            bottom: 0;
        }

        /* Centered Message */
        .center-message {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #333;
        }
    </style>
</head>
<body>

<header>
    <div class="header-left">
        <img src="logo1.png" alt="Logo">
        <h1>Reset Password</h1>
    </div>
    <nav>
            <a href="home.php">Home</a>
            <a href="login.php">Login</a>
            <a href="signup.php">Register</a>
			<a href="about.php">About us</a>
    </nav>
</header>

<div class="center-message">
    <?php
    $host = 'localhost';
    $dbname = 'adpsdb';
    $username = 'root';
    $password = '';

    $conn = new mysqli($host, $username, $password, $dbname);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST['email'];
        $new_password = $_POST['new_password'];

        
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

        
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashed_password, $email);

        if ($stmt->execute()) {
            echo "<h1>Password has been reset!</h1>";
        } else {
            echo "<h1>Error: " . $stmt->error . "</h1>";
        }

        $stmt->close();
        $conn->close();
    }
    ?>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> Parking System. All rights reserved.</p>
</footer>

</body>
</html>
