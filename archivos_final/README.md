# Mi Comercio

Sistema web de control de stock para un comercio. Permite cargar productos y categorías, registrar ventas (salidas de stock) y ajustes, y deja registrado quién, cuándo y por qué cambió cada stock.

## Datos académicos

- Autor: Kevin Atencio
- Asignatura: Programación III
- Carrera: Tecnicatura Superior en Análisis y Desarrollo de Software
- Institución: Instituto Gaspar L. Benavento — Victoria, Entre Ríos
- Docente: Delfor Hernan Castro

## Tecnologías

- Frontend: HTML, CSS, JavaScript, jQuery, Bootstrap 5, plantilla SB Admin 2, DataTables 2 (exportación a Excel y PDF).
- Backend: PHP 8.2 con el framework CodeIgniter 4.6 (patrón MVC). Se eligió porque ordena el código en modelos, vistas y controladores, trae protección contra inyección SQL en su constructor de consultas y permite manejar rutas y filtros de sesión de forma centralizada.
- Base de datos: MySQL (motor InnoDB, necesario para las transacciones).

## Funcionalidades

- Login con contraseñas cifradas (`password_hash`) y rutas protegidas por sesión.
- Categorías: alta, baja, modificación, con borrado lógico (soft delete), papelera y recuperación. No se puede borrar una categoría que tenga productos activos.
- Productos: alta, baja, modificación, con borrado lógico y papelera. Cada producto tiene código de barras único, precio, stock y stock mínimo.
- Ajuste de stock: el stock no se edita libremente; se cambia con un ajuste que exige un **motivo** y queda registrado.
- Registrar venta: desde el listado de Productos se registra la venta de un producto indicando la cantidad. En una sola transacción se descuenta el stock y se guarda un movimiento de tipo `venta` con el precio del momento. No permite vender más que el stock disponible.
- Historial de movimientos de stock: listado con búsqueda, exportable a Excel y PDF.
- Reporte de stock bajo: productos cuyo stock es igual o menor al mínimo, con estado "Sin stock" o "Stock bajo".
- Nuevo usuario: pantalla para dar de alta usuarios del sistema.

## Trazabilidad y decisiones de diseño

- Tabla `movimientosStock`: cada cambio de stock (alta de producto, venta o ajuste) guarda el producto, el usuario, la fecha, el tipo, la cantidad con signo, el precio unitario (solo en las ventas), el stock anterior, el stock nuevo y el motivo. Siempre se cumple `stock_anterior + cantidad = stock_nuevo`.
- Borrado lógico: categorías y productos no se eliminan físicamente; se completa `fecha_baja`. Los movimientos de un producto borrado siguen apareciendo en el historial.
- El servidor manda: el navegador solo envía la cantidad. El precio y el stock se leen en el servidor, desde la base.
- Transacciones y bloqueo de filas: el ajuste de stock y la venta usan `SELECT ... FOR UPDATE`, para que dos operaciones simultáneas sobre el mismo producto no dejen el stock en negativo ni pisen un cambio.
- Precio histórico: `movimientosStock.precio_unitario` guarda el precio del momento de la venta, así que un cambio posterior de precio no altera el historial.
- Seguridad: validación de todos los datos en el servidor, escape de datos al armar el HTML (prevención de XSS), mensajes de login que no revelan si el usuario existe y filtro de sesión (`AuthFilter`) sobre todas las rutas internas.


## Instalación

### Requisitos

- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL/MariaDB) con PHP 8.1 o superior. Verificar que estén activas las extensiones `intl`, `mbstring` y `mysqlnd` (en XAMPP, `intl` se habilita quitando el `;` de `extension=intl` en `php.ini`).
- [Composer](https://getcomposer.org/)
- Git

### Pasos

1. Clonar el repositorio dentro de la carpeta pública de Apache:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/atenciokevin82-ui/comercio
   cd comercio
   ```

2. Instalar las dependencias de PHP:
   ```bash
   composer install
   ```

3. Crear la base de datos. Iniciar Apache y MySQL desde el panel de XAMPP, abrir `http://localhost/phpmyadmin`, crear una base llamada `comercio` (cotejamiento `utf8mb4_general_ci`) e importar el archivo ubicado en `archivos_final/database.sql`.

4. Configurar el entorno. Copiar el archivo `env` como `.env` y editar estas líneas:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost/comercio/public/'

   database.default.hostname = localhost
   database.default.database = comercio
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

5. Abrir el sistema: `http://localhost/comercio/public/`

Alternativa sin Apache: ejecutar `php spark serve` y abrir `http://localhost:8080`, cambiando `app.baseURL` a `http://localhost:8080/`.

### Usuario de demostración

El script SQL incluye un usuario para probar el sistema:

Usuario: admin
Email: admin@comercio.com
Contraseña: admin123

### Crear usuarios adicionales

Desde el menú **Nuevo usuario** se pueden crear usuarios propios (solo alta: no hay listado, edición ni baja de usuarios).

## Uso

1. Ingresar con el usuario y la contraseña.
2. Categorías: crear al menos una (por ejemplo, "bebidas"). Con el botón Papelera se ven y recuperan las borradas.
3. Productos → Nuevo producto: cargar código de barras, denominación, categoría, precio, stock mínimo y stock inicial. Desde el listado de productos:
   - Ajustar stock (flechas arriba/abajo): corrige el stock indicando el motivo.
   - Registrar venta (carrito verde): indicar la cantidad vendida; se descuenta del stock y queda registrada con el precio del momento.
4. Movimientos de stock: historial de todos los cambios. La caja de búsqueda filtra por producto, código, usuario, tipo, motivo o fecha.
5. Reportes → Stock bajo: productos que hay que reponer.
6. Nuevo usuario: crear usuarios para ingresar al sistema.

## Limitaciones y mejoras futuras

- Cada venta registra un solo producto; no hay carrito, descuentos ni comprobante.
- Las ventas no se pueden anular ni devolver; una corrección se hace con un ajuste de stock.
- No hay roles para los usuarios, solo usuarios. Tampoco hay listado, edición ni baja de usuarios.
- La protección CSRF de CodeIgniter no está activada.
- Los listados se cargan completos en el navegador (el historial de movimientos muestra los últimos 1000); para volúmenes grandes habría que paginar desde el servidor.
- Reportes disponibles: solo stock bajo. A partir de los movimientos de tipo `venta` se podrían agregar reportes de ventas por día y por producto.

## Uso de inteligencia artificial

Parte del código fue desarrollada con asistencia de IA (Claude, de Anthropic). Los bloques generados con asistencia están indicados con comentarios `[IA]` en el código.

- Conversación con la IA: https://claude.ai/share/7195215f-5883-4a29-8f99-c17195b15e10

## Licencia

Distribuido bajo la licencia **MIT**. Ver el archivo [LICENSE](LICENSE). Se permite reutilizar el código citando al autor.

## Créditos de terceros

- [CodeIgniter 4](https://codeigniter.com/) — licencia MIT
- [SB Admin 2](https://startbootstrap.com/theme/sb-admin-2) — licencia MIT
- [Bootstrap](https://getbootstrap.com/) y [Bootstrap Icons](https://icons.getbootstrap.com/) — licencia MIT
- [jQuery](https://jquery.com/) — licencia MIT
- [DataTables](https://datatables.net/) — licencia MIT
- [Font Awesome Free](https://fontawesome.com/) — íconos CC BY 4.0, fuentes SIL OFL 