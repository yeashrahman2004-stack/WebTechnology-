<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select User Category | CampusHub</title>
    <link rel="stylesheet" href="../css/selectuser.css">
</head>
<body>

    <header>
        <h1>CampusHub</h1>

        <nav>
            <a href="home.php">Home</a>
            <a href="login.php">Login</a>
        </nav>
    </header>

    <main>

        <div class="registration-box">

            <img src="../images/logo.webp" alt="CampusHub Logo" width="260">

            <h2>Select User Category</h2>

            <div class="user-options">

                <a href="AdminRegistration.php" class="user-option">
                    Admin
                </a>

                <button type="button" class="user-option" disabled>
                    Student
                </button>

                <button type="button" class="user-option" disabled>
                    Event Coordinator
                </button>

                <button type="button" class="user-option" disabled>
                    Club Executive
                </button>

            </div>

            <p>Already have an account? <a href="login.php">Login</a></p>

        </div>

    </main>

</body>
</html>
