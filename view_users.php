<?php
// Read submitted data
$users = [];
if (file_exists("submitted_data.txt")) {
    $lines = file("submitted_data.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $users[] = $line;
    }
    $users = array_reverse($users); // Show latest first
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users | UserPortal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-user-plus"></i>
                    <span>UserPortal</span>
                </div>
                <nav>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="view_users.php" class="active">View Users</a></li>
                        <li><a href="dashboard.php">Dashboard</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <h1 class="section-title">Registered Users</h1>
        
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-users"></i> User Database (<?php echo count($users); ?> users)</h3>
            </div>
            <div class="card-body">
                <?php if (count($users) > 0): ?>
                    <div class="users-list">
                        <?php foreach ($users as $user): ?>
                            <div class="user-card">
                                <div class="user-info">
                                    <pre><?php echo htmlspecialchars($user); ?></pre>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 2rem;">
                        <i class="fas fa-user-slash" style="font-size: 4rem; color: var(--gray); margin-bottom: 1rem;"></i>
                        <h3>No Users Found</h3>
                        <p>No users have registered yet.</p>
                        <a href="index.html" class="btn btn-secondary">Register First User</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="index.html" class="btn">
                <i class="fas fa-arrow-left"></i> Back to Registration
            </a>
            <a href="export.php" class="btn btn-success" style="margin-left: 10px;">
                <i class="fas fa-download"></i> Export Data
            </a>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="copyright">
                <p>&copy; 2025 UserPortal. Developed by 24CS074 -- Rudra Patel</p>
            </div>
        </div>
    </footer>
</body>
</html>