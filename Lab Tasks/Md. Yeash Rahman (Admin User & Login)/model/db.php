<?php

class mydb
{
    function openConn()
    {
        $conn = new mysqli("localhost", "root", "", "campushub");
        $conn->set_charset("utf8mb4");

        return $conn;
    }

    function checkDuplicateUser($conn, $email, $uni_id, $admin_id)
    {
        $email = $conn->real_escape_string($email);
        $uni_id = $conn->real_escape_string($uni_id);
        $admin_id = $conn->real_escape_string($admin_id);

        $sql = "SELECT id FROM user
                WHERE email='$email' OR uni_id='$uni_id'
                OR admin_id='$admin_id'";

        return $conn->query($sql);
    }


    function insertUser(
        $conn,
        $name,
        $email,
        $phone,
        $age,
        $gender,
        $uni_id,
        $dept,
        $role,
        $password,
        $admin_id
    ) {
        $name = $conn->real_escape_string($name);
        $email = $conn->real_escape_string($email);
        $phone = $conn->real_escape_string($phone);
        $age = (int)$age;
        $gender = $conn->real_escape_string($gender);
        $uni_id = $conn->real_escape_string($uni_id);
        $dept = $conn->real_escape_string($dept);
        $role = $conn->real_escape_string($role);
        $password = $conn->real_escape_string($password);
        $admin_id = $conn->real_escape_string($admin_id);

        $sql = "INSERT INTO user
        (name,email,phone,age,gender,uni_id,
        department,role,password,admin_id,userCategory,status)
        VALUES ('$name','$email','$phone','$age','$gender',
        '$uni_id','$dept','$role','$password','$admin_id',
        'Admin','Pending')";

        return $conn->query($sql);
    }

    function checkLogin($conn, $username, $password, $userCategory)
    {
        $username = $conn->real_escape_string($username);
        $userCategory = $conn->real_escape_string($userCategory);

        $sql = "SELECT * FROM user
                WHERE (email='$username' OR uni_id='$username')
                AND userCategory='$userCategory'";

        $result = $conn->query($sql);

        if ($result && $result->num_rows == 1)
        {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row["password"]))
            {
                return $row;
            }
        }

        return false;
    }

    function getUserByID($conn, $id)
    {
        $id = (int)$id;

        $sql = "SELECT id,name,email,phone,age,gender,
                uni_id,department,role,admin_id,userCategory,status,auth_version
                FROM user WHERE id='$id'";

        return $conn->query($sql);
    }

    function countUsers($conn, $userCategory = "")
    {
        if (empty($userCategory))
        {
            $sql = "SELECT COUNT(*) AS total FROM user";
        }
        else
        {
            $userCategory = $conn->real_escape_string($userCategory);

            $sql = "SELECT COUNT(*) AS total FROM user
                    WHERE userCategory='$userCategory'";
        }

        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        return $row["total"];
    }

    function countPendingAdmins($conn)
    {
        $sql = "SELECT COUNT(*) AS total FROM user
                WHERE userCategory='Admin' AND status='Pending'";

        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        return $row["total"];
    }

    function checkEmailByID($conn, $email, $id)
    {
        $email = $conn->real_escape_string($email);
        $id = (int)$id;

        $sql = "SELECT id FROM user
                WHERE email='$email' AND id!='$id'";

        return $conn->query($sql);
    }

    function updateUserByID($conn, $name, $email, $phone, $age, $gender, $dept, $id)
    {
        $name = $conn->real_escape_string($name);
        $email = $conn->real_escape_string($email);
        $phone = $conn->real_escape_string($phone);
        $age = (int)$age;
        $gender = $conn->real_escape_string($gender);
        $dept = $conn->real_escape_string($dept);
        $id = (int)$id;

        $sql = "UPDATE user SET name='$name', email='$email',
                phone='$phone', age='$age', gender='$gender',
                department='$dept'
                WHERE id='$id' AND userCategory='Admin'
                AND status='Approved'";

        return $conn->query($sql);
    }

    function getAllUsers($conn)
    {
        $sql = "SELECT id,name,email,userCategory,status
                FROM user ORDER BY id DESC";

        return $conn->query($sql);
    }

    function approveUserByID($conn, $id)
    {
        $id = (int)$id;

        $sql = "UPDATE user SET status='Approved'
                WHERE id='$id' AND userCategory='Admin'
                AND status='Pending'";

        $result = $conn->query($sql);

        return $result && $conn->affected_rows == 1;
    }

    function deleteUserByID($conn, $id, $currentID)
    {
        $id = (int)$id;
        $currentID = (int)$currentID;

        $sql = "DELETE FROM user
                WHERE id='$id' AND id!='$currentID'
                AND NOT (userCategory='Admin' AND status='Approved')";

        $result = $conn->query($sql);

        return $result && $conn->affected_rows == 1;
    }

    function searchUserByName($conn, $name)
    {
        $name = $conn->real_escape_string($name);

        $sql = "SELECT id,name,email,userCategory,status
                FROM user WHERE name LIKE '%$name%'
                ORDER BY id DESC";

        return $conn->query($sql);
    }

    function getAdminCredentialsByID($conn, $id)
    {
        $id = (int)$id;

        $sql = "SELECT id,password,recovery_code FROM user
                WHERE id='$id' AND userCategory='Admin'
                AND status='Approved'";

        return $conn->query($sql);
    }

    function getAdminByEmailForRecovery($conn, $email)
    {
        $email = $conn->real_escape_string($email);

        $sql = "SELECT id,recovery_code FROM user
                WHERE email='$email' AND userCategory='Admin'
                AND status='Approved'";

        return $conn->query($sql);
    }

    function saveRecoveryPassword($conn, $id, $recoveryHash, $currentPasswordHash)
    {
        $id = (int)$id;
        $recoveryHash = $conn->real_escape_string($recoveryHash);
        $currentPasswordHash = $conn->real_escape_string($currentPasswordHash);

        $sql = "UPDATE user SET recovery_code='$recoveryHash'
                WHERE id='$id' AND userCategory='Admin'
                AND status='Approved' AND password='$currentPasswordHash'";

        $result = $conn->query($sql);

        return $result && $conn->affected_rows == 1;
    }

    function changePasswordByID($conn, $id, $newHash, $currentPasswordHash)
    {
        $id = (int)$id;
        $newHash = $conn->real_escape_string($newHash);
        $currentPasswordHash = $conn->real_escape_string($currentPasswordHash);

        $sql = "UPDATE user SET password='$newHash', recovery_code=NULL,
                auth_version=auth_version+1
                WHERE id='$id' AND userCategory='Admin'
                AND status='Approved' AND password='$currentPasswordHash'";

        $result = $conn->query($sql);

        return $result && $conn->affected_rows == 1;
    }

    function resetPasswordByRecovery($conn, $id, $newHash, $recoveryHash)
    {
        $id = (int)$id;
        $newHash = $conn->real_escape_string($newHash);
        $recoveryHash = $conn->real_escape_string($recoveryHash);

        $sql = "UPDATE user SET password='$newHash', recovery_code=NULL,
                auth_version=auth_version+1
                WHERE id='$id' AND userCategory='Admin'
                AND status='Approved' AND recovery_code='$recoveryHash'";

        $result = $conn->query($sql);

        return $result && $conn->affected_rows == 1;
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}

?>
