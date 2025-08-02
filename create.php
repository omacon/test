<?php
require_once "config.php";

$photo_path = null;
if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $file_name = $_FILES['photo']['name'];
    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);

    if(in_array(strtolower($file_ext), $allowed)){
        if($_FILES['photo']['size'] < 5000000){ // 5MB
            $new_file_name = uniqid('', true) . '.' . $file_ext;
            $upload_dir = 'uploads/';
            $destination = $upload_dir . $new_file_name;

            if(move_uploaded_file($_FILES['photo']['tmp_name'], $destination)){
                $photo_path = $destination;
            } else {
                echo "Error: Failed to move uploaded file.";
                exit;
            }
        } else {
            echo "Error: File size is too large.";
            exit;
        }
    } else {
        echo "Error: Invalid file type.";
        exit;
    }
}

if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['age'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];

    $sql = "INSERT INTO users (name, email, age, photo) VALUES (?, ?, ?, ?)";

    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "ssis", $name, $email, $age, $photo_path);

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
