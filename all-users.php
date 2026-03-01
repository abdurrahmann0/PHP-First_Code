<?php

    session_start();

    include "config.php";

     $id = $_SESSION['id'];

    if (!$id) {
    header('Location:login.php');
    }

    $queryOne   = "select * from users where id=$id";
    $result     = mysqli_query($connection, $queryOne);
    $loggedUser = mysqli_fetch_assoc($result);
    
    $email = $loggedUser['email'];


    $query  = "select * from users";
    $result = mysqli_query($connection, $query);


?>
<!DOCTYPE html>
<html>

<head>
  <link rel="stylesheet" href="style.css" />
</head>

<body>

<div class= user-email>
    <h3><?php echo $email ?></h3>
    <a class= logout-btn href="logout.php" onclick="return confirm('Are you sure you want to log out?');">Logout</a>
  </div>

   <?php

       $status = $_GET['status'] ?? '';

       if ($status) {
           echo $status;
       }
       
   ?>

  <table>
    <tr>
      <th>ID</th>
      <th>Email</th>
      <th>Edit</th>
      <th>Delete</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($result)) {?>
      <tr>
        <td><?php echo $data['id'] ?></td>
        <td><?php echo $data['email'] ?></td>

        <td><a href="edit.php?editId=<?php echo $data['id'] ?>" class="btn-edit">Edit</a></td>

        <td><a href="delete.php?deleteId=<?php echo $data['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a></td>


      </tr>
    <?php }?>
  </table>
</body>
</html>