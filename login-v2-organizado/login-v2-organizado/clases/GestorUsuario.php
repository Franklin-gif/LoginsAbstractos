<?php
// clases/GestorUsuario.php — Proyecto v2
// Clase concreta que maneja registro y login.
// Usa composición con Validador (no herencia, no abstractas).

require_once __DIR__ . '/Validador.php';

class GestorUsuario {
    private string $mensaje = "";
    private Validador $validador;

    public function __construct() {
        $this->validador = new Validador();
    }

    public function registrar(string $u, string $p): bool {
        if (!$this->validador->validar($u, $p)) {
            $this->mensaje = $this->validador->getMensaje();
            return false;
        }

        if (isset($_SESSION['usuarios_v2'][$u])) {
            $this->mensaje = "El usuario '$u' ya existe.";
            return false;
        }

        $_SESSION['usuarios_v2'][$u] = password_hash($p, PASSWORD_DEFAULT);
        $this->mensaje = "Usuario '$u' registrado correctamente.";
        return true;
    }

    public function login(string $u, string $p): bool {
        if (empty($u) || empty($p)) {
            $this->mensaje = "Completa todos los campos.";
            return false;
        }

        if (!isset($_SESSION['usuarios_v2'][$u])) {
            $this->mensaje = "El usuario '$u' no existe.";
            return false;
        }

        if (!password_verify($p, $_SESSION['usuarios_v2'][$u])) {
            $this->mensaje = "Contraseña incorrecta.";
            return false;
        }

        $_SESSION['logueado_v2'] = $u;
        $this->mensaje = "Bienvenido, $u.";
        return true;
    }

    public function getMensaje(): string { return $this->mensaje; }

    public function getAviso(): array {
        if (empty($this->mensaje)) return ['tipo' => '', 'texto' => ''];
        $esError = str_contains(strtolower($this->mensaje), 'error') 
                || str_contains(strtolower($this->mensaje), 'incorrecto')
                || str_contains(strtolower($this->mensaje), 'existe')
                || str_contains(strtolower($this->mensaje), 'completa')
                || str_contains(strtolower($this->mensaje), 'debe');
        return ['tipo' => $esError ? 'error' : 'exito', 'texto' => $this->mensaje];
    }
}
