<?php 
// Initialize variables
$login_message = "";
$conn = mysqli_connect("localhost", "root", "", "lab6_db"); 

if (!$conn) { 
    die("Connection failed: " . mysqli_connect_error()); 
} 

// Check if form data has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username']; 
    $password = $_POST['password']; 

    // Your implemented SQL Injection Prevention (Prepared Statements)
    $stmt = mysqli_prepare($conn, "SELECT * FROM login WHERE username=? AND password=?"); 
    mysqli_stmt_bind_param($stmt, "ss", $username, $password); 
    mysqli_stmt_execute($stmt); 

    $result = mysqli_stmt_get_result($stmt); 

    if (mysqli_num_rows($result) == 1) {
        $login_message = "<div class='message success'>[+] Login Successful! Access Granted.</div>"; 
    } else { 
        $login_message = "<div class='message error'>[-] Invalid Username or Password. Access Denied.</div>"; 
    } 
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>

<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Access Gateway</title> 
    <style>
        /* Base Technological Theme */
        body {
            background-color: #0a0e17;
            color: #e0e6ed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Center Dashboard Container */
        .login-container {
            background-color: #111827;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 30px rgba(0, 255, 255, 0.1);
            border: 1px solid #1f2937;
            width: 100%;
            max-width: 350px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* Top decorative tech line */
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent, #00f0ff, transparent);
        }

        h2 {
            margin-top: 0;
            font-weight: 500;
            letter-spacing: 2px;
            color: #00f0ff;
            text-transform: uppercase;
        }

        .db-logo {
            margin-bottom: 20px;
            border-radius: 4px;
            /* Optional: adds a subtle glow to your image */
            box-shadow: 0 0 10px rgba(0, 240, 255, 0.2); 
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 25px;
            text-align: left;
        }

        label {
            display: block;
            font-size: 12px;
            color: #9ca3af;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input[type="text"], 
        input[type="password"] {
            width: 100%;
            padding: 10px;
            background-color: #1f2937;
            border: 1px solid #374151;
            border-radius: 4px;
            color: #00f0ff;
            font-family: monospace;
            font-size: 14px;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus, 
        input[type="password"]:focus {
            outline: none;
            border-color: #00f0ff;
            box-shadow: 0 0 8px rgba(0, 240, 255, 0.3);
        }

        /* Submit Button */
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: transparent;
            color: #00f0ff;
            border: 1px solid #00f0ff;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #00f0ff;
            color: #0a0e17;
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.4);
        }

        /* System Messages */
        .message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 4px;
            font-size: 13px;
            font-family: monospace;
            text-align: left;
        }

        .success {
            background-color: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border: 1px solid #10b981;
        }

        .error {
            background-color: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid #ef4444;
        }
    </style>
</head> 
<body> 

    <div class="login-container">
        <img src="db_images/image_db.jpg" width="100" class="db-logo" alt="Database Logo"> 
        
        <h2>System Login</h2>
        
        <form method="POST" action="login.php"> 
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required autocomplete="off">
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            
            <input type="submit" value="Authenticate"> 
        </form> 

        <?php echo $login_message; ?>
    </div>

</body> 
</html>