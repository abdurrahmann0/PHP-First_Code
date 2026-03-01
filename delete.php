<?php

include "config.php";

$deleteid = $_GET['deleteId'] ?? '';

if ($deleteid) {

    $query = "DELETE from users where id = $deleteid";
    mysqli_query($connection, $query);

    $status = "Deleted Successfully";
    header("location: all-users.php?status={$status}");
}
