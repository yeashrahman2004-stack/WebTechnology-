<?php include "../control/forgotpassword_control.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password | CampusHub</title>
    <link rel="stylesheet" href="../css/admin_dashboard.css">
</head>
<body>
    <header>
        <h1>CampusHub</h1>
        <p>Admin Password Recovery</p>
    </header>

    <div class="main-content" style="max-width: 650px; margin: 0 auto;">
        <form method="post" class="profile" novalidate>

            <img src="../images/logo.webp" width="200" alt="CampusHub">
            <h2>Reset Password</h2>

            <p>Enter your registered Admin email address and the recovery password you previously set.</p>
            <p class="error"><?php echo htmlspecialchars($resetError); ?></p>

            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

            <label for="email">Registered Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <br><br>

            <label for="recovery_password">Recovery Password:</label>
            <input type="password" id="recovery_password" name="recovery_password" autocomplete="off">
            <br><br>

            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" autocomplete="new-password" placeholder="At least 8 characters">
            <br><br>

            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password">
            <br><br>

            <button type="submit" name="reset" value="Reset">Reset Password</button>
            <a class="button secondary" href="login.php">Back to Login</a>
        </form>
    </div>
</body>
</html>
