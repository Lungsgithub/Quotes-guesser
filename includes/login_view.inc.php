<?php

declare(strict_types=1);


function output_username()
{

    if (isset($_SESSION["user_id"])) {
        echo "Logged in as: " . $_SESSION["user_username"];
    } else {
        echo "Not logged in";
    }
}

function check_login_errors()
{

    if (isset($_SESSION['errors_login'])) {
        $errors = $_SESSION['errors_login'];

        echo "<br>";

        foreach ($errors as $error) {
            echo "$error<br>";
        }

        unset($_SESSION['errors_login']);
    } else if (isset($_GET["login"]) && $_GET["login"] === "success") {


    }
}
