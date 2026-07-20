<!DOCTYPE html>
<html>
<body>

<h2>POST Method Form</h2>

<form method="POST">
    Name: <input type="text" name="name">
    <input type="submit" value="Submit">
</form>

<?php
if(isset($_POST['name'])) {
    echo "Welcome " . htmlspecialchars($_POST['name']);
}
?>

</body>
</html>