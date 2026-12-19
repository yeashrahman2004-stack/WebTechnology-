<?php include "../control/admin_dashboard_control.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | CampusHub</title>
    <link rel="stylesheet" href="../css/admin_dashboard.css">
</head>
<body>
    <header>
        <h1>CampusHub</h1>
        <p>Admin Management System</p>
    </header>

    <div class="dashboard">
        <div class="sidebar">
            <img src="../images/admin.webp" width="100" alt="Admin">
            <h3>Admin Panel</h3>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="viewaccount.php">My Profile</a>
            <a href="manageusers.php">Manage Users</a>
            <a href="searchuser.php">Search Users</a>
            <a href="changepassword.php">Password &amp; Recovery</a>
            <a href="home.php">Home Page</a>
            <a href="../control/logout_control.php">Logout</a>
        </div>

        <div class="main-content">
            <h1>Admin Dashboard</h1>
            <h3>Welcome, <?php echo htmlspecialchars($admin["name"]); ?></h3>

            <div class="cards">
                <div class="card">
                    <h3>Total Users</h3>
                    <h1><?php echo $totalUsers; ?></h1>
                </div>
                <div class="card">
                    <h3>Total Admins</h3>
                    <h1><?php echo $totalAdmins; ?></h1>
                </div>
                <div class="card">
                    <h3>Total Students</h3>
                    <h1><?php echo $totalStudents; ?></h1>
                </div>
                <div class="card">
                    <h3>Club Executives</h3>
                    <h1><?php echo $totalExecutives; ?></h1>
                </div>
                <div class="card">
                    <h3>Event Coordinators</h3>
                    <h1><?php echo $totalCoordinators; ?></h1>
                </div>
                <div class="card">
                    <h3>Pending Admins</h3>
                    <h1><?php echo $pendingAdmins; ?></h1>
                </div>
            </div>

            <div class="profile" id="profile">
                <h2>My Profile</h2>
                <p>Name: <?php echo htmlspecialchars($admin["name"]); ?></p>
                <p>Email: <?php echo htmlspecialchars($admin["email"]); ?></p>
                <p>User Category: <?php echo htmlspecialchars($admin["userCategory"]); ?></p>
                <p>Status: <?php echo htmlspecialchars($admin["status"]); ?></p>
                <a class="button" href="viewaccount.php">View / Edit Profile</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 CampusHub. All rights reserved.</p>
    </footer>
</body>
</html>
