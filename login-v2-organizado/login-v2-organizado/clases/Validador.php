<?php
// clases/Validador.php — Proyecto v2
// Clase simple: valida datos. Sin interfaz, sin herencia.

class Validador {
    private string $mensaje = "";

    public function validar(string $u, string $p): bool {
        if (strlen($u) < 3) {
            $this->mensaje = "El usuario debe tener al menos 3 caracteres.";
            return false;
        }
        if (strlen($p) < 4) {
            $this->mensaje = "La contraseña debe tener al menos 4 caracteres.";
            return false;
        }
        return true;
    }

    public function getMensaje(): string {
        return $this->mensaje;
    }
}
