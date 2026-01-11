<?php
$resultado = null;
$error = "";
$num1 = "";
$num2 = "";
$operacion = "suma";

// Procesar el formulario
if (isset($_POST['calcular'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operacion = $_POST['operacion'];
    
    // Validar números
    if (is_numeric($num1) && is_numeric($num2)) {
        switch ($operacion) {
            case 'suma':
                $resultado = $num1 + $num2;
                break;
            case 'resta':
                $resultado = $num1 - $num2;
                break;
            case 'multiplicacion':
                $resultado = $num1 * $num2;
                break;
            case 'division':
                if ($num2 != 0) {
                    $resultado = $num1 / $num2;
                } else {
                    $error = "No se puede dividir entre cero";
                }
                break;
            case 'potencia':
                $resultado = pow($num1, $num2);
                break;
            case 'modulo':
                if ($num2 != 0) {
                    $resultado = $num1 % $num2;
                } else {
                    $error = "No se puede calcular el módulo con divisor cero";
                }
                break;
        }
    } else {
        $error = "Ingresa valores numéricos válidos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #bd25eb;
            --secondary-color: #921eaf;
            --accent-color: #bc60fa;
            --success-color: #10b981;
            --error-color: #ef4444;
            --dark-bg: #0f172a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #220f2a 0%, #321e3b 50%, #473355 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Los efectos de fondo AN*/
        body::before,
        body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.3;
            animation: float 8s ease-in-out infinite;
        }

        body::before {
            width: 400px;
            height: 400px;
            background: var(--primary-color);
            top: -200px;
            left: -200px;
        }

        body::after {
            width: 500px;
            height: 500px;
            background: var(--accent-color);
            bottom: -250px;
            right: -250px;
            animation-delay: 2s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) scale(1);
            }
            50% {
                transform: translateY(30px) scale(1.1);
            }
        }

        .calculadora-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            position: relative;
            z-index: 1;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .calculadora-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .calculadora-header h2 {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        .calculadora-header p {
            color: #64748b;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-control,
        .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(172, 37, 235, 0.1);
            outline: none;
        }

        .input-group-text {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            border: none;
            border-radius: 12px 0 0 12px;
            font-weight: 600;
        }

        .input-group .form-control {
            border-radius: 0 12px 12px 0;
        }

        .btn-calcular {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(172, 37, 235, 0.4);
            margin-top: 10px;
        }

        .btn-calcular:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(189, 37, 235, 0.6);
        }

        .btn-calcular:active {
            transform: translateY(0);
        }

        .resultado-box {
            margin-top: 25px;
            padding: 20px;
            border-radius: 12px;
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            border: 2px solid var(--success-color);
            animation: fadeIn 0.4s ease;
        }

        .error-box {
            margin-top: 25px;
            padding: 20px;
            border-radius: 12px;
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            border: 2px solid var(--error-color);
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .resultado-label {
            font-size: 0.85rem;
            color: #059669;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .resultado-valor {
            font-size: 2rem;
            font-weight: 700;
            color: #047857;
            word-break: break-all;
        }

        .error-label {
            font-size: 0.85rem;
            color: #dc2626;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .error-mensaje {
            font-size: 1rem;
            color: #b91c1c;
            font-weight: 500;
        }

        .operacion-icon {
            display: inline-block;
            width: 24px;
            height: 24px;
            margin-right: 8px;
        }

        .btn-limpiar {
            width: 100%;
            padding: 10px;
            background: #84648b;
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-limpiar:hover {
            background: #624769;
            transform: translateY(-1px);
        }

        @media (max-width: 576px) {
            .calculadora-container {
                padding: 25px;
            }

            .calculadora-header h2 {
                font-size: 1.5rem;
            }

            .resultado-valor {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="calculadora-container">
        <div class="calculadora-header">
            <h2>Calculadora</h2>
            <p>Realiza operaciones matemáticas básicas</p>
        </div>

        <form method="post">
            <div class="form-group">
                <label class="form-label">Primer Número</label>
                <div class="input-group">
                    <span class="input-group-text">N₁</span>
                    <input 
                        type="number" 
                        name="num1" 
                        class="form-control" 
                        step="any" 
                        placeholder="Ingresa el primer número"
                        value="<?php echo htmlspecialchars($num1); ?>"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Operación</label>
                <select name="operacion" class="form-select">
                    <option value="suma" <?php echo $operacion == 'suma' ? 'selected' : ''; ?>>
                        Suma (+)
                    </option>
                    <option value="resta" <?php echo $operacion == 'resta' ? 'selected' : ''; ?>>
                        Resta (−)
                    </option>
                    <option value="multiplicacion" <?php echo $operacion == 'multiplicacion' ? 'selected' : ''; ?>>
                        Multiplicación (×)
                    </option>
                    <option value="division" <?php echo $operacion == 'division' ? 'selected' : ''; ?>>
                        División (÷)
                    </option>
                    <option value="potencia" <?php echo $operacion == 'potencia' ? 'selected' : ''; ?>>
                        Potencia (^)
                    </option>
                    <option value="modulo" <?php echo $operacion == 'modulo' ? 'selected' : ''; ?>>
                        Módulo (%)
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Segundo Número</label>
                <div class="input-group">
                    <span class="input-group-text">N₂</span>
                    <input 
                        type="number" 
                        name="num2" 
                        class="form-control" 
                        step="any" 
                        placeholder="Ingresa el segundo número"
                        value="<?php echo htmlspecialchars($num2); ?>"
                        required
                    >
                </div>
            </div>

            <button type="submit" name="calcular" class="btn-calcular">
                Calcular
            </button>

            <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn-limpiar text-decoration-none text-center d-block">
                Limpiar
            </a>
        </form>

        <?php if ($resultado !== null && $error === ""): ?>
            <div class="resultado-box">
                <div class="resultado-label">Resultado</div>
                <div class="resultado-valor">
                    <?php 
                    // Formatear el resultado
                    if (is_float($resultado) && floor($resultado) != $resultado) {
                        echo number_format($resultado, 6, '.', ',');
                    } else {
                        echo number_format($resultado, 0, '.', ',');
                    }
                    ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="error-box">
                <div class="error-label">Error</div>
                <div class="error-mensaje"><?php echo htmlspecialchars($error); ?></div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>