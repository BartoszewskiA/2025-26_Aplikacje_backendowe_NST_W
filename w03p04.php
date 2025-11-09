<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    if (isset($_COOKIE['licznik']))
        $ile = $_COOKIE['licznik'];
    else
        $ile = 0;
    $ile++;
    setcookie('licznik', $ile, time() + 30 * 24 * 60 * 60);
    ?>

    <?php
    if(isset($_POST['reset']))
        setcookie('licznik'); //usunięcie ciasteczka
    ?>

    <?php
    echo "<h1>Licznik odwiedzin strony: $ile</h1>";
    ?>
    <br><br>
    <form action="" method="post">
        <input type="hidden" name="reset"/>
        <input type="submit" value="Resetuj licznik"/>
    </form>
</body>

</html>