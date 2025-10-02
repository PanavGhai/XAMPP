<?php
session_start();
include 'connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <div style="align-items: center; padding: 20px;">
        <h1>Welcome to the Home Page</h1>
        <?php
        if(isset($_SESSION['email'])){
            $email = $_SESSION['email'];
            $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
            while($row = mysqli_fetch_array($query)){
                echo $row['username'].' '.$row['email'];
            }
        } else {
            echo "<h2>You are not logged in.</h2>";
        }
        ?>
        <a href="logout.php">Logout</a>
    
</body>
</html>