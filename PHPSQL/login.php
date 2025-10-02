<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'connect.php';

if(isset($_POST['loginButton'])){
    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql="SELECT * FROM users WHERE username='$username' AND email='$email' AND password='$password'";
    $result=$conn->query($sql);
    if($result->num_rows>0){
        session_start();
        $row=$result->fetch_assoc();
        $_SESSION['email']=$row['email'];
        header("Location: home.php");
        exit();
    } else {
        echo "<script>alert('Invalid Credentials'); window.location.href='index.php';</script>";
        exit();
    }
}

?>