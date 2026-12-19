<?php 
include"../Control/dashBorad_control.php";
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coordinator Dashboard</title>
    <link rel="stylesheet" href="../CSS/coordinatorDashboard.css">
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
                <a href="#" class="active">Dashboard</a>
                <a href="createEvent.php">Create Event</a>
                <a href="manageEvent.php">Manage Events</a>
                <a href="../Control/logout_control.php">Log out</a>
            </nav>
        </aside>


        <!-- Main Content -->
        <main class="main-content">

            <!-- Header -->
            <header class="topbar">

                <div>
                    <h2>Dashboard</h2>
                    <p>Welcome back to your coordinator panel!</p>
                </div>

                <div class="user-info">
                    <div class="avatar">
                        
                    </div>

                    <div>
                        <h4><?php echo htmlspecialchars($fullName); ?></h4>
                        <p>Event Coordinator</p>
                    </div>
                </div>

            </header>


            <!-- Statistics -->
            <section class="stats">

                <div class="stat-card">
                    <p>Total Events</p>
                    <h2><?php echo $totalEvents ;?></h2>
                    <span>Events organized</span>
                </div>

                <div class="stat-card">
                    <p>Upcoming Events</p>
                    <h2><?php echo $upcomingEvents; ?></h2>
                    <span>Events scheduled</span>
                </div>

                <div class="stat-card">
                    <p>Completed Events</p>
                    <h2><?php echo $completedEvents; ?></h2>
                    <span>Successfully completed</span>
                </div>

                <div class="stat-card">
                    <p>Ongoing Events</p>
                    <h2><?php echo $ongoingEvents; ?></h2>
                    <span>Ongoing events</span>
                </div>

            </section>


            <!-- Dashboard Body -->
            <section class="dashboard-body">

                <!-- Recent Events -->
                <div class="events-section">

                    <div class="section-header">
                        <h2>Recent Added Event</h2>
                        <a href="manageEvent.php">View All</a>
                    </div>

                    <div class="event-card">
                        <div>
                           <h3>Annual Tech Fest 2026</h3>
                           <p>Join us for an exciting technology festival featuring coding competitions, project exhibitions, workshops, and networking opportunities.</p><br>
                           <h5>Date: December 25, 2026</h5><br>
                           <h5>Status: Upcoming</h5>
                        </div>
                    </div>

                </div>


                <!-- Profile -->
                <div class="profile-section">

                    <h2>Coordinator Profile</h2>

                    <div class="profile-avatar">
                        
                    </div>

                    <h3><?php echo htmlspecialchars($fullName); ?></h3>
                    <p class="role"><?php echo htmlspecialchars($role); ?></p>

                    <div class="profile-details">
                        <p><strong>Student ID:</strong><?php echo htmlspecialchars($studentId); ?></p>
                        <p><strong>Department:</strong> <?php echo htmlspecialchars($department); ?></p>
                        <p><strong>Club:</strong> <?php echo htmlspecialchars($club); ?></p>
                    </div>

                    <a href="editProfile.php" class="edit-btn">Edit Profile</a>
                    

                </div>

            </section>


            <footer>
                <p>© 2026 EventHub | University Event Management System</p>
            </footer>

        </main>

    </div>

</body>
</html>
