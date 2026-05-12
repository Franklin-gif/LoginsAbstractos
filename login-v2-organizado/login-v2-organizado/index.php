<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . '/clases/Helper.php';
require_once __DIR__ . '/clases/GestorUsuario.php';

$gestor     = new GestorUsuario();
$logs       = [];
$activeBox  = '';      // 'validador' | 'gestor'
$activeMethod = '';    // nombre del método activo

// --- REGISTRO ---
if (isset($_POST['btn_registrar'])) {
    $u = Helper::limpiar($_POST['usuario'] ?? '');
    $p = Helper::limpiar($_POST['password'] ?? '');

    if (!$gestor->registrar($u, $p)) {
        $activeBox    = 'validador';
        $activeMethod = 'validar';
        $logs[] = Helper::formatLog("Validación fallida: " . $gestor->getMensaje(), 'error');
    } else {
        $activeBox    = 'gestor';
        $activeMethod = 'registrar';
        $logs[] = Helper::formatLog("Registrado: $u", 'ok');
    }
}

// --- LOGIN ---
if (isset($_POST['btn_login'])) {
    $u = Helper::limpiar($_POST['usuario'] ?? '');
    $p = Helper::limpiar($_POST['password'] ?? '');

    if (!$gestor->login($u, $p)) {
        $activeBox    = 'gestor';
        $activeMethod = 'login';
        $logs[] = Helper::formatLog("Login fallido: " . $gestor->getMensaje(), 'error');
    } else {
        $activeBox    = 'gestor';
        $activeMethod = 'login';
        $logs[] = Helper::formatLog("Login exitoso: $u", 'ok');
    }
}

// --- LOGOUT ---
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

$aviso = $gestor->getAviso();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login v2 - Organizado sin Abstractas</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
    <div class="layout">
        <!-- FORMULARIO -->
        <div class="card">
            <div class="card-header">
                <h2><span class="dot dot-blue"></span> Organizado Sin Abstractas</h2>
                <p>Versión 2 — Clases simples, composición</p>
            </div>

            <?php if (!empty($aviso['texto'])): ?>
                <div class="aviso aviso--<?php echo $aviso['tipo']; ?>">
                    <?php echo $aviso['texto']; ?>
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

        <!-- DIAGRAMA UML -->
        <div class="flow-panel">
            <h3>Flujo de Ejecución</h3>

            <div class="uml-diagram">

                <!-- Helper -->
                <div class="uml-box">
                    <div class="uml-head">
                        <span class="badge badge-util">Util</span>
                        <span class="class-name">Helper</span>
                    </div>
                    <div class="uml-body">
                        <div class="uml-method">limpiar()</div>
                        <div class="uml-method">formatLog()</div>
                    </div>
                </div>

                <div class="arrow">
                    <span class="arrow-line"></span>
                    <span class="arrow-label">usa →</span>
                </div>

                <!-- Validador -->
                <div class="uml-box <?php echo ($activeBox == 'validador') ? 'active' : ''; ?>">
                    <div class="uml-head">
                        <span class="badge badge-class">Clase</span>
                        <span class="class-name">Validador</span>
                    </div>
                    <div class="uml-body">
                        <div class="uml-method <?php echo ($activeMethod == 'validar') ? 'highlight' : ''; ?>">
                            validar()
                        </div>
                        <div class="uml-method">getMensaje()</div>
                    </div>
                </div>

                <div class="arrow">
                    <span class="arrow-line"></span>
                    <span class="arrow-label">composición →</span>
                </div>

                <!-- GestorUsuario -->
                <div class="uml-box <?php echo ($activeBox == 'gestor') ? 'active' : ''; ?>">
                    <div class="uml-head">
                        <span class="badge badge-class">Clase</span>
                        <span class="class-name">GestorUsuario</span>
                    </div>
                    <div class="uml-body">
                        <div class="uml-method <?php echo ($activeMethod == 'registrar') ? 'highlight' : ''; ?>">
                            registrar()
                        </div>
                        <div class="uml-method <?php echo ($activeMethod == 'login') ? 'highlight' : ''; ?>">
                            login()
                        </div>
                        <div class="uml-method">getAviso()</div>
                    </div>
                </div>

                <div class="v2-nota">
                    ✓ Código separado en archivos.<br>
                    ✓ Clases con responsabilidad única.<br>
                    ✗ Sin herencia ni contratos formales.
                </div>
            </div>

            <div class="exec-log">
                <div class="log-title">Consola de ejecución</div>
                <?php foreach($logs as $entry): ?>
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
