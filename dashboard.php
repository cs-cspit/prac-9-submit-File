<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | UserPortal</title>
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
                        <li><a href="view_users.php">View Users</a></li>
                        <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <h1 class="section-title">User Analytics Dashboard</h1>
        
        <div class="stats">
            <div class="stat-item">
                <span class="stat-number" id="totalUsers">0</span>
                <span class="stat-label">Total Registrations</span>
            </div>
            <div class="stat-item">
                <span class="stat-number" id="todayReg">0</span>
                <span class="stat-label">Today's Registrations</span>
            </div>
            <div class="stat-item">
                <span class="stat-number" id="avgAge">0</span>
                <span class="stat-label">Average Age</span>
            </div>
        </div>

        <div class="row">
            <div class="col-2">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-pie"></i> Gender Distribution</h3>
                    </div>
                    <div class="card-body">
                        <div id="genderChart" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                            <p>Chart will be displayed here</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-2">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-bar"></i> Country Distribution</h3>
                    </div>
                    <div class="card-body">
                        <div id="countryChart" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                            <p>Chart will be displayed here</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top: 2rem;">
            <div class="card-header">
                <h3><i class="fas fa-list"></i> Recent Registrations</h3>
            </div>
            <div class="card-body">
                <div id="recentUsers">
                    <p>Recent registrations will be listed here</p>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="copyright">
                <p>&copy; 2023 UserPortal. Developed by 24CS073_Patel Princekumar</p>
            </div>
        </div>
    </footer>

    <script>
        // Mock data for dashboard
        document.getElementById('totalUsers').textContent = '47';
        document.getElementById('todayReg').textContent = '3';
        document.getElementById('avgAge').textContent = '28';
    </script>
</body>
</html>