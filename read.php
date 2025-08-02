<?php
require_once "config.php";

$sql = "SELECT * FROM users";
$output = "";

if($result = mysqli_query($link, $sql)){
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_array($result)){
            $output .= "<tr>";
            $output .= '<td><img src="' . $row['photo'] . '" width="50" height="50" class="img-thumbnail rounded-circle"></td>';
            $output .= "<td>" . $row['name'] . "</td>";
            $output .= "<td>" . $row['email'] . "</td>";
            $output .= "<td>" . $row['age'] . "</td>";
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
