<?php
// This script checks if the user is logged in. If not, it redirects to the login page.
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: /gram_panchayat_mis/index.php");
    exit;
}
?>