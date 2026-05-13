<?php
session_start();

if (!isset($_SESSION['rezultati_igre'])) {
    header("Location: index.php");
    exit;
}

$rezultati = $_SESSION['rezultati_igre'];

// Sortiranje od največjega do najmanjšega
usort($rezultati, function($a, $b) {
    return $b['sestevek'] <=> $a['sestevek'];
});

// Določanje zmagovalcev
$najvecjiRezultat = $rezultati[0]['sestevek'];
$zmagovalci = [];
foreach ($rezultati as $rez) {
    if ($rez['sestevek'] == $najvecjiRezultat) {
        $zmagovalci[] = $rez['podatki']['ime'] . ' ' . $rez['podatki']['priimek'];
    }
}

// Razpored za stopničke: Indeks 1 (2. mesto), Indeks 0 (1. mesto), Indeks 2 (3. mesto)
$podiumOrder = [1, 0, 2];
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <title>Rezultati</title>
    <style>
        body { 
            background-color: #1a1a2e; 
            color: white; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            padding: 40px 20px; 
            margin: 0;
            overflow-x: hidden; /* Skrijemo drsnike zaradi ognjemeta */
        }
        
        h1 { color: #FFD700; text-transform: uppercase; letter-spacing: 2px; text-shadow: 0 0 10px rgba(255, 215, 0, 0.5); }

        .podium-container {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 15px;
            margin-top: 50px;
            height: 400px;
            z-index: 10; /* Da je podij pred ognjemetom */
        }

        .podium-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 220px;
            text-align: center;
        }

        .player-info {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            width: 100%;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        .player-name { color: #fff; font-weight: bold; font-size: 18px; margin-bottom: 5px; }
        .player-address { font-size: 13px; color: #b0b0b0; margin-bottom: 10px; }
        
        .dice span { 
            display: inline-block; width: 35px; height: 35px; line-height: 35px; 
            text-align: center; background: white; color: black; 
            margin: 0 4px; border-radius: 6px; font-weight: bold; font-size: 16px;
        }
        
        .score { margin-top: 12px; color: #4ade80; font-size: 18px; font-weight: bold; }

        /* Stopničke z lepim 3D izgledom */
        .step {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 45px;
            font-weight: bold;
            color: rgba(0,0,0,0.6);
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            box-shadow: inset 0 10px 20px rgba(255,255,255,0.4), 0 5px 15px rgba(0,0,0,0.5);
        }
        
        /* Barve stopničk */
        .step-0 { height: 200px; background: linear-gradient(to bottom, #FFDF00, #D4AF37); } /* 1. mesto */
        .step-1 { height: 140px; background: linear-gradient(to bottom, #E0E0E0, #A9A9A9); } /* 2. mesto */
        .step-2 { height: 90px; background: linear-gradient(to bottom, #CD7F32, #8B4513); }  /* 3. mesto */

        .winner-announcement {
            margin-top: 40px;
            text-align: center;
            background: rgba(255, 215, 0, 0.1);
            border: 2px solid #FFD700;
            padding: 20px 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.2);
            z-index: 10;
        }
        
        .winner-title { font-size: 22px; color: #FFD700; margin-bottom: 10px; text-transform: uppercase; }
        .winner-names { font-size: 28px; color: white; font-weight: bold; }
        .timer { color: #888; font-size: 14px; margin-top: 30px; z-index: 10; }
    </style>
</head>
<body>

    <h1>Rezultati igre</h1>

    <div class="podium-container">
        <?php foreach ($podiumOrder as $index): ?>
            <div class="podium-item">
                <div class="player-info">
                    <div class="player-name">
                        <?php echo htmlspecialchars($rezultati[$index]['podatki']['ime'] . ' ' . $rezultati[$index]['podatki']['priimek']); ?>
                    </div>
                    <div class="player-address">
                        <?php echo htmlspecialchars($rezultati[$index]['podatki']['naslov']); ?>
                    </div>
                    
                    <div class="dice">
                        <span><?php echo $rezultati[$index]['kocke'][0]; ?></span>
                        <span><?php echo $rezultati[$index]['kocke'][1]; ?></span>
                        <span><?php echo $rezultati[$index]['kocke'][2]; ?></span>
                    </div>
                    
                    <div class="score">
                        Točke: <?php echo $rezultati[$index]['sestevek']; ?>
                    </div>
                </div>
                <div class="step step-<?php echo $index; ?>">
                    <?php echo $index + 1; ?>.
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="winner-announcement">
        <div class="winner-title">🏆 Zmagovalec 🏆</div>
        <div class="winner-names">
            <?php echo implode('<br>', $zmagovalci); ?>
        </div>
    </div>
    
    <div class="timer">Preusmeritev na začetek čez 10 sekund...</div>

    <script>
        setTimeout(function() {
            window.location.href = "index.php";
        }, 10000); 
    </script>

    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
        // Nastavimo, da ognjemet traja 10 sekund (toliko kot čakamo na preusmeritev)
        var duration = 10 * 1000;
        var animationEnd = Date.now() + duration;
        var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

        function randomInRange(min, max) {
            return Math.random() * (max - min) + min;
        }

        // Interval proži "eksplozije" ognjemeta
        var interval = setInterval(function() {
            var timeLeft = animationEnd - Date.now();

            if (timeLeft <= 0) {
                return clearInterval(interval);
            }

            var particleCount = 50 * (timeLeft / duration);
            
            // Ognjemet na levi
            confetti(Object.assign({}, defaults, { 
                particleCount, 
                origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } 
            }));
            
            // Ognjemet na desni
            confetti(Object.assign({}, defaults, { 
                particleCount, 
                origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } 
            }));
        }, 250);
    </script>

</body>
</html>