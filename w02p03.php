<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $tekst = "Lorem ipsum dolor sit amet, consectetur adipiscing elit.[br] Vestibulum 
convallis, quam nec malesuada rhoncus, odio metus vestibulum quam, in laoreet ex odio 
scelerisque mi.[br] Sed sit amet egestas augue[br] Proin fermentum sit amet nibh eget 
facilisis.[br] Suspendisse ultrices et lacus at placerat";

    $tablica = explode('[br]', $tekst);
    foreach ($tablica as $wpis) {
        echo "$wpis <br>";
    }
    ?>
</body>

</html>