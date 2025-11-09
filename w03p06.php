<?php
session_start();
if (
    isset($_POST['login']) &&
    isset($_POST['pass']) &&
    !empty($_POST['login']) &&
    !empty($_POST['pass'])
) {
    $_SESSION['user'] = $_POST['login'];
}
?>
<!doctypehtml>
    <html>

    <head>
        <metacharset="UTF-8" />
        <title></title>
    </head>

    <body>
        <form method="POST">
            <label>Login:</label>
            <input type="text"name="login" />
            <label>Pass:</label>
            <input type="password"name="pass" />
            <input type="submit"name="Submit"
                value="Zaloguj" />
            </form>
            <br>
            <ahref="podstrona.php">Link do podstrony</a>
                <br>
                <?php
                if (isset($_SESSION['user'])) {
                    echo "Witaj " . $_SESSION['user'];
                } else
                    echo "Niezalogowano";
                ?>
    </body>

    </html>