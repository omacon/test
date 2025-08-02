<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("HTTP/1.1 401 Unauthorized");
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

require_once "config.php";

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $sql = "DELETE FROM users WHERE id = ?";

    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "i", $id);

        if(mysqli_stmt_execute($stmt)){
            echo "User deleted successfully.";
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
