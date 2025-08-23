// IIFE
(function () {
  obtenerTareas();

  let tareas = [];
  let tareasFiltradas = [];

  const nuevaTareaBtn = document.querySelector("#agregar-tarea");
  nuevaTareaBtn.addEventListener("click", () => mostrarFormulario(false));

  // NOTE Filtros Busqueda Tareas
  const filtroTareas = document.querySelectorAll(
    "#filtros input[type='radio']"
  );
  filtroTareas.forEach((filtro) => {
    filtro.addEventListener("input", filtrarTareas);
  });

  function filtrarTareas(e) {
    const filtro = e.target.value;
    if (filtro !== "") {
      tareasFiltradas = tareas.filter((tarea) => tarea.estado === filtro);
    } else {
      tareasFiltradas = tareas;
    }
    mostrarTareas();
  }

  async function obtenerTareas() {
    try {
      const proyectoId = obtenerUrlProyecto();
      const url = `${API_URL}/api/tareas?id=${proyectoId}`;
      const request = await fetch(url);
      const response = await request.json();
      // Variable global para almacenar las tareas
      tareas = response.tareas;
      mostrarTareas();
    } catch (err) {
      console.error(err);
    }
  }

  function mostrarTareas() {
    cleanHTML("#listado-tareas");
    inhabilitarFiltros();

    const arrayTareas = tareasFiltradas.length > 0 ? tareasFiltradas : tareas;

    const contenedorTareas = document.querySelector("#listado-tareas");

    if (tareas.length === 0) {
      const textoNoTareas = document.createElement("li");
      textoNoTareas.textContent = "No hay tareas";
      textoNoTareas.classList.add("no-tareas");
      contenedorTareas.appendChild(textoNoTareas);
      return;
    }
    
    // Instrucciones para cuando si hay tareas
    const textoNoTareas = document.createElement("li");
    textoNoTareas.textContent = "Haz doble clic sobre el nombre de la tarea para editarlo.";
    textoNoTareas.classList.add("editar-tarea");
    contenedorTareas.appendChild(textoNoTareas);
    

    const estados = {
      0: "Pendiente",
      1: "Completada",
    };

    arrayTareas.forEach((tarea) => {
      const contenedorTarea = document.createElement("li");
      contenedorTarea.dataset.tareaId = tarea.id;
      contenedorTarea.classList.add("tarea");

      const nombreTarea = document.createElement("p");
      nombreTarea.textContent = tarea.nombre;
      nombreTarea.ondblclick = function () {
        mostrarFormulario(true, { ...tarea });
      };

      const opcionesDiv = document.createElement("div");
      opcionesDiv.classList.add("opciones");

      const btnEstadoTarea = document.createElement("button");
      btnEstadoTarea.classList.add("estado-tarea");
      btnEstadoTarea.classList.add(`${estados[tarea.estado].toLowerCase()}`);
      btnEstadoTarea.textContent = estados[tarea.estado];
      btnEstadoTarea.dataset.estadoTarea = tarea.estado;
      btnEstadoTarea.ondblclick = function () {
        cambiarEstadoTarea({ ...tarea });
      };

      const btnEliminarTarea = document.createElement("button");
      btnEliminarTarea.classList.add("eliminar-tarea");
      btnEliminarTarea.dataset.idTarea = tarea.id;
      btnEliminarTarea.textContent = "Eliminar";
      btnEliminarTarea.ondblclick = function () {
        eliminarTarea({ ...tarea });
      };

      opcionesDiv.append(btnEstadoTarea, btnEliminarTarea);

      contenedorTarea.append(nombreTarea, opcionesDiv);

      contenedorTareas.appendChild(contenedorTarea);
    });
  }

  function inhabilitarFiltros() {
    let pendientes = 0,
      completadas = 0;
    tareas.forEach((tarea) => {
      if (tarea.estado === "0") pendientes++;
      else if (tarea.estado === "1") completadas++;
    });
    const filtroPendientes = document.querySelector("#pendientes");
    const filtroCompletadas = document.querySelector("#completadas");
    filtroPendientes.disabled = pendientes === 0;
    filtroCompletadas.disabled = completadas === 0;
  }

  function mostrarFormulario(editar = false, tarea = {}) {
    const modal = document.createElement("div");
    modal.classList.add("modal");
    modal.innerHTML = `
            <form class="formulario nueva-tarea">
                <legend>${
                  editar ? "Editar nombre tarea" : "Añade una nueva tarea"
                }</legend>
                <div class="campo">
                    <label>Tarea</label>
                    <input
                        type="text"
                        name="tarea"
                        placeholder="${
                          tarea.nombre
                            ? "Editar Nombre Tarea"
                            : "Añadir Tarea al Proyecto Actual"
                        }"
                        id="tarea"
                        value="${tarea.nombre ? tarea.nombre : ""}"
                    />
                </div>
                <div class="opciones">
                    <input 
                        type="submit"
                        class="submit-nueva-tarea"
                        value="${
                          tarea.nombre ? "Guardar Cambios" : "Añadir Tarea"
                        }"
                    />
                    <button
                        type="button"
                        class="cerrar-modal"
                    >Cancelar</button>
                </div>
            </form>
        `;

    // Añadir clase para la animación
    setTimeout(() => {
      const formulario = document.querySelector(".formulario");
      formulario.classList.add("animar");
    }, 0);

    modal.addEventListener("click", function (e) {
      e.preventDefault();
      if (e.target.classList.contains("cerrar-modal")) {
        // Aqui entra la cola de ejecucion de js, a estas alturas ya existe formulario en el html y podemos seleccionarlo
        const formulario = document.querySelector(".formulario");
        formulario.classList.add("cerrar");
        setTimeout(() => {
          modal.remove();
        }, 500);
      }
      if (e.target.classList.contains("submit-nueva-tarea")) {
        const nombreTarea = document.querySelector("#tarea").value.trim();
        if (nombreTarea === "") {
          // Alerta
          mostrarAlerta(
            "El nombre de la tarea es obligatorio",
            "error",
            ".formulario legend"
          );
          return;
        }
        if (editar) {
          // Esta tarea venia desde que se hizo doble click, es neceasrio actualizarla con el nuevo valor
          tarea.nombre = nombreTarea;
          actualizarTarea(tarea);
        } else {
          agregarTarea(nombreTarea);
        }
      }
    });

    document.querySelector(".dashboard").appendChild(modal);
  }

  function mostrarAlerta(mensaje, tipo, referenciaEl) {
    if (document.querySelector(".alerta")) return;

    const alerta = document.createElement("div");
    alerta.classList.add("alerta", tipo);
    alerta.textContent = mensaje;
    const refencia = document.querySelector(referenciaEl);
    refencia.parentElement.insertBefore(alerta, refencia.nextElementSibling);

    setTimeout(() => alerta.remove(), 3000);
  }

  async function agregarTarea(tarea) {
    // Deshabilitar el botón y agregar pointer-none
    const btnAddTarea = document.querySelector(".submit-nueva-tarea");
    if (btnAddTarea) {
      btnAddTarea.disabled = true;
    }

    // Construir la peticion usando FormData (solo se puede enviar de esta forma)
    const datos = new FormData();
    datos.append("nombre", tarea);
    datos.append("proyectoId", obtenerUrlProyecto());

    try {
      const url = `${API_URL}/api/tarea`;
      const request = await fetch(url, {
        method: "POST",
        body: datos,
      });
      const response = await request.json();
      mostrarAlerta(response.mensaje, response.tipo, ".formulario legend");
      if (response.tipo === "exito") {
        const modal = document.querySelector(".modal");
        setTimeout(() => {
          if (modal) modal.remove();
          if (btnAddTarea) {
            btnAddTarea.disabled = false;
          }
        }, 1000);
        // Agregar el objeto de tarea a la variable global
        const tareaObj = {
          id: String(response.id),
          nombre: tarea,
          estado: 0, // Por defecto, la tarea es pendiente
          proyectoId: response.proyectoId,
        };
        tareas = [...tareas, tareaObj];
        // Mostrar las tareas actualizadas
        mostrarTareas();
      } else {
        // Si hubo error, reactivar el botón y quitar pointer-none
        if (btnAddTarea) {
          btnAddTarea.classList.remove("pointer-none");
          btnAddTarea.disabled = false;
        }
      }
    } catch (error) {
      console.error(error);
      // Si hay error en la petición, reactivar el botón y quitar pointer-none
      if (btnAddTarea) {
        btnAddTarea.classList.remove("pointer-none");
        btnAddTarea.disabled = false;
      }
    }
  }

  function obtenerUrlProyecto() {
    const proyectoParams = new URLSearchParams(window.location.search);
    const proyecto = Object.fromEntries(proyectoParams.entries());
    return proyecto.id;
  }

  function cleanHTML(refHtml) {
    let elementRemove = document.querySelector(refHtml);
    while (elementRemove.firstChild) {
      elementRemove.removeChild(elementRemove.firstChild);
    }
  }

  function cambiarEstadoTarea(tarea) {
    const nuevoEstado = tarea.estado === "0" ? "1" : "0";
    tarea.estado = nuevoEstado;
    actualizarTarea(tarea);
  }

  async function actualizarTarea(tarea) {
    const { id, estado, nombre } = tarea;

    const datos = new FormData();
    datos.append("id", id);
    datos.append("nombre", nombre);
    datos.append("estado", estado);
    datos.append("proyectoId", obtenerUrlProyecto());

    // NOTE Leer datos del formData
    // const objetoDatos = Object.fromEntries(datos.entries());

    try {
      const url = `${API_URL}/api/tarea/actualizar`;
      const request = await fetch(url, {
        method: "POST",
        body: datos,
      });
      const response = await request.json();
      if (response.tipo === "exito") {
        // mostrarAlerta(
        //   response.mensaje,
        //   response.tipo,
        //   ".contenedor-nueva-tarea"
        // );
        Swal.fire({
          title: "Tarea Actualizada",
          text: response.mensaje,
          icon: "success",
          customClass: {
            popup: "swal-font-lg",
          },
        });

        // Al editar una tarea el modal existe, pero al cambiar el estado no
        // por lo que es necesario verificar si existe antes de eliminarlo
        const modal = document.querySelector(".modal");
        if (modal) modal.remove();

        tareas = tareas.map((tareaMemoria) =>
          tareaMemoria.id === id ? { ...tareaMemoria, ...tarea } : tareaMemoria
        );

        mostrarTareas();
      }
    } catch (error) {
      console.error(error);
    }
  }

  function eliminarTarea(tarea) {
    Swal.fire({
      title: "¿Eliminar esta tarea?",
      text: "Esta acción no se puede deshacer",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Si",
      customClass: {
        popup: "swal-font-lg",
      },
    }).then((result) => {
      if (result.isConfirmed) {
        eliminarTareaAPI(tarea);
      }
    });
  }

  async function eliminarTareaAPI(tarea) {
    const { id } = tarea;

    const datos = new FormData();
    datos.append("id", id);
    datos.append("proyectoId", obtenerUrlProyecto());

    try {
      const url = `${API_URL}/api/tarea/eliminar`;
      const request = await fetch(url, {
        method: "POST",
        body: datos,
      });
      const response = await request.json();
      if (response.tipo === "exito") {
        // mostrarAlerta(
        //   response.mensaje,
        //   response.tipo,
        //   ".contenedor-nueva-tarea"
        // );
        Swal.fire({
          title: "Tarea eliminada",
          text: response.mensaje,
          icon: "success",
          confirmButtonText: "Aceptar",
          customClass: {
            popup: "swal-font-lg",
          },
        });
        // Filtrar las tareas que no son la eliminada
        tareas = tareas.filter((tareaMemoria) => tareaMemoria.id !== id);
        mostrarTareas();
      }
    } catch (error) {
      console.error(error);
    }
  }
})();
