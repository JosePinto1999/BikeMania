// $(document).ready(function () {
//     let productos = [];
//     let items = {
//         id: 0
//     }
//     mostrar();
//     $('.navbar-nav .nav-link[category="all"]').addClass('active');

//     $('.nav-link').click(function () {
//         let productos = $(this).attr('category');

//         $('.nav-link').removeClass('active');
//         $(this).addClass('active');

//         $('.productos').css('transform', 'scale(0)');

//         function ocultar() {
//             $('.productos').hide();
//         }
//         setTimeout(ocultar, 400);

//         function mostrar() {
//             $('.productos[category="' + productos + '"]').show();
//             $('.productos[category="' + productos + '"]').css('transform', 'scale(1)');
//         }
//         setTimeout(mostrar, 400);
//     });

//     $('.nav-link[category="all"]').click(function () {
//         function mostrarTodo() {
//             $('.productos').show();
//             $('.productos').css('transform', 'scale(1)');
//         }
//         setTimeout(mostrarTodo, 400);
//     });

//     $('.agregar').click( function(e){
//         e.preventDefault();
//         const id = $(this).data('id');
//         items = {
//             id: id
//         }
//         productos.push(items);
//         localStorage.setItem('productos', JSON.stringify(productos));
//         mostrar();
//     })
//     $('#btnCarrito').click(function(e){
//         $('#btnCarrito').attr('href','carrito.php');
//     })
//     $('#btnVaciar').click(function(){
//         localStorage.removeItem("productos");
//         $('#tblCarrito').html('');
//         $('#total_pagar').text('0.00');
//     })
//     //categoria
//     $('#abrirCategoria').click(function(){
//         $('#categorias').modal('show');
//     })
//     //productos
//     $('#abrirProducto').click(function () {
//         $('#productos').modal('show');
//     })
//     $('.eliminar').click(function(e){
//         e.preventDefault();
//         if (confirm('Esta seguro de eliminar?')) {
//             this.submit();
//         }
//     })
// });

// function mostrar(){
//     if (localStorage.getItem("productos") != null) {
//         let array = JSON.parse(localStorage.getItem('productos'));
//         if (array) {
//             $('#carrito').text(array.length);
//         }
//     }
// }


// assets/js/scripts.js
$(document).ready(function () {
  const STORAGE_KEY = 'productos';

  // ---- helpers de carrito ----
  function getCart() {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      const arr = raw ? JSON.parse(raw) : [];
      // compat: si había números sueltos, conviértelos a {id, qty:1}
      return Array.isArray(arr)
        ? arr.map(x => (typeof x === 'object' ? x : { id: parseInt(x, 10), qty: 1 }))
        : [];
    } catch { return []; }
  }
  function saveCart(cart) { localStorage.setItem(STORAGE_KEY, JSON.stringify(cart)); }
  function cartCount(cart) { return cart.reduce((acc, it) => acc + (it.qty || 1), 0); }
  function updateBadge() { $('#carrito').text(cartCount(getCart())); }

  // ---- estado inicial ----
  updateBadge();
  $('.navbar-nav .nav-link[category="all"]').addClass('active');

  // ---- filtros por categoría (tus mismos efectos) ----
  $('.nav-link').click(function (e) {
    const cat = $(this).attr('category');
    if (!cat) return;

    $('.nav-link').removeClass('active');
    $(this).addClass('active');

    $('.productos').css('transform', 'scale(0)');
    setTimeout(() => {
      $('.productos').hide();
      if (cat === 'all') {
        $('.productos').show().css('transform', 'scale(1)');
      } else {
        $(`.productos[category="${cat}"]`).show().css('transform', 'scale(1)');
      }
    }, 400);
  });

  // ---- agregar al carrito con qty ----
  $('.agregar').click(function (e) {
    e.preventDefault();
    const id = parseInt($(this).data('id'), 10);
    if (!id) return;

    const cart = getCart();
    const idx = cart.findIndex(p => p.id === id);

    if (idx === -1) {
      cart.push({ id, qty: 1 });
    } else {
      cart[idx].qty = (cart[idx].qty || 1) + 1;
    }

    saveCart(cart);
    updateBadge();
  });

  // ---- ir al carrito ----
  $('#btnCarrito').on('click', function () {
    // mejor pon el href en el HTML directamente, pero por compat:
    $(this).attr('href', 'carrito.php');
  });

  // ---- vaciar carrito (si existe el botón en la página) ----
  $('#btnVaciar').click(function () {
    localStorage.removeItem(STORAGE_KEY);
    $('#tblCarrito').html('');
    $('#total_pagar').text('0.00');
    updateBadge();
  });

  // ---- modales/confirm ----
  $('#abrirCategoria').click(() => $('#categorias').modal('show'));
  $('#abrirProducto').click(() => $('#productos').modal('show'));
  $('.eliminar').click(function (e) {
    e.preventDefault();
    if (confirm('¿Esta seguro de eliminar?')) this.submit();
  });
});
