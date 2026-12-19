<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coordinator Dashboard</title>
    <link rel="stylesheet" href="../CSS/coordinatorDashboard.css">
    <link rel="stylesheet" href="../CSS/createEvent.css">
</head>

<body onload="loaddata()">

    <div class="dashboard">

        <!-- Sidebar -->
        <aside class="sidebar">

            <div class="logo">
                <h2>Campus<span>Hub</span></h2>
                <p>Coordinator Panel</p>
            </div>

            <nav>
                <a href="coordinatorDashboard.php">Dashboard</a>
                <a href="createEvent.php">Create Event</a>
                <a href="manageEvent.php"class="active">Manage Events</a>
            </nav>
        </aside>
    <main>
         <!-- Recent Events -->
        
                <div class="events-section">

                    <div class="section-bar">
                        <h2>All Events</h2>
                    </div> <br>
                    <div class="section-bars">
                        <input type="text" placeholder="Search.." id="searchkey">
                        <input type="submit" onclick="loaddata()">
                    </div>

                    <div id="eventresult" class="event-container"> </div>

                </div>
                
    </main>

      <script src="../JS/events.js"></script>

    </div>

</body>
</html>
