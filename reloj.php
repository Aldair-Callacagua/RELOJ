<!DOCTYPE html>
<html>
<head>
    <title>Reloj en Espejo</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>¿Qué hora ves en el espejo?</h2>
    
    <form method="post">
        <input type="text" name="hora" placeholder="hh:mm" value="<?php echo isset($_POST['hora']) ? htmlspecialchars($_POST['hora']) : ''; ?>">
        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['hora'])) {
        $entrada = trim($_POST['hora']);
        
        if (preg_match('/^(\d{1,2}):(\d{2})$/', $entrada, $matches)) {
            $h = (int)$matches[1];
            $m = (int)$matches[2];
            
            if ($h >= 0 && $h <= 12 && $m >= 0 && $m < 60) {
                $h = ($h == 12) ? 0 : $h;
                $nueva_h = 11 - $h;
                $nueva_m = $m > 0 ? 60 - $m : 0;
                
                if ($nueva_m == 60) {
                    $nueva_m = 0;
                    $nueva_h++;
                }
                
                $nueva_h = $nueva_h % 12;
                $nueva_h = $nueva_h ?: 12;
                
                echo "<p><b>La hora real es: " . sprintf("%02d:%02d", $nueva_h, $nueva_m) . "</b></p>";
            } else {
                echo "<p style='color:red'>Valores fuera de rango (hora 0-12, minutos 0-59)</p>";
            }
        } else {
            echo "<p style='color:red'>Formato inválido. Usa hh:mm (ej: 09:40)</p>";
        }
    }
    ?>
</body>
</html>