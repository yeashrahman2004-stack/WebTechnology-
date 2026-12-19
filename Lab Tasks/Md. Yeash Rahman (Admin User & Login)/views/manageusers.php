<?php include "../control/manageusers_control.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users | CampusHub</title>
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
            <h1>Manage Users</h1>

            <div class="profile">
                <h2>Registered Users</h2>

                <p class="success"><?php echo htmlspecialchars($message); ?></p>
                <p class="error"><?php echo htmlspecialchars($actionError); ?></p>

                <div class="table-box">
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                        <?php
                        if ($users && $users->num_rows > 0)
                        {
                            while ($row = $users->fetch_assoc())
                            {
                        ?>

                        <tr>
                            <td><?php echo $row["id"]; ?></td>
                            <td><?php echo htmlspecialchars($row["name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["email"]); ?></td>
                            <td><?php echo htmlspecialchars($row["userCategory"]); ?></td>
                            <td><?php echo htmlspecialchars($row["status"]); ?></td>
                            <td>
                                <?php
                                if ($row["id"] == $admin["id"])
                                {
                                    echo "Current Account";
                                }
                                elseif ($row["userCategory"] == "Admin" &&
                                        $row["status"] == "Approved")
                                {
                                    echo "Protected Admin";
                                }
                                else
                                {
                                ?>

                                <form method="post">
                                    <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                                    <?php
                                    if ($row["userCategory"] == "Admin" &&
                                        $row["status"] == "Pending")
                                    {
                                    ?>
                                    <button class="approve" type="submit" name="approve" value="Approve">Approve</button>
                                    <?php } ?>

                                    <button class="delete" type="submit" name="delete" value="Delete"
                                            onclick="return confirm('Delete this user permanently?');">
                                        Delete
                                    </button>
                                </form>

                                <?php } ?>
                            </td>
                        </tr>

                        <?php
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="6">No users found.</td></tr>';
                        }
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <footer><p>&copy; 2026 CampusHub. All rights reserved.</p></footer>
</body>
</html>
