<?php
require_once "config.php";

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];
$request_uri = isset($_GET['url']) ? $_GET['url'] : '';
$path = parse_url($request_uri, PHP_URL_PATH);
$parts = explode('/', trim($path, '/'));

$resource = $parts[0] ?? null;
$id = $parts[1] ?? null;

switch ($method) {
    case 'GET':
        if ($resource === 'users' && $id) {
            $sql = "SELECT * FROM users WHERE id = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "i", $id);
                if (mysqli_stmt_execute($stmt)) {
                    $result = mysqli_stmt_get_result($stmt);
                    if (mysqli_num_rows($result) == 1) {
                        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                        echo json_encode($row);
                    } else {
                        http_response_code(404);
                        echo json_encode(["message" => "User not found."]);
                    }
                }
                mysqli_stmt_close($stmt);
            }
        } elseif ($resource === 'users') {
            $sql = "SELECT * FROM users";
            $users = [];
            if ($result = mysqli_query($link, $sql)) {
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        $users[] = $row;
                    }
                    mysqli_free_result($result);
                }
                echo json_encode($users);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "ERROR: Could not able to execute $sql. " . mysqli_error($link)]);
            }
        }
        break;
    case 'POST':
        if ($resource === 'users') {
            $data = json_decode(file_get_contents("php://input"));
            if (isset($data->name) && isset($data->email) && isset($data->age)) {
                $name = $data->name;
                $email = $data->email;
                $age = $data->age;

                $sql = "INSERT INTO users (name, email, age) VALUES (?, ?, ?)";

                if ($stmt = mysqli_prepare($link, $sql)) {
                    mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $age);
                    if (mysqli_stmt_execute($stmt)) {
                        http_response_code(201);
                        echo json_encode(["message" => "User added successfully."]);
                    } else {
                        http_response_code(500);
                        echo json_encode(["message" => "ERROR: Could not execute query."]);
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    http_response_code(500);
                    echo json_encode(["message" => "ERROR: Could not prepare query."]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Incomplete data."]);
            }
        }
        break;
    case 'PUT':
        if ($resource === 'users' && $id) {
            $data = json_decode(file_get_contents("php://input"));
            if (isset($data->name) && isset($data->email) && isset($data->age)) {
                $name = $data->name;
                $email = $data->email;
                $age = $data->age;

                $sql = "UPDATE users SET name=?, email=?, age=? WHERE id=?";

                if ($stmt = mysqli_prepare($link, $sql)) {
                    mysqli_stmt_bind_param($stmt, "ssii", $name, $email, $age, $id);
                    if (mysqli_stmt_execute($stmt)) {
                        echo json_encode(["message" => "User updated successfully."]);
                    } else {
                        http_response_code(500);
                        echo json_encode(["message" => "ERROR: Could not execute query."]);
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    http_response_code(500);
                    echo json_encode(["message" => "ERROR: Could not prepare query."]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Incomplete data."]);
            }
        }
        break;
    case 'DELETE':
        if ($resource === 'users' && $id) {
            $sql = "DELETE FROM users WHERE id = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "i", $id);
                if (mysqli_stmt_execute($stmt)) {
                    echo json_encode(["message" => "User deleted successfully."]);
                } else {
                    http_response_code(500);
                    echo json_encode(["message" => "ERROR: Could not execute query."]);
                }
                mysqli_stmt_close($stmt);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "ERROR: Could not prepare query."]);
            }
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed."]);
        break;
}

mysqli_close($link);
?>
