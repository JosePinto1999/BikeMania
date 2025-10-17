<?php require_once __DIR__ . "/config/conexion.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>BikeMania</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Bootstrap icons-->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" /> -->
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="assets/css/styles.css" rel="stylesheet" />
    <link href="assets/css/estilos.css" rel="stylesheet" />
</head>

<body>
    <a href="#" class="btn-flotante" id="btnCarrito">Carrito <span class="badge bg-success" id="carrito">0</span></a>

    <div class="container">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
        <a class="navbar-brand" href="#">BikeMania</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
            <a href="#" class="nav-link text-info" category="all">Todo</a>
            <?php
            $cn = db();
            // Categorías
            $resCat = $cn->query("SELECT id, categoria FROM categorias ORDER BY categoria ASC");
            while ($cat = $resCat->fetch_assoc()) { ?>
                <a href="#" class="nav-link" category="<?= htmlspecialchars($cat['categoria']) ?>">
                <?= htmlspecialchars($cat['categoria']) ?>
                </a>
            <?php } ?>
            </ul>
        </div>
        </div>
    </nav>
    </div>

    <!-- Header-->
    <header class="bg-dark py-5">
        <div class="container px-4 px-lg-5 my-5">
            <div class="text-center text-white">
                <h1 class="display-4 fw-bolder">Tienda Online</h1>
                <p class="lead fw-normal text-white-50 mb-0">Encuentra los mejores productos para tu bicleta!</p>
            </div>
        </div>
    </header>

    <section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
        <?php
        // Productos + categoría
        $sql = "SELECT p.id, p.nombre, p.descripcion, p.precio_normal, p.precio_rebajado,
                        p.imagen, c.categoria
                FROM productos p
                INNER JOIN categorias c ON c.id = p.id_categoria";
        $resProd = $cn->query($sql);
        while ($data = $resProd->fetch_assoc()) { ?>
            <div class="col mb-5 productos" category="<?= htmlspecialchars($data['categoria']) ?>">
            <div class="card h-100">
                <div class="badge bg-danger text-white position-absolute" style="top:.5rem; right:.5rem">
                <?= ($data['precio_normal'] > $data['precio_rebajado']) ? 'Oferta' : '' ?>
                </div>
                <img class="card-img-top" src="assets/img/<?= htmlspecialchars($data['imagen']) ?>" alt="">
                <div class="card-body p-4">
                <div class="text-center">
                    <h5 class="fw-bolder"><?= htmlspecialchars($data['nombre']) ?></h5>
                    <p><?= htmlspecialchars($data['descripcion']) ?></p>
                    <span class="text-muted text-decoration-line-through">
                    Q<?= number_format((float)$data['precio_normal'], 2) ?>
                    </span>
                    Q<?= number_format((float)$data['precio_rebajado'], 2) ?>
                </div>
                </div>
                <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                <div class="text-center">
                    <a class="btn btn-outline-dark mt-auto agregar" data-id="<?= (int)$data['id'] ?>" href="#">Agregar</a>
                </div>
                </div>
            </div>
            </div>
        <?php } ?>
        </div>
    </div>
    </section>

    <!-- Footer-->
    <footer class="py-5 bg-dark">
        <div class="container">
            <p class="m-0 text-center text-white">Copyright &copy; BikeMani 2025</p>
        </div>
    </footer>
    
    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/scripts.js"></script>
</body>

</html>