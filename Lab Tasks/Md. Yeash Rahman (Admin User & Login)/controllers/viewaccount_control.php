<?php

include "../control/admin_auth_control.php";

$nameError = $emailError = $phoneError = $ageError = "";
$genderError = $deptError = $hasError = "";
$updateError = $updateMessage = "";

$name = $admin["name"];
$email = $admin["email"];
$phone = $admin["phone"];
$age = $admin["age"];
$gender = $admin["gender"];
$dept = $admin["department"];

if (isset($_SESSION["profileMessage"]))
{
    $updateMessage = $_SESSION["profileMessage"];
    unset($_SESSION["profileMessage"]);
}

if (isset($_POST["update"]))
{
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $age = trim($_POST["age"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $dept = $_POST["dept"] ?? "";

    if (!isset($_POST["csrf_token"]) ||
        !is_string($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]))
    {
        $updateError = "Invalid request. Please reload the page.";
        $hasError = 1;
    }

    if (empty($name))
    {
        $nameError = "Name is required.";
        $hasError = 1;
    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $name) || strlen($name) > 100)
    {
        $nameError = "Name must contain only English letters and spaces (maximum 100 characters).";
        $hasError = 1;
    }

    if (empty($email))
    {
        $emailError = "Email is required.";
        $hasError = 1;
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100)
    {
        $emailError = "Invalid email format or length.";
        $hasError = 1;
    }

    if (empty($phone))
    {
        $phoneError = "Phone number is required.";
        $hasError = 1;
    }
    elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone))
    {
        $phoneError = "Enter a valid 11 digit Bangladesh phone number.";
        $hasError = 1;
    }

    if (empty($age) || !ctype_digit($age) || $age < 18 || $age > 60)
    {
        $ageError = "Age must be an integer between 18 and 60.";
        $hasError = 1;
    }

    if (!in_array($gender, ["Male", "Female"], true))
    {
        $genderError = "Please select a valid gender.";
        $hasError = 1;
    }

    if (!in_array($dept, ["CSE", "EEE", "BBA", "LAW"], true))
    {
        $deptError = "Please select a valid department.";
        $hasError = 1;
    }

    if (empty($hasError))
    {
        $result = $mydb->checkEmailByID($conobj, $email, $admin["id"]);

        if ($result->num_rows > 0)
        {
            $emailError = "This email is already registered.";
        }
        else
        {
            $result = $mydb->updateUserByID(
                $conobj, $name, $email, $phone,
                $age, $gender, $dept, $admin["id"]
            );

            if ($result)
            {
                $_SESSION["name"] = $name;
                $_SESSION["email"] = $email;
                $_SESSION["profileMessage"] = "Profile updated successfully.";

                if (isset($_COOKIE["remember_username"]) &&
                    $_COOKIE["remember_username"] == $admin["email"])
                {
                    setcookie("remember_username", $email, time()+604800);
                }

                $mydb->closeConn($conobj);

                header("Location: ../view/viewaccount.php");
                exit();
            }
            else
            {
                $updateError = "Profile could not be updated.";
            }
        }
    }
}

$mydb->closeConn($conobj);

?>
