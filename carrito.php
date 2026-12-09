<?php
// session_start() inicia o continúa la sesión del usuario.
// La sesión permite recordar qué productos puso en su carrito.
session_start();

// Conexión con la base de datos indicada en database.sql.
// Si MySQL no está iniciado, se mostrará el mensaje de db_error.
mysqli_report(MYSQLI_REPORT_OFF);
$database = require __DIR__ . DIRECTORY_SEPARATOR . 'config.php';
$db = new mysqli(
    $database['host'],
    $database['user'],
    $database['password'],
    $database['name'],
    (int) $database['port']
);

if ($db->connect_errno) {
    $db_error = 'No se pudo conectar a MySQL. Revisa config.local.php, inicia MySQL e importa database.sql en phpMyAdmin.';
} else {
    $db->set_charset('utf8mb4');
    $db_error = '';
}

// session_id() obtiene el identificador único de esta sesión.
// Ese identificador se guarda junto con cada producto en la tabla carrito.
$sid = session_id();
$message = '';

// Convierte texto a un entero seguro.
function entero($valor) {
    return (int) $valor;
}

// Evita mostrar texto peligroso dentro de HTML.
function e($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Convierte un número a formato de precio mexicano.
function mxn($valor) {
    return '$' . number_format((float) $valor, 2, '.', ',') . ' MXN';
}

// Busca los productos que pertenecen al carrito de esta sesión.
function obtenerCarrito($db, $sid) {
    $sql = "SELECT p.id, p.nombre, p.categoria, p.precio, c.cantidad,
                   (p.precio * c.cantidad) AS subtotal
            FROM carrito c
            JOIN productos p ON p.id = c.producto_id
            WHERE c.session_id = '$sid'
            ORDER BY c.id";

    $resultado = $db->query($sql);
    $items = $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];

    $total = 0;
    $cart_count = 0;

    foreach ($items as $item) {
        $total += (float) $item['subtotal'];
        $cart_count += (int) $item['cantidad'];
    }

    return [$items, $total, $cart_count];
}

// Agrega un producto al carrito. Si ya existe, suma una unidad.
function agregarProducto($db, $sid, $pid) {
    $existe = $db->query("SELECT id FROM productos WHERE id = $pid");

    if (!$existe || $existe->num_rows !== 1) {
        return 'El producto no existe.';
    }

    $db->query(
        "INSERT INTO carrito (session_id, producto_id, cantidad)
         VALUES ('$sid', $pid, 1)
         ON DUPLICATE KEY UPDATE cantidad = cantidad + 1"
    );

    return 'Producto agregado al carrito.';
}

// Cambia la cantidad de un producto.
function actualizarCantidad($db, $sid, $pid, $cantidad) {
    $db->query(
        "UPDATE carrito
         SET cantidad = $cantidad
         WHERE session_id = '$sid' AND producto_id = $pid"
    );

    return 'Cantidad actualizada.';
}

// Elimina un solo producto del carrito.
function eliminarProducto($db, $sid, $pid) {
    $db->query(
        "DELETE FROM carrito
         WHERE session_id = '$sid' AND producto_id = $pid"
    );

    return 'Producto eliminado.';
}

// Elimina todos los productos de este carrito.
function vaciarCarrito($db, $sid) {
    $db->query("DELETE FROM carrito WHERE session_id = '$sid'");
    return 'Carrito vaciado.';
}

// Guarda la compra y después vacía el carrito.
function registrarCompra($db, $sid, $cliente, $items) {
    if ($cliente === '') {
        return 'Escribe tu nombre para registrar la compra.';
    }

    if (empty($items)) {
        return 'El carrito está vacío.';
    }

    $cliente = $db->real_escape_string($cliente);

    foreach ($items as $item) {
        $pid = entero($item['id']);
        $nombre = $db->real_escape_string($item['nombre']);//
        $cantidad = entero($item['cantidad']);
        $precio = (float) $item['precio'];

        $db->query(
            "INSERT INTO ventas
             (nombre_cliente, producto_id, nombre_producto, cantidad, precio)
             VALUES ('$cliente', $pid, '$nombre', $cantidad, $precio)"
        );
    }

    vaciarCarrito($db, $sid);
    return 'Gracias por tu compra, ' . $cliente . '.';
}

$items = [];
$total = 0.0;
$cart_count = 0;

if (!$db_error) {
    [$items, $total, $cart_count] = obtenerCarrito($db, $sid);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        $pid = entero($_POST['product_id'] ?? 0);

        if ($action === 'add') {
            $message = agregarProducto($db, $sid, $pid);
        } elseif ($action === 'update') {
            $cantidad = entero($_POST['cantidad'] ?? 0);

            if ($cantidad >= 1) {
                $message = actualizarCantidad($db, $sid, $pid, $cantidad);
            } else {
                $message = 'Cantidad inválida.';
            }
        } elseif ($action === 'remove') {
            $message = eliminarProducto($db, $sid, $pid);
        } elseif ($action === 'clear') {
            $message = vaciarCarrito($db, $sid);
        } elseif ($action === 'checkout') {
            $cliente = trim($_POST['nombre_cliente'] ?? '');
            $message = registrarCompra($db, $sid, $cliente, $items);
        }

        // Después de cualquier cambio, se vuelve a leer el carrito.
        [$items, $total, $cart_count] = obtenerCarrito($db, $sid);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carrito | AI-Slop-Shop</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <header class="site-header">
    <div class="container navbar shop-navbar">
      <a class="brand shop-brand" href="index.html">AI-Slop-Shop</a>
      <nav class="nav-links shop-nav" aria-label="Navegación principal">
        <a href="index.html">Inicio</a>
        <a href="componentes.html">Componentes</a>
        <a href="perifericos.html">Periféricos</a>
        <a href="accesorios.html">Accesorios</a>
        <a href="pcgay.html">PCs armadas</a>
        <a href="carrito.php" aria-current="page">Carrito <span class="shop-cart-count"><?php echo $cart_count; ?></span></a>
      </nav>
    </div>
  </header>

  <main class="container shop-main">
    <section class="shop-hero">
      <p class="shop-eyebrow">Tus productos seleccionados</p>
      <h1>Carrito de compras</h1>
    </section>

    <?php if ($message !== ''): ?>
      <p class="cart-message" role="status"><?php echo e($message); ?></p>
    <?php endif; ?>

    <?php if ($db_error): ?>
      <section class="cart-empty">
        <p><?php echo e($db_error); ?></p>
        <ol>
          <li>Abre phpMyAdmin desde XAMPP.</li>
          <li>Importa el archivo <strong>database.sql</strong>.</li>
          <li>Recarga esta página.</li>
        </ol>
      </section>
    <?php elseif (empty($items)): ?>
      <section class="cart-empty">
        <p>Tu carrito está vacío.</p>
        <a class="shop-button" href="componentes.html">Ver productos</a>
      </section>
    <?php else: ?>
      <div class="cart-layout">
        <div class="cart-table-wrap">
          <table class="cart-table">
            <thead>
              <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Eliminar</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
                <tr>
                  <td>
                    <strong><?php echo e($item['nombre']); ?></strong>
                    <small><?php echo e($item['categoria']); ?></small>
                  </td>
                  <td><?php echo mxn($item['precio']); ?></td>
                  <td>
                    <form class="cart-quantity-form" action="carrito.php" method="post">
                      <input type="hidden" name="action" value="update">
                      <input type="hidden" name="product_id" value="<?php echo (int) $item['id']; ?>">
                      <input type="number" name="cantidad" min="1" max="99" value="<?php echo (int) $item['cantidad']; ?>" aria-label="Cantidad">
                      <button class="shop-button" type="submit">Actualizar</button>
                    </form>
                  </td>
                  <td><?php echo mxn($item['subtotal']); ?></td>
                  <td>
                    <form action="carrito.php" method="post">
                      <input type="hidden" name="action" value="remove">
                      <input type="hidden" name="product_id" value="<?php echo (int) $item['id']; ?>">
                      <button class="shop-button shop-button-danger" type="submit">Eliminar</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <aside class="cart-summary">
          <h2>Resumen</h2>
          <p>Productos: <strong><?php echo $cart_count; ?></strong></p>
          <p>Total: <strong><?php echo mxn($total); ?></strong></p>

          <form class="checkout-form" action="carrito.php" method="post">
            <label for="nombre-cliente">Nombre del cliente</label>
            <input id="nombre-cliente" type="text" name="nombre_cliente" maxlength="150" required placeholder="Escribe tu nombre">
            <input type="hidden" name="action" value="checkout">
            <button class="shop-button" type="submit">Registrar compra</button>
          </form>

          <form action="carrito.php" method="post">
            <input type="hidden" name="action" value="clear">
            <button class="shop-button shop-button-danger" type="submit">Vaciar carrito</button>
          </form>
        </aside>
      </div>
    <?php endif; ?>
  </main>

  <footer>
    AI-Slop-Shop · Catálogo de demostración © 2026
  </footer>
</body>
</html>