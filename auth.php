<?php
session_start();

if (isset($_POST['btnLogin'])) {

    $user = $_POST['username'];
    $pass = $_POST['password'];

    $validUsers = [
        ["username" => "marc", "password" => "321"],
        ["username" => "mathew", "password" => "4321"]
    ];

    $isValid = false;

    foreach ($validUsers as $account) {

        if ($account['username'] == $user &&
            $account['password'] == $pass) {

            $isValid = true;
            $_SESSION['user'] = $user;
            break;
        }
    }

    if ($isValid) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "WRONG! /*angry emoji";
        echo "<br><a href='login.php'>Try Again Dawg</a>";
    }
}
?>