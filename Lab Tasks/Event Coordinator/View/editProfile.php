
<?php
include "../Control/editProfile_control.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Profile</title>
    <link rel="stylesheet" href="../CSS/coordinatorRegistration.css">
    <link rel="stylesheet" href="../CSS/coordinatorDashboard.css">
</head>

<body>

<div class="dashboard">
    <aside class="sidebar">
        <div class="logo">
            <h2>Campus<span>Hub</span></h2>
            <p>Coordinator Panel</p>
        </div>

        <nav>
            <a href="coordinatorDashboard.php">Dashboard</a>
            <a href="createEvent.php">Create Event</a>
            <a href="manageEvent.php">Manage Events</a>
        </nav>

    </aside>

    <main>
        <p><?php echo $updateMessage; ?></p>
        <form action="" method="post" novalidate>

            <input type="hidden" name="id"value="<?php echo $user['id'] ?? ''; ?>">

            <fieldset>

                <legend>Personal and University Information</legend>
                <label for="fullName">Full Name:</label><br>
                <input type="text" id="fullName" name="fullName"value="<?php echo htmlspecialchars($user['fullname'] ?? ''); ?>">

                <label for="studentId">Student ID:</label><br>
                <input type="text" id="studentId" name="studentId"value="<?php echo htmlspecialchars($user['studentid'] ?? ''); ?>">

                <label for="email">University Email:</label><br>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">

                <label for="phone">Phone Number:</label><br>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">

                <label for="department">Department:</label><br>
                <select id="department" name="department">
                    <option value="cse" <?php if (($user['department'] ?? '') == 'cse') echo 'selected'; ?>>CSE</option>
                    <option value="eee" <?php if (($user['department'] ?? '') == 'eee') echo 'selected'; ?>>EEE</option>
                    <option value="bba" <?php if (($user['department'] ?? '') == 'bba') echo 'selected'; ?>>BBA</option>
                    <option value="architecture" <?php if (($user['department'] ?? '') == 'architecture') echo 'selected'; ?>>Architecture</option>
                    <option value="english" <?php if (($user['department'] ?? '') == 'english') echo 'selected'; ?>>English</option>
                </select>

                <label for="club">Club:</label><br>
                <select id="club" name="club">
                    <option value="aiub_computer_club" <?php if (($user['club'] ?? '') == 'aiub_computer_club') echo 'selected'; ?>>AIUB Computer Club</option>
                    <option value="english_club" <?php if (($user['club'] ?? '') == 'english_club') echo 'selected'; ?>>English Club</option>
                    <option value="aiub_performing_arts_club" <?php if (($user['club'] ?? '') == 'aiub_performing_arts_club') echo 'selected'; ?>>AIUB Performing Arts Club</option>
                    <option value="aiub_photography_club" <?php if (($user['club'] ?? '') == 'aiub_photography_club') echo 'selected'; ?>>AIUB Photography Club</option>
                    <option value="aiub_social_welfare_club" <?php if (($user['club'] ?? '') == 'aiub_social_welfare_club') echo 'selected'; ?>>AIUB Social Welfare Club</option>
                    <option value="aiub_debate_club" <?php if (($user['club'] ?? '') == 'aiub_debate_club') echo 'selected'; ?>>AIUB Debate Club</option>
                    <option value="aiub_business_club" <?php if (($user['club'] ?? '') == 'aiub_business_club') echo 'selected'; ?>>AIUB Business Club</option>
                </select>

                <label for="position">Role:</label><br>
                <select id="position" name="position">
                    <option value="event-coordinator" <?php if (($user['role'] ?? '') == 'event-coordinator') echo 'selected'; ?>>Event Coordinator</option>
                    <option value="assistant-coordinator" <?php if (($user['role'] ?? '') == 'assistant-coordinator') echo 'selected'; ?>>Assistant Event Coordinator</option>
                    <option value="event-manager" <?php if (($user['role'] ?? '') == 'event-manager') echo 'selected'; ?>>Event Manager</option>
                </select>

                <label for="password">New Password:</label><br>
                <input type="password" id="password" name="password">
            </fieldset> 

            <button type="submit" name="update">
                Update Information
            </button>

        </form>

    </main>

</div>

</body>
</html>
