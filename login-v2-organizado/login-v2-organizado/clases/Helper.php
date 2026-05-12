<?php
// clases/Helper.php — Proyecto v2

class Helper {
    public static function limpiar(string $dato): string {
        return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
    }

    public static function formatLog(string $msg, string $tipo = 'info'): array {
        return ['tipo' => $tipo, 'texto' => $msg];
    }
}
