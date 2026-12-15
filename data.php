<?php
require_once 'config.php';

$sql = "SELECT first_name, last_name, email, created_at FROM subscriptions ORDER BY created_at ASC";
$result = mysqli_query($conn, $sql);


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Subscription List</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
  <div class="container">
    <h1>Subscription List</h1>
    Go back to <a href="subscription.php">Subscription Form</a>
    
    <table class="table table-striped table-hover table-bordered">
      <thead>
        <tr>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Email</th>
          <th>Subscription Date</th>
        </tr>
      </thead>
      <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?php echo $row['first_name'] ?></td>
              <td><?php echo $row['last_name'] ?></td>
              <td><?php echo $row['email'] ?></td>
              <td><?php echo $row['created_at'] ?></td>
            </tr>
          <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>