<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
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

        /* Main Content Styles */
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
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 300px;
            text-align: center;
        }
        .form-container h2 {
            color: #333;
            margin-bottom: 1rem;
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
            background-color: #007bff;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        .form-group button:hover {
            background-color: #0056b3;
        }
        .error {
            color: red;
            font-size: 14px;
        }

        /* Footer Styles */
        footer {
            background-color: #013378;
            color: #fff;
            text-align: center;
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
            <h1>Register</h1>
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
            <h2>Sign Up</h2>
            <form method="POST" action="signup_process.php" onsubmit="return validateForm()">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" required pattern="[A-Za-z]+" placeholder="First Name" oninput="removeNonAlphabetical(this)">
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" required pattern="[A-Za-z]+" placeholder="Last Name" oninput="removeNonAlphabetical(this)">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" pattern="\d{10,12}" maxlength="12" inputmode="numeric" required title="Please enter a valid phone number with up to 12 digits." placeholder="0726000000" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <small>At least 8 characters, including one uppercase, one number, and one special character.</small>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
                    <div class="error" id="error-message"></div>
                </div>
                <div class="form-group">
                    <button type="submit">Sign Up</button>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; <script>document.write(new Date().getFullYear())</script> Parking System. All rights reserved.</p>
    </footer>

    <script>
        // Removes any non-alphabetical character from the input
        function removeNonAlphabetical(input) {
            input.value = input.value.replace(/[^A-Za-z]/g, '');
        }

        function validateForm() {
            const firstName = document.getElementsByName("first_name")[0].value;
            const lastName = document.getElementsByName("last_name")[0].value;
            const namePattern = /^[A-Za-z]+$/;

            // First name validation
            if (!namePattern.test(firstName)) {
                alert("First name should contain only alphabetical letters.");
                return false;
            }

            // Last name validation
            if (!namePattern.test(lastName)) {
                alert("Last name should contain only alphabetical letters.");
                return false;
            }

            // Password matching validation
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirm_password").value;
            const errorMessage = document.getElementById("error-message");

            if (password !== confirmPassword) {
                errorMessage.textContent = "Passwords do not match.";
                return false;
            }

            // Password strength validation
            const passwordPattern = /^(?=.*\d)(?=.*[A-Z])(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
            if (!passwordPattern.test(password)) {
                errorMessage.textContent = "Password must contain at least 8 characters, including one uppercase letter, one number, and one special character.";
                return false;
            }

            errorMessage.textContent = "";
            return true;
        }
    </script>
</body>
</html>
