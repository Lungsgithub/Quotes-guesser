<?php

    declare(strict_types=1);
    
    function signup_inputs() {

        if (isset($_SESSION["signup_data"]["username"]) && !isset($_SESSION["errors_signup"]["username_taken"])) {
            echo '<input type="text" name="username" placeholder="Username" value="' . $_SESSION["signup_data"]["username"] . '">';
            echo "<br>";
        } else {
            echo '<input type="text" name="username" placeholder="Username">';
            echo "<br>";
        }

        echo '<input type="password" name="pwd" placeholder="Password">';
        echo "<br>";

        if (isset($_SESSION["signup_data"]["email"]) && !isset($_SESSION["errors_signup"]["email_used"]) && !isset($_SESSION["errors_signup"]["email_invalid"])) {
            echo '<input type="text" name="email" placeholder="Email" value="' . $_SESSION["signup_data"]["email"] . '">';
            echo "<br>";
        } else {
            echo '<input type="text" name="email" placeholder="Email">';
            echo "<br>";
        }
    }

    function check_signup_errors() 
    {
        if (isset($_SESSION['errors_signup'])) {
            $errors = $_SESSION['errors_signup']; #fehler

            echo "<br>";

            foreach ($errors as $error) {
                echo "$error<br>";
            }

            unset($_SESSION['errors_signup']);
        } else if (isset($_GET["signup"]) && $_GET["signup"] === "success") {
           
            echo "<br>";
            echo "Signup success";
        }
    }

