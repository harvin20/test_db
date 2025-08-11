<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Registro de Turnos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --warning: #ffd166;
            --danger: #ef476f;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(120deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px 30px;
            border-bottom: 5px solid var(--warning);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-icon {
            font-size: 2.5rem;
            color: var(--warning);
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .table-container {
            background: white;
            padding: 30px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--primary);
        }
        
        .bloquear_accion {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            transition: all 0.3s;
        }
        
        .bloquear_accion:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(120deg, var(--primary), var(--secondary));
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
        }
        
        .table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .table thead {
            background: linear-gradient(120deg, var(--primary), var(--secondary));
            color: white;
        }
        
        .table th {
            font-weight: 600;
        }
        
        .table tbody tr {
            transition: all 0.2s;
        }
        
        .table tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
            transform: translateX(5px);
        }
        
        .badge-tipo {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .badge-atencion {
            background: linear-gradient(120deg, #4cc9f0, #4895ef);
            color: white;
        }
        
        .badge-siniestro {
            background: linear-gradient(120deg, #f72585, #b5179e);
            color: white;
        }
        
        .btn-action {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s;
        }
        
        .btn-action:hover {
            transform: scale(1.1);
        }
        
        .wait-time {
            font-weight: 600;
            color: var(--primary);
        }
        
        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .empty-table {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 40px 20px;
            text-align: center;
            color: #6c757d;
        }
        
        .empty-table i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #dee2e6;
        }
        
        .turno-item {
            animation: fadeIn 0.5s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .btn-delete {
            background: linear-gradient(120deg, #ff6b6b, #ff8e8e);
            border: none;
        }
        
        .btn-edit {
            background: linear-gradient(120deg, #4ecdc4, #48bfe3);
            border: none;
        }
        
        .turno-highlight {
            animation: highlight 2s ease;
        }
        
        @keyframes highlight {
            0% { background-color: rgba(255, 255, 0, 0.3); }
            100% { background-color: transparent; }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <i class="fas fa-calendar-check logo-icon"></i>
                    <div>
                        <h1 class="mb-0">Sistema de Turnos</h1>
                        <p class="mb-0">Registro y gestión de atención</p>
                    </div>
                </div>
                <div class="position-relative">
                    <button class="btn btn-light">
                        <i class="fas fa-bell"></i>
                    </button>
                    <span class="notification-badge" id="notification-counter">0</span>
                </div>
            </div>
        </div>
        
        <div class="row m-0">
            <!-- Columna de Formulario -->
            <div class="col-lg-5 p-0">
                <div class="form-container">
                    <h3 class="mb-4"><i class="fas fa-user-plus me-2"></i>Registrar Nuevo Turno</h3>
                    
                    <form id="formTurnos" class="needs-validation" novalidate>
                        <div class="row mt-2">
                            <div class="col-12 mt-4 mb-2 position-relative">
                                <label for="inputNombre" class="form-label">Nombre's del entrante en turno</label>
                                <input id="inputNombre" class="form-control bloquear_accion" type="text" placeholder="Nombre's del entrante en turno" autocomplete="off" required>
                                <div class="invalid-tooltip"> Escribe el nombre's del entrante en turno; </div>
                            </div>
                            
                            <div class="col-md-6 mt-4 mb-2 position-relative">
                                <label for="inputPaterno" class="form-label">Apellido paterno</label>
                                <input id="inputPaterno" class="form-control bloquear_accion" type="text" placeholder="Apellido paterno" autocomplete="off" required>
                                <div class="invalid-tooltip"> Escribe el apellido paterno; </div>
                            </div>
                            
                            <div class="col-md-6 mt-4 mb-2 position-relative">
                                <label for="inputMaterno" class="form-label">Apellido materno</label>
                                <input id="inputMaterno" class="form-control bloquear_accion" type="text" placeholder="Apellido materno" autocomplete="off">
                                <div class="invalid-tooltip"> Escribe el apellido materno; </div>
                            </div>
                            
                            <div class="col-md-4 mt-4 mb-2 position-relative">
                                <label for="slctTipo" class="form-label">Tipo</label>
                                <select id="slctTipo" class="form-select bloquear_accion" required>
                                    <option value="a" selected>Atención clientes</option>
                                    <option value="s">Siniestros</option>
                                </select>
                            </div>
                            
                            <div class="col-md-8 mt-4 mb-2 position-relative">
                                <label for="slctMotivo" class="form-label">Motivo</label>
                                <select id="slctMotivo" class="form-select bloquear_accion" required>
                                    <option value="" disabled selected>Seleccione un motivo</option>
                                    <option value="consulta">Consulta general</option>
                                    <option value="reclamo">Reclamo</option>
                                    <option value="pago">Pago de prima</option>
                                    <option value="siniestro">Reporte de siniestro</option>
                                    <option value="documentos">Entrega de documentos</option>
                                </select>
                            </div>
                            
                            <div class="col-12 mt-4 mb-2 position-relative">
                                <label for="slctPrioridad" class="form-label">Módulo</label>
                                <select id="slctPrioridad" class="form-select bloquear_accion" required>
                                    <option value="0" selected>Asignar automáticamente</option>
                                    <option value="1">Módulo 1</option>
                                    <option value="2">Módulo 2</option>
                                    <option value="3">Módulo 3</option>
                                    <option value="4">Módulo 4</option>
                                    <option value="5">Módulo 5</option>
                                    <option value="6">Módulo 6</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mt-4 mb-2 justify-content-end">
                            <div class="form-group col-md-3 col-6 d-grid gap-2">
                                <button class="btn btn-primary bloquear_accion" type="submit">
                                    <i class="fas fa-plus-circle me-2"></i>Registrar
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Estadísticas rápidas -->
                    <div class="mt-5">
                        <h4><i class="fas fa-chart-bar me-2"></i>Estadísticas</h4>
                        <div class="d-flex justify-content-between mt-3">
                            <div class="text-center">
                                <div class="fs-3 fw-bold text-primary" id="turnos-hoy">0</div>
                                <div class="text-muted">Turnos hoy</div>
                            </div>
                            <div class="text-center">
                                <div class="fs-3 fw-bold text-success" id="turnos-atendidos">0</div>
                                <div class="text-muted">Atendidos</div>
                            </div>
                            <div class="text-center">
                                <div class="fs-3 fw-bold text-warning" id="turnos-espera">0</div>
                                <div class="text-muted">En espera</div>
                            </div>
                            <div class="text-center">
                                <div class="fs-3 fw-bold text-danger" id="turnos-cancelados">0</div>
                                <div class="text-muted">Cancelados</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Columna de Tabla -->
            <div class="col-lg-7 p-0">
                <div class="table-container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3><i class="fas fa-clock me-2"></i>Turnos en Espera</h3>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary" id="btn-refresh">
                                <i class="fas fa-sync"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" id="btn-clear-all">
                                <i class="fas fa-trash me-1"></i> Eliminar Todos
                            </button>
                        </div>
                    </div>
                    
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col">Asegurado</th>
                                <th scope="col">Hora Registro</th>
                                <th scope="col">Tipo</th>
                                <th scope="col">Módulo</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tblTurnosEspera">
                            <!-- Los turnos se insertarán aquí dinámicamente -->
                        </tbody>
                    </table>
                    
                    <!-- Mensaje cuando no hay turnos -->
                    <div class="empty-table" id="empty-table-message">
                        <i class="fas fa-inbox"></i>
                        <h4 class="mt-3">No hay turnos registrados</h4>
                        <p class="text-muted">Comience registrando un nuevo turno en el formulario</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="text-center p-4 mt-3 text-muted">
        <p class="mb-0">Sistema de Gestión de Turnos © 2023 - Todos los derechos reservados</p>
    </div>
    
    <!-- Modal de confirmación -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ¿Está seguro que desea eliminar este turno?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btn-confirm-delete">Eliminar</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Almacenamiento de datos
        let turnos = JSON.parse(localStorage.getItem('turnos')) || [];
        let currentDeleteId = null;
        const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
        
        // Elementos DOM
        const form = document.getElementById('formTurnos');
        const tableBody = document.getElementById('tblTurnosEspera');
        const emptyMessage = document.getElementById('empty-table-message');
        const notificationCounter = document.getElementById('notification-counter');
        const btnRefresh = document.getElementById('btn-refresh');
        const btnClearAll = document.getElementById('btn-clear-all');
        const btnConfirmDelete = document.getElementById('btn-confirm-delete');
        
        // Inicializar la aplicación
        document.addEventListener('DOMContentLoaded', function() {
            renderTurnos();
            updateStats();
            
            // Configurar evento de formulario
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                registrarTurno();
            });
            
            // Configurar botones
            btnRefresh.addEventListener('click', function() {
                renderTurnos();
                updateStats();
            });
            
            btnClearAll.addEventListener('click', function() {
                if(turnos.length > 0) {
                    if(confirm("¿Está seguro que desea eliminar TODOS los turnos?")) {
                        turnos = [];
                        localStorage.setItem('turnos', JSON.stringify(turnos));
                        renderTurnos();
                        updateStats();
                    }
                }
            });
            
            btnConfirmDelete.addEventListener('click', function() {
                if(currentDeleteId !== null) {
                    eliminarTurno(currentDeleteId);
                    modal.hide();
                }
            });
        });
        
        // Registrar un nuevo turno
        function registrarTurno() {
            const nombre = document.getElementById('inputNombre').value;
            const paterno = document.getElementById('inputPaterno').value;
            const materno = document.getElementById('inputMaterno').value;
            const tipo = document.getElementById('slctTipo').value;
            const motivo = document.getElementById('slctMotivo').value;
            const modulo = document.getElementById('slctPrioridad').value;
            
            if(!nombre || !paterno) {
                alert('Por favor complete los campos requeridos');
                return;
            }
            
            // Crear nuevo turno
            const nuevoTurno = {
                id: Date.now(),
                nombre: nombre,
                paterno: paterno,
                materno: materno || '',
                tipo: tipo,
                motivo: motivo,
                modulo: modulo,
                fecha: new Date(),
                estado: 'espera'
            };
            
            // Agregar al array
            turnos.unshift(nuevoTurno);
            
            // Guardar en localStorage
            localStorage.setItem('turnos', JSON.stringify(turnos));
            
            // Actualizar la tabla
            renderTurnos();
            updateStats();
            
            // Resetear formulario
            form.reset();
            
            // Animación de éxito
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-check me-2"></i>Registrado!';
            submitBtn.classList.remove('btn-primary');
            submitBtn.classList.add('btn-success');
            
            setTimeout(() => {
                submitBtn.innerHTML = '<i class="fas fa-plus-circle me-2"></i>Registrar';
                submitBtn.classList.remove('btn-success');
                submitBtn.classList.add('btn-primary');
            }, 2000);
        }
        
        // Eliminar un turno
        function eliminarTurno(id) {
            turnos = turnos.filter(turno => turno.id !== id);
            localStorage.setItem('turnos', JSON.stringify(turnos));
            renderTurnos();
            updateStats();
            currentDeleteId = null;
        }
        
        // Mostrar los turnos en la tabla
        function renderTurnos() {
            // Limpiar la tabla
            tableBody.innerHTML = '';
            
            if(turnos.length === 0) {
                emptyMessage.style.display = 'block';
                return;
            }
            
            emptyMessage.style.display = 'none';
            
            // Ordenar por fecha (más recientes primero)
            const sortedTurnos = [...turnos].sort((a, b) => b.fecha - a.fecha);
            
            // Agregar cada turno a la tabla
            sortedTurnos.forEach(turno => {
                const tr = document.createElement('tr');
                tr.className = 'turno-item';
                tr.dataset.id = turno.id;
                
                // Formatear nombre completo
                const nombreCompleto = `${turno.nombre} ${turno.paterno}${turno.materno ? ' ' + turno.materno : ''}`;
                
                // Formatear fecha
                const fecha = new Date(turno.fecha);
                const hora = fecha.getHours().toString().padStart(2, '0');
                const minutos = fecha.getMinutes().toString().padStart(2, '0');
                const horaRegistro = `${hora}:${minutos}`;
                
                // Badge según tipo
                const tipoBadge = turno.tipo === 'a' 
                    ? '<span class="badge-tipo badge-atencion">Atención</span>' 
                    : '<span class="badge-tipo badge-siniestro">Siniestro</span>';
                
                // Módulo
                const moduloText = turno.modulo === '0' ? 'Automático' : `Módulo ${turno.modulo}`;
                
                tr.innerHTML = `
                    <td>${nombreCompleto}</td>
                    <td>${horaRegistro}</td>
                    <td>${tipoBadge}</td>
                    <td>${moduloText}</td>
                    <td>
                        <button class="btn btn-action btn-sm btn-delete" data-id="${turno.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                `;
                
                tableBody.appendChild(tr);
            });
            
            // Agregar event listeners a los botones de eliminar
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.dataset.id);
                    currentDeleteId = id;
                    modal.show();
                });
            });
        }
        
        // Actualizar estadísticas
        function updateStats() {
            document.getElementById('turnos-hoy').textContent = turnos.length;
            document.getElementById('turnos-espera').textContent = turnos.filter(t => t.estado === 'espera').length;
            document.getElementById('turnos-atendidos').textContent = turnos.filter(t => t.estado === 'atendido').length;
            document.getElementById('turnos-cancelados').textContent = turnos.filter(t => t.estado === 'cancelado').length;
            notificationCounter.textContent = turnos.length;
        }
    </script>
</body>
</html>