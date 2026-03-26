<?php
// GASTENBOEK - Opdracht 6, Hoofdstuk 9

// STAP 1: VERBINDING MAKEN MET DE DATABASE (via PDO)
$host     = "localhost";
$gebruiker = "root";
$wachtwoord = "";
$database = "gastenboek";

try {
    // Maak verbinding via PDO
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $gebruiker, $wachtwoord);

    // Zorg dat PDO fouten laat zien als er iets misgaat
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Verbinding mislukt: " . $e->getMessage());
}

// STAP 2: VERWERK HET FORMULIER (als iemand op 'Opslaan' klikt)
if (isset($_POST['opslaan'])) {

    // Haal de ingevulde naam en het bericht op uit het formulier
    $naam    = $_POST['naam'];
    $bericht = $_POST['bericht'];

    // Sla naam en bericht op via een prepared statement (veiliger!)
    $sql  = "INSERT INTO berichten (naam, bericht) VALUES (:naam, :bericht)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':naam' => $naam, ':bericht' => $bericht]);

    // Herlaad de pagina zodat het nieuwe bericht zichtbaar wordt
    header("Location: opdracht6.php");
    exit();
}

// STAP 3: HAAL ALLE BERICHTEN OP UIT DE DATABASE
$stmt      = $pdo->query("SELECT * FROM berichten ORDER BY datumtijd DESC");
$berichten = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Gastenboek</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
            background-color: #f5f5f5;
        }

        h1 { color: #333; }

        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover { background-color: #45a049; }

        .bericht {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .bericht .naam-datum {
            font-weight: bold;
            color: #555;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .bericht .tekst { color: #333; }

        h2 { color: #333; }
    </style>
</head>
<body>

    <h1>Gastenboek</h1>

    <!-- HET FORMULIER -->
    <form method="POST" action="opdracht6.php">

        <label for="naam">Naam:</label>
        <input type="text" id="naam" name="naam" required>

        <label for="bericht">Bericht:</label>
        <input type="text" id="bericht" name="bericht" required>

        <button type="submit" name="opslaan">Opslaan</button>

    </form>

    <!-- ALLE BERICHTEN WEERGEVEN -->
    <h2>Berichten</h2>

    <?php foreach ($berichten as $rij): ?>
        <div class="bericht">
            <div class="naam-datum"><?= $rij['naam'] ?> - <?= $rij['datumtijd'] ?></div>
            <div class="tekst"><?= $rij['bericht'] ?></div>
        </div>
    <?php endforeach; ?>

</body>
</html>