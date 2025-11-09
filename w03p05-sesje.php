<?php
session_start();
if (isset($_SESSION['licznik']))
    $_SESSION['licznik']++;
else
    $_SESSION['licznik'] = 1;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    if (isset($_POST['reset']))
        $_SESSION['licznik'] = 1;
    echo "<p>Odwiedziłeś stronę: " .
        $_SESSION['licznik'] . " razy";
    ?>
    <form action="" method="post">
        <input type="hidden" name="reset" />
        <input type="submit" value="Resetuj licznik" />
    </form>
</body>

</html>