<?php

    if (isset($_POST['submit'])) {

        session_start();
        include_once 'dbh.inc.php';

        $uid = $_POST['uid'];
        $pwd = $_POST['pwd'];

        if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ipAddr=$_SERVER['HTTP_CLIENT_IP'];
        } elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ipAddr=$_SERVER['HTTP_X_FORWARDED_FOR'];
        }
          else {
            $ipAddr=$_SERVER['REMOTE_ADDR'];
        }

        

        //CHECK IF USER IS LOCKED OUT
        $checkClient = "SELECT `failedLoginCount` FROM `failedLogins` WHERE `ip` = ?";
        $stmt = $conn->prepare($checkClient);
        $stmt->bind_param("s", $ipAddr);
        $stmt->execute();
        $result = $stmt->get_result();

        //if ($result->fetch_row()[0] == 5) {. Assumes there is row
        //    $_SESSION['register'] = "Error: locked out.";
        //    header("Location: ../index.php");
        //    exit();
        //}

        // if the IP exist then check if locked out.
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ((int)$row['failedLoginCount'] >= 5) {
                $_SESSION['register'] = "Error: locked out.";
                header("Location: ../index.php");
                exit();
            }
        } 
        else {
            // If the IP does not exist yet, create a new row
            $time = date("Y-m-d H:i:s");
            $addUser = "INSERT INTO `failedLogins` (`ip`, `timeStamp`, `failedLoginCount`, `lockOutCount`) VALUES (?, ?, 0, 0)";
            $stmt = $conn->prepare($addUser);
            $stmt->bind_param("ss", $ipAddr, $time);
            $stmt->execute();
        }
        
        // Check for empty fields
        if (empty($uid) || empty($pwd)) {

            //Increment failed login count for this IP address
            failedRegister($conn, $ipAddr);
            $_SESSION['register'] = "Cannot submit empty username or password.";
            
            header("Location: ../index.php");
            exit();

        } else {

            //Check to make sure only alphabetical characters are used for the username
            if (!preg_match("/^[a-zA-Z]*$/", $uid)) {

                //Increment failed login count for this IP address
                failedRegister($conn, $ipAddr);

                $_SESSION['register'] = "Username must only contain alphabetic characters.";
                header("Location: ../index.php");
                exit();

            } else {
				
                    $sql = "SELECT * FROM `sapusers` WHERE `user_uid` = ?"; //$uid
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $uid);
                    $stmt->execute();
                    $result = $stmt->get_result();

					//If the user already exists, prevent them from signing up
                    if ($result->num_rows > 0) {

                        //Increment failed login count for this IP address
                        failedRegister($conn, $ipAddr);
                        $_SESSION['register'] = "Error.";
                        header("Location: ../index.php");
                        exit();

                    } else {
                        $hashedPWD = $pwd;

                        $sql = "INSERT INTO `sapusers` (`user_uid`, `user_pwd`) VALUES (?, ?)"; 
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("ss", $uid, $hashedPWD);
                        
                        if(!$stmt->execute()) {
                            echo "Error: " . $stmt->error;
                        }

                        $_SESSION['register'] = "You've successfully registered as " . $uid . ".";

                        header("Location: ../index.php");
                        exit();

                    }
                }   
        }
    }

    function failedRegister($conn, $ipAddr) {
        $theCurrentTime = date("Y-m-d H:i:s");

        $update = "UPDATE `failedLogins` 
                    SET `failedLoginCount` = `failedLoginCount` + 1, `timeStamp` = ?
                    WHERE `ip` = ?";
                    
        $stmt = $conn->prepare($update);
        $stmt->bind_param("ss", $theCurrentTime, $ipAddr);
        $stmt->execute();
    }
