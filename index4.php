<!DOCTYPE html>
<html>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<body>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <b>Name</b><br>
        <input type="text" name="nama" placeholder="put your name here .."><br><br>

        <b>Food & Beverages</b><br>
        <input type="checkbox" name="pizza" value="50000">Pizza @50K<br>
        <input type="checkbox" name="burger" value="40000">Burger @40K<br>
        <input type="checkbox" name="chips" value="20000">Potato Chips @20K<br><br>

        <b>Payment Type</b><br>
        <input type="radio" name="payment" value="cash">Cash<br>
        <input type="radio" name="payment" value="debit card">Debit Card<br><br>

        <input type="submit" value="Submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["nama"];
        $total = 0;
        $payment = $_POST["payment"] ?? "N/A";

        if (isset($_POST["pizza"])) {
            $total += 50000;
        }
        if (isset($_POST["burger"])) {
            $total += 40000;
        }
        if (isset($_POST["chips"])) {
            $total += 20000;
        }

        echo "<br>hello, " . $name . ", Your Total Order Rp. " . $total . ",- (" . $payment . ")";
    }
    ?>

</body>
</html>