(() => {
  const iconoEditar = document.querySelectorAll("#icono-editar");
  const iconoEliminar = document.querySelectorAll("#icono-eliminar");

  iconoEditar.forEach((icono) => {
    icono.addEventListener("click", function () {
      const proyectoId = icono.dataset.id;
      const nombreProyecto = obtenerNombreProyecto(icono);
      mostrarFormulario(nombreProyecto, proyectoId);
    });
  });

  iconoEliminar.forEach((icono) => {
    icono.addEventListener("click", function () {
      const proyectoId = icono.dataset.id;
      const nombreProyecto = obtenerNombreProyecto(icono);
      borrarProyecto(nombreProyecto, proyectoId);
    });
  });

  function mostrarFormulario(nombreProyecto = "", proyectoId = "") {
    const modal = document.createElement("div");
    modal.classList.add("modal");
    modal.innerHTML = `
            <form class="formulario nueva-tarea">
                <legend>Editar nombre proyecto</legend>
                <div class="campo">
                    <label>Proyecto</label>
                    <input
                        type="text"
                        name="proyecto"
                        placeholder="Nombre del proyecto"
                        id="proyecto"
                        value="${nombreProyecto}"
                    />
                </div>
                <div class="opciones">
                    <input 
                        type="submit"
                        class="submit-editar-proyecto"
                        value="Editar Proyecto"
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
      if (e.target.classList.contains("submit-editar-proyecto")) {
        const nombreProyecto = document.querySelector("#proyecto").value.trim();
        if (nombreProyecto === "") {
          // Alerta
          mostrarAlerta(
            "El nombre del proyecto es obligatorio",
            "error",
            ".formulario legend"
          );
          return;
        }
        // Enviar el nombre del proyecto al servidor
        editarNombreProyecto(nombreProyecto, proyectoId);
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

  function obtenerNombreProyecto(element) {
    return element.parentElement.childNodes[1].textContent.trim();
  }

  async function editarNombreProyecto(nombreProyecto, proyectoId) {
    // Deshabilitar el botón y agregar pointer-none
    const btnEditProject = document.querySelector(".submit-editar-proyecto");
    if (btnEditProject) {
      btnEditProject.disabled = true;
    }

    const data = new FormData();
    data.append("proyecto", nombreProyecto);
    data.append("id", proyectoId);

    try {
      const url = `${API_URL}/api/proyecto/actualizar`;
      const request = await fetch(url, {
        method: "POST",
        body: data,
      });
      const resultado = await request.json();
      if (resultado.tipo === "exito") {
        mostrarAlerta(resultado.mensaje, "exito", ".formulario legend");
        setTimeout(() => {
          window.location.reload();
        }, 1500);
        if (btnEditProject) {
          btnEditProject.disabled = false;
        }
      } else {
        mostrarAlerta(resultado.mensaje, "error", ".formulario legend");
      }
    } catch (error) {
      console.log(error);
    }
  }

  function borrarProyecto(nombreProyecto, proyectoId) {
    Swal.fire({
      title: `¿Eliminar proyecto: ${nombreProyecto} ?`,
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
        borrarProyectoAPI(proyectoId);
      }
    });
  }

  async function borrarProyectoAPI(proyectoId) {
    const data = new FormData();
    data.append("id", proyectoId);

    try {
      const url = `${API_URL}/api/proyecto/eliminar`;
      const request = await fetch(url, {
        method: "POST",
        body: data,
      });
      const resultado = await request.json();
      if (resultado.tipo === "exito") {
        Swal.fire({
          title: "Eliminado",
          text: resultado.mensaje,
          icon: "success",
          customClass: {
            popup: "swal-font-lg",
          },
        }).then(() => {
          window.location.reload();
        });
      } else {
        Swal.fire({
          title: "Error",
          text: resultado.mensaje,
          icon: "error",
          customClass: {
            popup: "swal-font-lg",
          },
        });
      }
    } catch (error) {
      console.log(error);
    }
  }
})();
