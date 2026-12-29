<?php
/**
 * Helper de configuración visual. Lee env.json (claves opcionales: tema, banner,
 * confianza, footer) y devuelve valores saneados con defaults. Compatible con PHP 7.4.
 * Nada del env.json llega crudo al HTML ni al <style>.
 */

if (!function_exists('ui_env')) {

    function ui_env()
    {
        static $env = null;
        if ($env === null) {
            $env = array();
            $file = __DIR__ . '/../env.json';
            if (is_readable($file)) {
                $raw = file_get_contents($file);
                if ($raw !== false) {
                    $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
                    $json = json_decode($raw, true);
                    if (is_array($json)) {
                        $env = $json;
                    }
                }
            }
        }
        return $env;
    }

    /** Acceso por ruta "a.b.c" con valor por defecto. */
    function ui_get($path, $default = null)
    {
        $node = ui_env();
        foreach (explode('.', $path) as $key) {
            if (is_array($node) && array_key_exists($key, $node)) {
                $node = $node[$key];
            } else {
                return $default;
            }
        }
        return $node === null ? $default : $node;
    }

    function ui_e($s)
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }

    function ui_text($path, $default = '')
    {
        $v = ui_get($path, $default);
        return is_scalar($v) ? trim((string) $v) : $default;
    }

    function ui_store_name()
    {
        $n = ui_text('general.nombreEmpresa', '');
        return $n !== '' ? $n : 'Mi tienda';
    }

    /** Valida un hex (#abc o #aabbcc) y lo normaliza a #rrggbb en minúsculas. */
    function ui_hex($v, $default = '#0071e3')
    {
        if (!is_string($v)) {
            return $default;
        }
        $v = trim($v);
        if (!preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $v)) {
            return $default;
        }
        $h = strtolower(substr($v, 1));
        if (strlen($h) === 3) {
            $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2];
        }
        return '#' . $h;
    }

    function ui_rgb($hex)
    {
        $hex = ltrim($hex, '#');
        return array(hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2)));
    }

    function ui_to_hex($rgb)
    {
        return sprintf('#%02x%02x%02x', max(0, min(255, round($rgb[0]))), max(0, min(255, round($rgb[1]))), max(0, min(255, round($rgb[2]))));
    }

    function ui_luminance($hex)
    {
        $c = ui_rgb($hex);
        foreach ($c as $i => $v) {
            $v = $v / 255;
            $c[$i] = $v <= 0.03928 ? $v / 12.92 : pow(($v + 0.055) / 1.055, 2.4);
        }
        return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
    }

    function ui_contrast($a, $b)
    {
        $la = ui_luminance($a);
        $lb = ui_luminance($b);
        $hi = max($la, $lb);
        $lo = min($la, $lb);
        return ($hi + 0.05) / ($lo + 0.05);
    }

    /** Mezcla $hex con $with (hex) en proporción $amount (0..1 de $with). */
    function ui_mix($hex, $with, $amount)
    {
        $a = ui_rgb($hex);
        $b = ui_rgb($with);
        return ui_to_hex(array(
            $a[0] + ($b[0] - $a[0]) * $amount,
            $a[1] + ($b[1] - $a[1]) * $amount,
            $a[2] + ($b[2] - $a[2]) * $amount,
        ));
    }

    /** Enlaces permitidos: #ancla, ruta relativa o http(s)://. */
    function ui_safe_link($v, $default = '#productos')
    {
        if (!is_string($v)) {
            return $default;
        }
        $v = trim($v);
        if ($v === '' || preg_match('/[\s"\'<>\\\\]/', $v)) {
            return $default;
        }
        if (preg_match('/^#[\w-]+$/', $v)) {
            return $v;
        }
        if (preg_match('#^https?://[^\s]+$#i', $v)) {
            return $v;
        }
        if (preg_match('#^(?!//)[\w\-./?=&\#%]+$#', $v) && strpos($v, ':') === false) {
            return $v;
        }
        return $default;
    }

    /** Imágenes permitidas: ruta relativa o http(s):// sin comillas, paréntesis ni espacios. */
    function ui_safe_img($v)
    {
        if (!is_string($v)) {
            return '';
        }
        $v = trim($v);
        if ($v === '' || preg_match('/[\s"\'()<>\\\\]/', $v)) {
            return '';
        }
        if (preg_match('#^https?://[^\s]+$#i', $v)) {
            return $v;
        }
        if (preg_match('#^(?!//)[\w\-./%]+$#', $v)) {
            return $v;
        }
        return '';
    }

    function ui_theme()
    {
        $brand = ui_hex(ui_get('tema.colorPrimario', ''), '#0071e3');
        $sec = ui_get('tema.colorSecundario', '');
        $brand2 = (is_string($sec) && trim($sec) !== '') ? ui_hex($sec, ui_mix($brand, '#000000', 0.18)) : ui_mix($brand, '#000000', 0.18);
        $dark = ui_mix($brand, '#000000', 0.28);

        // Texto de marca sobre blanco: oscurecer hasta contraste >= 4.5
        $ink = $brand;
        for ($i = 0; $i < 12 && ui_contrast($ink, '#ffffff') < 4.5; $i++) {
            $ink = ui_mix($ink, '#000000', 0.08);
        }

        // Texto sobre marca: blanco u oscuro, el que cumpla AA en ambos extremos del degradado
        $dk = '#1d1d1f';
        $minWhite = min(ui_contrast('#ffffff', $brand), ui_contrast('#ffffff', $brand2));
        $minDark = min(ui_contrast($dk, $brand), ui_contrast($dk, $brand2));
        if ($minWhite >= 4.5) {
            $on = '#ffffff';
        } elseif ($minDark >= 4.5) {
            $on = $dk;
        } elseif ($minWhite >= 3.0) {
            // Ninguno llega a 4.5: blanco si cumple AA para texto grande/negrita (>= 3)
            $on = '#ffffff';
        } else {
            $on = $minWhite >= $minDark ? '#ffffff' : $dk;
        }

        return array(
            'brand' => $brand,
            'brand2' => $brand2,
            'dark' => $dark,
            'ink' => $ink,
            'on' => $on,
            'rgb' => implode(',', ui_rgb($brand)),
            'tint' => ui_mix($brand, '#ffffff', 0.92),
            'tint2' => ui_mix($brand, '#ffffff', 0.84),
        );
    }

    /** Contenido del <style id="brand-theme">. */
    function ui_theme_css()
    {
        $t = ui_theme();
        return ':root{'
            . '--brand:' . $t['brand'] . ';'
            . '--brand-rgb:' . $t['rgb'] . ';'
            . '--brand-2:' . $t['brand2'] . ';'
            . '--brand-dark:' . $t['dark'] . ';'
            . '--brand-ink:' . $t['ink'] . ';'
            . '--on-brand:' . $t['on'] . ';'
            . '--brand-grad:linear-gradient(135deg,' . $t['brand'] . ' 0%,' . $t['brand2'] . ' 100%);'
            . '--brand-tint:' . $t['tint'] . ';'
            . '--brand-tint-2:' . $t['tint2'] . ';'
            . '}';
    }

    function ui_banner()
    {
        $activo = ui_get('banner.activo', true);
        if (is_string($activo)) {
            $activo = !in_array(strtolower(trim($activo)), array('false', '0', 'no', ''), true);
        }
        $titulo = ui_text('banner.titulo', '');
        $sub = ui_get('banner.subtitulo', null);
        $btn = ui_get('banner.textoBoton', null);
        return array(
            'activo' => (bool) $activo,
            'imagen' => ui_safe_img(ui_get('banner.imagen', '')),
            'titulo' => $titulo !== '' ? $titulo : ui_store_name(),
            'subtitulo' => is_string($sub) ? trim($sub) : 'Descubre nuestros productos y compra fácil y seguro.',
            'textoBoton' => (is_string($btn) && trim($btn) !== '') ? trim($btn) : 'Ver productos',
            'enlaceBoton' => ui_safe_link(ui_get('banner.enlaceBoton', '#productos'), '#productos'),
        );
    }

    function ui_trust_active()
    {
        $a = ui_get('confianza.activo', true);
        if (is_string($a)) {
            $a = !in_array(strtolower(trim($a)), array('false', '0', 'no', ''), true);
        }
        return (bool) $a;
    }

    function ui_trust_items()
    {
        $default = array(
            array('icono' => 'envio', 'texto' => 'Envío a todo el país'),
            array('icono' => 'seguro', 'texto' => 'Pago seguro'),
            array('icono' => 'whatsapp', 'texto' => 'Atención por WhatsApp'),
        );
        $items = ui_get('confianza.items', null);
        if (!is_array($items) || !count($items)) {
            return $default;
        }
        $out = array();
        foreach (array_slice($items, 0, 4) as $it) {
            if (!is_array($it) || !isset($it['texto']) || !is_scalar($it['texto']) || trim((string) $it['texto']) === '') {
                continue;
            }
            $out[] = array(
                'icono' => isset($it['icono']) && is_string($it['icono']) ? $it['icono'] : '',
                'texto' => trim((string) $it['texto']),
            );
        }
        return count($out) ? $out : $default;
    }

    function ui_footer_description()
    {
        $d = ui_text('footer.descripcion', '');
        return $d !== '' ? $d : 'Productos de calidad, atención cercana y compra segura. Estamos para ayudarte en cada pedido.';
    }

    function ui_payment_methods()
    {
        $m = ui_get('footer.mediosPago', null);
        $out = array();
        if (is_array($m)) {
            foreach (array_slice($m, 0, 8) as $x) {
                if (is_scalar($x) && trim((string) $x) !== '') {
                    $out[] = trim((string) $x);
                }
            }
        }
        return count($out) ? $out : array('Tarjeta', 'PSE', 'Nequi', 'Contra entrega');
    }

    /** SVG inline por nombre (lista permitida; otro valor = check genérico). */
    function ui_icon($name)
    {
        $o = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">';
        switch ($name) {
            case 'envio':
                $p = '<rect x="1" y="3" width="15" height="13" rx="1"></rect><path d="M16 8h4l3 3v5h-7z"></path><circle cx="5.5" cy="18.5" r="2"></circle><circle cx="18.5" cy="18.5" r="2"></circle>';
                break;
            case 'seguro':
                $p = '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline>';
                break;
            case 'whatsapp':
                $p = '<path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 21l2.1-5.4A8.4 8.4 0 1 1 21 11.5z"></path><path d="M9 9.5c.5 2 2.5 4 5 5l1.5-1.5-2-1-1 .8c-.8-.4-1.600-1.200-2-2l.8-1-1-2z"></path>';
                break;
            case 'devolucion':
                $p = '<polyline points="1 4 1 10 7 10"></polyline><path d="M3.5 15a9 9 0 1 0 2.1-9.4L1 10"></path>';
                break;
            case 'calidad':
                $p = '<circle cx="12" cy="9" r="6"></circle><path d="M8.5 14.5 7 22l5-3 5 3-1.500-7.500"></path>';
                break;
            case 'tarjeta':
                $p = '<rect x="1" y="4" width="22" height="16" rx="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line>';
                break;
            default:
                $p = '<circle cx="12" cy="12" r="10"></circle><polyline points="8 12 11 15 16 9"></polyline>';
        }
        return $o . $p . '</svg>';
    }
}
