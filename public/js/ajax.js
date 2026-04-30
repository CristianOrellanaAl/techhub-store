document.addEventListener("DOMContentLoaded", function () {
    const inputBuscar = document.getElementById("buscar");
    const listaProductos = document.getElementById("lista-productos");

    if (inputBuscar) {
        inputBuscar.addEventListener("keyup", function () {
            const texto = inputBuscar.value;

            const datos = new FormData();
            datos.append("texto", texto);

            fetch("ajax/buscar_productos.php", {
                method: "POST",
                body: datos
            })
            .then(response => response.text())
            .then(data => {
                listaProductos.innerHTML = data;
            })
            .catch(error => {
                console.log("Error en búsqueda:", error);
            });
        });
    }

    document.addEventListener("click", function (e) {
        if (e.target.classList.contains("btn-carrito")) {
            const idProducto = e.target.getAttribute("data-id");

            const datos = new FormData();
            datos.append("id_producto", idProducto);

            fetch("ajax/agregar_carrito.php", {
                method: "POST",
                body: datos
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim() === "ok") {
                    alert("Producto agregado al carrito.");
                    location.reload();
                } else if (data.trim() === "login") {
                    alert("Debes iniciar sesión para agregar productos.");
                    window.location.href = "app/views/usuarios/login.php";
                } else {
                    alert("No se pudo agregar el producto.");
                }
            })
            .catch(error => {
                console.log("Error en carrito:", error);
            });
        }
    });
});