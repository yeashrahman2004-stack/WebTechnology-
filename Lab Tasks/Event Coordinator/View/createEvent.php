<?php 
include "../Control/createEvent_control.php" ; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coordinator Dashboard</title>
    <link rel="stylesheet" href="../CSS/coordinatorDashboard.css">
    <link rel="stylesheet" href="../CSS/createEvent.css">
</head>

<body>

    <div class="dashboard">

        <!-- Sidebar -->
        <aside class="sidebar">

            <div class="logo">
                <h2>Campus<span>Hub</span></h2>
                <p>Coordinator Panel</p>
            </div>

            <nav>
                <a href="coordinatorDashboard.php">Dashboard</a>
                <a href="createEvent.php" class="active">Create Event</a>
                <a href="manageEvent.php">Manage Events</a>
            </nav>
        </aside>
    <main>
        <form action="" method="post" novalidate>

            <fieldset>
                <legend>Event Information</legend>

                <label for="title">Event Title:</label><br>
                <input type="text" id="title" name="title"><span><p><?php echo $titleError; ?></p></span>
                
                <label for="description">Event Description:</label><br>
                <textarea id="description" name="description" rows="5"></textarea><span><p><?php echo $descriptionError; ?></p></span>

                <label for="date">Event Date:</label><br>
                <input type="date" id="date" name="date"><span><p><?php echo $dateError; ?></p></span>

                <label for="club">club:</label><br>
                    <select id="club" name="club">
                        <option value="">Select club</option>
                        <option value="aiub_computer_club">AIUB Computer Club</option>
                        <option value="english_club">English club</option>
                        <option value="aiub_performing_arts_club">AIUB Performing Arts Club</option>
                        <option value="aiub_photography_club">AIUB Photography Club</option>
                        <option value="aiub_social_welfare_club">AIUB Social Welfare Club</option>
                        <option value="aiub_debate_club">AIUB Debate Club</option>
                        <option value="aiub_business_club">AIUB Business Club</option>
            
                    </select><span><p><?php echo $clubError; ?></p></span>

                <label for="status">Event Status:</label><br>
                <select id="status" name="status">
                    <option value="">Select Status</option>
                    <option value="upcoming">Upcoming</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="completed">Completed</option>
                </select><span><p><?php echo $statusError; ?></p></span>

            </fieldset>

            <button type="submit" name="submit">Create Event</button>
            <button type="reset">Clear Form</button>

        </form>
    </main>

      

    </div>

</body>
</html>
