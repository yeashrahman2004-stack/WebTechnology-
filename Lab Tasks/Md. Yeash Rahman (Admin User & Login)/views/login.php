<?php include "../control/login_control.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CampusHub</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>

    <center>
        <img src="../images/logo.webp" alt="CampusHub Logo" width="400">
        <br><br>

        <h4>Welcome!</h4>
        <h4>Please Login to Your Account</h4>
    </center>

    <form method="post" id="loginForm" novalidate>

        <center>

            <label for="username">Username or Email:</label>
            <br><br>

            <input type="text" id="username" name="username"
                   class="input-box"
                   placeholder="Enter your username or email"
                   value="<?php echo htmlspecialchars($username); ?>">

            <p class="error" id="usernameError"><?php echo $usernameError; ?></p>

            <br>

            <label for="password">Password:</label>
            <br><br>

            <input type="password" id="password" name="password"
                   class="input-box"
                   placeholder="Enter your password">

            <p class="error" id="passwordError"><?php echo $passwordError; ?></p>

            <br>


            <label for="userCategory">Select User Category:</label>
            <br><br>

            <select id="userCategory" name="userCategory" class="input-box">
            <option value="">-- Select Category --</option>
            <option value="Admin" <?php if ($userCategory == "Admin") echo "selected"; ?>>Admin</option>
            <option value="Event Coordinator" <?php if ($userCategory == "Event Coordinator") echo "selected"; ?>>Event Coordinator</option>
            <option value="Club Executive" <?php if ($userCategory == "Club Executive") echo "selected"; ?>>Club Executive</option>
            <option value="Student" <?php if ($userCategory == "Student") echo "selected"; ?>>Student</option>
            </select>

            <p class="error" id="categoryError"><?php echo $categoryError; ?></p>

            <br>

            <input type="checkbox" id="remember" name="remember"
            <?php if (isset($_COOKIE["remember_username"])) echo "checked"; ?>>
            <label for="remember">Remember Me</label>

        </center>

        <center>
            <button type="submit" id="login" name="submit" value="Login">Login</button>
        </center>

        <br>

        <center>
            <p id="loginMessage"></p>
            <p class="error"><?php echo htmlspecialchars($loginError); ?></p>
            <p style="color: green;"><?php echo htmlspecialchars($loginNotice); ?></p>

            <p>Forgot Your Password?</p>
            <a href="forgotpassword.php">Reset Password</a>

            <p>Don't Have an Account?</p>
            <a href="AdminRegistration.php">Admin Registration</a>
        </center>

    </form>

    <script src="../js/login.js"></script>

</body>
</html>

