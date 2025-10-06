<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Estados</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container py-5">
    
        <div class="card bg-light p-4" >

            <div class="row">
                <div class="col-md-6">
                    <h1>Listado Estados</h1>
                </div>
                <div class="col-md-6">
                    <button type="button" class="btn btn-secondary" id="cargaEstados">Carga estados</button>
                </div>
            </div>


            <table id="estadosTable" class="table table-hover cell-border" style="width:100%"> 
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Estado</th>
                        <th>Accion</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>

        <!-- Modal Municipios -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Listado Municipios</h1>
                    <button type="button" class="btn-close close-modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered" style="width:100%"> 
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Municipio</th>
                            </tr>
                        </thead>
                        <tbody id="municipioas-list">

                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close-modal">Cerrar</button>
                </div>
                </div>
            </div>
        </div>

    </div>

    <script>

        'use strict';

        window.APP = {
            token_copomex: "{{ $token_copomex }}"
        };

        document.addEventListener('DOMContentLoaded', function () {
            
            // Inicializar DataTable
            $('#estadosTable').DataTable({
                ajax: {
                    url: '/estados',
                    dataSrc: 'data'
                },
                columns: [
                    { data: 'id' },
                    { data: 'estado' },
                    { 
                        data: null,
                        render: function (data, type, row) {
                            return `<button class="btn btn-sm btn-success estado-list" data-estado="${row.estado}">Ver municipios</button>`;
                        }
                    }
                ],
                        language: {
                    decimal: "",
                    emptyTable: "No hay información",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "Mostrando 0 a 0 de 0 registros",
                    infoFiltered: "(Filtrado de _MAX_ registros totales)",
                    infoPostFix: "",
                    thousands: ",",
                    lengthMenu: "Mostrar _MENU_ registros",
                    loadingRecords: "Cargando...",
                    processing: "Procesando...",
                    search: "Buscar:",
                    zeroRecords: "No se encontraron registros coincidentes",
                    paginate: {
                        first: "Primero",
                        last: "Último",
                        next: "Siguiente",
                        previous: "Anterior"
                    },
                    aria: {
                        sortAscending: ": activar para ordenar ascendente",
                        sortDescending: ": activar para ordenar descendente"
                    }
                }
            });

            // Función para obtener el total de municipios
            function getListMunicipios(estado) {

                return fetch('https://api.copomex.com/query/get_municipio_por_estado/' + estado +'?token=' + window.APP.token_copomex)
                    .then(response => {

                        if (response.ok) {
                            return response.json();
                        } else {
                            throw new Error(response.status);
                        }
                    })
                    .then(data => {
                        //console.log(data.response);
                        return data.response.municipios;
                    })
                    .catch(error => {
                        console.error('Http -> ' + error);
                        return false;
                    });
            }

            // Función para la carga de estados
            function loadEstados() {

                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                return fetch('estados',{
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            "X-CSRF-Token": token // Pasamos el token CSRF de la etiqueta meta 
                        }   
                })
                    .then(response => {

                        if (response.ok) {
                            return response.json();
                        } else {
                            throw {status: response.status};
                        }
                    })
                    .then(data => {
                        console.log(data);
                        return data.code;
                    })
                    .catch(error => {
                        console.error('Http -> ' + error.status);
                        return error.status;
                    });
            }

            const miModalEl = document.getElementById('exampleModal');
            const miModal = new bootstrap.Modal(miModalEl); // Crea la instancia del modal

            document.getElementById('estadosTable').addEventListener('click', function (event) {
                if (event.target && event.target.classList.contains('estado-list')) {
                    let estado = event.target.getAttribute('data-estado');
                    getListMunicipios(estado).then(municipios => {
                        if (municipios) {
                            let registros = '';
                            municipios.forEach((municipio, index) => {
                                registros += `<tr><td>${index + 1}</td><td>${municipio}</td></tr>`;
                            });
                            document.getElementById('municipioas-list').innerHTML = registros;
                        } else {
                            document.getElementById('municipioas-list').innerHTML = '<p>Error al cargar los municipios.</p>';
                        }
                    }); 
                    miModal.show(); // Abre el modal
                }
            });

            miModalEl.addEventListener('click', function (event) {
                if (event.target || event.target.classList.contains('close-modal')) {
                    document.getElementById('municipioas-list').innerHTML = ''; // Limpia el contenido de la tabla
                    miModal.hide(); // Cierra el modal
                }
            });

            document.getElementById('cargaEstados').addEventListener('click', function (event) {

                event.target.disabled = true; // Deshabilita el botón para evitar múltiples clics

                loadEstados().then(code => {

                    console.log(code);
                    if (code == 201) {
                        // Recarga la tabla de estados
                        $('#estadosTable').DataTable().ajax.reload();
                        alert('Estados cargados correctamente.');
                    } else if (code == 400) {
                        alert('Los estados ya fueron cargados previamente.');
                    } else {
                        alert('Error al cargar los estados. Inténtalo de nuevo.');
                    }
                });

                event.target.disabled = false; // Habilita el botón nuevamente
            });

        });

    </script>

</body>
</html>