<?php include "../control/AdminRegistration_control.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Registration Form</title>
    <link rel="stylesheet" href="../css/AdminRegistration.css">
</head>
<body>

    <header>
        <center>
            <img src="../images/admin.webp" alt="Admin Profile" width="150">
        </center>

        <h1>Admin Information</h1>
    </header>

    <form method="post" class="form-box" id="adminForm" novalidate>

        <fieldset>
            <legend>Personal Information</legend>

            <label for="name">Name:</label><br>
            <input type="text" name="name" id="name"
                   placeholder="Enter your Name"
                   value="<?php echo htmlspecialchars($name); ?>">
            <p class="error" id="nameError"><?php echo $nameError; ?></p>
            <br>

            <label for="email">Email:</label><br>
            <input type="text" name="email" id="email"
                   placeholder="Enter your Email"
                   value="<?php echo htmlspecialchars($email); ?>">
            <p class="error" id="emailError"><?php echo $emailError; ?></p>
            <br>

            <label for="phone">Phone:</label><br>
            <input type="tel" name="phone" id="phone"
                   placeholder="Enter your Phone Number"
                   value="<?php echo htmlspecialchars($phone); ?>">
            <p class="error" id="phoneError"><?php echo $phoneError; ?></p>
            <br>

            <label for="age">Age:</label><br>
            <input type="number" name="age" id="age"
                   placeholder="Enter your Age"
                   value="<?php echo htmlspecialchars($age); ?>">
            <p class="error" id="ageError"><?php echo $ageError; ?></p>
            <br>

            <label>Gender:</label>

            <input type="radio" name="gender" id="male" value="Male"
                   <?php if ($gender == "Male") echo "checked"; ?>>
            <label for="male">Male</label>

            <input type="radio" name="gender" id="female" value="Female"
                   <?php if ($gender == "Female") echo "checked"; ?>>
            <label for="female">Female</label>

            <p class="error" id="genderError"><?php echo $genderError; ?></p>

        </fieldset>

        <br>

        <fieldset>
            <legend>University Information</legend>
            <br>

            <label for="uni_id">University ID:</label><br>
            <input type="text" name="uni_id" id="uni_id"
                   placeholder="Enter your 4 digit university id"
                   value="<?php echo htmlspecialchars($uni_id); ?>">
            <p class="error" id="uniIdError"><?php echo $uniIdError; ?></p>
            <br>

            <label for="dept">Department:</label>

            <select name="dept" id="dept">
                <option value="">Select</option>
                <option value="CSE" <?php if ($dept == "CSE") echo "selected"; ?>>CSE</option>
                <option value="EEE" <?php if ($dept == "EEE") echo "selected"; ?>>EEE</option>
                <option value="BBA" <?php if ($dept == "BBA") echo "selected"; ?>>BBA</option>
                <option value="LAW" <?php if ($dept == "LAW") echo "selected"; ?>>LAW</option>
            </select>
            <p class="error" id="deptError"><?php echo $deptError; ?></p>

            <br>

            <label for="role">Role:</label>

            <select name="role" id="role">
                <option value="">Select</option>
                <option value="Student" <?php if ($role == "Student") echo "selected"; ?>>Student</option>
                <option value="Faculty" <?php if ($role == "Faculty") echo "selected"; ?>>Faculty</option>
                <option value="Authority" <?php if ($role == "Authority") echo "selected"; ?>>Authority</option>
            </select>
            <p class="error" id="roleError"><?php echo $roleError; ?></p>

            <br>

        </fieldset>

        <br>

        <fieldset>
            <legend>Account Information</legend>
            <br>

            <label for="password">Password:</label><br>
            <input type="password" name="password" id="password"
                   placeholder="Minimum 6 Characters">
            <p class="error" id="passwordError"><?php echo $passwordError; ?></p>
            <br>

            <label for="confirm_password">Confirm Password:</label><br>
            <input type="password" name="confirm_password" id="confirm_password"
                   placeholder="Re-enter password">
            <p class="error" id="confirmPasswordError"><?php echo $confirmPasswordError; ?></p>
            <br>

        </fieldset>

        <br>

        <fieldset>
            <legend>Admin Verification</legend>
            <br>

            <label for="admin_id">Admin ID:</label><br>
            <input type="text" name="admin_id" id="admin_id"
                   placeholder="Enter your 4 digit admin id"
                   value="<?php echo htmlspecialchars($admin_id); ?>">
            <p class="error" id="adminIdError"><?php echo $adminIdError; ?></p>
            <br>

            <input type="checkbox" id="terms" name="terms"
                   <?php if (isset($_POST["terms"])) echo "checked"; ?>>
            <label for="terms">I Accept Terms and Conditions</label>
            <p class="error" id="termsError"><?php echo $termsError; ?></p>

            <br>

        </fieldset>

        <br>

        <center>
            <button type="submit" id="submit" name="submit" value="Register">Submit</button>
            <button type="reset" id="reset">Reset</button>
            <p id="formMessage"></p>
            <p class="error"><?php echo $registrationError; ?></p>
        </center>

    </form>

    <script src="../js/AdminRegistration.js"></script>

</body>
</html>
