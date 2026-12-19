<?php
require_once "../model/db.php";
session_start();

$nameError=$studentIdError=$emailError=$phoneError=$departmentError=
$clubError=$positionError=$passwordError=$confirmPasswordError=$confirmInfoError=$hasError="";

if(isset($_POST["submit"])){
    $fullName=trim($_POST["fullName"] ?? "");
    $ID=trim($_POST["studentId"] ?? "");
    $email=trim($_POST["email"] ?? "");
    $phone= trim($_POST["phone"] ?? "");
    $department=$_POST["department"] ?? "";
    $club=trim($_POST["club"] ?? "");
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
    elseif(!preg_match("/^\d{2}-\d{5}-\d{1}$/",$ID)){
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
    elseif(!ctype_digit($phone)){
    $phoneError = "Phone number must contain only digits.";
    $hasError = 1;
    }
    elseif(strlen($phone) != 11){
    $phoneError = "Phone number must contain exactly 11 digits.";
    $hasError = 1;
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

    if(empty($club)){
        $clubError="Please select a department";
        $hasError=1;
    }
    elseif (!in_array($club, ["aiub_computer_club", "aiub_performing_arts_club", "aiub_photography_club", "aiub_social_welfare_club", "aiub_debate_club", "aiub_business_club","english_club"], true)) {
        $clubError = "Invalid department selection.";
        $hasError=1;
    }
   

    /*role validation */

     if(empty($position)){
        $positionError="Please select your role";
        $hasError=1;
    }
     elseif (!in_array($position, ["event-coordinator", "assistant-coordinator", "event-manager"], true)) {
        $positionError = "Invalid role selection.";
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

    $mydb = new mydb();
    $connobj= $mydb->openConn();
   if( $mydb->insertUser($connobj, "users", $fullName,$ID,$email,
    $phone, $department,$club,$position, password_hash($password, PASSWORD_DEFAULT),))
    {
        $mydb->closeConn($connobj);
    header("Location: ../view/login.php");
    exit();
    }
    else{
       echo $connobj->error;
    }

      
    } 
}


?>