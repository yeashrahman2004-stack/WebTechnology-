<?php include "../Control/coordinatorRegistration_control.php" ; ?>
<!DOCTYPE html>
<html>
<head>

    <title>Event Coordinator Account Registration</title>
    <link rel="stylesheet" href="../CSS/coordinatorRegistration.css">
</head>
<body>

    <header>
        <h1>Create An Event Coordinator Account</h1>
    </header>

    <main>
        <form action="" method="post" enctype="multipart/form-data" novalidate>
            <fieldset>
                <legend>Personal and University Information</legend>

                    <label for="fullName">Full Name:</label><br>
                    <input type="text" id="fullName" name="fullName" ><span><p><?php echo $nameError; ?></p></span>
               
                    <label for="studentId">Student ID:</label><br>
                    <input type="text" id="studentId" name="studentId" ><span><p><?php echo $studentIdError; ?></p></span>
                
                    <label for="email">University Email:</label><br>
                    <input type="email" id="email" name="email"><span><p> <?php echo $emailError; ?> </p></span>
                
                    <label for="phone">Phone Number:</label><br>
                    <input type="tel" id="phone" name="phone" ><span><p><?php echo $phoneError; ?></p></span>
                
                    <label for="department">Department:</label><br>
                    <select id="department" name="department">
                        <option value="">Select Department</option>
                        <option value="cse">Computer Science & Engineering</option>
                        <option value="eee">Electrical & Electronic Engineering</option>
                        <option value="bba">Business Administration</option>
                        <option value="architecture">Architecture</option>
                        <option value="english">English</option>
            
                    </select><span><p><?php echo $departmentError; ?></p></span>
                
                    <label for="club">Club:</label><br>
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
                
                    <label for="position">Role:</label><br>
                    <select id="position" name="position">
                        <option value="">Select Role</option>
                        <option value="event-coordinator">Event Coordinator</option>
                        <option value="assistant-coordinator">Assistant Event Coordinator</option>
                        <option value="event-manager">Event Manager</option>
                    </select><span><p><?php echo $positionError; ?></p></span>
                
                    <label for="password">Password:</label><br>
                    <input type="password" id="password" name="password"><span><p><?php echo $passwordError; ?></p></span>
                
                    <label for="confirmPassword">Confirm Password:</label>
                    <input type="password" id="confirmPassword" name="confirmPassword"><span><p ><?php echo $confirmPasswordError; ?></p></span>
            </fieldset>

                <input type="checkbox" id="confirmInfo" name="confirmInfo">
                <label for="confirmInfo">I confirm that the information provided is accurate.</label>
               <span> <p><?php echo $confirmInfoError; ?></p></span>
           

            <button type="submit" name="submit">Create Account</button>
            <button type="reset">Clear Form</button>
        </form>

        <p>Already have an account? <a href="login.html">Log in here</a></p>
    </main>
 <script src="../JS/coordinatorRegistration.js"></script>
</body>
</html>
