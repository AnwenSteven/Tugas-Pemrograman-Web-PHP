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
        $name = $_POST["name"];
        $prodi = $_POST["prodi"];
        if (empty($name) || empty($prodi)) {
    
?>

<div class="w3-panel w3-pale-red w3-leftbar w3-border-red">
  <p>Input dulu baru submit</p>
</div>


<?php
    } else {
?>

<div class="w3-panel w3-pale-green w3-leftbar w3-border-green">
  <p>Hi, <?php echo $_POST["name"] .'<br>';
        echo 'Your Study Program is: '.$_POST['prodi'];?></p>
</div>
<?php
    } }
?>

</body>
</html>