<?php require_once "config/conexion.php";
require_once "config/config.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Carrito de Compras</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Bootstrap icons-->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" /> -->
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="assets/css/styles.css" rel="stylesheet" />
    <link href="assets/css/estilos.css" rel="stylesheet" />
</head>

<body>
    <!-- Navigation-->
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="./">BikeMania</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </nav>
    </div>
    <!-- Header-->
    <header class="bg-dark py-5">
        <div class="container px-4 px-lg-5 my-5">
            <div class="text-center text-white">
                <h1 class="display-4 fw-bolder">Carrito</h1>
                <p class="lead fw-normal text-white-50 mb-0">Tus Productos Agregados.</p>
            </div>
        </div>
    </header>
    <section class="py-5">
        <div class="container px-4 px-lg-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Sub Total</th>
                                </tr>
                            </thead>
                            <tbody id="tblCarrito">

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-5 ms-auto">
                    <h4>Total a Pagar: <span id="total_pagar">0.00</span></h4>
                    <div class="d-grid gap-2">
                        <div id="paypal-button-container"></div>
                        <button class="btn btn-warning" type="button" id="btnVaciar">Vaciar Carrito</button>
                    </div>
                </div>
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
    <script src="https://www.paypal.com/sdk/js?client-id=<?php echo CLIENT_ID; ?>&locale=<?php echo LOCALE; ?>"></script>
    <script src="assets/js/scripts.js"></script>

    <script>
    mostrarCarrito();

    function mostrarCarrito() {
        const raw = localStorage.getItem('productos');
        if (!raw) return;

        const array = JSON.parse(raw);
        if (!Array.isArray(array) || array.length === 0) return;

        $.ajax({
        url: 'ajax.php',
        type: 'POST',
        dataType: 'json',
        data: { action: 'buscar', data: array },
        success: function (res) {
            let html = '';
            res.datos.forEach(el => {
            const precio   = Number(el.precio)   || 0;
            const qty      = Number(el.qty)      || 1;
            const subtotal = Number(el.subtotal) || (precio * qty);
            html += `
                <tr>
                <td>${el.id}</td>
                <td>${el.nombre}</td>
                <td>${precio.toFixed(2)}</td>
                <td>${qty}</td>
                <td>${subtotal.toFixed(2)}</td>
                </tr>`;
            });
            $('#tblCarrito').html(html);
            const total = Number(res.total) || 0;
            $('#total_pagar').text(total.toFixed(2));

            // Evita botones duplicados
            $('#paypal-button-container').empty();

            if (total > 0) {
            paypal.Buttons({
                style: { color: 'blue', shape: 'pill', label: 'pay' },
                createOrder: (data, actions) =>
                actions.order.create({ purchase_units: [{ amount: { value: total.toFixed(2) } }] }),
                onApprove: (data, actions) =>
                actions.order.capture().then(d => alert('Pago completado por ' + d.payer.name.given_name))
            }).render('#paypal-button-container');
            }
        },
        error: function (err) { console.log(err); }
        });
    }
    </script>


</body>

</html>