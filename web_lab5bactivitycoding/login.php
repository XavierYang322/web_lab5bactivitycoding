<?php
session_start();

include("db.php");

if(isset($_POST['login']))
{
    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE matric='$matric'
            AND password='$password'";

    $result = $conn->query($sql);

    if($result->num_rows > 0)
    {
        $_SESSION['matric'] = $matric;

        header("Location: display.php");
    }
    else
    {
        echo "Invalid matric or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<video autoplay loop muted playsinline id="bg-video">
        <source src="web_lab5bactivitycoding/background_video.mp4" type="video/mp4">
    </video>

    <div class="video-overlay"></div>
<h2>Login Page</h2>

<form method="POST">

    Matric:<br>
    <input type="text" name="matric" required>
    <br><br>

    Password:<br>
    <input type="password" name="password" required>
    <br><br>

    <input type="submit" name="login" value="Login">

</form>

<br>

<a href="register.php">Register Here</a>

</body>
</html>