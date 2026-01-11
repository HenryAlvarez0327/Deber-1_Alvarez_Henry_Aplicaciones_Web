<?php
session_start();

if (!isset($_SESSION['entrada'])) $_SESSION['entrada'] = '';
if (!isset($_SESSION['resultado'])) $_SESSION['resultado'] = '';
if (!isset($_SESSION['historial'])) $_SESSION['historial'] = '';

if (isset($_POST['btn'])) {
    $b = $_POST['btn'];

    // Limpiar todo
    if ($b === 'C') {
        $_SESSION['entrada'] = '';
        $_SESSION['resultado'] = '';
        $_SESSION['historial'] = '';
    }

    // Borrar último carácter
    elseif ($b === 'DEL') {
        $_SESSION['entrada'] = substr($_SESSION['entrada'], 0, -1);
    }

    // Cambiar signo ±
    elseif ($b === 'PM') {
        if (preg_match('/([\d\.]+)$/', $_SESSION['entrada'], $m)) {
            $num = $m[1];
            $nuevo = ($num[0] === '-') ? substr($num, 1) : '-' . $num;
            $_SESSION['entrada'] = preg_replace('/([\d\.]+)$/', $nuevo, $_SESSION['entrada']);
        }
    }

    // Porcentaje %
    elseif ($b === '%') {
        if (preg_match('/([\d\.]+)$/', $_SESSION['entrada'], $m)) {
            $valor = $m[1] / 100;
            $_SESSION['entrada'] = preg_replace('/([\d\.]+)$/', $valor, $_SESSION['entrada']);
        }
    }

    // Calcular
    elseif ($b === '=') {
        $exp = $_SESSION['entrada'];

        if (preg_match('/([\d\.]+)([\+\-\*\/])([\d\.]+)/', $exp, $m)) {
            $n1 = $m[1];
            $op = $m[2];
            $n2 = $m[3];

            $_SESSION['historial'] = "$n1 $op $n2";

            switch ($op) {
                case '+': $res = $n1 + $n2; break;
                case '-': $res = $n1 - $n2; break;
                case '*': $res = $n1 * $n2; break;
                case '/': $res = ($n2 != 0) ? $n1 / $n2 : 'Error'; break;
            }

            $_SESSION['resultado'] = $res;
            $_SESSION['entrada'] = '';
        }
    }

    // Números y operadores
    else {
        $_SESSION['entrada'] .= $b;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<div class="calc">
    <h2 class="titulo-calc"><i class="fa-solid fa-calculator"></i> Calculadora</h2>
    <div class="display">
        <div class="history"><?php echo $_SESSION['historial']; ?></div>
        <div class="result">
            <?php
            echo $_SESSION['entrada'] !== ''
                ? $_SESSION['entrada']
                : $_SESSION['resultado'];
            ?>
        </div>
    </div>

    <form method="POST" class="teclado">

        <button name="btn" value="DEL" class="btn del">⌫</button>
        <button name="btn" value="C" class="btn c">C</button>
        <button name="btn" value="%" class="btn op">%</button>
        <button name="btn" value="+" class="btn op">+</button>
        
        
        <button name="btn" value="7" class="btn num">7</button>
        <button name="btn" value="8" class="btn num">8</button>
        <button name="btn" value="9" class="btn num">9</button>
        <button name="btn" value="-" class="btn op">−</button>
        

        <button name="btn" value="4" class="btn num">4</button>
        <button name="btn" value="5" class="btn num">5</button>
        <button name="btn" value="6" class="btn num">6</button>
        <button name="btn" value="*" class="btn op">×</button>

        <button name="btn" value="1" class="btn num">1</button>
        <button name="btn" value="2" class="btn num">2</button>
        <button name="btn" value="3" class="btn num">3</button>
        <button name="btn" value="/" class="btn op">/</button>

        <button name="btn" value="0" class="btn num">0</button>
        <button name="btn" value="." class="btn num">.</button>
        <button name="btn" value="PM" class="btn op">±</button>
        <button name="btn" value="=" class="btn equal">=</button>

    </form>

</div>

</body>
</html>
