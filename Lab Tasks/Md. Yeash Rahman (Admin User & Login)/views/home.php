<!DOCTYPE html>
<html>

<head>
    <title>CampusHub | University Club & Event Portal</title>
    <link rel="stylesheet" href="../css/home.css">
</head>

<body>

    <!--Header -->
    <header class="header">
        <div>
            <h1>CampusHub</h1>
            <p>Your University Life, Connected!</p>
        </div>

        <div>
            <img src="../images/OIP.webp" >
        </div>
        <div class="nav-items">
            <nav>
            <a href="home.php">Home</a> 
            <a href="#clubs">Explore Clubs</a> 
            <a href="#events">Upcoming Events</a> 
            <a href="#about">About Us</a> 
            <a href="login.php"><button>Login</button></a>
            <a href="selectuser.php"><button>Registration</button></a>
        </nav>
        </div>
    </header>

    <main>

        <!-- Hero section-->

        <div class="hero-section">
            <h2>Discover. Connect. Participate.</h2>

            <p>Welcome to CampusHub, your central platform fordiscovering university clubs, exploring exciting events,and connecting with your university community.</p>
            <p>Find your interests, meet new people, develop new skills,and create unforgettable university memories.</p>

            <a href="#clubs">Explore Clubs</a>|
            <a href="#events">Discover Events</a>|
            <a href="selectuser.php">Join Our Community</a>
        </div>


        <div class="campus-section">
            <h2>Our Campus at a Glance</h2>

            <p> <strong>25+</strong> University Clubs</p>
            <p> <strong>12+</strong> Upcoming Events </p>
            <p> <strong>1,500+</strong> Student Members </p>
            <p> <strong>100+</strong> Activities Organized </p>
        </div>

        <!--Cluubs -->

        <div id="clubs">
            <h2>Explore University Clubs</h2>

            <p>Discover your passion and find a community that matches your interests.</p>

            <div class="all-clubs">
                <!-- Programming Club -->

            <div>
                <h3>Programming Club</h3>

                <img src="../images/OIP (1).jpg" width="300">

                <p>Improve your programming skills, participate in coding competitions, and collaborate on software projects.</p>
                <p>Category: Technology</p>

                <a href="">Learn More</a>
            </div>

          

            <!-- AI and Robotics Club -->

            <div >
                <h3>AI & Robotics Club</h3>

                <img src="../images/robotics.jpg" width="300">

                <p>Explore artificial intelligence, machine learning,robotics, and innovative technologies.</p>
                <p>Category: Technology</p>

                <a href="">Learn More</a>
            </div>


            <!-- Cultural Club -->

            <div>
                <h3>Cultural Club</h3>

                <img src="../images/cultural_club.jpg"width="300">

                <p>Celebrate creativity through music, dance, art,festivals, and cultural performances.</p>
                <p>Category: Arts & Culture</p>

                <a href="">Learn More</a>
            </div>


            <!-- Photography Club -->

            <div>
                <h3>Photography Club</h3>

                <img src="../images/photography_club.webp" width="300">

                <p>Develop your photography skills, join photo walks,and showcase your creative work.</p>
                <p>Category: Arts & Creativity</p>

                <a href="">Learn More</a>
            </div>
            </div>

            <p>
                <a href="">View All Clubs</a>
            </p>
        </div>

        <!-- Events -->

        <div id="events">
            <h2>Upcoming Events</h2>

            <p>Stay updated with workshops, competitions,seminars, and university activities.</p>

             <div class="all-events">
                  <!-- AI Workshop -->

            <div>
                <h3>AI & Machine Learning Workshop</h3>

                <img src="../images/AI_Machin_learning.jpg" width="350">

                <p>Date: 20 November 2026</p>
                <p>Time: 10:00 AM - 2:00 PM</p>
                <p>Venue: University Auditorium</p>
                <p>Organizer: AI & Robotics Club</p>

                <p>Learn the fundamentals of artificial intelligence and machine learning.</p>

                <a href="">View Event Details</a>
            </div>

            <!-- Programming Contest -->

            <div>
                <h3>Inter-University Programming Contest</h3>

                <img src="../images/programming_contest.webp"width="350">

                <p>Date: 25 November 2026</p>
                <p>Time: 9:00 AM - 4:00 PM</p>
                <p>Venue: Computer Lab</p>
                <p>Organizer: Programming Club</p>

                <p>Challenge your problem-solving abilitiesand compete with talented programmers.</p>

                <a href="">View Event Details</a>
            </div>

            <!-- Cultural Night -->

            <div>
                <h3>Annual Cultural Night</h3>

                <img src="../images/cultural_club.jpg" width="350">

                <p>Date: 5 December 2026</p>
                <p>Time: 5:00 PM - 9:00 PM</p>
                <p>Venue: University Auditorium</p>
                <p>Organizer: Cultural Club</p>

                <p>Enjoy music, dance, performances, and a celebration of campus culture.</p>

                <a href="">View Event Details</a>
            </div>
             </div>

            <p><a href="">View All Events</a></p>
        </div>

        <!-- Join CampusHub -->

        <div class="join-section">
            <h2>Join CampusHub As...</h2>

            <div class="all-roles">

                <div class="role-card">
                    <img class="role-icon" src="../images/join-admin.png" alt="">
                    <h3>Admin</h3>
                    <a class="role-register" href="AdminRegistration.php">Register</a>
                </div>

                <div class="role-card">
                    <img class="role-icon" src="../images/join-student.png" alt="">
                    <h3>Student</h3>
                    <button type="button" disabled>Register</button>
                </div>

                <div class="role-card">
                    <img class="role-icon" src="../images/join-coordinator.png" alt="">
                    <h3>Event Coordinator</h3>
                    <button type="button" disabled>Register</button>
                </div>

                <div class="role-card">
                    <img class="role-icon" src="../images/join-executive.png" alt="">
                    <h3>Club Executive</h3>
                    <button type="button" disabled>Register</button>
                </div>

            </div>
        </div>

        <!-- Features -->

        <div class="features">
            <h2>Everything You Need in One Place</h2>

            <div class="all-features">
                <div>
                    <h3>Discover Clubs</h3>
                    <p>Explore university clubs, learn about their activities,and request membership in your favorite clubs.</p>
                </div>

                <div>
                <h3>Register for Events</h3>
                <p>Browse upcoming events, check event details,and register for activities that interest you.</p>
                </div>

                <div>
                <h3>Stay Updated</h3>
                <p>Read announcements and stay informed about club activities and university events.</p>
                </div>

                <div>
                <h3>Track Your Activities</h3>
                <p>Keep track of your club memberships,registered events, and participation history.</p>
                </div>
            </div>
        </div>

        <!-- ABOUT SECTION -->

        <div id="about">
            <h2>About CampusHub</h2>
            <img src="../images/aiub_community.webp" width="500">

            <p>CampusHub is a University Club and Event Management Portal designed to bring students, club managers, event coordinators, and university administrators together on one platform.</p>

            <p>Our goal is to simplify club management, improve event participation, and make university activities easier to discover, organize, and manage.</p>
        </div>

        <!--  CONTACT SECTION  -->

        <div id="contact">
            <h2>Contact Us</h2>

            <form action="#" method="post">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name">

                <label for="email">Your Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" >

                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" placeholder="Write your message here"></textarea>

                <button type="submit">Send Message</button>
            </form>
        </div>

    </main>

    <!--  FOOTER  -->

    <footer>
        <h2>CampusHub</h2>

        <p>Your University Life, Connected!</p>

        <nav class="footer-nav">
            <a href="home.php">Home</a>
            <a href="#clubs">Clubs</a>
            <a href="#events">Events</a>
            <a href="#about">About Us</a>
            <a href="#contact">Contact</a>
            <a href="login.php">Login</a>
        </nav>

        <p>
            &copy; 2026 CampusHub.
            All rights reserved.
        </p>
    </footer>

</body>

</html>
