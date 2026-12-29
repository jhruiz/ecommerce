# Ecommerce

## Configuración visual (env.json)

`env.json` no se versiona (cada cliente tiene el suyo). Copia `env.example.json` como punto de partida. Todas las claves de esta sección son **opcionales**: si faltan, el sitio usa los defaults de la tabla, así que un `env.json` antiguo sigue funcionando.

| Clave | Default | Descripción |
|---|---|---|
| `tema.colorPrimario` | `#0071e3` | Color de marca en hex (`#abc` o `#aabbcc`). Un valor inválido vuelve al default. |
| `tema.colorSecundario` | derivado | Segundo color del degradado. Vacío = el primario oscurecido ~18 %. |
| `banner.activo` | `true` | `false` oculta el hero. La home conserva un `<h1>` oculto con el nombre de la tienda. |
| `banner.imagen` | `""` | Ruta relativa o URL `http(s)://` de la imagen. Vacío = degradado con el nombre de la tienda. |
| `banner.titulo` | nombre de la tienda | Título (`<h1>`) del hero. Vacío usa `general.nombreEmpresa`. |
| `banner.subtitulo` | "Descubre nuestros productos y compra fácil y seguro." | Texto bajo el título. |
| `banner.textoBoton` | "Ver productos" | Texto del botón. |
| `banner.enlaceBoton` | `#productos` | `#ancla`, ruta relativa o URL `http(s)://`. |
| `confianza.activo` | `true` | Muestra u oculta la franja de ventajas bajo el hero. |
| `confianza.items` | envío, pago seguro, WhatsApp | Hasta 4 elementos `{ "icono": "...", "texto": "..." }`. |
| `footer.descripcion` | texto genérico en español | Descripción bajo el nombre en el footer. |
| `footer.mediosPago` | Tarjeta, PSE, Nequi, Contra entrega | Lista de texto (hasta 8 píldoras, sin logos). |

Iconos válidos para `confianza.items[].icono`: `envio`, `seguro`, `whatsapp`, `devolucion`, `calidad`, `tarjeta`. Cualquier otro valor muestra un check.

El texto de contraste sobre el color de marca (blanco u oscuro) y el color de los enlaces se calculan automáticamente para cumplir contraste AA (4.5:1); con colores claros como `#ffcc00` el texto de botones y hero pasa a oscuro.

> `env.json` es público por diseño: el navegador lo descarga (`assets/js/general.js`). No guardes secretos en él.
