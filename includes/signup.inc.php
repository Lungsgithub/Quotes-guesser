<?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        include_once 'dbh.inc.php';

        $username = $_POST["username"];
        $pwd = $_POST["pwd"];
        $email = $_POST["email"];
        
        try {

            require_once 'dbh.inc.php';
            require_once 'signup_model.inc.php';
            require_once 'signup_contr.inc.php';

            #Errosr handling

            $errors = [];

            if (is_input_empty($username, $pwd, $email)) {
                $errors["empty_input"] = "Please fill in all fields";
            }
            
            if (is_email_invalid($email)) {
                $errors["email_invalid"] = "Please enter a valid email address";
            }

            if (is_username_taken($pdo, $username)) {
                $errors["username_taken"] = "Username is already taken";
            }
            
            if (is_email_registered($pdo, $email)) {
                $errors["email_used"] = "Email is already registered";
            }

            require_once 'config_session.inc.php';

            if ($errors) {
                $_SESSION["errors_signup"] = $errors;

                $signupData = [

                    "username" => $username,
                    "email" => $email
                ];
                $_SESSION["signup_data"] = $signupData;

                header("Location: ../index.php");
                die();
            }

            create_user($pdo, $pwd, $username, $email);

            header("Location: ../index.php?signup=success");

            $pdo = null;
            $stmt = null;

            die();

        } catch (PDOException $e) {
            die("Query failed: " . $e->getMessage());
        }

        
    } else {
        header("Location: ../index.php");
        die();
    }