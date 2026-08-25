# ScrapArte Bolivia — Sistema Web de Gestión de Ventas e Inventario

**Versión:** 5.0 — Categoría↔Producto directa + modo oscuro corregido + validaciones anti-duplicados
**Institución:** Instituto Tecnológico Marcelo Quiroga Santa Cruz (ITMQSC)
**Carrera:** Sistemas Informáticos
**Caso de uso:** Librería Scrap Arte Bolivia

---

## 🆕 Novedades v5.0

- **CATEGORIA 1─N PRODUCTO directa:** se quitó la tabla intermedia "subcategoria" (no se veía conectada con claridad en el diagrama de phpMyAdmin). Ahora `producto.idcategoria` es una FK directa a `categoria.idcategoria`, visible en el Diseñador de phpMyAdmin como una sola línea. Incluye `scraparte_migracion_v5.sql` para actualizar una base ya cargada sin perder datos (además de `scraparte_normalizado.sql`, que recrea todo desde cero).
- **Sin duplicados:** no se pueden crear dos categorías con el mismo nombre (avisa "ya existe"), ni dos productos con el mismo código (avisa "ya está registrado"). Reforzado con UNIQUE en la base de datos y validado también en el formulario.
- **Categorías: buscador y activar/desactivar** desde su propio módulo, además de crear/editar y ver cuántos productos tiene cada una. No se puede eliminar una categoría con productos asociados.
- **Modo oscuro corregido de verdad:** selects, `<input type="file">` y buscadores (incluido el del historial de ventas) ahora se ven con buen contraste en oscuro — se agregó `color-scheme` y estilos propios para que el navegador ya no los pinte con su paleta por defecto.
- **Restricciones extra en la base de datos:** `CHECK (stock >= 0)` y `CHECK (stock_minimo >= 0)` como respaldo, además de la lógica que ya impedía vender más de lo que hay.
- **Buscador de Nueva Venta más inteligente:** al escribir un término general (ej. "cartulina") muestra todas las variantes con su stock; también busca por marca (ej. "Faber"). Los resultados con más stock y mejor coincidencia aparecen primero, y no deja agregar al carrito un producto sin stock.
- **Home con más vida:** logo con movimiento más marcado, burbujas sumadas a las partículas y manchas de tinta, el fondo reacciona levemente al mouse, y todo se detiene automáticamente si el usuario tiene activada la preferencia de "menos movimiento" del sistema operativo.
- **Galería de Productos con más color:** marco y brillo verde al pasar el mouse, categoría como etiqueta, imagen con más profundidad.

---

## Novedades v4.1

- **Ventas por Unidad (1–9) y por Mayor (10+):** el sistema detecta el tipo automáticamente según la cantidad — no se elige a mano. Se ve como una etiqueta en cada ticket y se puede filtrar el historial de ventas por tipo.
- **Entradas y salidas 100% automáticas:** al dar de alta un producto con stock inicial, se genera solo una ENTRADA; al vender, se genera solo una SALIDA. Ya no hace falta registrar nada a mano para eso — el módulo de Inventario queda solo para correcciones (ajustes, mermas, reposiciones).
- **Cada movimiento de inventario guarda quién lo hizo:** se sumó el usuario responsable a cada entrada/salida/ajuste, visible en la tabla de movimientos.
- **Galería de Productos:** tarjetas grandes con foto, efecto 3D al mover el mouse, zoom de imagen y elevación al pasar por encima. Tiene su propio buscador (nombre, código o categoría) y, al hacer clic en un producto, se abre su ficha completa con un botón "Vender" que lleva directo a Nueva Venta con ese producto ya agregado. Disponible para ADMIN, EMPLEADO y VENDEDOR (sin permisos nuevos de edición para Empleado).
- **Login con más vida:** fondo con manchas de tinta/agua moviéndose lento (nada de fuego), partículas flotantes sutiles, más profundidad en la tarjeta de inicio de sesión (vidrio esmerilado) y un brillo suave al pasar el mouse sobre el botón — todo liviano, sin afectar el rendimiento.

---

## Novedades v4.0

- **Categoría y Subcategoría en tablas separadas:** antes la subcategoría era una fila más de "categoria" autoreferenciada; ahora es su propio módulo (`subcategoria`), con su propio menú, su propio CRUD y su propio `<select>` en cascada al crear un producto.
- **Fotos de producto:** al crear/editar un producto puedes subir una imagen (JPG/PNG/WEBP, máx. 3 MB). Se muestra en el catálogo, el buscador, el inventario, el carrito de ventas y el ranking.
- **Código de producto (SKU)** y **stock mínimo configurable por producto** (antes el umbral de "stock crítico" era un 5 fijo en el código; ahora lo defines tú al crear cada producto).
- **Ranking de productos** (menú "Ranking", solo ADMIN): más vendido, menos vendido, total de unidades, filtros por período (hoy / semana / mes / año / todo) y una sección aparte para productos con 50+ unidades vendidas.
- **Movimientos de inventario completos:** además de "Entrada", ahora puedes registrar "Salida" (mermas, daños) y "Ajuste" (fijar el stock exacto tras un conteo físico) desde el mismo formulario.
- **Buscadores con foto, código, categoría y subcategoría** en Dashboard, Productos e Inventario — todos muestran el estado de stock con el mismo código de color: 🔵 azul = disponible, 🟠 ámbar = stock crítico, 🔴 rojo = sin stock.
- **Rediseño visual** basado en los colores del logo real (verde sage + crema + coral) en vez del naranja/negro anterior, con modo claro más legible, iconos con efecto 3D/animado, y Bootstrap 5 + Bootstrap Icons como base (por CDN) debajo del estilo propio del sistema.
- **Cantidad con botones +/-** en el carrito de Nueva Venta, además de poder escribirla a mano — ambas formas funcionan juntas y no dejan superar el stock disponible.

---

## Objetivos Cubiertos por el Sistema

✅ **Arquitectura del sistema:** MVC (Modelo-Vista-Controlador) con PHP nativo, base de datos MySQL normalizada (categoría y producto en tablas separadas con FK directa, sin datos duplicados), enrutador personalizado y separación clara de capas.

✅ **Módulo de Ventas:** carrito de productos con buscador con foto, cantidad editable a mano o con +/-, asociación a cliente y vendedor, descuento automático de stock al confirmar, historial por vendedor/admin.

✅ **Módulo de Inventario:** movimientos de ENTRADA / SALIDA / AJUSTE con historial completo, buscador propio, stock mínimo configurable por producto.

✅ **Módulo de Categorización:** categoría 1─N producto con CRUD completo (crear, editar, activar/desactivar, buscar), sin duplicados y sin poder eliminar una categoría con productos asociados — lo que facilita filtrar, buscar y generar reportes.

✅ **Alertas de Stock Crítico:** visibles para TODOS los roles (Administrador, Empleado, Vendedor) cuando hay productos sin stock o bajo su mínimo configurado. Campana 🔔 en barra superior + banners + toasts al cargar cada página.

✅ **Módulo de Reportes y Ranking:** resumen de ventas (día/mes/total), ranking de productos más y menos vendidos con filtros de período, productos con 50+ unidades vendidas, estado del inventario crítico.

✅ **Manual de Usuario:** sección "Ayuda" integrada en el sistema con guía para cada módulo y rol — sirve de apoyo para la capacitación básica de usuarios.

✅ **Documentación técnica:** este README y `public/scraparte_normalizado.sql`, que están comentados explicando cada decisión de diseño.

> Las pruebas funcionales, de usabilidad y de aceptación con datos reales de la librería, y la capacitación presencial a los usuarios, son actividades a realizar con el sistema ya instalado — no algo que el código por sí solo pueda ejecutar, pero todo lo de arriba está pensado para que esas pruebas sean simples de llevar a cabo.

---

## Instalación

### Requisitos
- PHP 8.0+ (con extensión `gd` no es obligatoria — las fotos se guardan tal cual se suben)
- MySQL 5.7+ / MariaDB 10.3+
- Apache con `mod_rewrite`
- Conexión a internet en el navegador (Bootstrap y los íconos se cargan por CDN)

### Pasos

1. Copiar la carpeta del proyecto a `htdocs/` o `www/`.
2. Crear la base de datos ejecutando **`public/scraparte_normalizado.sql`** en phpMyAdmin.
   ⚠️ Este script reemplaza a `scraparte.sql` (que se deja en la carpeta solo de referencia/histórico — **no lo ejecutes**, es una versión vieja de la estructura). El script nuevo borra y vuelve a crear la base desde cero.
   Si tu base YA tiene datos reales que no quieres perder, usa en cambio `scraparte_migracion_v5.sql` (no borra nada).
3. Configurar la conexión en `config/database.php`.
4. Configurar la URL base en `config/config.php`.
5. Verificar que exista (o crear) la carpeta `assets/uploads/productos/` con permisos de escritura — ahí se guardan las fotos de los productos.
6. Visitar `http://localhost/alexscrap/public/setup.php` para crear el usuario admin.
7. Ingresar con las credenciales creadas en `setup.php`.

---

## Estructura del Proyecto

```
alexscrap/
├── config/
│   ├── database.php              ← Credenciales BD
│   └── config.php                ← URL base + rutas de subida de imágenes
├── core/
│   └── Router.php                ← Enrutador MVC
├── app/
│   ├── controllers/               ← Lógica de negocio
│   ├── models/                    ← Acceso a datos
│   └── views/
│       └── reporte/ranking.php    ← Ranking de productos
├── assets/
│   ├── css/scraparte.css          ← Paleta basada en el logo (v4.0)
│   ├── js/app.js                  ← JavaScript global
│   ├── img/logo.png               ← Logo real de la marca
│   └── uploads/productos/         ← Fotos de producto subidas
└── public/
    ├── index.php                  ← Punto de entrada
    ├── setup.php                  ← Instalación inicial
    ├── scraparte_normalizado.sql  ← Script SQL a ejecutar (v4.0)
    └── scraparte.sql              ← Versión anterior — solo de referencia
```

---

## Roles de Usuario

| Rol | Permisos |
|-----|----------|
| **ADMIN** | Acceso completo: ventas, inventario, productos, categorías, proveedores, usuarios, reportes, ranking |
| **EMPLEADO** | Inventario, productos, categorías, proveedores, ventas |
| **VENDEDOR** | Ventas propias, catálogo de productos |

> **Todos los roles** reciben alertas de stock crítico automáticamente.

---

## Tecnologías

- **Backend:** PHP 8.0 + MVC propio
- **Base de datos:** MySQL/MariaDB (categoria → producto, relación directa 1─N)
- **Frontend:** HTML5 + CSS3 (paleta propia) + JavaScript ES6, con **Bootstrap 5** y **Bootstrap Icons** como base vía CDN
- **Tipografía:** Playfair Display + DM Sans (Google Fonts)

---

## Créditos

Desarrollado para Librería Scrap Arte Bolivia como proyecto de grado del Instituto Tecnológico Marcelo Quiroga Santa Cruz.
