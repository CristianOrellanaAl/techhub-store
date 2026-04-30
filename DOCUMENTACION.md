# Documentación de Funciones Principales

## TechHub Store

Este documento describe las funciones principales del proyecto TechHub Store, desarrollado con PHP orientado a objetos, arquitectura MVC y base de datos MySQL.

---

# 1. Estructura MVC del proyecto

El proyecto se divide en tres capas principales:

## Modelos

Ubicación:

```text
app/models/
```

Los modelos se encargan de conectarse a la base de datos y ejecutar consultas SQL.

## Controladores

Ubicación:

```text
app/controllers/
```

Los controladores procesan la lógica del sistema y conectan las vistas con los modelos.

## Vistas

Ubicación:

```text
app/views/
```

Las vistas muestran la información al usuario mediante HTML, CSS y PHP.

---

# 2. Modelo Conexion

Archivo:

```text
app/models/Conexion.php
```

## conectar()

Permite crear la conexión con la base de datos MySQL usando PDO.

### Responsabilidad

- Conectarse a la base de datos `techhub_store`.
- Configurar el modo de errores de PDO.
- Retornar la conexión para que otros modelos puedan utilizarla.

---

# 3. Modelo Producto

Archivo:

```text
app/models/Producto.php
```

## obtenerProductos()

Obtiene todos los productos registrados en la base de datos.

### Consulta utilizada

```sql
SELECT * FROM productos ORDER BY id_producto DESC
```

### Uso principal

Se utiliza para mostrar el catálogo de productos en la página principal.

---

## buscarProductos($texto)

Busca productos por nombre o categoría.

### Consulta utilizada

```sql
SELECT * FROM productos 
WHERE nombre LIKE :texto 
OR categoria LIKE :texto 
ORDER BY id_producto DESC
```

### Uso principal

Se utiliza en la búsqueda dinámica con AJAX.

---

## obtenerProductoPorId($idProducto)

Obtiene la información de un producto específico según su ID.

### Uso principal

Se utiliza para mostrar el detalle individual de un producto.

---

# 4. Modelo Usuario

Archivo:

```text
app/models/Usuario.php
```

## registrar($nombre, $email, $password)

Registra un nuevo usuario en el sistema.

### Responsabilidad

- Recibir nombre, correo y contraseña.
- Encriptar la contraseña con `password_hash()`.
- Insertar el usuario en la base de datos con rol cliente.

---

## login($email, $password)

Valida el inicio de sesión de un usuario.

### Responsabilidad

- Buscar el usuario por correo electrónico.
- Verificar la contraseña ingresada.
- Retornar los datos del usuario si son correctos.

---

# 5. Modelo Carrito

Archivo:

```text
app/models/Carrito.php
```

## agregarProducto($idUsuario, $idProducto, $cantidad)

Agrega un producto al carrito del usuario.

### Responsabilidad

- Verificar si el producto ya existe en el carrito.
- Si existe, aumenta la cantidad.
- Si no existe, lo agrega como nuevo registro.

---

## obtenerCarrito($idUsuario)

Obtiene todos los productos del carrito de un usuario.

### Responsabilidad

- Mostrar productos agregados.
- Calcular subtotal por producto.
- Relacionar tabla `carritos` con tabla `productos`.

---

## eliminarProducto($idUsuario, $idProducto)

Elimina un producto específico del carrito.

### Responsabilidad

- Eliminar el registro del producto seleccionado.
- Mantener el resto de los productos del carrito.

---

## actualizarCantidad($idUsuario, $idProducto, $accion)

Permite aumentar o disminuir la cantidad de un producto en el carrito.

### Acciones disponibles

```text
sumar
restar
```

### Responsabilidad

- Si la acción es `sumar`, aumenta en 1 la cantidad.
- Si la acción es `restar`, disminuye en 1 la cantidad.
- Si la cantidad llega a 0, elimina el producto del carrito.

---

## contarProductos($idUsuario)

Cuenta la cantidad total de productos agregados al carrito.

### Responsabilidad

- Sumar todas las cantidades del carrito.
- Mostrar el total en el indicador numérico del carrito.

---

## vaciarCarrito($idUsuario)

Elimina todos los productos del carrito de un usuario.

### Uso principal

Se utiliza después de finalizar una compra.

---

# 6. Modelo Orden

Archivo:

```text
app/models/Orden.php
```

## crearOrden($idUsuario)

Crea una orden de compra a partir de los productos del carrito.

### Responsabilidad

- Obtener productos del carrito.
- Calcular el total de la compra.
- Crear un registro en la tabla `ordenes`.
- Crear los detalles en la tabla `detalles_orden`.
- Confirmar la compra mediante una transacción.

---

## historialUsuario($idUsuario)

Obtiene el historial de compras de un usuario.

### Responsabilidad

- Listar órdenes realizadas por el usuario.
- Ordenar los registros por fecha.

---

# 7. Controladores

## ProductoController.php

Ubicación:

```text
app/controllers/ProductoController.php
```

### Funciones

```php
index()
buscar($texto)
detalle($idProducto)
```

### Responsabilidad

Comunicar las vistas del catálogo con el modelo Producto.

---

## UsuarioController.php

Ubicación:

```text
app/controllers/UsuarioController.php
```

### Funciones

```php
registrar($nombre, $email, $password)
login($email, $password)
```

### Responsabilidad

Gestionar el registro e inicio de sesión de usuarios.

---

## CarritoController.php

Ubicación:

```text
app/controllers/CarritoController.php
```

### Funciones

```php
agregar($idUsuario, $idProducto, $cantidad)
listar($idUsuario)
eliminar($idUsuario, $idProducto)
actualizarCantidad($idUsuario, $idProducto, $accion)
contar($idUsuario)
vaciar($idUsuario)
```

### Responsabilidad

Gestionar todas las acciones relacionadas con el carrito de compras.

---

## OrdenController.php

Ubicación:

```text
app/controllers/OrdenController.php
```

### Funciones

```php
crearOrden($idUsuario)
historial($idUsuario)
```

### Responsabilidad

Gestionar la creación de órdenes y el historial de compras.

---

# 8. Archivos AJAX

## buscar_productos.php

Ubicación:

```text
ajax/buscar_productos.php
```

### Descripción

Recibe un texto por método POST y devuelve los productos que coinciden con la búsqueda.

### Parámetro recibido

```text
texto
```

### Uso

Se ejecuta desde JavaScript para buscar productos sin recargar la página.

---

## agregar_carrito.php

Ubicación:

```text
ajax/agregar_carrito.php
```

### Descripción

Agrega un producto al carrito del usuario autenticado.

### Parámetro recibido

```text
id_producto
```

### Respuestas posibles

```text
ok
login
error
```

---

# 9. Vistas principales

## Página principal

Archivo:

```text
index.php
```

### Función

- Muestra el catálogo de productos.
- Muestra la barra de navegación.
- Permite buscar productos.
- Permite agregar productos al carrito.
- Muestra el indicador numérico del carrito.

---

## Login

Archivo:

```text
app/views/usuarios/login.php
```

### Función

Permite iniciar sesión en el sistema.

---

## Registro

Archivo:

```text
app/views/usuarios/registro.php
```

### Función

Permite crear una nueva cuenta de usuario.

---

## Carrito

Archivo:

```text
app/views/carrito/index.php
```

### Función

- Muestra productos agregados al carrito.
- Permite aumentar cantidades.
- Permite disminuir cantidades.
- Permite eliminar productos.
- Permite finalizar compra.

---

## Detalle de producto

Archivo:

```text
app/views/productos/detalle.php
```

### Función

Muestra información detallada de un producto seleccionado.

---

## Panel de administración

Archivo:

```text
app/views/admin/productos.php
```

### Función

Permite al usuario administrador visualizar el listado de productos registrados.

---

# 10. Base de datos

## Nombre de la base de datos

```text
techhub_store
```

## Tablas utilizadas

```text
usuarios
productos
carritos
ordenes
detalles_orden
```

---

# 11. Conclusión

El proyecto TechHub Store cumple con los principales requerimientos técnicos solicitados, ya que utiliza PHP orientado a objetos, arquitectura MVC, base de datos MySQL, diseño responsivo y funciones AJAX para mejorar la experiencia del usuario.
