<?php require_once __DIR__ . '/../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Gram Panchayat MIS'; ?></title>
    <link rel="stylesheet" href="/gram_panchayat_mis/assets/css/style.css">
</head>
<body>
<?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
    <header class="header">
        <a href="/gram_panchayat_mis/dashboard.php" class="logo">Gram Panchayat MIS</a>
        <div class="user-info">
            <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION["name"]); ?></strong> (<?php echo htmlspecialchars($_SESSION["role"]); ?>)</span>
            <a href="/gram_panchayat_mis/logout.php" class="btn btn-logout">Logout</a>
        </div>
    </header>
<?php endif; ?>