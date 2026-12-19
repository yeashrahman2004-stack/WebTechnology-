

<?php
include "../model/db.php";

$registrationError = "";

$nameError = $emailError = $phoneError = $ageError = "";
$genderError = $uniIdError = $deptError = $roleError = "";
$passwordError = $confirmPasswordError = $adminIdError = "";
$termsError = $hasError = "";

$name = $email = $phone = $age = $gender = "";
$uni_id = $dept = $role = "";
$password = $confirm_password = $admin_id = "";

if (isset($_POST["submit"])) {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $age = trim($_POST["age"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $uni_id = trim($_POST["uni_id"] ?? "");
    $dept = $_POST["dept"] ?? "";
    $role = $_POST["role"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $admin_id = trim($_POST["admin_id"] ?? "");

    // Name Validation
    if (empty($name)) {
        $nameError = "Name is required.";
        $hasError = 1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $nameError = "Name must contain only English letters and spaces.";
        $hasError = 1;
    }

    // Email Validation
    if (empty($email)) {
        $emailError = "Email is required.";
        $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format.";
        $hasError = 1;
    }

    // Phone Validation
    if (empty($phone)) {
        $phoneError = "Phone number is required.";
        $hasError = 1;
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $phoneError = "Enter a valid 11 digit Bangladesh phone number.";
        $hasError = 1;
    }

    // Age Validation
    if (empty($age)) {
        $ageError = "Age is required.";
        $hasError = 1;
    } elseif (!is_numeric($age) || $age < 18 || $age > 60) {
        $ageError = "Age must be a number between 18 and 60.";
        $hasError = 1;
    }

    // Gender Validation
    if (empty($gender)) {
        $genderError = "Please select your gender.";
        $hasError = 1;
    } elseif (!in_array($gender, ["Male", "Female"], true)) {
        $genderError = "Invalid gender selection.";
        $hasError = 1;
    }

    // University ID Validation
    if (empty($uni_id)) {
        $uniIdError = "University ID is required.";
        $hasError = 1;
    } elseif (!preg_match("/^[0-9]{4}$/", $uni_id)) {
        $uniIdError = "University ID must contain exactly 4 digits.";
        $hasError = 1;
    }

    // Department Validation
    if (empty($dept)) {
        $deptError = "Please select your department.";
        $hasError = 1;
    } elseif (!in_array($dept, ["CSE", "EEE", "BBA", "LAW"], true)) {
        $deptError = "Invalid department selection.";
        $hasError = 1;
    }

    // Role Validation
    if (empty($role)) {
        $roleError = "Please select your role.";
        $hasError = 1;
    } elseif (!in_array($role, ["Student", "Faculty", "Authority"], true)) {
        $roleError = "Invalid role selection.";
        $hasError = 1;
    }

    // Password Validation
    if (empty($password)) {
        $passwordError = "Password is required.";
        $hasError = 1;
    } elseif (!preg_match("/^[0-9@#]+$/", $password)) {
        $passwordError = "Password can contain only numbers, @ and #.";
        $hasError = 1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must be at least 6 characters.";
        $hasError = 1;
    }

    // Confirm Password Validation
    if (empty($confirm_password)) {
        $confirmPasswordError = "Please confirm your password.";
        $hasError = 1;
    } elseif (strcmp($password, $confirm_password) != 0) {
        $confirmPasswordError = "Passwords do not match.";
        $hasError = 1;
    }

    // Admin ID Validation
    if (empty($admin_id)) {
        $adminIdError = "Admin ID is required.";
        $hasError = 1;
    } elseif (!preg_match("/^[0-9]{4}$/", $admin_id)) {
        $adminIdError = "Admin ID must contain exactly 4 digits.";
        $hasError = 1;
    }

    // Terms and Conditions Validation
    if (!isset($_POST["terms"])) {
        $termsError = "Please accept Terms and Conditions.";
        $hasError = 1;
    }

    if (empty($hasError)) {

    $mydb = new mydb();
    $conobj = $mydb->openConn();

    $result = $mydb->checkDuplicateUser(
        $conobj, $email, $uni_id, $admin_id
    );

    if ($result->num_rows > 0) {

        $registrationError =
            "Email, University ID or Admin ID already exists.";

    } else {

        $result = $mydb->insertUser(
            $conobj,
            $name,
            $email,
            $phone,
            $age,
            $gender,
            $uni_id,
            $dept,
            $role,
            password_hash($password, PASSWORD_DEFAULT),
            $admin_id
        );

        if ($result) {

            $mydb->closeConn($conobj);

            header("Location: ../view/submit.php?form=admin");
            exit();

        } else {

            $registrationError = "Registration failed.";
        }
    }

    $mydb->closeConn($conobj);
}
}
?>
