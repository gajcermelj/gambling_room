<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spletna aplikacija - Kocke</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { box-sizing: border-box; }
        body { 
            margin: 0; 
            padding: 40px 20px; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .header-container {
            text-align: center;
            margin-bottom: 30px;
        }

        h1 { color: #333; margin: 0; }

        /* Kontejner za kocko, ki omogoča absolutno pozicioniranje nevidnega gumba */
        .dice-wrapper {
            position: relative;
            display: inline-block;
            cursor: default;
        }

        /* Neviden gumb čez kocko */
        .invisible-btn {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0; /* Gumb je popolnoma neviden */
            cursor: pointer;
            border: none;
            padding: 0;
        }

        form { display: flex; justify-content: center; margin-top: 30px; }
        .container { width: 100%; max-width: 900px; }
        .row { display: flex; gap: 20px; margin-bottom: 30px; justify-content: center; flex-wrap: wrap; }
        
        /* Kartice za igralce */
        .player { 
            flex: 1; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            gap: 10px; 
            min-width: 250px; 
            background: white;
            border-radius: 12px; 
            box-shadow: 0 8px 20px rgba(0,0,0,0.1); 
            padding: 25px; 
        }
        .player h3 { margin-top: 0; color: #4a90e2; }
        
        input[type="text"] { 
            width: 100%; 
            padding: 10px 12px; 
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        
        button.submit-btn { 
            background: #4a90e2; 
            color: white; 
            border: none; 
            padding: 12px 30px; 
            border-radius: 8px; 
            font-size: 18px; 
            font-weight: bold;
            cursor: pointer; 
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.4);
            transition: all 0.3s ease;
        }
        button.submit-btn:hover { background: #357abd; transform: scale(1.05); }
    </style>
</head>
<body>

    <div class="header-container">
        <h1>
            Igra s kockami 
            <span class="dice-wrapper">
                🎲
                <button class="invisible-btn" onclick="showCredits()"></button>
            </span>
        </h1>
        <p>Vnesite podatke treh igralcev in preizkusite svojo srečo!</p>
    </div>
    
    <form action="igra.php" method="POST">
        <div class="container">
            <div class="row">
                <div class="player">
                    <h3>Igralec 1</h3>
                    <input type="text" name="ime1" placeholder="Vnesi ime" required>
                    <input type="text" name="priimek1" placeholder="Vnesi priimek" required>
                    <input type="text" name="naslov1" placeholder="Vnesi naslov" required>
                </div>
                <div class="player">
                    <h3>Igralec 2</h3>
                    <input type="text" name="ime2" placeholder="Vnesi ime" required>
                    <input type="text" name="priimek2" placeholder="Vnesi priimek" required>
                    <input type="text" name="naslov2" placeholder="Vnesi naslov" required>
                </div>
                <div class="player">
                    <h3>Igralec 3</h3>
                    <input type="text" name="ime3" placeholder="Vnesi ime" required>
                    <input type="text" name="priimek3" placeholder="Vnesi priimek" required>
                    <input type="text" name="naslov3" placeholder="Vnesi naslov" required>
                </div>
            </div>
            <div class="row">
                <button type="submit" class="submit-btn">Vrzi kocke!</button>
            </div>
        </div>
    </form>

    <script>
        function showCredits() {
            Swal.fire({
                title: 'Informacije o projektu',
                text: 'credits Gaj Čermelj 4.RA',
                icon: 'info',
                confirmButtonText: 'V redu',
                confirmButtonColor: '#4a90e2'
            });
        }
    </script>
</body>
</html>