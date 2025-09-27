<?php
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';

    if ($action == 'register') {
        $fullname = trim($_POST['fullname']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $aadhaar = trim($_POST['aadhaar']);
        $gender = trim($_POST['gender']);
        $role = trim($_POST['role']);

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (FullName, Email, Password, AadhaarNumber, Gender, Role) VALUES (?, ?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssssss", $fullname, $email, $hashed_password, $aadhaar, $gender, $role);
            if ($stmt->execute()) {
                header("location: ../index.php?status=reg_success");
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        }
    }

    if ($action == 'login') {
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        $sql = "SELECT UserID, FullName, Email, Password, Role FROM users WHERE Email = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows == 1) {
                $stmt->bind_result($id, $name, $email, $hashed_password, $role);
                if ($stmt->fetch()) {
                    if (password_verify($password, $hashed_password)) {
                        session_start();
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $id;
                        $_SESSION["name"] = $name;
                        $_SESSION["role"] = $role;
                        header("location: ../dashboard.php");
                    } else {
                        echo "Invalid password.";
                    }
                }
            } else {
                echo "No account found with that email.";
            }
            $stmt->close();
        }
    }
}
$conn->close();
?>