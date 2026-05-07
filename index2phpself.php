<!DOCTYPE HTML>
<html>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<body>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
Name: <input type="text" name="name"><br>
Study Program: <input type="text" name="prodi"><br>
<input type="submit">
</form>

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo 'Hi, ' .$_POST["name"] .'<br>';
        echo 'Your Study Program is: '.$_POST['prodi'];
    }
?>

</body>
</html>