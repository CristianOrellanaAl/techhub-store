# TechHub Store

## Plataforma de E-Commerce Responsiva con PHP OOP

TechHub Store es una plataforma web de comercio electrónico desarrollada como proyecto académico para la asignatura **Diseño y Programación de Aplicaciones para Internet**.

El sistema permite visualizar productos tecnológicos, buscar productos de forma dinámica, registrar usuarios, iniciar sesión, agregar productos al carrito, modificar cantidades, eliminar productos y finalizar una compra.

---

## Descripción del proyecto

El objetivo principal del proyecto es desarrollar una plataforma de compra y venta de artículos tecnológicos, tales como notebooks, tablets, teclados, mouse y accesorios.

El proyecto fue desarrollado utilizando **PHP orientado a objetos**, arquitectura **MVC**, base de datos **MySQL** y una interfaz responsiva adaptable a dispositivos móviles y de escritorio.

---

## Tecnologías utilizadas

- PHP 8+
- MySQL
- XAMPP
- Apache
- HTML5
- CSS3
- JavaScript
- AJAX
- Programación Orientada a Objetos
- Arquitectura MVC
- Flexbox
- CSS Grid
- Media Queries
- GitHub

---

## Funcionalidades principales

- Catálogo de productos tecnológicos.
- Búsqueda dinámica de productos con AJAX.
- Registro de usuarios.
- Inicio y cierre de sesión.
- Carrito de compras persistente por usuario.
- Agregar productos al carrito.
- Eliminar productos del carrito.
- Aumentar y disminuir cantidad de productos.
- Indicador numérico de productos en el carrito.
- Finalización de compra.
- Registro de órdenes de compra.
- Panel de administración básico para visualizar productos.
- Diseño responsivo para mobile y desktop.

---

## Requisitos para ejecutar el proyecto

Para ejecutar el proyecto se necesita tener instalado:

- XAMPP
- PHP 8 o superior
- MySQL
- Navegador web
- Git, opcional para clonar el repositorio

---

## Instalación del proyecto

### 1. Descargar o clonar el repositorio

Puedes descargar el proyecto desde GitHub o clonarlo con el siguiente comando:

```bash
git clone https://github.com/CristianOrellanaAl/techhub-store.git
```

### 2. Copiar el proyecto en XAMPP

La carpeta del proyecto debe quedar ubicada en una de estas rutas:

```text
C:\xampp\htdocs\techhub_store
```

### 3. Iniciar servicios de XAMPP

Abrir el panel de XAMPP e iniciar:

```text
Apache
MySQL
```

### 4. Crear la base de datos

Entrar a phpMyAdmin desde el navegador:

```text
http://localhost/phpmyadmin
```

Luego importar el archivo SQL ubicado en:

```text
database/techhub_store.sql
```

Este archivo crea la base de datos, las tablas necesarias y algunos datos de prueba.

### 5. Ejecutar el proyecto

Abrir el navegador e ingresar a:

```text
http://localhost/techhub_store/
```

---

## Usuarios de prueba

### Usuario administrador

```text
Correo: admin@techhub.cl
Contraseña: 123456
```

### Usuario cliente

```text
Correo: cliente@techhub.cl
Contraseña: 123456
```

---

## Estructura del proyecto

```text
techhub_store/
│
├── app/
│   ├── controllers/
│   │   ├── ProductoController.php
│   │   ├── UsuarioController.php
│   │   ├── CarritoController.php
│   │   └── OrdenController.php
│   │
│   ├── models/
│   │   ├── Conexion.php
│   │   ├── Producto.php
│   │   ├── Usuario.php
│   │   ├── Carrito.php
│   │   └── Orden.php
│   │
│   └── views/
│       ├── productos/
│       │   ├── index.php
│       │   └── detalle.php
│       │
│       ├── usuarios/
│       │   ├── login.php
│       │   └── registro.php
│       │
│       ├── carrito/
│       │   └── index.php
│       │
│       └── admin/
│           └── productos.php
│
├── ajax/
│   ├── buscar_productos.php
│   └── agregar_carrito.php
│
├── public/
│   ├── css/
│   │   └── estilos.css
│   │
│   ├── js/
│   │   └── ajax.js
│   │
│   └── img/
│       ├── notebook.jpg
│       ├── mouse.jpg
│       ├── tablet.jpg
│       └── teclado.jpg
│
├── database/
│   └── techhub_store.sql
│
├── index.php
├── logout.php
├── README.md
├── DOCUMENTACION.md
└── ENDPOINTS.md
```

---

## Arquitectura MVC

El proyecto utiliza el patrón de arquitectura **Modelo Vista Controlador**, conocido como MVC.

- **Modelo:** se encarga de la conexión y consultas a la base de datos.
- **Vista:** muestra la información al usuario mediante HTML y PHP.
- **Controlador:** recibe solicitudes, procesa la lógica y comunica modelos con vistas.

---

## Diagrama de arquitectura MVC

```mermaid
flowchart TD
    U[Usuario] --> V[Vista / Views]
    V --> C[Controlador / Controllers]
    C --> M[Modelo / Models]
    M --> BD[(Base de Datos MySQL)]
    BD --> M
    M --> C
    C --> V
    V --> U
```

---

## Diagrama de arquitectura del proyecto

```mermaid
flowchart TD
    Usuario[Usuario / Navegador Web]

    subgraph Frontend
        HTML[HTML / Vistas PHP]
        CSS[CSS Responsivo]
        JS[JavaScript]
        AJAX[AJAX Fetch]
    end

    subgraph Backend
        Controllers[Controladores PHP]
        Models[Modelos PHP OOP]
        Conexion[Conexion PDO]
    end

    subgraph Database
        MySQL[(Base de Datos MySQL)]
    end

    Usuario --> HTML
    HTML --> CSS
    HTML --> JS
    JS --> AJAX
    AJAX --> Controllers
    HTML --> Controllers
    Controllers --> Models
    Models --> Conexion
    Conexion --> MySQL
    MySQL --> Conexion
    Conexion --> Models
    Models --> Controllers
    Controllers --> HTML
    HTML --> Usuario
```

---

## Flujo general del sistema

```mermaid
flowchart TD
    A[Usuario ingresa al sitio] --> B[Visualiza catalogo de productos]
    B --> C[Busca productos con AJAX]
    B --> D[Agrega productos al carrito]
    D --> E[Inicia sesion o se registra]
    E --> F[Modifica cantidades del carrito]
    F --> G[Finaliza compra]
    G --> H[Se crea una orden en la base de datos]
```

---

## Diagrama de base de datos

```mermaid
erDiagram
    usuarios ||--o{ carritos : tiene
    usuarios ||--o{ ordenes : realiza
    productos ||--o{ carritos : agregado_en
    productos ||--o{ detalles_orden : incluido_en
    ordenes ||--o{ detalles_orden : contiene

    usuarios {
        int id_usuario PK
        varchar nombre
        varchar email
        varchar password
        enum rol
        timestamp fecha_registro
    }

    productos {
        int id_producto PK
        varchar nombre
        text descripcion
        decimal precio
        int stock
        varchar categoria
        varchar imagen
        timestamp fecha_creacion
    }

    carritos {
        int id_carrito PK
        int id_usuario FK
        int id_producto FK
        int cantidad
    }

    ordenes {
        int id_orden PK
        int id_usuario FK
        decimal total
        timestamp fecha_orden
    }

    detalles_orden {
        int id_detalle PK
        int id_orden FK
        int id_producto FK
        int cantidad
        decimal precio_unitario
    }
```

---

## Base de datos

El sistema utiliza una base de datos llamada:

```text
techhub_store
```

Tablas principales:

- usuarios
- productos
- carritos
- ordenes
- detalles_orden

---

## Funcionalidades AJAX

El proyecto utiliza AJAX en las siguientes funciones:

### Búsqueda de productos

Permite buscar productos sin recargar la página.

Archivo utilizado:

```text
ajax/buscar_productos.php
```

### Agregar productos al carrito

Permite agregar productos al carrito sin cambiar de página.

Archivo utilizado:

```text
ajax/agregar_carrito.php
```

---

## Diseño responsivo

El diseño fue trabajado con:

- CSS Grid
- Flexbox
- Media Queries

El catálogo se adapta a distintos tamaños de pantalla:

- En celular muestra los productos en una columna.
- En tablet muestra los productos en dos columnas.
- En escritorio muestra los productos en cuatro columnas.

---

## Seguridad y validaciones

El sistema incluye:

- Validación de formularios con campos requeridos.
- Uso de sesiones PHP para controlar usuarios autenticados.
- Separación de lógica mediante MVC.
- Uso de consultas preparadas con PDO.
- Contraseñas protegidas con `password_hash()` para nuevos usuarios.
- Validación de acceso al panel de administración según rol.

---

## Panel de administración

El panel de administración permite visualizar los productos registrados en el sistema.

Ruta:

```text
app/views/admin/productos.php
```

Solo puede acceder un usuario con rol:

```text
admin
```

---

## Autor

Proyecto académico desarrollado por:

```text
Cristian Orellana
```

Asignatura:

```text
Diseño y Programación de Aplicaciones para Internet
```

Institución:

```text
Instituto Profesional AIEP
```

---

## Estado del proyecto

Proyecto funcional en entorno local mediante XAMPP.
