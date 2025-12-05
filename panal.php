<?php
$connection = mysqli_connect("localhost", "root", "", "school");

if (!$connection) {
    echo "<p>Database not connected</p>";
}

if (isset($_POST['btn'])) {
    $username = $_POST['username'];
    $password = $_POST['pass'];

    $sql = "insert into reg (username, password) VALUES ('$username', '$password')";

    if (mysqli_query($connection, $sql)) {
        echo "<h2>Data inserted<h2>";
    } else {
        echo "<h2>Data not inserted</h2>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <div class="reg-form">
        <form action="" method="post">
            <label>Username</label>
            <input type="text" name="username" placeholder="yourname" required>

            <label>Password</label>
            <select name="pass" id="">
                <option value="pass">1234</option>
                <option value="pass">2345</option>
                <option value="pass">3456</option>
            </select>
            
            <button type="submit" name="btn">Submit</button>
        </form>
    </div>
</body>
</html>
