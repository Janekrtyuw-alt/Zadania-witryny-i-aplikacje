<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wodospady</title>
    <link rel="stylesheet" href="styl.css">
</head>

<body>
    <header>
        <h2>Łowcy wodospadów</h2>
    </header>
    <main>
        <aside>
            <?php 
                $pol = mysqli_connect('localhost', 'root', '', 'wodospady');

                $kw = "SELECT idKontynent, nazwa FROM kontynenty;";
                $wynik = mysqli_query($pol, $kw);

                for ($i = 0; $i < mysqli_num_rows($wynik); $i++) {
                    $wiersz = mysqli_fetch_assoc($wynik);

                    echo '<a href="?id=' . $wiersz['idKontynent'] . '">';
                    echo $wiersz['nazwa'];
                    echo '</a><br>';
                }

                mysqli_close($pol);
            ?>
        </aside>
        <section>
            <table>
                <tr>
                    <th>Identyfikator</th>
                    <th>Państwo</th>
                    <th>Nazwa wodospadu</th>
                    <th>Wysokość</th>
                </tr>
                    <?php
                        $idKontynent = $_GET["id"] ?? 6;
                        $pol = mysqli_connect('localhost', 'root', '', 'wodospady');
                        $kw = "SELECT idObiekt, panstwo, nazwa, wartoscCechy from obiekty WHERE idRodzaj = 10 and idKontynent = $idKontynent;";
                        $wynik = mysqli_query($pol, $kw);
                    
                        for ($i = 0; $i < mysqli_num_rows($wynik); $i++) {
                            $wiersz = mysqli_fetch_assoc($wynik);

                            echo "<tr>";
                            echo "<td>" . $wiersz['idObiekt'] . "</td>";
                            echo "<td>" . $wiersz['panstwo'] . "</td>";
                            echo "<td>" . $wiersz['nazwa'] . "</td>";
                            echo "<td>" . $wiersz['wartoscCechy'] . "</td>";
                            echo "</tr>";
                        }

                        mysqli_close($pol);
                    ?>
            </table>
            <h4>Wpisz osiągnięcie do bazy</h4>
            <form action="index.php" method="POST">
                <label for="idWodospad">identyfikator wodospadu</label>
                <input type="number" name="idWodospad" id="idWodospad">
                <label for="turysta">turysta</label>
                <select name="turysta" id="turysta">
                        <?php
                            $idKontynent = $_GET["id"] ?? 6;
                            $pol = mysqli_connect('localhost', 'root', '', 'wodospady');
                            $kw = "SELECT idTurysta, nick from turysci;";
                            $wynik = mysqli_query($pol, $kw);
                        
                            for ($i = 0; $i < mysqli_num_rows($wynik); $i++) {
                                $wiersz = mysqli_fetch_assoc($wynik);
                                echo "<option value='" . $wiersz['idTurysta'] . "'>" . $wiersz['nick'] . "</option>";
                            }
                            mysqli_close($pol);
                        ?>
                </select>

                <button type="submit">Wpisz</button>
            </form>
        </section>
    </main>
    <article>
        <h3>Wodospady w Polsce</h3>
        <img src="kamienczyk.jpg" alt="wodospad">
        <img src="siklawica.jpg" alt="wodospad">
        <img src="siklawa.jpg" alt="wodospad">
        <img src="wilczki.jpg" alt="wodospad">
    </article>
    <footer>
        <p>Autor: Jan Mróz, Maksymilan Kuźbik</p>
    </footer>
    <?php
    if (isset($_POST["idWodospad"]) && isset($_POST["turysta"])) {

        $pol = mysqli_connect("localhost", "root", "", "wodospady");

        $idWodospad = $_POST["idWodospad"];
        $idTurysta = $_POST["turysta"];

        $kw = "INSERT INTO osiagniecia (idObiekt, idTurysta)
            VALUES ($idWodospad, $idTurysta)";

        mysqli_query($pol, $kw);

        mysqli_close($pol);
    }
    ?>
</body>

</html>