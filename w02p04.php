<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $tablica = array("Tekst 01", "Tekst 02", "Tekst 03", "Tekst 04");
    $tekst = implode(" ", $tablica);
    echo "<p>$tekst</p>";
    ?>
</body>

</html>