<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Pierwszy skrypt</h2>
    <form>
    <label for="imie">Imię: </label>    
    <input type="text" name="imie" required/>
        <label for="wiek">Wiek: </label>    
    <input type="number" name="wiek" min="0" max="120" required/>
        <input type="submit" value="Zatwierdz"/>
    </form>
    <?php
        echo "<p>Witaj świecie!</p>\n";
        $pi = 3.14;
        echo "<p>Liczba Pi = $pi</p>\n";
    ?>
</body>
</html>