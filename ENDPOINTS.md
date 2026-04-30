# Documentación de Endpoints y Funciones Principales

## Proyecto: TechHub Store

Este documento describe los principales endpoints, archivos AJAX, vistas y funciones utilizadas en el sistema TechHub Store.

---

# 1. Endpoints principales del sistema

## Página principal

### Ruta

```text
/index.php
```

### Método

```text
GET
```

### Descripción

Muestra la página principal de la tienda, incluyendo el catálogo de productos, la barra de navegación, la búsqueda y el indicador numérico del carrito.

### Funciones relacionadas

```php
ProductoController::index()
Producto::obtenerProductos()
CarritoController::contar()
Carrito::contarProductos()
```

---

## Login de usuario

### Ruta

```text
/app/views/usuarios/login.php
```

### Métodos

```text
GET
POST
```

### Descripción

Permite al usuario iniciar sesión en el sistema.

### Parámetros POST

| Parámetro | Tipo | Descripción |
|---|---|---|
| email | string | Correo electrónico del usuario |
| password | string | Contraseña del usuario |

### Funciones relacionadas

```php
UsuarioController::login($email, $password)
Usuario::login($email, $password)
```

---

## Registro de usuario

### Ruta

```text
/app/views/usuarios/registro.php
```

### Métodos

```text
GET
POST
```

### Descripción

Permite registrar un nuevo usuario cliente en el sistema.

### Parámetros POST

| Parámetro | Tipo | Descripción |
|---|---|---|
| nombre | string | Nombre completo del usuario |
| email | string | Correo electrónico del usuario |
| password | string | Contraseña del usuario |

### Funciones relacionadas

```php
UsuarioController::registrar($nombre, $email, $password)
Usuario::registrar($nombre, $email, $password)
```

---

## Detalle de producto

### Ruta

```text
/app/views/productos/detalle.php?id=ID_PRODUCTO
```

### Método

```text
GET
```

### Descripción

Muestra la información detallada de un producto seleccionado.

### Parámetro GET

| Parámetro | Tipo | Descripción |
|---|---|---|
| id | int | ID del producto |

### Funciones relacionadas

```php
ProductoController::detalle($idProducto)
Producto::obtenerProductoPorId($idProducto)
```

---

## Carrito de compras

### Ruta

```text
/app/views/carrito/index.php
```

### Métodos

```text
GET
POST
```

### Descripción

Muestra los productos agregados al carrito del usuario autenticado. Permite aumentar, disminuir, eliminar productos y finalizar la compra.

### Parámetros POST para eliminar producto

| Parámetro | Tipo | Descripción |
|---|---|---|
| id_producto | int | ID del producto a eliminar |
| eliminar | button | Acción para eliminar |

### Parámetros POST para actualizar cantidad

| Parámetro | Tipo | Descripción |
|---|---|---|
| id_producto | int | ID del producto |
| accion | string | Puede ser `sumar` o `restar` |
| actualizar_cantidad | button | Acción para actualizar cantidad |

### Parámetros POST para finalizar compra

| Parámetro | Tipo | Descripción |
|---|---|---|
| comprar | button | Acción para finalizar la compra |

### Funciones relacionadas

```php
CarritoController::listar($idUsuario)
CarritoController::eliminar($idUsuario, $idProducto)
CarritoController::actualizarCantidad($idUsuario, $idProducto, $accion)
CarritoController::vaciar($idUsuario)
OrdenController::crearOrden($idUsuario)
```

---

## Panel de administración

### Ruta

```text
/app/views/admin/productos.php
```

### Método

```text
GET
```

### Descripción

Muestra el listado de productos registrados en el sistema. Solo permite acceso a usuarios con rol administrador.

### Funciones relacionadas

```php
ProductoController::index()
Producto::obtenerProductos()
```

---

## Cerrar sesión

### Ruta

```text
/logout.php
```

### Método

```text
GET
```

### Descripción

Cierra la sesión activa del usuario y redirige a la página principal.

### Funciones PHP utilizadas

```php
session_start()
session_destroy()
header("Location: index.php")
```

---

# 2. Endpoints AJAX

## Buscar productos

### Ruta

```text
/ajax/buscar_productos.php
```

### Método

```text
POST
```

### Descripción

Permite buscar productos dinámicamente sin recargar la página.

### Parámetros POST

| Parámetro | Tipo | Descripción |
|---|---|---|
| texto | string | Texto ingresado por el usuario para buscar productos |

### Respuesta

Devuelve bloques HTML con los productos encontrados.

### Funciones relacionadas

```php
ProductoController::buscar($texto)
Producto::buscarProductos($texto)
```

### Archivo JavaScript relacionado

```text
/public/js/ajax.js
```

---

## Agregar producto al carrito

### Ruta

```text
/ajax/agregar_carrito.php
```

### Método

```text
POST
```

### Descripción

Agrega un producto al carrito del usuario autenticado mediante AJAX.

### Parámetros POST

| Parámetro | Tipo | Descripción |
|---|---|---|
| id_producto | int | ID del producto que se desea agregar |

### Respuestas posibles

| Respuesta | Significado |
|---|---|
| ok | Producto agregado correctamente |
| login | El usuario debe iniciar sesión |
| error | No se pudo agregar el producto |

### Funciones relacionadas

```php
CarritoController::agregar($idUsuario, $idProducto, 1)
Carrito::agregarProducto($idUsuario, $idProducto, $cantidad)
```

### Archivo JavaScript relacionado

```text
/public/js/ajax.js
```

---

# 3. Funciones principales por modelo

## Modelo Producto

### Archivo

```text
/app/models/Producto.php
```

### Funciones

```php
obtenerProductos()
buscarProductos($texto)
obtenerProductoPorId($idProducto)
```

### Descripción

Gestiona las consultas relacionadas con productos, como listar, buscar y obtener detalle.

---

## Modelo Usuario

### Archivo

```text
/app/models/Usuario.php
```

### Funciones

```php
registrar($nombre, $email, $password)
login($email, $password)
```

### Descripción

Gestiona el registro y autenticación de usuarios.

---

## Modelo Carrito

### Archivo

```text
/app/models/Carrito.php
```

### Funciones

```php
agregarProducto($idUsuario, $idProducto, $cantidad)
obtenerCarrito($idUsuario)
eliminarProducto($idUsuario, $idProducto)
actualizarCantidad($idUsuario, $idProducto, $accion)
contarProductos($idUsuario)
vaciarCarrito($idUsuario)
```

### Descripción

Gestiona todas las operaciones del carrito de compras.

---

## Modelo Orden

### Archivo

```text
/app/models/Orden.php
```

### Funciones

```php
crearOrden($idUsuario)
historialUsuario($idUsuario)
```

### Descripción

Gestiona la creación de órdenes de compra y el historial del usuario.

---

# 4. Controladores principales

## ProductoController

### Archivo

```text
/app/controllers/ProductoController.php
```

### Métodos

```php
index()
buscar($texto)
detalle($idProducto)
```

---

## UsuarioController

### Archivo

```text
/app/controllers/UsuarioController.php
```

### Métodos

```php
registrar($nombre, $email, $password)
login($email, $password)
```

---

## CarritoController

### Archivo

```text
/app/controllers/CarritoController.php
```

### Métodos

```php
agregar($idUsuario, $idProducto, $cantidad)
listar($idUsuario)
eliminar($idUsuario, $idProducto)
actualizarCantidad($idUsuario, $idProducto, $accion)
contar($idUsuario)
vaciar($idUsuario)
```

---

## OrdenController

### Archivo

```text
/app/controllers/OrdenController.php
```

### Métodos

```php
crearOrden($idUsuario)
historial($idUsuario)
```

---

# 5. Resumen de rutas del proyecto

| Ruta | Método | Descripción |
|---|---|---|
| `/index.php` | GET | Página principal y catálogo |
| `/app/views/usuarios/login.php` | GET / POST | Inicio de sesión |
| `/app/views/usuarios/registro.php` | GET / POST | Registro de usuario |
| `/app/views/productos/detalle.php?id=` | GET | Detalle de producto |
| `/app/views/carrito/index.php` | GET / POST | Carrito de compras |
| `/app/views/admin/productos.php` | GET | Panel de administración |
| `/logout.php` | GET | Cerrar sesión |
| `/ajax/buscar_productos.php` | POST | Búsqueda dinámica AJAX |
| `/ajax/agregar_carrito.php` | POST | Agregar producto con AJAX |

---

# 6. Conclusión

La documentación de endpoints permite identificar las rutas principales del sistema, sus métodos, parámetros y funciones asociadas. Esto facilita la comprensión del flujo de trabajo y demuestra la separación de responsabilidades mediante arquitectura MVC.
