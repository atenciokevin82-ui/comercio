# Mi Comercio

Sistema web de punto de venta con control de stock. Permite cargar productos y categorías, registrar ventas con carrito, descuento y vuelto, y deja registrado quién, cuándo y por qué cambió cada stock.

## Datos académicos

Autor: Kevin Atencio
Asignatura: Programación III |
Carrera: Tecnicatura Superior en Análisis y Desarrollo de Software |
Institución: Instituto Gaspar L. Benavento — Victoria, Entre Ríos |
Docente: Delfor Hernan 

## Tecnologías

Frontend: HTML, CSS, JavaScript, jQuery, Bootstrap 5, plantilla SB Admin 2, DataTables 2 (exportación a Excel y PDF).
Backend: PHP 8.2 con el framework CodeIgniter 4.6 (patrón MVC). Se eligió porque ordena el código en modelos, vistas y controladores, trae protección contra inyección SQL en su constructor de consultas y permite manejar rutas y filtros de sesión de forma centralizada.
Base de datos: MySQL 

## Funcionalidades

Login con contraseñas cifradas (`password_hash`) y rutas protegidas por sesión.
Categorías: alta, baja, modificación, con borrado lógico (soft delete), papelera y recuperación. No se puede borrar una categoría que tenga productos activos.
Productos: alta, baja, modificación, con borrado lógico y papelera. Cada producto tiene código de barras único, precio, stock y stock mínimo.
Ajuste de stock: el stock no se edita libremente; se cambia con un ajuste que exige un **motivo** y queda registrado.
Venta: se escribe o escanea el código, se arma el carrito, se aplica un descuento en %, se ingresa con cuánto paga el cliente y se calcula el vuelto. Al confirmar, en **una sola transacción**, se guarda la venta y su detalle, se descuenta el stock y se registran los movimientos.
Historial de movimientos de stock listado con búsqueda, exportable a Excel y PDF.
Reporte de stock bajo: productos cuyo stock es igual o menor al mínimo, con estado "Sin stock" o "Stock bajo".

## Trazabilidad y decisiones de diseño

tabla `movimientosStock`:** cada cambio de stock (alta de producto, venta o ajuste) guarda el producto, el usuario, la fecha, el tipo, la cantidad con signo, el stock anterior, el stock nuevo, el motivo y la venta de origen. Siempre se cumple `stock_anterior + cantidad = stock_nuevo`.
Borrado lógico: categorías, productos y usuarios no se eliminan físicamente; se completa `fecha_baja`. Los movimientos de un producto borrado siguen apareciendo en el historial.
El servidor manda: el navegador solo envía qué productos, qué cantidades, el descuento y con cuánto paga. Los precios, el total y el vuelto se recalculan en el servidor con los datos de la base.
Transacciones y bloqueo de filas:** la confirmación de la venta usa `SELECT ... FOR UPDATE` en orden de id, para que dos ventas simultáneas no dejen el stock en negativo.
Dinero en centavos enteros** durante el cálculo, para evitar errores de redondeo.
Precio histórico: `detalleVentas.precio_unitario` guarda el precio del momento de la venta.
Seguridad: validación de todos los datos en el servidor, escape de datos al armar el HTML (prevención de XSS), mensajes de login que no revelan si el usuario existe y filtro de sesión (`AuthFilter`) sobre todas las rutas internas.


## Instalación

### Requisitos

- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL/MariaDB) con PHP 8.1 o superior. Verificar que estén activas las extensiones `intl`, `mbstring` y `mysqlnd` (en XAMPP, `intl` se habilita quitando el `;` de `extension=intl` en `php.ini`).
- [Composer](https://getcomposer.org/)
- Git

### Pasos

1. Clonar el repositorio** dentro de la carpeta pública de Apache:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/atenciokevin82-ui/comercio
   cd comercio
   

2. Instalar las dependencias de PHP:**
   ```bash
   composer install
   ```

3. Crear la base de datos.** Iniciar Apache y MySQL desde el panel de XAMPP, abrir `http://localhost/phpmyadmin`, crear una base llamada `comercio` (cotejamiento `utf8mb4_general_ci`) e importar el archivo ubicado e archivos_final/database.sql`.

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

*Alternativa sin Apache:* ejecutar `php spark serve` y abrir `http://localhost:8080`, cambiando `app.baseURL` a `http://localhost:8080/`.

### Usuario de demostración

El script SQL incluye un usuario para probar el sistema:

- Usuario: `empleado1`
- Contraseña: `1234567@`

### Crear usuarios adicionales

El sistema tiene una pantalla de administración de usuarios. puedes crear uno propio


## Uso

1. Ingresar con el usuario y la contraseña.

2. Categorías: crear al menos una (por ejemplo, "bebidas"). Con el botón Papelera se ven y recuperan las borradas.

3. Productos → Nuevo producto: cargar código de barras, denominación, categoría, precio, stock mínimo y stock 
inicial. Para corregir el stock después, usar el botón de ajuste (flechas arriba/abajo) e indicar el motivo.
4. Venta:
   - Escribir o escanear el código del producto y presionar Enter. Si se repite el código, se suma una unidad.
   - Modificar cantidades en el carrito o quitar productos.
   - Indicar el descuento (%), escribir con cuánto paga el cliente (o usar **Exacto**) y revisar el vuelto.
   - Confirmar venta. Se muestra el número de venta, el total y el vuelto.
5. Movimientos de stock: historial de todos los cambios. La caja de búsqueda filtra por producto, código, usuario, tipo, motivo o fecha.
6. **Reportes → Stock bajo:** productos que hay que reponer.


## Estructura del proyecto

```
comercio/
├── app/
│   ├── Controllers/   Login, Categorias, Productos, Ventas, Movimientos, Reportes
│   ├── Filters/       AuthFilter (exige sesión iniciada)
│   ├── Models/        un modelo por tabla
│   ├── Views/         header, footer, página 404 y una carpeta por pantalla
│   └── Config/        Routes.php y Filters.php
├── database/          comercio.sql (estructura y datos de prueba)
├── docs/              capturas de pantalla
└── public/
    ├── assets/js/     JavaScript propio (comun.js y un archivo por pantalla)
    └── vendor/        librerías de frontend de terceros
```

## Limitaciones y mejoras futuras

- No hay roles para los usuarios, solo usuarios.
- Las ventas no se pueden anular ni devolver.
- No se imprime un comprobante o ticket de la venta.
- La protección CSRF de CodeIgniter no está activada.
- Los listados se cargan completos en el navegador (el historial de movimientos muestra los últimos 1000); para volúmenes grandes habría que paginar desde el servidor.
- Reportes disponibles: solo stock bajo. Se podrían agregar ventas por día y por producto.

## Uso de inteligencia artificial

Parte del código fue desarrollada con asistencia de IA (Claude, de Anthropic). Los bloques generados con asistencia están indicados con comentarios `[IA]` en el código.

- **Conversación con la IA:** [COMPLETAR: link a la conversación]
- **Porcentaje estimado del código escrito con IA:** [COMPLETAR]

## Licencia

Distribuido bajo la licencia **MIT**. Ver el archivo [LICENSE](LICENSE). Se permite reutilizar el código citando al autor.

## Créditos de terceros

- [CodeIgniter 4](https://codeigniter.com/) — licencia MIT
- [SB Admin 2](https://startbootstrap.com/theme/sb-admin-2) — licencia MIT
- [Bootstrap](https://getbootstrap.com/) y [Bootstrap Icons](https://icons.getbootstrap.com/) — licencia MIT
- [jQuery](https://jquery.com/) — licencia MIT
- [DataTables](https://datatables.net/) — licencia MIT
- [Font Awesome Free](https://fontawesome.com/) — íconos CC BY 4.0, fuentes SIL OFL 1.1, código MIT