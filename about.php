<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link href="logo1.png" rel="icon" sizes="16x16" type="image/gif" />
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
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
            max-width: 800px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        footer {
			background-color: #013378;
			color: #fff;
			text-align: center;
			position: fixed;
			width: 100%;
			bottom: 0;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: center;
                padding: 1rem;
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
            <h1>About us</h1>
        </div>
        <nav>
            <a href="home.php">Home</a>
            <a href="login.php">Login</a>
            <a href="signup.php">Register</a>
            <a href="about.php">About us</a>
        </nav>
    </header>
    <main>
        <h2>Welcome to Adaptive Parking System</h2>
        <p>The Adaptive Parking System is an innovative solution designed to modernize and streamline parking management. By leveraging technology, we aim to make parking convenient, efficient, and accessible for everyone, including students, staff, and visitors.</p>

        <h2>Mission</h2>
        <p>Our mission is to reduce the challenges associated with parking by providing a user-friendly platform for real-time parking slot availability and seamless reservations.</p>

        <h2>What We Offer</h2>
        <ul>
            <li>Real-time parking slot availability updates</li>
            <li>Simple and secure reservation system</li>
            <li>User-friendly dashboard</li>
        </ul>

        <h2>Get in Touch</h2>
        <p>If you have any questions, please don't hesitate to contact us at:
        <br><br>
			<strong>Phone: </strong>0726795293<br>
            <strong>Email: </strong><a href="mailto:adpsparking@gmail.com">adpsparking@gmail.com</a><br>
            <strong>Location: </strong><a href="https://www.google.com/maps?q=-1.2842927025059525,36.82453124942413" target="_blank">MKU Union Towers Parking</a><br><br></p>
        
    </main>
    <footer>
        <p>&copy; <script>document.write(new Date().getFullYear())</script> Parking System. All rights reserved.</p>
    </footer>
</body>
</html>
