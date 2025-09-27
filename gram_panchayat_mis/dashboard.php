<?php
$page_title = "Dashboard";
require_once 'includes/auth_check.php';
require_once 'includes/header.php';

$role = $_SESSION['role'];
?>

<div class="main-content">
    <aside class="sidebar">
        <h3>Menu</h3>
        <ul class="sidebar-menu">
            <?php if ($role == 'Citizen'): ?>
                <li><a href="citizen/apply_certificate.php">Apply for Certificate</a></li>
                <li><a href="citizen/file_complaint.php">File a Complaint</a></li>
                <li><a href="citizen/apply_scheme.php">Apply for Scheme</a></li>
                <li><a href="citizen/my_applications.php">My Applications/Status</a></li>
            <?php elseif ($role == 'Sarpanch' || $role == 'Deputy Sarpanch'): ?>
                <li><a href="sarpanch/manage_certificates.php">Manage Certificates</a></li>
                <li><a href="sarpanch/manage_complaints.php">Manage Complaints</a></li>
                <li><a href="sarpanch/manage_schemes.php">Manage Scheme Apps</a></li>
            <?php elseif ($role == 'Admin'): ?>
                <li><a href="admin/manage_users.php">Manage Users</a></li>
                 <li><a href="sarpanch/manage_certificates.php">All Certificates</a></li>
                <li><a href="sarpanch/manage_complaints.php">All Complaints</a></li>
                <li><a href="sarpanch/reports.php">Generate Reports</a></li>
            <?php endif; ?>
        </ul>
    </aside>

    <main class="content-area">
        <div class="content-header">
            <h1>Welcome to the Dashboard</h1>
            <p>Select an option from the menu to get started.</p>
        </div>
        
        <div class="card">
            <div class="card-header">
                Quick Stats
            </div>
            <p>This is your main dashboard area. Content specific to your role will be loaded in the respective pages.</p>
            </div>
    </main>
</div>

<?php require_once 'includes/footer.php'; ?>