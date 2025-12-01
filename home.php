<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking System</title>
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
            padding: 2rem;
            text-align: center;
        }
        footer {
            background-color: #013378;
            color: #fff;
            text-align: center;
            position: fixed;
            width: 100%;
            bottom: 0;
        }

        /* Parking Slots Container */
        .slots-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
        }
        /* Slot Styling */
        .slot {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 100px;
            text-align: center;
            color: white;
        }
        .slot.available {
            background-color: green;
        }
        .slot.reserved {
            background-color: orange;
        }
        .slot.occupied {
            background-color: red;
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
            <h1>Institutional Auto Parking</h1>
        </div>
        <nav>
            <a href="home.php">Home</a>
            <a href="login.php">Login</a>
            <a href="signup.php">Register</a>
			<a href="about.php">About us</a>
        </nav>
    </header>
    <main>
        <h2>Your Reliable Parking Solution</h2>
        <p>Register and book your spot with ease. Keeps track of your reservations and payments all in one place.</p>

        <?php
        
        $host = 'localhost';
        $dbname = 'adpsdb';
        $username = 'root';
        $password = '';
        $conn = new mysqli($host, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Query on parking slots
        $sql = "SELECT slot_id, name, status FROM slots";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo '<div class="slots-container">';
            
            // slot
            while ($row = $result->fetch_assoc()) {
                $slot_name = $row['name'];
                $status = strtolower($row['status']); 
                
                echo "<div class='slot $status'>";
                echo "<strong>$slot_name</strong><br>";
                echo "<span>" . ucfirst($status) . "</span>";
                echo "</div>";
            }
            echo '</div>';
        } else {
            echo "No parking slots found.";
        }

        $conn->close();
        ?>
    </main>
    <footer>
        <p>&copy; <?php echo date('Y'); ?> Parking System. All rights reserved.</p>
    </footer>
</body>
</html>
