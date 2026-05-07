<!DOCTYPE html>
<html>
<body>
    

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nama_user = $_POST['nama'];
    $program_studi = $_POST['prodi'];
    
    echo "hello, " . $nama_user . ", You are from " . $program_studi;
}
?>
</body>
</html>
