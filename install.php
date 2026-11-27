<?php
/**
 * ASOCIACIÓN HAVEN - INSTALADOR AUTOMÁTICO DE BASE DE DATOS
 * Ejecuta el script SQL en XAMPP con un solo clic.
 */
require_once __DIR__ . '/config/config.php';

$mensaje = null;
$tipo = 'info';
$tablas_creadas = [];
$total_registros = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['auto'])) {
    $db_host = '127.0.0.1';
    $db_port = '3306';
    $db_user = $_POST['db_user'] ?? 'root';
    $db_pass = $_POST['db_pass'] ?? '';
    $db_name = 'asociacion_haven';

    try {
        // Conexión sin base de datos para crearla si no existe
        $conn = new PDO("mysql:host={$db_host};port={$db_port};charset=utf8mb4", $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        $sql_file = __DIR__ . '/database.sql';
        if (!file_exists($sql_file)) {
            throw new Exception("El archivo database.sql no se encuentra en el directorio raíz.");
        }

        $sql_content = file_get_contents($sql_file);
        
        // Ejecución de comandos SQL
        $conn->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
        $conn->exec("USE `{$db_name}`;");

        // Dividir por sentencias respetando delimitadores
        $queries = explode(";\n", $sql_content);
        foreach ($queries as $query) {
            $q = trim($query);
            if (!empty($q)) {
                $conn->exec($q);
            }
        }

        $mensaje = "¡Base de datos <strong>'{$db_name}'</strong> instalada y configurada exitosamente con todos los datos iniciales de Asociación Haven!";
        $tipo = 'success';

        // Contar tablas
        $stmt = $conn->query("SHOW TABLES");
        $tablas_creadas = $stmt->fetchAll(PDO::FETCH_COLUMN);

    } catch (Exception $e) {
        $mensaje = "Error en la instalación: " . $e->getMessage() . "<br><small>Asegúrate de que el servicio MySQL esté iniciado en tu panel de control de XAMPP.</small>";
        $tipo = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador de Base de Datos - Asociación Haven</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .install-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(91, 35, 131, 0.12);
            max-width: 650px;
            width: 100%;
            padding: 2.5rem;
            border: 1px solid rgba(91, 35, 131, 0.08);
            position: relative;
            overflow: hidden;
        }
        .install-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #5B2383, #00A89D, #E84E38, #F6B22B);
        }
        .logo-badge {
            width: 72px;
            height: 72px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 20px rgba(91, 35, 131, 0.15);
            background: #fff;
            padding: 8px;
        }
        .logo-badge img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
    </style>
</head>
<body>

<div class="install-card">
    <div class="text-center" style="text-align: center;">
        <div class="logo-badge" style="margin: 0 auto 1.5rem auto;">
            <img src="assets/images/logo-haven.png" alt="Asociación Haven">
        </div>
        <h1 style="font-family: 'Outfit', sans-serif; color: #5B2383; font-size: 1.8rem; margin-bottom: 0.5rem; font-weight: 700;">
            Asistente de Base de Datos XAMPP
        </h1>
        <p style="color: #64748b; font-size: 0.95rem; margin-bottom: 2rem;">
            Plataforma Integral de <strong>Asociación Haven</strong> &bull; Campamento Haven
        </p>
    </div>

    <?php if ($mensaje): ?>
        <div style="padding: 1rem 1.25rem; border-radius: 14px; margin-bottom: 1.5rem; font-size: 0.95rem; line-height: 1.5; 
            <?= $tipo === 'success' ? 'background: #e6fffa; color: #007a70; border: 1px solid #b2f5ea;' : 'background: #fff5f5; color: #c53030; border: 1px solid #feb2b2;' ?>">
            <?= $mensaje ?>
        </div>

        <?php if ($tipo === 'success'): ?>
            <div style="background: #f8fafc; border-radius: 14px; padding: 1.25rem; margin-bottom: 2rem; border: 1px solid #e2e8f0;">
                <h4 style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; color: #475569; margin-bottom: 0.75rem; font-weight: 700;">
                    Tablas Creadas Exitosamente (<?= count($tablas_creadas) ?>):
                </h4>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    <?php foreach ($tablas_creadas as $t): ?>
                        <span style="background: #ffffff; border: 1px solid #cbd5e1; padding: 0.35rem 0.75rem; border-radius: 20px; font-size: 0.85rem; color: #334155; font-weight: 500;">
                            <?= htmlspecialchars($t) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="index.php" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none;">
                    Explorar Portal Web →
                </a>
                <a href="admin/login.php" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none;">
                    Ingresar al Panel Administrativo
                </a>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($tipo !== 'success'): ?>
        <form method="POST" action="">
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 1.5rem; margin-bottom: 1.5rem;">
                <h3 style="font-size: 1.05rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem;">Parámetros predeterminados de XAMPP:</h3>
                
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 0.4rem;">Servidor MySQL</label>
                    <input type="text" value="127.0.0.1:3306" disabled style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #cbd5e1; border-radius: 10px; background: #f1f5f9; color: #64748b;">
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 0.4rem;">Usuario de MySQL</label>
                    <input type="text" name="db_user" value="root" required style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 0.4rem;">Contraseña de MySQL (en XAMPP viene vacía por defecto)</label>
                    <input type="password" name="db_pass" value="" placeholder="Dejar vacío si no tiene contraseña" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff;">
                </div>
            </div>

            <div style="text-align: center;">
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.05rem; justify-content: center; font-weight: 700;">
                    Instalar Base de Datos Ahora (1 Clic)
                </button>
                <p style="font-size: 0.85rem; color: #94a3b8; margin-top: 1rem;">
                    O también puedes importar directamente el archivo <code>database.sql</code> desde <strong>phpMyAdmin</strong>.
                </p>
            </div>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
