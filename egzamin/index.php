<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfigurator samochodów</title>
    <link rel="stylesheet" href="styl.css">
</head>

<body>
    <?php
    $server = "localhost";
    $user = "root";
    $password = "";
    $database = "samochody";

    $connection = mysqli_connect($server, $user, $password, $database);
    if ($connection) {
        echo "database connection error";
    }



    ?>
    <div class="naglowek">
        <h1>Serwis konfiguracji samochodów</h1>
    </div>


    <div class="naw">
        <h2>Samochody</h2>
        <h2>Konfigurator</h2>
        <h2>Kontakt</h2>
    </div>


    <div class="glowny">
        <section class="lewa"><?php
        $query = "SELECT marka, model, cena, nazwa,doplata FROM pojazdy join kolory on pojazdy.kolor = kolory.id where model ='alfa'";
        $result = mysqli_query($connection, $query);
        while ($dane = mysqli_fetch_array($result)) {
            echo " <table> <tr>
            <td>{$dane['marka']}</td>
            <td>{$dane['model']}</td>
            <td>{$dane['nazwa']}</td>
            <td>{$dane['cena']}</td>
              </tr> </table>";
        }

        ?></section>

        <section class="srodkowa">
            <table>
                <tr>
                    <th colspan="2">Konfiguracja</th>
                    <th>Cena</th>
                </tr>

                <?php
                $query = "SELECT marka, model, cena FROM `pojazdy`order by rand() limit 2";
                $result = mysqli_query($connection, $query);
                $dane = mysqli_fetch_array($result);
                 echo " <table>
                <tr>
                    <th colspan='2'>Konfiguracja</th>
                    <th>Cena</th>
                </tr>"
                    
                    
                

                ?>


                <>
            </table>
        </section>

        <section class="prawa">
            <h3>111 222 444</h3>
            <img src="a3.png" alt="samohod">
        </section>
    </div>


    <div class="stopka">
        <p>Strone wykonal: Ballerina Cappuccina</p>
    </div>



</body>

</html>