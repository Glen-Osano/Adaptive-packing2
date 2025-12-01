<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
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

        main {
            display: flex;
            justify-content: center;
            align-items: center;
            flex: 1;
            background-color: #f0f0f0;
            padding: 2rem 0;
        }

        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            width: 300px;
        }
        .form-container h2 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-group button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 4px;
            background-color: #ffc107;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        .form-group button:hover {
            background-color: #e0a800;
        }

        .error-message {
            color: red;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .success-message {
            color: green;
            margin-bottom: 15px;
            font-size: 14px;
        }

        footer {
            background-color: #013378;
            color: #fff;
            text-align: center;
            width: 100%;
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

<main>
    <div class="form-container">
        <h2>Reset Password</h2>

        <!-- Display success or error message -->
        <?php if (isset($_GET['message'])): ?>
            <div class="<?php echo $_GET['type'] == 'success' ? 'success-message' : 'error-message'; ?>">
                <?php echo htmlspecialchars($_GET['message']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="reset_password_process.php">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email or phone" required>
            </div>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="new_password" placeholder="New Password" required>
                <small>At least 8 characters, with one number and one uppercase letter</small>
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            </div>
            <div class="form-group">
                <button type="submit">Reset Password</button>
            </div>
        </form>
    </div>
</main>

<footer>
    <p>&copy; <script>document.write(new Date().getFullYear())</script> Parking System. All rights reserved.</p>
</footer>

</body>
</html>
