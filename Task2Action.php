<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_user = $_POST['nama'];
    $program_studi = $_POST['prodi'];
?>

    <div class="w3-card-4 w3-margin" style="max-width: 600px;">
        
        <div class="w3-container w3-border-bottom w3-padding-16">
            <h3><b>User Information</b></h3>
        </div>

        <div class="w3-container w3-padding-16">
            <img src="https://www.w3schools.com/w3images/avatar2.png" alt="Avatar" class="w3-left w3-circle w3-margin-right" style="width:70px">
            <p><b>Name :</b> <?php echo $nama_user; ?></p>
            <p><b>Major :</b> <?php echo $program_studi; ?></p>
        </div>

        <div class="w3-container w3-dark-grey w3-center w3-padding">
            verify
        </div>

    </div>

<?php
}
?>

</body>
</html>