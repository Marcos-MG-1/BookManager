
<?php

require_once __DIR__ . '/config/database.php';

$database = new Database();
$conexion = $database->conectar();

// Obtener cantidad de tiendas
$consultaTiendas = $conexion->query("SELECT COUNT(*) FROM tiendas");
$totalTiendas = $consultaTiendas->fetchColumn();

// Obtener cantidad de títulos
$consultaTitulos = $conexion->query("SELECT COUNT(*) FROM titulos");
$totalTitulos = $consultaTitulos->fetchColumn();

// Obtener cantidad de publicadores
$consultaPublicadores = $conexion->query("SELECT COUNT(*) FROM publicadores");
$totalPublicadores = $consultaPublicadores->fetchColumn();

// Configuración de la página
$tituloPagina = 'Dashboard';
$paginaActiva = 'inicio';

require_once __DIR__ . '/includes/header.php';

?>

<!-- Bienvenida -->

<div class="mb-4">
    <h2 class="fw-bold">¡Bienvenido a BookManager!</h2>

    <p class="text-muted">
        Administra la información de tu librería desde un solo lugar.
    </p>
</div>

<!-- Tarjetas de estadísticas -->

<div class="row g-4 mb-4">

    <div class="col-md-4">

        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">Total de tiendas</p>

                        <h2 class="fw-bold mb-0">
                            <?= $totalTiendas ?>
                        </h2>
                    </div>

                    <div class="fs-1">🏬</div>

                </div>

                <a href="views/tiendas/index.php"
                   class="btn btn-sm btn-outline-primary mt-3">
                    Ver tiendas
                </a>

            </div>
        </div>

    </div>

    <div class="col-md-4">

        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">Total de títulos</p>

                        <h2 class="fw-bold mb-0">
                            <?= $totalTitulos ?>
                        </h2>
                    </div>

                    <div class="fs-1">📚</div>

                </div>

                <a href="views/titulos/index.php"
                   class="btn btn-sm btn-outline-primary mt-3">
                    Ver títulos
                </a>

            </div>
        </div>

    </div>

    <div class="col-md-4">

        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">Total de publicadores</p>

                        <h2 class="fw-bold mb-0">
                            <?= $totalPublicadores ?>
                        </h2>
                    </div>

                    <div class="fs-1">🏢</div>

                </div>

                <p class="text-muted small mt-3 mb-0">
                    Publicadores disponibles en el sistema.
                </p>

            </div>
        </div>

    </div>

</div>

<!-- Accesos rápidos -->

<div class="card border-0 shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-3">Accesos rápidos</h4>

        <p class="text-muted">
            Selecciona el módulo que deseas administrar.
        </p>

        <div class="d-flex flex-wrap gap-3">

            <a href="views/tiendas/index.php"
               class="btn btn-primary">
                🏬 Gestionar tiendas
            </a>

            <a href="views/titulos/index.php"
               class="btn btn-success">
                📚 Gestionar títulos
            </a>

        </div>

    </div>

</div>

<?php

require_once __DIR__ . '/includes/footer.php';

?>
