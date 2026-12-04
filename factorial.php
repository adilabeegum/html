<html>
<head>
    <title>Factorial</title>
</head>
<body>

<h2>Factorial of a Number</h2>

<form method="GET" action="">
    Enter a number:

    <input type="number" name="num" min="0"
    value="<?php
    if (isset($_GET["num"])) {
        echo htmlspecialchars($_GET["num"]);
    }
    ?>" required>

    <input type="submit" value="Calculate">
</form>

<?php
if (isset($_GET["num"])) {
    $n = (int)$_GET["num"];
    $fact = 1;

    for ($i = 1; $i <= $n; $i++) {
        $fact = $fact * $i;
    }

    echo "<h3>Factorial of $n is $fact</h3>";
}
?>

</body>
</html>

