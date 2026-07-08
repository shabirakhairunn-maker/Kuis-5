<?php

include 'db.php';

session_start();

$id = $_SESSION['user_id'];

$query = "
SELECT *
FROM users
WHERE id = $id
";

$result = mysqli_query($conn,$query);

$data = mysqli_fetch_assoc($result);

?>

<h1><?= $data['name']; ?></h1>
<p><?= $data['email']; ?></p>