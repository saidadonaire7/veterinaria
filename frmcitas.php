<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Gestión de Citas - Clínica Veterinaria</title>
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }

        .top-navbar {
            background-color: #00695c;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 15px;
            height: 60px;
            color: white;
        }

        .brand-title {
            background-color: #80cbc4;
            color: #004d40;
            padding: 8px 12px;
            font-weight: bold;
            border-radius: 4px;
            text-decoration: none;
        }

        .nav-buttons {
            display: flex;
            gap: 5px;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropbtn {
            color: white;
            text-decoration: none;
            padding: 18px 12px;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .dropdown:hover .dropbtn, .dropbtn.active {
            background-color: #004d40;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #ffffff;
            min-width: 180px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.15);
            border-radius: 0 0 4px 4px;
            z-index: 1000;
        }

        .dropdown-content a {
            color: #333 !important;
            padding: 10px 14px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
        }

        .dropdown-content a:hover {
            background-color: #e0f2f1;
            color: #00695c !important;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 8px;
            background-color: #004d40;
            padding: 4px 12px;
            border-radius: 20px;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: 2px solid #80cbc4;
            background-color: white;
            object-fit: cover;
        }

        .btn-logout {
            background-color: #e53935;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.75rem;
            text-decoration: none;
        }

        .card-box {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .card-header-blue {
            background-color: #2196F3;
            color: white;
            padding: 12px 20px;
            font-size: 1.1rem;
            font-weight: bold;
        }

        .card-header-teal {
            background-color: #00695c;
            color: white;
            padding: 12px 20px;
            font-size: 1.1rem;
            font-weight: bold;
        }

        .form-container {
            padding: 20px;
        }

        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 12px;
        }

        .form-group {
            flex: 1;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #00695c;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .custom-input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #b2dfdb;
            border-radius: 4px;
            background-color: #f9fdfd;
            box-sizing: border-box;
            outline: none;
        }

        .custom-input:focus {
            border-color: #2196F3;
            background-color: #fff;
        }

        .btn-action-submit {
            background-color: #2196F3;
            color: white;
            border: none;
            padding: 8px 22px;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-action-reset {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 8px 22px;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-regresar {
            background-color: #00695c;
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background-color 0.2s;
        }

        .btn-regresar:hover {
            background-color: #004d40;
            color: white;
        }
    </style>
</head>
<body>

<header class="top-navbar">
    <a href="frmcliente.php" class="brand-title">Clínica Veterinaria</a>
    
    <nav class="nav-buttons">
        <div class="dropdown">
            <a href="frmcliente.php" class="dropbtn"><i class="fas fa-paw"></i> Mascotas <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content">
                <a href="frmcliente.php"><i class="fas fa-list"></i> Ver Todas</a>
                <a href="frmcliente.php"><i class="fas fa-plus"></i> Registrar Mascota</a>
            </div>
        </div>

        <div class="dropdown">
            <a href="frmcitas.php" class="dropbtn active"><i class="fas fa-calendar-alt"></i> Citas <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content">
                <a href="frmcitas.php"><i class="fas fa-calendar-plus"></i> Agendar Cita</a>
            </div>
        </div>

        <div class="dropdown">
            <a href="#" class="dropbtn"><i class="fas fa-syringe"></i> Cirugías <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content">
                <a href="#">Programar Cirugía</a>
            </div>
        </div>

        <div class="dropdown">
            <a href="#" class="dropbtn"><i class="fas fa-shield-virus"></i> Vacunación <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content">
                <a href="#">Control de Vacunas</a>
            </div>
        </div>

        <div class="dropdown">
            <a href="#" class="dropbtn"><i class="fas fa-pills"></i> Farmacia <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content">
                <a href="#">Inventario</a>
            </div>
        </div>

        <div class="dropdown">
            <a href="#" class="dropbtn"><i class="fas fa-file-invoice-dollar"></i> Facturación <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content">
                <a href="#">Nueva Factura</a>
            </div>
        </div>

        <div class="dropdown">
            <a href="#" class="dropbtn"><i class="fas fa-cog"></i> Configuración <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content">
                <a href="#">Usuarios / Empleados</a>
            </div>
        </div>
    </nav>

    <div class="user-profile">
        <img src="https://cdn-icons-png.flaticon.com/512/387/387561.png" alt="Dr. Ruiz" class="user-avatar">
        <div>
            <strong style="font-size:0.85rem;">Dr. Ruiz</strong><br>
            <small style="font-size:0.7rem; color:#b2dfdb;">Administrador</small>
        </div>
        <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
    </div>
</header>

<div class="w3-container w3-margin-top" style="max-width: 1200px; margin: 15px auto 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        
        <!-- BOTÓN DE REGRESAR -->
        <a href="frmcliente.php" class="btn-regresar">
            <i class="fas fa-arrow-left"></i> Regresar
        </a>
        
        <div class="w3-center" style="flex-grow: 1;">
            <h2 style="color: #00695c; font-weight: bold; margin: 0;">Programación de Citas</h2>
            <span style="color: #666; font-size: 0.9rem;">Control Administrativo</span>
        </div>
        
        <div style="width: 100px;"></div>
    </div>
</div>

<main class="w3-row-padding w3-container w3-margin-top">
    
    <!-- Formulario adaptado a los campos exactos de tu BD -->
    <div class="w3-col m6 s12 w3-section">
        <div class="card-box">
            <div class="card-header-blue">
                Agendar Cita
            </div>
            <form id="citaForm" class="form-container" action="guardarcita.php" method="post">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="id_mascota">ID Mascota</label>
                        <input class="custom-input" type="number" id="id_mascota" name="id_mascota" placeholder="ID de la mascota" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="id_veterinario">ID Veterinario</label>
                        <input class="custom-input" type="number" id="id_veterinario" name="id_veterinario" placeholder="ID del veterinario" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="fecha_hora">Fecha y Hora</label>
                        <input class="custom-input" type="datetime-local" id="fecha_hora" name="fecha_hora" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="motivo">Motivo de la Cita</label>
                        <textarea class="custom-input" id="motivo" name="motivo" rows="3" maxlength="150" placeholder="Escribe el motivo de la cita (máx. 150 caracteres)"></textarea>
                    </div>
                </div>

                <div class="w3-center w3-margin-top">
                    <button type="submit" class="btn-action-submit" name="cguardarcita">Guardar</button>
                    <button type="reset" class="btn-action-reset">Limpiar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla con las columnas id_cita, id_mascota, id_veterinario, fecha_hora y motivo -->
    <div class="w3-col m6 s12 w3-section">
        <div class="card-box">
            <div class="card-header-teal">
                Citas Registradas
            </div>

            <?php
            $porPagina = 5;
            $paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
            if ($paginaActual < 1) $paginaActual = 1;

            $totalCitas = modificarcita::totalRegistros();
            $totalPaginas = ceil($totalCitas / $porPagina);

            $inicio = ($paginaActual - 1) * $porPagina;
            $listacitas = modificarcita::limitRegistros($inicio, $porPagina);
            ?>

            <div class="w3-responsive w3-padding">
                <table class="w3-table w3-striped w3-bordered w3-hoverable">
                    <thead>
                        <tr style="background-color: #00695c; color: white;">
                            <th>ID Cita</th>
                            <th>ID Mascota</th>
                            <th>ID Vet</th>
                            <th>Fecha y Hora</th>
                            <th>Motivo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    if (!empty($listacitas)) {
                        foreach ($listacitas as $cita) { ?>
                            <tr>
                                <td><strong><?php echo $cita->id_cita; ?></strong></td>
                                <td><?php echo $cita->id_mascota; ?></td>
                                <td><?php echo $cita->id_veterinario; ?></td>
                                <td><?php echo $cita->fecha_hora; ?></td>
                                <td><?php echo $cita->motivo; ?></td>
                                <td>
                                    <a href="editcita.php?id=<?php echo $cita->id_cita ?>" class="w3-btn w3-teal w3-small w3-round">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="#" class="w3-btn w3-red w3-small w3-round" onclick="confirmarEliminacion(event, 'eliminacita.php?id=<?php echo $cita->id_cita ?>')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="6" class="w3-center">No hay citas registradas.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPaginas > 1): ?>
                <div class="w3-center w3-padding">
                    <div class="w3-bar w3-border w3-round">
                        <?php if ($paginaActual > 1): ?>
                            <a href="frmcitas.php?pagina=<?php echo $paginaActual - 1; ?>" class="w3-button">&lt;&lt;</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                            <a href="frmcitas.php?pagina=<?php echo $i; ?>" class="w3-button <?php echo ($i == $paginaActual) ? 'w3-teal' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($paginaActual < $totalPaginas): ?>
                            <a href="frmcitas.php?pagina=<?php echo $paginaActual + 1; ?>" class="w3-button">&gt;&gt;</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
function confirmarEliminacion(event, url) {
    event.preventDefault();
    Swal.fire({
        title: '¿Desea eliminar esta cita?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e53935',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Aceptar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>

</body>
</html>