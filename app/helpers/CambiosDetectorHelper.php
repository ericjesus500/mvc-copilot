<?php
namespace App\Mantenimiento\InspectorGlobal;

class CambiosDetectorHelper
{
    public static function hayCambios(string $rutaCache = 'descargas/cambios_cache.json'): bool
    {
        $archivos = glob('app/**/*.php', GLOB_BRACE);
        $modificaciones = [];

        foreach ($archivos as $archivo) {
            $modificaciones[$archivo] = filemtime($archivo);
        }

        if (!file_exists($rutaCache)) {
            file_put_contents($rutaCache, json_encode($modificaciones));
            return true;
        }

        $cache = json_decode(file_get_contents($rutaCache), true);
        foreach ($modificaciones as $archivo => $fecha) {
            if (!isset($cache[$archivo]) || $cache[$archivo] != $fecha) {
                file_put_contents($rutaCache, json_encode($modificaciones));
                return true;
            }
        }

        return false;
    }
}
