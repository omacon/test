<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("HTTP/1.1 401 Unauthorized");
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

require_once "config.php";

if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['age']) && isset($_POST['username']) && isset($_POST['password'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, age, username, password) VALUES (?, ?, ?, ?, ?)";

    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "ssiss", $name, $email, $age, $username, $password);

        if(mysqli_stmt_execute($stmt)){
            echo "User added successfully.";
        } else{
            echo "ERROR: Could not execute query: $sql. " . mysqli_error($link);
        }
    } else{
        echo "ERROR: Could not prepare query: $sql. " . mysqli_error($link);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($link);
?>
