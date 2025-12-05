<?php

$connection = mysqli_connect("localhost", "root", "", "school");

if (!$connection) {
    echo "<p>Database not connected</p>";
}

if (isset($_POST['btn'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "INSERT INTO form (firstname, lastname, email, phone, password) VALUES ('$firstname', '$lastname', '$email', '$phone', '$password')";

    if (mysqli_query($connection, $sql)) {
        echo "<h2>Data inserted sucssesfull!</h2>";
    } else {
        echo "<h2>Data not inserted?</h2>";
    }
}
mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    </style>
</head>
<body>
    <div class="form">
        <form action="form.php" method="POST">
        <label for="firstname">First Name</label>
        <input type="text" name="firstname" placeholder="First Name">
        
        <label for="lastname">Last Name</label>
        <input type="text" name="lastname" placeholder="Last Name">
        
        <label for="email">Email</label>
        <input type="text" name="email" placeholder="Email">
        
        <label for="phone">Phone</label>
        <input type="text" name="phone" placeholder="Phone">
        
        <label for="password">Password</label>
        <input type="text" name="password">
        
        <button type="submit" name="btn">Submit</button>
        </form>
    </div>
    
</body>
</html>
