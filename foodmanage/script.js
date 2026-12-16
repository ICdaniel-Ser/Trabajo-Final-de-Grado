// 1. Antes de borrar algo, preguntamos si está seguro
let enlacesBorrar = document.querySelectorAll(".borrar");

for (let enlace of enlacesBorrar) {
    enlace.addEventListener("click", function (evento) {
        if (!confirm("¿Seguro que quieres borrarlo?")) {
            evento.preventDefault();   // Si dice que no, no se borra
        }
    });
}

// 2. En "Nueva compra", calculamos el total mientras se escribe
let producto = document.getElementById("producto");
let cantidad = document.getElementById("cantidad");
let total = document.getElementById("total");

function calcularTotal() {
    // Cogemos el precio del producto elegido
    let opcion = producto.options[producto.selectedIndex];
    let precio = Number(opcion.dataset.precio) || 0;

    // Total = precio x cantidad
    let resultado = precio * (Number(cantidad.value) || 0);
    total.textContent = resultado.toFixed(2).replace(".", ",");
}

// Solo si estamos en la página de compras
if (producto && cantidad) {
    producto.addEventListener("change", calcularTotal);
    cantidad.addEventListener("input", calcularTotal);
}
