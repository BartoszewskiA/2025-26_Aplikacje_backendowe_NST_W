<?php
function dodaj($a, $b)
{
    $wynik = $a + $b;
    echo "wynik = $wynik";
}

function podziel($a, $b)
{
    if($b != 0)
        return $a / $b;
    else
        return "Nie dziel przez zero";
}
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
        // dodaj(3,6);
        echo podziel(5,0);
        ?>
</body>

</html>