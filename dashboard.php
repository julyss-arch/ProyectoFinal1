<?php
require_once __DIR__ . '/php/config.php';
if (!isset($_SESSION['user_id'])) header('Location: index.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Dashboard - Farmacia</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="dash-bg">

<!-- SIDEBAR -->
<aside class="sidebar">
    <h2 class="sidebar-title">FARMACIA</h2>

    <ul class="sidebar-menu">
        <li class="active">📦 Productos</li>
        <li id="btnCategoriesSide">🏷 Categorías</li>
        <li id="btnLogsSide">📋 Movimientos</li>
        <li>👤 <?= htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['username']) ?></li>
        <li><a href="php/logout.php" class="logout-btn">🚪 Cerrar sesión</a></li>
    </ul>
</aside>

<!-- MAIN -->
<main class="main-content">

    <!-- TOPBAR -->
    <header class="dash-topbar">
        <div class="left">
            <h1>Gestión de Productos</h1>
            <p class="muted">Administra inventario, categorías y movimientos</p>
        </div>
        <div class="right">
            <button id="btnRefresh" class="btn">⟳</button>
            <button id="btnNew" class="btn primary">+ Nuevo Producto</button>
        </div>
    </header>

    <!-- FILTROS -->
    <div class="filters">
        <input id="searchInput" placeholder="🔍 Buscar por nombre, SKU o descripción">
        <select id="categoryFilter">
            <option value="">Todas las categorías</option>
        </select>
        <select id="perPage">
            <option>5</option>
            <option selected>10</option>
            <option>25</option>
            <option>50</option>
        </select>
        <button id="btnSearch" class="btn">Buscar</button>
    </div>

    <!-- TABLE + PAGINATION -->
    <section class="table-section">
        <div id="tableWrap"></div>
        <div id="pagination" class="pagination"></div>
    </section>

</main>

<!-- MODAL PRODUCTO -->
<div id="modal" class="modal hidden" aria-hidden="true">
  <div class="modal-content">
    <h3 id="modalTitle">Nuevo Producto</h3>
    <form id="productForm">
      <input type="hidden" id="prod_id">

      <label>SKU</label>
      <input id="sku" required>

      <label>Nombre</label>
      <input id="name" required>

      <label>Categoría</label>
      <select id="cat_select"><option value="">Sin categoría</option></select>

      <label>Descripción</label>
      <textarea id="description"></textarea>

      <label>Precio</label>
      <input id="price" type="number" step="0.01" required>

      <label>Stock</label>
      <input id="stock" type="number" required>

      <div class="modal-actions">
        <button type="submit" class="btn primary">Guardar</button>
        <button type="button" id="modalClose" class="btn">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL CATEGORÍAS -->
<div id="modalCat" class="modal hidden" aria-hidden="true">
  <div class="modal-content">
    <h3>Categorías</h3>

    <div id="catList" class="cat-list"></div>

    <hr>

    <h4>Nueva categoría</h4>
    <form id="catForm">
      <input id="cat_name" placeholder="Nombre" required>
      <input id="cat_desc" placeholder="Descripción">
      <button type="submit" class="btn primary">Agregar</button>
    </form>

    <div class="modal-actions">
      <button id="closeCat" class="btn">Cerrar</button>
    </div>
  </div>
</div>

<!-- MODAL LOGS (lectura) -->
<div id="modalLogs" class="modal hidden" aria-hidden="true">
  <div class="modal-content">
    <h3>Movimientos</h3>
    <div id="logsContent" style="max-height:360px;overflow:auto"></div>
    <div class="modal-actions">
      <button id="closeLogs" class="btn">Cerrar</button>
    </div>
  </div>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>
