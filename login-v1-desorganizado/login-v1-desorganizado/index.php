<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

// Variables sueltas, sin organización
$mensaje = "";
$tipo_aviso = "";
$log_consola = [];

// ---- REGISTRO ----
if (isset($_POST['btn_registrar'])) {
    $usuario = trim(htmlspecialchars($_POST['usuario'] ?? '', ENT_QUOTES, 'UTF-8'));
    $password = trim(htmlspecialchars($_POST['password'] ?? '', ENT_QUOTES, 'UTF-8'));

    // Validaciones sueltas aquí mismo
    if (strlen($usuario) < 3) {
        $mensaje = "El usuario debe tener al menos 3 caracteres.";
        $tipo_aviso = "error";
        $log_consola[] = ["tipo" => "error", "texto" => "Validación fallida: usuario muy corto"];
    } elseif (strlen($password) < 4) {
        $mensaje = "La contraseña debe tener al menos 4 caracteres.";
        $tipo_aviso = "error";
        $log_consola[] = ["tipo" => "error", "texto" => "Validación fallida: contraseña muy corta"];
    } elseif (isset($_SESSION['usuarios'][$usuario])) {
        $mensaje = "El usuario '$usuario' ya existe.";
        $tipo_aviso = "error";
        $log_consola[] = ["tipo" => "error", "texto" => "Usuario duplicado: $usuario"];
    } else {
        // Guardar en sesión directamente
        $_SESSION['usuarios'][$usuario] = md5($password); // md5 sin sal, inseguro, desordenado
        $mensaje = "Usuario '$usuario' registrado. Inicia sesión.";
        $tipo_aviso = "exito";
        $log_consola[] = ["tipo" => "ok", "texto" => "Registrado: $usuario (md5 sin sal)"];
    }
}

// ---- LOGIN ----
if (isset($_POST['btn_login'])) {
    $usuario = trim(htmlspecialchars($_POST['usuario'] ?? '', ENT_QUOTES, 'UTF-8'));
    $password = trim(htmlspecialchars($_POST['password'] ?? '', ENT_QUOTES, 'UTF-8'));

    if (empty($usuario) || empty($password)) {
        $mensaje = "Completa todos los campos.";
        $tipo_aviso = "error";
        $log_consola[] = ["tipo" => "error", "texto" => "Campos vacíos"];
    } elseif (!isset($_SESSION['usuarios'][$usuario])) {
        $mensaje = "El usuario '$usuario' no existe.";
        $tipo_aviso = "error";
        $log_consola[] = ["tipo" => "error", "texto" => "Usuario no encontrado: $usuario"];
    } elseif ($_SESSION['usuarios'][$usuario] !== md5($password)) {
        $mensaje = "Contraseña incorrecta.";
        $tipo_aviso = "error";
        $log_consola[] = ["tipo" => "error", "texto" => "Contraseña no coincide"];
    } else {
        $_SESSION['logueado'] = $usuario;
        $mensaje = "Bienvenido, $usuario.";
        $tipo_aviso = "exito";
        $log_consola[] = ["tipo" => "ok", "texto" => "Login exitoso: $usuario"];
    }
}

// ---- LOGOUT ----
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login v1 - Sin Estructura</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
    <div class="layout">
        <div class="card">
            <div class="card-header">
                <h2><span class="dot dot-red"></span> Sin Estructura</h2>
                <p>Versión 1 — Todo mezclado en index.php</p>
            </div>

            <?php if (!empty($mensaje)): ?>
                <div class="aviso aviso--<?php echo $tipo_aviso; ?>">
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="field">
                    <label>Usuario</label>
                    <input type="text" name="usuario" placeholder="Ej: abernal" required>
                </div>
                <div class="field">
                    <label>Contraseña</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <div class="botones">
                    <button type="submit" name="btn_login" class="btn btn-primary">Entrar</button>
                    <button type="submit" name="btn_registrar" class="btn btn-secondary">Registrar</button>
                </div>
            </form>
        </div>

        <!-- DIAGRAMA: muestra el caos — todo en index.php -->
        <div class="flow-panel">
            <h3>Flujo de Ejecución</h3>

            <div class="uml-diagram">
                <div class="uml-box active solo-box">
                    <div class="uml-head">
                        <span class="badge badge-file">Archivo</span>
                        <span class="class-name">index.php</span>
                    </div>
                    <div class="uml-body">
                        <div class="uml-method <?php echo (isset($_POST['btn_registrar'])) ? 'highlight' : ''; ?>">
                            → Lógica de registro (líneas 14–35)
                        </div>
                        <div class="uml-method <?php echo (isset($_POST['btn_login'])) ? 'highlight' : ''; ?>">
                            → Lógica de login (líneas 38–60)
                        </div>
                        <div class="uml-method">→ Validaciones inline</div>
                        <div class="uml-method">→ HTML del formulario</div>
                        <div class="uml-method">→ CSS embebido (estilos)</div>
                        <div class="uml-method">→ Sesiones directas</div>
                    </div>
                </div>

                <div class="caos-nota">
                    ⚠ Todo el código vive en un solo archivo.<br>
                    Sin separación de responsabilidades.<br>
                    Contraseñas con MD5 sin sal.
                </div>
            </div>

            <div class="exec-log">
                <div class="log-title">Consola de ejecución</div>
                <?php foreach($log_consola as $entry): ?>
                    <div class="log-entry">
                        <span class="log-icon log-<?php echo $entry['tipo']; ?>">
                            <?php echo $entry['tipo'] === 'error' ? '✕' : '✓'; ?>
                        </span>
                        <span class="log-text"><?php echo $entry['texto']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>
