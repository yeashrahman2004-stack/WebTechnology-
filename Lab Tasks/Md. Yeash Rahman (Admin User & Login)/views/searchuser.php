<?php
include "../control/admin_auth_control.php";
$mydb->closeConn($conobj);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Users | CampusHub</title>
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
            <h1>Search Users</h1>

            <div class="profile">
                <label for="searchkey">Search by name:</label>
                <input type="text" id="searchkey" name="searchkey"
                       placeholder="Enter user's name"
                       oninput="loaddata()" autocomplete="off">

                <p id="searchMessage">Enter a name to search.</p>

                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Category</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="searchResult"></tbody>
                    </table>
                </div>

                <a class="button" href="manageusers.php">Manage Users</a>
            </div>
        </div>
    </div>

    <footer><p>&copy; 2026 CampusHub. All rights reserved.</p></footer>

    <script src="../js/searchuser.js"></script>
</body>
</html>
