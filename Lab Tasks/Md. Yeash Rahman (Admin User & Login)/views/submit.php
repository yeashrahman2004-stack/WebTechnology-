<?php
$form = $_GET["form"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submitted</title>
</head>
<body>

    <h2>Submitted</h2>

    <?php
    if ($form == "admin") {
        echo "<p>Admin Registration Successful! Waiting for approval.</p>";
    } elseif ($form == "login") {
        echo "<p>Login Validation Successful!</p>";
    } else {
        echo "<p>Form submitted successfully.</p>";
    }
    ?>

    <a href="login.php">Back to Login</a>

</body>
</html>