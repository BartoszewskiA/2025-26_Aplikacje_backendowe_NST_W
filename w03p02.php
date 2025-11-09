 <?php
    setcookie('odwiedziny', time(), time() + 30 * 24 * 60 * 60);
    // time() -bieżąca data + 30 [dni] * 24 [godziny] * 60 [minuty] * 60 [sekundy] = czas wygaśnięcia ciasteczka w sekundach
    if (isset($_COOKIE['odwiedziny'])) {
        echo ("<p>Tę stronę odwiedziłeś:");
        echo (date('d.m.Y, H:i:s', $_COOKIE['odwiedziny']) . "</p>");
    } else {
        echo ("<p>Jesteś tu pierwszy raz (od miesiąca)</p>");
    }
    ?>