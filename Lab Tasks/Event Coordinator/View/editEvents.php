<?php
include "../Control/editEvent_control.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event</title>
    <link rel="stylesheet" href="../CSS/coordinatorDashboard.css">
    <link rel="stylesheet" href="../CSS/createEvent.css">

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

            <?php if (!empty($event)) { ?>
                <form action="" method="post">

                    <fieldset>
                        <legend>Update Event Information</legend>
                        <label for="title">Event Title:</label><br>
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($event['title']); ?>"> <br>

                        <label for="description">Event Description:</label><br>
                        <textarea id="description" name="description"
                            rows="5"><?php echo htmlspecialchars($event['description']); ?></textarea> <br>

                        <label for="date">Event Date:</label><br>
                        <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($event['date']); ?>"><br>

                        <label for="club">Department:</label><br>
                        <select id="club" name="club">
                            <option value="aiub_computer_club" <?php if ($event['club'] == "aiub_computer_club")
                                echo "selected"; ?>>
                                AIUB Computer Club
                            </option>
                            <option value="english_club" <?php if ($event['club'] == "english_club")
                                echo "selected"; ?>>
                                English Club
                            </option>
                            <option value="aiub_performing_arts_club" <?php if ($event['club'] == "aiub_performing_arts_club")
                                echo "selected"; ?>>
                                AIUB Performing Arts Club
                            </option>
                            <option value="aiub_photography_club" <?php if ($event['club'] == "aiub_photography_club")
                                echo "selected"; ?>>
                                AIUB Photography Club
                            </option>
                            <option value="aiub_social_welfare_club" <?php if ($event['club'] == "aiub_social_welfare_club")
                                echo "selected"; ?>>
                                AIUB Social Welfare Club
                            </option>
                            <option value="aiub_debate_club" <?php if ($event['club'] == "aiub_debate_club")
                                echo "selected"; ?>>
                                AIUB Debate Club
                            </option>
                            <option value="aiub_business_club" <?php if ($event['club'] == "aiub_business_club")
                                echo "selected"; ?>>
                                AIUB Business Club
                            </option>
                        </select><br>

                        <label for="status">Event Status:</label><br>
                        <select id="status" name="status">
                            <option value="upcoming" <?php if ($event['status'] == "upcoming")
                                echo "selected"; ?>>
                                Upcoming
                            </option>
                            <option value="ongoing" <?php if ($event['status'] == "ongoing")
                                echo "selected"; ?>>
                                Ongoing
                            </option>
                            <option value="completed" <?php if ($event['status'] == "completed")
                                echo "selected"; ?>>
                                Completed
                            </option>
                        </select>
                    </fieldset>

                    <!-- Store the original title -->
                    <input type="hidden" name="oldTitle" value="<?php echo htmlspecialchars($event['title']); ?>">

                    <button type="submit" name="update">
                        Update Event
                    </button>

                    <p><?php echo $updateMessage; ?></p>

                </form>

            <?php } else { ?>

                <h2>Event not found!</h2>

            <?php } ?>

        </main>

    </div>

</body>

</html>