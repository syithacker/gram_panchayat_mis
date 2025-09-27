<?php
$page_title = "Manage Certificates";
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

if ($_SESSION['role'] !== 'Sarpanch' && $_SESSION['role'] !== 'Admin') {
    die("Access Denied.");
}
?>
<div class="main-content">
    <?php include '../dashboard.php'; ?>
    <main class="content-area">
        <div class="card">
            <div class="card-header">Pending Certificate Applications</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Applicant Name</th>
                        <th>Certificate Type</th>
                        <th>Date Applied</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT c.CertificateID, u.FullName, c.CertificateType, c.ApplicationDate, c.Status FROM certificates c JOIN users u ON c.UserID = u.UserID ORDER BY c.ApplicationDate DESC";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['FullName']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['CertificateType']) . "</td>";
                            echo "<td>" . $row['ApplicationDate'] . "</td>";
                            echo "<td><span class='status status-" . strtolower($row['Status']) . "'>" . $row['Status'] . "</span></td>";
                            echo "<td>";
                            if ($row['Status'] == 'Pending') {
                                echo '<form action="../actions/certificate_action.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="cert_id" value="' . $row['CertificateID'] . '">
                                        <select name="status" onchange="this.form.submit()">
                                            <option value="">Select Action</option>
                                            <option value="Approved">Approve</option>
                                            <option value="Rejected">Reject</option>
                                        </select>
                                      </form>';
                            } else {
                                echo "Processed";
                            }
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No applications found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<?php require_once '../includes/footer.php'; ?>