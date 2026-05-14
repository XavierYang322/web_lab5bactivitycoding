<?php
include("db.php");

if(isset($_POST['submit']))
{
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $accessLevel = $_POST['accessLevel'];

    $sql = "INSERT INTO users(matric, name, password, accessLevel)
            VALUES('$matric','$name','$password','$accessLevel')";

    if($conn->query($sql) === TRUE)
    {
        echo "Registration successful!";
    }
    else
    {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<h2>Registration Form</h2>

<form method="POST">

    Matric:<br>
    <input type="text" name="matric" required>
    <br><br>

    Name:<br>
    <input type="text" name="name" required>
    <br><br>

    Password:<br>
    <input type="password" name="password" required>
    <br><br>

    Access Level:<br>

    <select name="accessLevel">
        <option value="lecturer">Lecturer</option>
        <option value="student">Student</option>
    </select>

    <br><br>

    <input type="submit" name="submit" value="Register">

</form>

<br>

<a href="login.php">Login Here</a>

</body>
</html>