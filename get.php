<!DOCTYPE html>
<html>
<body>

<h2>GET Method Form</h2>

<form method="GET">
    Name: <input type="text" name="name">
    <input type="submit" value="Submit">
</form>

<?php
if(isset($_GET['name'])) {
    echo "Welcome " . htmlspecialchars($_GET['name']);
}
?>

</body>
</html>