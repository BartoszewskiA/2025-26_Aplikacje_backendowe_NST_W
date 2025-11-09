<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    if (isset($_POST['imie'])) $imie = htmlspecialchars($_POST['imie']);
    else $imie = '';
    if (isset($_POST['nazwisko']))
        $nazwisko = htmlspecialchars($_POST['nazwisko']);
    else $nazwisko = '';
    //--------------------------------
    if (isset($_COOKIE['imiecookie']))
        $imiecookie = htmlspecialchars($_COOKIE['imiecookie']);
    else
        $imiecookie = '';

    if (isset($_COOKIE['nazwiskocookie']))
        $nazwiskocookie = htmlspecialchars($_COOKIE['nazwiskocookie']);
    else
        $nazwiskocookie = '';
    //----------------------------------
    if (($nazwisko) && ($imie)) { // są wpisane wartości w formularzu
        if (isset($_POST['pamietac'])) {
            setcookie("imiecookie", "$imie", time() + 25920000);
            setcookie("nazwiskocookie", "$nazwisko", time() + 25920000);
        } else {
            setcookie("imiecookie", "");
            setcookie("nazwiskocookie", "");
        }
    }
    ?>

    <?php
    if (($nazwisko) && ($imie)) { // są wpisane wartości w formularzu
        echo "Wpisana wartość to <b>$imie $nazwisko</b>.<br />";
        echo '<a href="w06p01.php">Powrót do formularza</a>';
    } else { // nie ma wpisanych danych, wyświetlasz formularz
        echo '<form action="w03p03.php" method="post">';
        echo "<label for=\"imie\">Imie: </label>";
        echo "<input type=\"text\" name=\"imie\" value=\"$imiecookie\" />";
        echo "<label for=\"nazwisko\"> Nazwisko: </label>";
        echo "<input type=\"text\" name=\"nazwisko\" value=\"$nazwiskocookie\" />";
        echo '<br><br>';
        echo 'Zapamiętać dane? <input type="checkbox"';
        echo 'name="pamietac" /><br />';
        echo '<br /><input type="submit" value="Wyślij" />';
        echo '</form>';
    }
    ?>
</body>

</html>