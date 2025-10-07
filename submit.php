<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize and validate input data
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $age = intval($_POST["age"]);
    $phone = isset($_POST["phone"]) ? htmlspecialchars(trim($_POST["phone"])) : 'Not provided';
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }
    
    // Validate age
    if ($age < 1 || $age > 120) {
        die("Invalid age value");
    }
    
    // Create data line
    $timestamp = date('Y-m-d H:i:s');
    $line = "Timestamp: $timestamp | Name: $name | Email: $email | Age: $age | Phone: $phone" . PHP_EOL;
    
    // Save to file
    $file = fopen("submitted_data.txt", "a"); 
    if ($file) {
        fwrite($file, $line);
        fclose($file);
        
        // Success response
        echo "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Registration Successful</title>
            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>
            <link rel='stylesheet' href='style.css'>
        </head>
        <body>
            <header>
                <div class='container'>
                    <div class='header-content'>
                        <div class='logo'>
                            <i class='fas fa-user-plus'></i>
                            <span>UserPortal</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class='container'>
                <div class='card' style='text-align: center; padding: 3rem; margin-top: 2rem;'>
                    <i class='fas fa-check-circle' style='font-size: 4rem; color: #4cc9f0; margin-bottom: 1rem;'></i>
                    <h2>Registration Successful!</h2>
                    <div class='alert alert-success'>
                        <h3>Thank you, $name!</h3>
                        <p>Your registration has been completed successfully.</p>
                        <p><strong>Email:</strong> $email</p>
                        <p><strong>Age:</strong> $age</p>
                        <p><strong>Phone:</strong> $phone</p>
                    </div>
                    
                    <div style='margin-top: 2rem;'>
                        <a href='index.html' class='btn'>
                            <i class='fas fa-home'></i> Back to Home
                        </a>
                        <a href='view_users.php' class='btn btn-secondary' style='margin-left: 10px;'>
                            <i class='fas fa-users'></i> View All Users
                        </a>
                    </div>
                </div>
            </main>

            <footer>
                <div class='container'>
                    <div class='copyright'>
                        <p>&copy; 2023 UserPortal. Developed by 24CS073_Patel Princekumar</p>
                    </div>
                </div>
            </footer>
        </body>
        </html>";
    } else {
        echo "<div class='alert alert-error'>Error: Could not save data to file.</div>";
    }
} else {
    echo "<div class='alert alert-error'>Error: Form not submitted properly.</div>";
}
?>