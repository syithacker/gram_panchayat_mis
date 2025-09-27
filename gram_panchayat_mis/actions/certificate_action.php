<?php
require_once '../config/db.php';

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    exit('Please log in.');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'apply' && $_SESSION['role'] == 'Citizen') {
        $user_id = $_SESSION['id'];
        $cert_type = $_POST['cert_type'];
        $app_date = date('Y-m-d');

        $sql = "INSERT INTO certificates (UserID, CertificateType, ApplicationDate) VALUES (?, ?, ?)";
        if($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("iss", $user_id, $cert_type, $app_date);
            if ($stmt->execute()) {
                header("location: ../citizen/my_applications.php?status=success");
            } else {
                echo "Error.";
            }
            $stmt->close();
        }
    }
    
    if ($action == 'update_status' && ($_SESSION['role'] == 'Sarpanch' || $_SESSION['role'] == 'Admin')) {
        $cert_id = $_POST['cert_id'];
        $status = $_POST['status'];
        $verifier_id = $_SESSION['id'];
        $issue_date = ($status == 'Approved') ? date('Y-m-d') : null;
        
        $sql = "UPDATE certificates SET Status = ?, VerifiedBy = ?, IssueDate = ? WHERE CertificateID = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sisi", $status, $verifier_id, $issue_date, $cert_id);
            if($stmt->execute()){
                 header("location: ../sarpanch/manage_certificates.php?update=success");
            } else {
                 echo "Error updating record.";
            }
             $stmt->close();
        }
    }
}
$conn->close();
?>