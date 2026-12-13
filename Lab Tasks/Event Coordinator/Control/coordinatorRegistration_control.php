<?php
$nameError=$studentIdError=$emailError=$phoneError=$departmentError=
$organizationError=$positionError=$passwordError=$confirmPasswordError=$confirmInfoError=$hasError="";

if(isset($_POST["submit"])){
    $fullName=trim($_POST["fullName"] ?? "");
    $ID=trim($_POST["studentId"] ?? "");
    $email=trim($_POST["email"] ?? "");
    $phone= trim($_POST["phone"] ?? "");
    $department=$_POST["department"] ?? "";
    $organization=trim($_POST["organization"] ?? "");
    $position=$_POST["position"] ?? "";
    $password=$_POST["password"] ?? "";
    $confirmPassword=$_POST["confirmPassword"] ?? "";

    /*name validation */

    if(empty($fullName)){
        $nameError="Please enter a name!";
        $hasError=1;
    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $fullName)) {
       $nameError = "Name must contain only letters and spaces.";
       $hasError=1;
    }
    
    /*ID validation */

     if(empty($ID)){
        $studentIdError="Please enter a ID";
        $hasError=1;
    }
    elseif(!preg_match("/^\d{2}-\d{5}-\d$/",$ID)){
        $studentIdError = "The student must be in this format XX-XXXXX-X";
        $hasError=1;
    }

    /*email validation */

     if(empty($email)){
        $emailError="Please enter an email";
        $hasError=1;
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format.";
        $hasError=1;
    }

    /*phone validation */

     if(empty($phone)){
        $phoneError="Please enter phone number";
        $hasError=1;
    }
    elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
        $phoneError = "Phone number must contain exactly 11 digits.";
        $hasError=1;
    }

    /*department validation */

     if(empty($department)){
        $departmentError="Please select a department";
        $hasError=1;
    }
    elseif (!in_array($department, ["cse", "eee", "bba", "architecture","english"], true)) {
        $departmentError = "Invalid department selection.";
        $hasError=1;
    }

    /*organization validation */

     if(empty($organization)){
        $organizationError="Please select an organization";
        $hasError=1;
    }
   

    /*role validation */

     if(empty($position)){
        $positionError="Please select your role";
        $hasError=1;
    }
     elseif (!in_array($position, ["event-coordinator", "assistant-coordinator", "event-manager"], true)) {
        $positionError = "Invalid department selection.";
        $hasError=1;
    }
    
    /*password validation */

     if(empty($password)){
        $passwordError="Please enter your password";
        $hasError=1;
    }
    elseif (strlen($password) < 8) {
        $passwordError = "Password must contain at least 8 characters.";
        $hasError=1;
    }

    /* Confirm password validation */
    if(empty($confirmPassword)){
        $confirmPasswordError="Please confirm your password.";
        $hasError=1;
    }
    elseif(strcmp($password, $confirmPassword) !== 0){
    $confirmPasswordError = "Passwords do not match.";
    $hasError = 1;
    }
    /*confirminfo checkbox */

    if(empty($_POST["confirmInfo"])){
    $confirmInfoError = "Please click the confirm option.";
    $hasError = 1;
    }


    if(empty($hasError)){
        header("Location: ../view/submitted.php");
    }


}


?>