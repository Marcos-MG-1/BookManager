

<?php

$tituloPagina = $tituloPagina ?? 'BookManager';
$paginaActiva = $paginaActiva ?? '';

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($tituloPagina) ?> | BookManager</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #172554;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
        }

        .sidebar .brand {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 35px;
            text-align: center;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #2563eb;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            background-color: white;
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <span>📚 BookManager</span>
        </div>

        <p class="text-uppercase text-secondary small px-3">
            Menú principal
        </p>

        <a href="/index.php"
           class="<?= $paginaActiva === 'inicio' ? 'active' : '' ?>">
            🏠 Inicio
        </a>

        <a href="/views/tiendas/index.php"
           class="<?= $paginaActiva === 'tiendas' ? 'active' : '' ?>">
            🏬 Tiendas
        </a>

        <a href="/views/titulos/index.php"
           class="<?= $paginaActiva === 'titulos' ? 'active' : '' ?>">
            📖 Títulos
        </a>

    </aside>

    <main class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-0 fw-bold">
                    <?= htmlspecialchars($tituloPagina) ?>
                </h5>

                <small class="text-muted">
                    Sistema de gestión de librería
                </small>
            </div>

            <span class="badge text-bg-primary">
                BookManager
            </span>

        </div>
