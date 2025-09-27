<?php
$page_title = "Register";
require_once 'includes/header.php';

if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: dashboard.php");
    exit;
}
?>

<div class="auth-container">
    <div class="auth-form">
        <h2>Create a New Account</h2>
        <form action="actions/user_action.php" method="post">
            <input type="hidden" name="action" value="register">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Aadhaar Number</label>
                <input type="text" name="aadhaar" pattern="\d{12}" title="12-digit Aadhaar number" required>
            </div>
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <input type="hidden" name="role" value="Citizen">
            <button type="submit" class="btn btn-primary">Register</button>
        </form>
        <div class="auth-switch">
            <p>Already have an account? <a href="index.php">Login here</a></p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>