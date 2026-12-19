<?php include "../control/viewaccount_control.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile | CampusHub</title>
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
            <h1>My Profile</h1>

            <form class="profile" method="post" novalidate>
                <h2>Personal Information</h2>
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                <p class="success"><?php echo htmlspecialchars($updateMessage); ?></p>
                <p class="error"><?php echo htmlspecialchars($updateError); ?></p>

                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
                <p class="error"><?php echo $nameError; ?></p>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                <p class="error"><?php echo $emailError; ?></p>

                <label for="phone">Phone:</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                <p class="error"><?php echo $phoneError; ?></p>

                <label for="age">Age:</label>
                <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($age); ?>">
                <p class="error"><?php echo $ageError; ?></p>

                <label for="gender">Gender:</label>
                <select id="gender" name="gender">
                    <option value="">Select Gender</option>
                    <option value="Male" <?php if ($gender == "Male") echo "selected"; ?>>Male</option>
                    <option value="Female" <?php if ($gender == "Female") echo "selected"; ?>>Female</option>
                </select>
                <p class="error"><?php echo $genderError; ?></p>

                <label for="dept">Department:</label>
                <select id="dept" name="dept">
                    <option value="">Select Department</option>
                    <option value="CSE" <?php if ($dept == "CSE") echo "selected"; ?>>CSE</option>
                    <option value="EEE" <?php if ($dept == "EEE") echo "selected"; ?>>EEE</option>
                    <option value="BBA" <?php if ($dept == "BBA") echo "selected"; ?>>BBA</option>
                    <option value="LAW" <?php if ($dept == "LAW") echo "selected"; ?>>LAW</option>
                </select>
                <p class="error"><?php echo $deptError; ?></p>

                <div class="account-info">
                    <p>University ID: <?php echo htmlspecialchars($admin["uni_id"]); ?></p>
                    <p>Admin ID: <?php echo htmlspecialchars($admin["admin_id"]); ?></p>
                    <p>Role: <?php echo htmlspecialchars($admin["role"]); ?></p>
                    <p>Category: <?php echo htmlspecialchars($admin["userCategory"]); ?></p>
                    <p>Status: <?php echo htmlspecialchars($admin["status"]); ?></p>
                </div>

                <button type="submit" name="update" value="Update">Update Profile</button>
                <a class="button secondary" href="admin_dashboard.php">Cancel</a>
            </form>
        </div>
    </div>

    <footer><p>&copy; 2026 CampusHub. All rights reserved.</p></footer>
</body>
</html>
