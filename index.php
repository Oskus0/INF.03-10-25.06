<?php
$conn = mysqli_connect('localhost','root','','szkolenia')
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Szkolenia i kursy</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>SZKOLENIA</h1>
    </header>
    <main>
        <section class="lewa">
            <table>
                <tr>
                    <th>Kurs</th>
                    <th>Nazwa</th>
                    <th>Cena</th>
                </tr>
                <?php
                $sql = "SELECT kod, nazwa, cena FROM kursy ORDER BY cena ASC;";
                $wynik = mysqli_query($conn, $sql);
                while($result = mysqli_fetch_array($wynik)){
                    echo('<tr>');
                    echo('<td><img src="' . $result[0] . '.jpg" alt="kurs"></td>');
                    echo ('<td>' .  $result[1] . '</td>');
                    echo ('<td>' .  $result[2] . '</td>');
                    echo('</tr>');
                }
                ?>
            </table>
        </section>
        <section class="prawa">
            <form action="index.php" method="POST">
            <h2>Zapisy na kursy</h2>
            <label for="imie">Imię</label><br><input type="text" name="imie" id="imie" class="imie"><br>
            <label for="nazwisko">Nazwisko</label><br><input type="text" name="nazwisko" id="nazwisko" class="nazwisko"><br>
            <label for="wiek">Wiek</label><br><input type="number" name="wiek" id="wiek" class="wiek"><br>
            <label for="rodzajKursu">Rodzaj kursu</label><br>
            <select id="rodzajKursu" class="rodzajKursu" name="rodzajKursu">
            <?php
            $sql = "SELECT nazwa FROM kursy;";
            $wynik = mysqli_query($conn, $sql);
            while($result = mysqli_fetch_array($wynik)){
                echo("<option value='". $result[0] ."'>" . $result[0] .'</option>');
            }
            ?>
            </select>
            <br>
            <button type="submit" id='wyslij' name="wyslij" class="wyslij">Dodaj dane</button>
            <?php
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                if($_POST['imie'] == "" || $_POST['nazwisko'] == "" || $_POST['wiek'] == "" || $_POST['rodzajKursu'] == "") {
	            echo "<p>Wypełnij wszystkie pola!</p>";}
                else{
                    $imie = $_POST['imie'];
                    $nazwisko = $_POST['nazwisko'];
                    $wiek = $_POST['wiek'];
                    $kurs = $_POST['rodzajKursu'];

                    $sql = "INSERT INTO uczestnicy (imie, nazwisko, wiek) VALUES ('$imie', '$nazwisko', '$wiek');";
                    mysqli_query($conn, $sql);
                    echo "<p>Dane uczestnika $imie $nazwisko zostały dodane</p>";
                }
            }
            ?>
            </form>
        </section>
    </main>
    <footer>
        <p>Stronę wykonał: Oskar Wolak 5D</p>
    </footer>
</body>
</html>
<?php
mysqli_close($conn);
?>