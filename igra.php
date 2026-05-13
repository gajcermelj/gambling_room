<?php
session_start();

// Shranimo v sejo kot zahtevajo navodila
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['igraci'] = [
        ['ime' => $_POST['ime1'], 'priimek' => $_POST['priimek1'], 'naslov' => $_POST['naslov1']],
        ['ime' => $_POST['ime2'], 'priimek' => $_POST['priimek2'], 'naslov' => $_POST['naslov2']],
        ['ime' => $_POST['ime3'], 'priimek' => $_POST['priimek3'], 'naslov' => $_POST['naslov3']]
    ];
} else if (!isset($_SESSION['igraci'])) {
    header("Location: index.php");
    exit;
}

$igraci = $_SESSION['igraci'];
$rezultati_igre = [];

// Generiranje 3 kock za vsakega igralca
foreach ($igraci as $igralec) {
    $kocke = [rand(1, 6), rand(1, 6), rand(1, 6)];
    $sestevek = array_sum($kocke);
    
    $rezultati_igre[] = [
        'podatki' => $igralec,
        'kocke' => $kocke,
        'sestevek' => $sestevek
    ];
}

// Shranimo met v sejo
$_SESSION['rezultati_igre'] = $rezultati_igre;
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metanje kock</title>
    <style>
        * { box-sizing: border-box; }
        body { 
            margin: 0; padding: 40px 20px; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        h1 { text-align: center; color: #333; margin-bottom: 30px; }
        .container-wrapper { display: flex; justify-content: center; }
        .container { width: 100%; max-width: 900px; }
        .row { display: flex; gap: 20px; margin-bottom: 20px; justify-content: center; flex-wrap: wrap; }
        
        .player { 
            flex: 1; display: flex; flex-direction: column; align-items: center; 
            min-width: 250px; background: white; border-radius: 12px; 
            box-shadow: 0 8px 20px rgba(0,0,0,0.1); padding: 25px; 
        }
        .player h3 { color: #4a90e2; margin-top: 0; font-size: 22px; }

        .dice-container { display: flex; gap: 10px; margin: 15px 0; }
        .dice-container img { 
            width: 70px; height: 70px; 
            border-radius: 10px; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.2); 
        }
        
        .score-text { 
            font-size: 18px; font-weight: bold; color: #333; 
            visibility: hidden; margin-top: 15px; 
            background: #eef2f3; padding: 10px 20px; border-radius: 20px;
        }
        
        .bottom-info { 
            text-align: center; display: flex; flex-direction: column; align-items: center; 
            margin-top: 30px;
        }
        
        button { 
            background: #28a745; color: white; border: none; padding: 12px 30px; 
            border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; 
            visibility: hidden; box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
            transition: all 0.3s ease;
        }
        button:hover { background: #218838; transform: scale(1.05); }
    </style>
</head>
<body>

    <h1>Metanje kock poteka...</h1>
    
    <div class="container-wrapper">
        <div class="container">
            <div class="row">
                <?php foreach($rezultati_igre as $index => $rezultat): ?>
                <div class="player">
                    <h3><?php echo htmlspecialchars($rezultat['podatki']['ime']); ?></h3>
                    
                    <div class="dice-container">
                        <img src="slike/dice-anim.gif" class="anim-dice" alt="Mečem...">
                        <img src="slike/dice-anim.gif" class="anim-dice" alt="Mečem...">
                        <img src="slike/dice-anim.gif" class="anim-dice" alt="Mečem...">
                        
                        <img src="slike/dice<?php echo $rezultat['kocke'][0]; ?>.gif" class="real-dice" style="display:none;" alt="Kocka">
                        <img src="slike/dice<?php echo $rezultat['kocke'][1]; ?>.gif" class="real-dice" style="display:none;" alt="Kocka">
                        <img src="slike/dice<?php echo $rezultat['kocke'][2]; ?>.gif" class="real-dice" style="display:none;" alt="Kocka">
                    </div>
                    
                    <div class="score-text">Seštevek: <?php echo $rezultat['sestevek']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="bottom-info">
                <button id="rezultati-btn" onclick="window.location.href='rezultat.php'">Poglej rezultate!</button>
            </div>
        </div>
    </div>

    <script>
        setTimeout(function() {
            document.querySelectorAll('.anim-dice').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.real-dice').forEach(el => el.style.display = 'inline-block');
            document.querySelectorAll('.score-text').forEach(el => el.style.visibility = 'visible');
            
            document.querySelector('h1').innerText = "Kocke so padle!";
            document.getElementById('rezultati-btn').style.visibility = 'visible';
        }, 2000); 
    </script>

</body>
</html>