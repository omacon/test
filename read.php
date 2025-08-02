<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("HTTP/1.1 401 Unauthorized");
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

require_once "config.php";

$sql = "SELECT * FROM users";
$output = "";

if($result = mysqli_query($link, $sql)){
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_array($result)){
            $output .= "<tr>";
            $output .= "<td>" . $row['name'] . "</td>";
            $output .= "<td>" . $row['email'] . "</td>";
            $output .= "<td>" . $row['age'] . "</td>";
            $output .= "<td>" . $row['username'] . "</td>";
            $output .= "<td>";
            $output .= '<button type="button" class="btn btn-primary btn-sm editBtn" data-id="' . $row['id'] . '">Edit</button>';
            $output .= ' <button type="button" class="btn btn-danger btn-sm deleteBtn" data-id="' . $row['id'] . '">Delete</button>';
            $output .= "</td>";
            $output .= "</tr>";
        }
        mysqli_free_result($result);
    } else{
        $output .= '<tr><td colspan="5">No users found</td></tr>';
    }
} else{
    $output .= "ERROR: Could not able to execute $sql. " . mysqli_error($link);
}

mysqli_close($link);

echo $output;
?>
