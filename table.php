<<?php

     include "config.php";

     $query = "select * from users";

     $result = mysqli_query($connection, $query);

 ?>

<!DOCTYPE html>
<html>

<head>
  <style>
    table,
    td,
    th {
      border: 1px solid black;
    }

    table {
      border-collapse: collapse;
      width: 100%;
    }
  </style>
</head>

<body>



  <table>
    <tr>

      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($result)) {?>
    <tr>
      <td><?php echo $data['id'] ?></td>
      <td><?php echo $data['name'] ?></td>
      <td><?php echo $data['email'] ?></td>

    </tr>
 <?php }?>


  </table>

</body>

</html>