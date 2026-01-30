<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Radutskrift</h1>
        
        <form method="POST">
            <div class="form-group">
                <label for="text-input">Ange en sträng:</label>
                <input 
                    type="text" 
                    id="text-input" 
                    name="text" 
                    placeholder="T.ex. YOooooo" 
                    value="<?php echo isset($_POST['text']) ? htmlspecialchars($_POST['text']) : ''; ?>"
                    autofocus
                >
            </div>
            <button type="submit">Skriv ut</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['text'])) {
            $inputText = htmlspecialchars($_POST['text']);
            $radord = ["ett", "två", "tre", "fyra", "fem", "sex", "sju", "åtta", "nio", "tio"];
            echo '<div class="output">';
            echo '<h2>Resultat:</h2>';
            
            for ($i = 1; $i <= 10; $i++) {
                echo '<div class="line">';
                echo '<span class="line-number">Rad  ' . $radord[$i-1] . ':</span>';
                echo $inputText;
                echo '</div>';
            }
            
            echo '</div>';
        } else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            echo '<div class="output">';
            echo '<p class="no-output">Ange en sträng för att visa radnummer.</p>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>
