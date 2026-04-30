# Diagramas Mermaid - TechHub Store

## Diagrama MVC general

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

## Diagrama de flujo de compra

```mermaid
flowchart TD
    A[Usuario ingresa a TechHub Store] --> B[Visualiza catalogo de productos]
    B --> C[Busca productos con AJAX]
    B --> D[Selecciona producto]
    D --> E[Agrega producto al carrito]
    E --> F{Usuario inicio sesion?}
    F -- No --> G[Redirigir a login]
    F -- Si --> H[Producto agregado al carrito]
    H --> I[Usuario revisa carrito]
    I --> J[Aumenta, disminuye o elimina productos]
    J --> K[Finaliza compra]
    K --> L[Crear orden de compra]
    L --> M[Guardar detalle de orden]
    M --> N[Vaciar carrito]
    N --> O[Mostrar mensaje de compra exitosa]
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

## Diagrama de casos de uso

```mermaid
flowchart LR
    Cliente[Cliente]
    Admin[Administrador]

    UC1[Registrarse]
    UC2[Iniciar sesion]
    UC3[Ver catalogo]
    UC4[Buscar productos]
    UC5[Ver detalle de producto]
    UC6[Agregar producto al carrito]
    UC7[Modificar cantidad en carrito]
    UC8[Eliminar producto del carrito]
    UC9[Finalizar compra]
    UC10[Ver panel de administracion]
    UC11[Visualizar productos registrados]

    Cliente --> UC1
    Cliente --> UC2
    Cliente --> UC3
    Cliente --> UC4
    Cliente --> UC5
    Cliente --> UC6
    Cliente --> UC7
    Cliente --> UC8
    Cliente --> UC9

    Admin --> UC2
    Admin --> UC10
    Admin --> UC11
```
