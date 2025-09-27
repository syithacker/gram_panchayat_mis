<?php
$page_title = "Apply for Certificate";
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

if ($_SESSION['role'] !== 'Citizen') {
    die("Access Denied.");
}
?>

<div class="main-content">
    <?php include '../dashboard.php'; // A simplified way to show menu, better way is to create a separate sidebar include ?>
    <main class="content-area">
        <div class="card">
            <div class="card-header">
                Certificate Application Form
            </div>
            <form action="../actions/certificate_action.php" method="post">
                <input type="hidden" name="action" value="apply">
                <div class="form-group">
                    <label>Certificate Type</label>
                    <select name="cert_type" required>
                        <option value="Birth Certificate">Birth Certificate</option>
                        <option value="Death Certificate">Death Certificate</option>
                        <option value="Residence Certificate">Residence Certificate</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Submit Application</button>
            </form>
        </div>
    </main>
</div>

<?php require_once '../includes/footer.php'; ?>