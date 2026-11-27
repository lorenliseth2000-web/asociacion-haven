<?php
/**
 * ASOCIACIÓN HAVEN - LOGIN ADMINISTRATIVO (DIRECTORA / DUEÑA)
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/icons.php';

// Si ya está logueado, redirigir al panel
if (!empty($_SESSION['admin_user'])) {
    header("Location: " . BASE_URL . "admin/index.php");
    exit;
}

$error = null;
$logout_msg = isset($_GET['logout']) ? 'Has cerrado sesión correctamente.' : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Por favor ingresa tu correo y contraseña.';
    } else {
        if ($db_connected && $pdo) {
            try {
                $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? LIMIT 1");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    // Actualizar último acceso
                    $update = $pdo->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
                    $update->execute([$user['id']]);

                    $_SESSION['admin_user'] = [
                        'id' => $user['id'],
                        'nombre' => $user['nombre'],
                        'email' => $user['email'],
                        'rol' => $user['rol']
                    ];

                    header("Location: " . BASE_URL . "admin/index.php");
                    exit;
                } else {
                    $error = 'Credenciales incorrectas. Verifica correo o contraseña.';
                }
            } catch (Exception $e) {
                $error = 'Error de conexión: ' . $e->getMessage();
            }
        } else {
            $error = 'La base de datos MySQL no está conectada. Verifica XAMPP.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrativo | <?= SITE_NAME ?></title>
    <link rel="icon" type="image/png" href="<?= ASSETS_URL ?>images/logo-haven.png">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/style.css?v=<?= time() ?>">
    <style>
        .admin-login-body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 10% 10%, rgba(67, 34, 120, 0.08) 0%, transparent 60%),
                        radial-gradient(circle at 90% 90%, rgba(20, 190, 189, 0.08) 0%, transparent 60%),
                        #F8FAFC;
            padding: 1.5rem;
        }
        .admin-login-card {
            width: 100%;
            max-width: 440px;
            background: #FFFFFF;
            border-radius: 28px;
            padding: 2.8rem 2.4rem;
            box-shadow: 0 20px 50px rgba(67, 34, 120, 0.12);
            border: 1.5px solid var(--haven-border);
            text-align: center;
        }
        .admin-logo-badge {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem auto;
            background: #FFFFFF;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(67, 34, 120, 0.1);
            border: 1.5px solid var(--haven-border);
            padding: 8px;
        }
        .admin-alert {
            padding: 0.85rem 1rem;
            border-radius: 12px;
            font-size: 0.88rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            text-align: left;
        }
        .admin-alert-error {
            background: #FFF5F5;
            color: #C53030;
            border: 1px solid #FEB2B2;
        }
        .admin-alert-info {
            background: #EBF8FF;
            color: #2B6CB0;
            border: 1px solid #BEE3F8;
        }
    </style>
</head>
<body class="admin-login-body">

    <div class="admin-login-card">
        <div class="admin-logo-badge">
            <img src="<?= ASSETS_URL ?>images/logo-haven-transparent.png" alt="Logo Asociación Haven" style="max-height: 60px; max-width: 60px; object-fit: contain;">
        </div>

        <span style="background: var(--haven-purple-subtle); color: var(--haven-purple); font-size: 0.78rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; padding: 0.35rem 0.85rem; border-radius: 20px; display: inline-block; margin-bottom: 0.6rem;">
            Panel de Dirección Haven
        </span>

        <h1 style="font-size: 1.75rem; color: var(--haven-dark); font-weight: 800; margin-bottom: 0.4rem;">
            Iniciar Sesión
        </h1>
        <p style="font-size: 0.88rem; color: var(--haven-gray-text); margin-bottom: 2rem;">
            Administración de convocatorias, publicaciones, estudiantes y voluntariado.
        </p>

        <?php if ($error): ?>
            <div class="admin-alert admin-alert-error">
                <?= haven_icon('alert-triangle', '', 18) ?>
                <div><?= htmlspecialchars($error) ?></div>
            </div>
        <?php endif; ?>

        <?php if ($logout_msg): ?>
            <div class="admin-alert admin-alert-info">
                <?= haven_icon('check-circle', '', 18) ?>
                <div><?= htmlspecialchars($logout_msg) ?></div>
            </div>
        <?php endif; ?>

        <form method="POST" action="" style="text-align: left;">
            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label class="form-label" style="font-size: 0.85rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.4rem; display: block;">
                    Correo Electrónico
                </label>
                <input 
                    type="email" 
                    name="email" 
                    required 
                    class="form-control" 
                    placeholder="admin@haven.org" 
                    value="<?= htmlspecialchars($_POST['email'] ?? 'admin@haven.org') ?>"
                    style="height: 48px; border-radius: 12px;"
                >
            </div>

            <div class="form-group" style="margin-bottom: 1.75rem;">
                <label class="form-label" style="font-size: 0.85rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.4rem; display: block;">
                    Contraseña
                </label>
                <input 
                    type="password" 
                    name="password" 
                    required 
                    class="form-control" 
                    placeholder="••••••••" 
                    style="height: 48px; border-radius: 12px;"
                >
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center; height: 50px; font-weight: 700;">
                <span>Acceder al Panel de Control</span>
                <?= haven_icon('arrow-right', '', 18) ?>
            </button>
        </form>

        <div style="margin-top: 2rem; border-top: 1px solid var(--haven-border); padding-top: 1.25rem; font-size: 0.82rem; color: var(--haven-gray-text);">
            <a href="<?= BASE_URL ?>index.php" style="color: var(--haven-teal); font-weight: 700; text-decoration: none;">
                &larr; Volver al Portal Público Haven
            </a>
        </div>
    </div>

</body>
</html>
