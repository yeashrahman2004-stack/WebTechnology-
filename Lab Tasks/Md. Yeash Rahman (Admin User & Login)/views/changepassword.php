<?php include "../control/changepassword_control.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Password &amp; Recovery | CampusHub</title>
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
            <h1>Password &amp; Recovery</h1>

            <p class="error"><?php echo htmlspecialchars($passwordError); ?></p>

            <form method="post" class="profile" style="margin-bottom: 20px;" novalidate>
                <h2>Change Password</h2>
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                <label for="current_password">Current Password:</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password">
                <br><br>

                <label for="new_password">New Password:</label>
                <input type="password" id="new_password" name="new_password" autocomplete="new-password" placeholder="At least 8 characters">
                <br><br>

                <label for="confirm_password">Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password">
                <br><br>

                <button type="submit" name="change" value="Change">Change Password</button>
            </form>

            <form method="post" class="profile" novalidate>
                <h2>Set Recovery Password</h2>
                <p>Choose a strong recovery password, different from your login password. Use at least 12 characters and keep it private.</p>
                <p>The recovery password can be used once. Changing or resetting your login password clears it, so you must set a new one.</p>

                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                <label for="recovery_current_password">Current Password:</label>
                <input type="password" id="recovery_current_password" name="current_password" autocomplete="current-password">
                <br><br>

                <label for="recovery_password">Recovery Password:</label>
                <input type="password" id="recovery_password" name="recovery_password" autocomplete="new-password" placeholder="At least 12 characters">
                <br><br>

                <label for="confirm_recovery">Confirm Recovery Password:</label>
                <input type="password" id="confirm_recovery" name="confirm_recovery" autocomplete="new-password">
                <br><br>

                <button type="submit" name="set_recovery" value="Save">Save Recovery Password</button>

                <p class="success"><?php echo htmlspecialchars($recoveryMessage); ?></p>

            </form>
        </div>
    </div>

    <footer><p>&copy; 2026 CampusHub. All rights reserved.</p></footer>
</body>
</html>
