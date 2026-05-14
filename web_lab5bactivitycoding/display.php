<?php
session_start();

if(!isset($_SESSION['matric']))
{
    header("Location: login.php");
}

include("db.php");

$sql = "SELECT * FROM users";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<video autoplay loop muted playsinline id="bg-video">
        <source src="web_lab5bactivitycoding/background_video.mp4" type="video/mp4">
    </video>

    <div class="video-overlay"></div>
<h2>User List</h2>

<a href="logout.php">Logout</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>Matric</th>
    <th>Name</th>
    <th>Access Level</th>
    <th>Update</th>
    <th>Delete</th>
</tr>

<?php

while($row = $result->fetch_assoc())
{
?>

<tr>

<td><?php echo $row['matric']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['accessLevel']; ?></td>

<td>
<a href="update.php?id=<?php echo $row['id']; ?>">
Update
</a>
</td>

<td>
<a href="delete.php?id=<?php echo $row['id']; ?>">
Delete
</a>
</td>

</tr>

<?php
}
?>

</table>

</body>
</html>