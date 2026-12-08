// Función para verificar si hay algún filtro activo y cambiar el estado del botón
function actualizarEstadoBotonLimpiar() {
  const btnLimpiar = document.getElementById("btn-limpiar");
  if (!btnLimpiar) return;

  const hayChecks = document.querySelectorAll(".filtro-check:checked").length > 0;
  const hayMin = document.getElementById("precio-min")?.value !== "";
  const hayMax = document.getElementById("precio-max")?.value !== "";

  // Si hay algún filtro aplicado, habilitamos el botón; si no, lo desactivamos
  if (hayChecks || hayMin || hayMax) {
    btnLimpiar.removeAttribute("disabled");
  } else {
    btnLimpiar.setAttribute("disabled", "true");
  }
}

function aplicarTodosLosFiltros() {
  const productosBase = (typeof datosProductos !== "undefined") ? datosProductos : [];

  // Capturar Marcas / Hongos
  const checksMarcas = document.querySelectorAll(".filtro-marca:checked");
  filtrosActivos.marcas = Array.from(checksMarcas).map(cb => cb.value.toLowerCase());

  // Capturar Categorías
  const checksCategorias = document.querySelectorAll(".filtro-categoria:checked");
  filtrosActivos.categorias = Array.from(checksCategorias).map(cb => cb.value.toLowerCase());

  // Capturar Estado (Activo / Inactivo)
  const checksEstados = document.querySelectorAll(".filtro-estado:checked");
  filtrosActivos.estados = Array.from(checksEstados).map(cb => cb.value.toLowerCase());

  // Capturar Precios
  const minInput = document.getElementById("precio-min")?.value;
  const maxInput = document.getElementById("precio-max")?.value;

  filtrosActivos.precioMin = minInput ? Number(minInput) : 0;
  filtrosActivos.precioMax = maxInput ? Number(maxInput) : Infinity;

  // Filtrado conjunto
  const productosFiltrados = productosBase.filter(prod => {
    const cumpleMarca = filtrosActivos.marcas.length === 0 || 
                         filtrosActivos.marcas.includes((prod.marca || "").toLowerCase());

    const cumpleCategoria = filtrosActivos.categorias.length === 0 || 
                            filtrosActivos.categorias.includes((prod.categoria || "").toLowerCase());

    const esActivoProd = prod.activo !== false ? "activo" : "inactivo";
    const cumpleEstado = filtrosActivos.estados.length === 0 || 
                         filtrosActivos.estados.includes(esActivoProd);

    const cumplePrecio = prod.precio >= filtrosActivos.precioMin && 
                         prod.precio <= filtrosActivos.precioMax;

    return cumpleMarca && cumpleCategoria && cumpleEstado && cumplePrecio;
  });

  actualizarEstadoBotonLimpiar();
  renderProductos(productosFiltrados);
}

/* Función para reiniciar filtros
function limpiarFiltros() {
  document.querySelectorAll(".filtro-check").forEach(cb => cb.checked = false);
  document.getElementById("precio-min").value = "";
  document.getElementById("precio-max").value = "";
  
  renderProductos(datosProductos);
}*/
function limpiarFiltros() {
  document.querySelectorAll(".filtro-check").forEach(cb => cb.checked = false);
  const min = document.getElementById("precio-min");
  const max = document.getElementById("precio-max");
  if (min) min.value = "";
  if (max) max.value = "";

  actualizarEstadoBotonLimpiar();
  renderProductos(datosProductos);
}

// Asignar evento a los checkboxes
document.querySelectorAll(".filtro-check").forEach(checkbox => {
  checkbox.addEventListener("change", aplicarTodosLosFiltros);
});

