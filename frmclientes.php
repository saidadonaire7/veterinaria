<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <title>Clínica Veterinaria</title>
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

        /* Contenedor de Formulario Tarjeta */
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

        /* ESTILOS PARA TARJETAS DE MÉTRICAS */
        .stats-grid-row {
            display: flex;
            gap: 8px;
            margin-top: 15px;
            width: 100%;
        }

        .stat-card-item {
            flex: 1;
            background: #ffffff;
            border-radius: 8px;
            padding: 10px 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-left: 4px solid #ccc;
            box-sizing: border-box;
        }

        .border-teal { border-left-color: #00897b; }
        .border-blue { border-left-color: #2196f3; }
        .border-purple { border-left-color: #7e57c2; }
        .border-orange { border-left-color: #ffa726; }

        .stat-info-box {
            display: flex;
            flex-direction: column;
        }

        .stat-info-box h2 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: bold;
            line-height: 1;
        }

        .stat-info-box p {
            margin: 3px 0 0 0;
            font-size: 0.7rem;
            color: #757575;
            font-weight: 600;
        }

        .text-teal { color: #00897b; }
        .text-blue { color: #2196f3; }
        .text-purple { color: #7e57c2; }
        .text-orange { color: #ffa726; }

        .stat-icon-img {
            font-size: 1.3rem;
        }

        /* BARRA DE BÚSQUEDA EN LA TABLA */
        .search-box-container {
            display: flex;
            gap: 8px;
            padding: 12px 15px 0 15px;
        }

        .search-input-wrapper {
            position: relative;
            flex: 1;
        }

        .search-input-wrapper input {
            padding-left: 35px;
        }

        .search-icon-inside {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #00695c;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<header class="top-navbar">
    <div class="brand-title">Clínica Veterinaria</div>
    
    <nav class="nav-buttons">
        <div class="dropdown">
            <a href="frmcliente.php" class="dropbtn active"><i class="fas fa-paw"></i> Mascotas <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content">
                <a href="frmcliente.php#registradas"><i class="fas fa-list"></i> Ver Todas</a>
                <a href="frmcliente.php"><i class="fas fa-plus"></i> Registrar Mascota</a>
            </div>
        </div>

        <div class="dropdown">
            <a href="frmcitas.php" class="dropbtn"><i class="fas fa-calendar-alt"></i> Citas <i class="fas fa-caret-down"></i></a>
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

<div class="w3-center w3-margin-top">
    <h2 style="color: #00695c; font-weight: bold; margin-bottom: 2px;">Clínica Veterinaria</h2>
    <span style="color: #666; font-size: 0.9rem;">Control Administrativo</span>
</div>

<main class="w3-row-padding w3-container w3-margin-top">
    
    <!-- LADO IZQUIERDO: Formulario -->
    <div class="w3-col m6 s12 w3-section">
        <div class="card-box">
            <div class="card-header-blue">
                Registro de Pacientes
            </div>
            <form id="mascotaForm" class="form-container" action="guardarcli.php" method="post">
                
                <div class="form-row">
                    <div class="form-group" style="flex: 2;">
                        <label for="cnom">Nombre de la Mascota</label>
                        <input class="custom-input" type="text" id="cnom" name="cnomcliente" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="cesp">Especie</label>
                        <select class="custom-input" id="cesp" name="cdireccion" required>
                            <option value="" disabled selected>Selecciona</option>
                            <option value="Canino">Canino</option>
                            <option value="Felino">Felino</option>
                            <option value="Ave">Ave</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="craza">Raza</label>
                        <input class="custom-input" type="text" id="craza" name="ctelcasa">
                    </div>
                    <div class="form-group">
                        <label for="cpeso">Peso (kg)</label>
                        <input class="custom-input" type="number" step="0.01" id="cpeso" name="cpeso">
                    </div>
                    <div class="form-group">
                        <label for="cedad">Edad (años)</label>
                        <input class="custom-input" type="number" id="cedad" name="cedad">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="ccolor">Color o Señas Físicas</label>
                        <input class="custom-input" type="text" id="ccolor" name="ccolor">
                    </div>
                    <div class="form-group">
                        <label for="cresp">Nombre del Responsable</label>
                        <input class="custom-input" type="text" id="cresp" name="ccelular" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="ctel">Teléfono de Emergencia</label>
                        <input class="custom-input" type="tel" id="ctel" name="cemail">
                    </div>
                    <div class="form-group">
                        <label for="cdni">DNI del Propietario</label>
                        <input class="custom-input" type="text" id="cdni" name="cdni">
                    </div>
                </div>

                <div class="w3-center w3-margin-top">
                    <button type="submit" class="btn-action-submit" name="cguardar">Guardar</button>
                    <button type="reset" class="btn-action-reset">Limpiar</button>
                </div>
            </form>
        </div>

        <!-- TARJETAS DE MÉTRICAS -->
        <div class="stats-grid-row">
            <div class="stat-card-item border-teal">
                <span class="stat-icon-img"><i class="fas fa-paw text-teal"></i></span>
                <div class="stat-info-box">
                    <h2 class="text-teal">6</h2>
                    <p>Total Pacientes</p>
                </div>
            </div>

            <div class="stat-card-item border-blue">
                <span class="stat-icon-img"><i class="fas fa-dog text-blue"></i></span>
                <div class="stat-info-box">
                    <h2 class="text-blue">3</h2>
                    <p>Caninos</p>
                </div>
            </div>

            <div class="stat-card-item border-purple">
                <span class="stat-icon-img"><i class="fas fa-cat text-purple"></i></span>
                <div class="stat-info-box">
                    <h2 class="text-purple">2</h2>
                    <p>Felinos</p>
                </div>
            </div>

            <div class="stat-card-item border-orange">
                <span class="stat-icon-img"><i class="fas fa-dove text-orange"></i></span>
                <div class="stat-info-box">
                    <h2 class="text-orange">1</h2>
                    <p>Otras Especies</p>
                </div>
            </div>
        </div>
    </div>

    <!-- LADO DERECHO: Tabla de Registro -->
    <div class="w3-col m6 s12 w3-section" id="registradas">
        <div class="card-box">
            <div class="card-header-teal">
                Mascotas Registradas
            </div>

            <?php
            require_once 'manipularcli.php';

            $porPagina = 5;
            $paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
            if ($paginaActual < 1) $paginaActual = 1;

            $totalClientes = modificarcliente::totalRegistros();
            $totalPaginas = ceil($totalClientes / $porPagina);
            $inicio = ($paginaActual - 1) * $porPagina;
            $listaclientes = modificarcliente::limitRegistros($inicio, $porPagina);
            ?>

            <!-- CAMPO BÚSQUEDA INSTANTÁNEA POR NOMBRE -->
            <div class="search-box-container">
                <div class="search-input-wrapper">
                    <i class="fas fa-search search-icon-inside"></i>
                    <input type="text" id="inputBuscador" class="custom-input" placeholder="Escribe el nombre de la mascota..." onkeyup="filtrarTabla()">
                </div>
            </div>

            <div class="w3-responsive w3-padding">
                <table class="w3-table w3-striped w3-bordered w3-hoverable" id="tablaMascotas">
                    <thead>
                        <tr style="background-color: #00695c; color: white;">
                            <th>ID</th>
                            <th>Mascota</th>
                            <th>Especie</th>
                            <th>Responsable</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    if (!empty($listaclientes)) {
                        foreach ($listaclientes as $cliente) { ?>
                            <tr>
                                <td><?php echo $cliente->id; ?></td>
                                <td class="col-nombre"><?php echo $cliente->nombre; ?></td>
                                <td><?php echo $cliente->especie; ?></td>
                                <td><?php echo $cliente->responsable; ?></td>
                                <td>
                                    <a href="editcli.php?idcli=<?php echo $cliente->id ?>" class="w3-btn w3-teal w3-small w3-round">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="eliminacli.php?id=<?php echo $cliente->id ?>" class="w3-btn w3-red w3-small w3-round" onclick="return confirm('¿Desea eliminar este registro?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="5" class="w3-center">No hay mascotas registradas.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPaginas > 1): ?>
                <div class="w3-center w3-padding" id="paginacionBox">
                    <div class="w3-bar w3-border w3-round">
                        <?php if ($paginaActual > 1): ?>
                            <a href="frmcliente.php?pagina=<?php echo $paginaActual - 1; ?>#registradas" class="w3-button">&lt;&lt;</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                            <a href="frmcliente.php?pagina=<?php echo $i; ?>#registradas" class="w3-button <?php echo ($i == $paginaActual) ? 'w3-teal' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($paginaActual < $totalPaginas): ?>
                            <a href="frmcliente.php?pagina=<?php echo $paginaActual + 1; ?>#registradas" class="w3-button">&gt;&gt;</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<!-- SCRIPT DE BÚSQUEDA INSTANTÁNEA -->
<script>
function filtrarTabla() {
    let input = document.getElementById('inputBuscador');
    let filter = input.value.toLowerCase().trim();
    let tabla = document.getElementById('tablaMascotas');
    let filas = tabla.getElementsByTagName('tr');
    let paginacion = document.getElementById('paginacionBox');

    // Ocultar paginación mientras se busca para evitar confusiones
    if (paginacion) {
        paginacion.style.display = filter === "" ? "block" : "none";
    }

    // Recorrer filas de la tabla (omitir encabezado index 0)
    for (let i = 1; i < filas.length; i++) {
        let celdaNombre = filas[i].querySelector('.col-nombre');
        if (celdaNombre) {
            let textoNombre = celdaNombre.textContent || celdaNombre.innerText;
            if (textoNombre.toLowerCase().indexOf(filter) > -1) {
                filas[i].style.display = ""; // Muestra solo el que coincide
            } else {
                filas[i].style.display = "none"; // Oculta todos los demás
            }
        }
    }
}
</script>

</body>
</html>