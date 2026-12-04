
<!DOCTYPE html>
<html>
<head>
    <title>Odd or Even</title>
</head>
<body>

<h2>Check Odd or Even Number</h2>

<form method="GET" action="">
    Enter a Number:

    <input type="number" name="num"
    value="<?php
    if (isset($_GET['num'])) {
        echo htmlspecialchars($_GET['num']);
    }
    ?>" required>

    <input type="submit" value="Check">
</form>

<?php
if (isset($_GET['num'])) {
    $n = $_GET['num'];

    if ($n % 2 == 0) {
        echo "<h3>$n is an Even Number</h3>";
    } else {
        echo "<h3>$n is an Odd Number</h3>";
    }
}
?>

</body>
</html>

