<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="logo1.png" rel="icon" sizes="16x16" type="image/gif">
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
           /* padding: 1rem; */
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

        /* Main Content Styles */
        main {
            display: flex;
            justify-content: center;
            align-items: center;
            flex: 1;
            background-color: #f0f0f0;
            padding: 2rem 0;
        }
		
        .error-message {
            color: red;
            margin-bottom: 15px;
            font-size: 14px;
        }
		
		
        /* Reusing same CSS as login form for consistency */
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background-color: #f0f0f0; }
        .form-container { background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); width: 300px; }
        .form-container h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #555; }
        .form-group input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .form-group button { width: 100%; padding: 10px; border: none; border-radius: 4px; background-color: #013378; color: white; font-size: 16px; cursor: pointer; }
        .form-group button:hover { background-color: #dd9933; }
		
		
		        /* Footer Styles */
        footer {
            background-color: #013378;
            color: #fff;
            text-align: center;
          /*  padding: 1rem; */
            width: 100%;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            nav {
                flex-direction: row;
                justify-content: center;
                flex-wrap: wrap;
                gap: 10px;
                width: 100%;
            }
            nav a {
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-left">
            <img src="logo1.png" alt="Logo">
            <h1>Login</h1>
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
            <h2>Login</h2>
            
            
            <?php if (isset($_GET['error'])): ?>
                <div class="error-message">
                    <?php
                        switch ($_GET['error']) {
                            case 'invalid_input':
                                echo "Please enter a valid email or phone number.";
                                break;
                            case 'user_not_found':
                                echo "No user found with that email or phone number.";
                                break;
                            case 'invalid_password':
                                echo "Invalid password.";
                                break;
                            default:
                                echo "An unknown error occurred.";
                                break;
                        }
                    ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login_process.php">
                <div class="form-group">
                    <label for="login_input">Email or Phone Number</label>
                    <input type="text" name="login_input" id="login_input" placeholder="Enter your email or phone" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Enter your password" required>
                </div>
                <div class="form-group">
                    <button type="submit">Log In</button>
                </div>
                <div class="forgot-password">
                    <a href="reset_password.php">Forgot password?</a>
                </div>
            </form>
        </div>
    </main>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> Parking System. All rights reserved.</p>
    </footer>
</body>
</html>
