<?php

session_start();

include_once 'config.php';

if (! $connection) {
    throw new Exception("Not Connected<br>");
}

$action = $_POST['action'];

if ($action == 'register') {

    $email    = $_POST['email'];
    $password = $_POST['psw'];

    if ($email != "" && $password != "") {
        $query = "insert into users(email, password) values ('$email', '$password')";

        $isdone = mysqli_query($connection, $query);

        if ($isdone) {
            $status = "Successfully Registered✅";
            header("location:all-users.php?status={$status}");
        } else {
            echo "Not Registered❌";
        }
    }
} else if ($action == 'edit') {

    $email  = $_POST['email'];
    $editId = $_GET['editId'];

    $query = "UPDATE users SET email = '$email' Where id = $editId";

    $isdone = mysqli_query($connection, $query);

    if ($isdone) {
        $status = "Updated Successfully";
        header("location:all-users.php?status={$status}");
    } else {
        echo "Not Updated";
    }

} else if ($action == 'login') {
    $email = $_POST['email'];

    $formPassword = $_POST['psw'];

    $query   = "select * from users where email='$email'";
    $isEmail = mysqli_query($connection, $query);

    if (mysqli_num_rows($isEmail) > 0) {

        $data = mysqli_fetch_assoc($isEmail);

        $DbPassword = $data['password'];
        $userId =  $data['id'];


        if ($DbPassword === $formPassword) {

            $_SESSION['id'] = $userId;
            
            $status = 'Logged in Successfully✅';
            header("location:all-users.php?status={$status}");
        } else {
            $status = 'Email or Password is not Matched⚠️';
            header("location:login.php?status={$status}");

        }

    } else {
        $status = 'Email is not registered❌';
        header("location:login.php?status={$status}");
    }

}
