<?php
session_start();

if(!isset($_SESSION['matric']))
{
    header("Location: login.php");
}

include("db.php");

$id = $_GET['id'];

$sql = "SELECT * FROM users WHERE id='$id'";

$result = $conn->query($sql);

$row = $result->fetch_assoc();

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $accessLevel = $_POST['accessLevel'];

    $update = "UPDATE users
               SET name='$name',
               accessLevel='$accessLevel'
               WHERE id='$id'";

    if($conn->query($update) === TRUE)
    {
        header("Location: display.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<h2>Update User</h2>

<form method="POST">

    Name:<br>
    <input type="text" name="name"
    value="<?php echo $row['name']; ?>">

    <br><br>

    Access Level:<br>

    <select name="accessLevel">

        <option value="lecturer">Lecturer</option>
        <option value="student">Student</option>

    </select>

    <br><br>

    <input type="submit" name="update" value="Update">

</form>

</body>
</html>