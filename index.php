<?php
// 1. productos en PHP con id, nombre, descripción y precio
$productos = [
    [
        "id" => 1,
        "nombre" => "Scooter Eléctrico Zombike",
        "descripcion" => "Motor de 500W, batería de litio de alta duración, ideal para la ciudad.",
        "precio" => 450.00,
        "imagen" => "https://images.unsplash.com/photo-1558981806-ec527fa84c39?w=300&q=80" // Imagen de prueba
    ],
    [
        "id" => 2,
        "nombre" => "Batería Litio 48V",
        "descripcion" => "Batería de repuesto de alto rendimiento para scooters eléctricos.",
        "precio" => 180.00,
        "imagen" => "https://images.unsplash.com/photo-1595079676339-1534801ad6cf?w=300&q=80" // Imagen de prueba
    ],
    [
        "id" => 3,
        "nombre" => "Controlador Universal Aima",
        "descripcion" => "Controlador de 350W-500W compatible con múltiples marcas de motocicletas.",
        "precio" => 45.00,
        "imagen" => "https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=300&q=80" // Imagen de prueba
    ]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de Repuestos - Práctica 3</title>
    <style>
        /* Estilos*/
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        header {
            text-align: center;
            margin-bottom: 30px;
        }
        .container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }
        }
        /* Grid de Productos */
        .productos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        .producto-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 15px;
            transition: transform 0.2s;
        }
        .producto-card:hover {
            transform: translateY(-5px);
        }
        .producto-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 6px;
        }
        .producto-card h3 {
            font-size: 1.2rem;
            margin: 10px 0 5px 0;
        }
        .producto-card p {
            font-size: 0.9rem;
            color: #666;
            flex-grow: 1;
        }
        .precio {
            font-size: 1.2rem;
            font-weight: bold;
            color: #2ecc71;
            margin: 10px 0;
        }
        .btn-agregar {
            background-color: #3498db;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            transition: background 0.2s;
        }
        .btn-agregar:hover {
            background-color: #2980b9;
        }
        /* Carrito */
        .carrito-seccion {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            height: fit-content;
        }
        .carrito-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding: 10px 0;
            font-size: 0.95rem;
        }
        .total-carrito {
            font-size: 1.3rem;
            font-weight: bold;
            text-align: right;
            margin-top: 15px;
            color: #2c3e50;
        }
    </style>
</head>
<body>

    <header>
        <h1>Mi Tienda de Repuestos Eléctricos</h1>
        <p>Práctica de Programación Web Avanzada - UBE</p>
    </header>

    <div class="container">
        <main>
            <h2>Productos Disponibles</h2>
            <div class="productos-grid">
                <?php foreach ($productos as $prod): ?>
                    <div class="producto-card">
                        <img src="<?php echo $prod['imagen']; ?>" alt="<?php echo $prod['nombre']; ?>">
                        <h3><?php echo $prod['nombre']; ?></h3>
                        <p><?php echo $prod['descripcion']; ?></p>
                        <div class="precio">$<?php echo number_format($prod['precio'], 2); ?></div>
                        <button class="btn-agregar" 
                                onclick="agregarAlCarrito(<?php echo $prod['id']; ?>, '<?php echo addslashes($prod['nombre']); ?>', <?php echo $prod['precio']; ?>)">
                            Agregar al carrito
                        </button>
                    </div>
                <?php endofeach; ?>
            </div>
        </main>

        <aside class="carrito-seccion">
            <h2>Carrito de Compras</h2>
            <div id="elementos-carrito">
                <p style="color: #888;">El carrito está vacío.</p>
            </div>
            <div class="total-carrito">
                Total: $<span id="total-precio">0.00</span>
            </div>
        </aside>
    </div>

    <script>
        // Arreglo temporal en memoria para almacenar los artículos agregados
        let carrito = [];

        function agregarAlCarrito(id, nombre, precio) {
            // Verificar si el producto ya está en el carrito
            const itemExistente = carrito.find(item => item.id === id);

            if (itemExistente) {
                itemExistente.cantidad += 1;
            } else {
                carrito.push({
                    id: id,
                    nombre: nombre,
                    precio: precio,
                    cantidad: 1
                });
            }
            actualizarCarritoUI();
        }

        function actualizarCarritoUI() {
            const contenedor = document.getElementById('elementos-carrito');
            const totalSpan = document.getElementById('total-precio');
            
            if (carrito.length === 0) {
                contenedor.innerHTML = '<p style="color: #888;">El carrito está vacío.</p>';
                totalSpan.textContent = '0.00';
                return;
            }

            contenedor.innerHTML = '';
            let total = 0;

            carrito.forEach(item => {
                const subtotal = item.precio * item.cantidad;
                total += subtotal;

                const itemDiv = document.createElement('div');
                itemDiv.className = 'carrito-item';
                itemDiv.innerHTML = `
                    <div>
                        <strong>${item.nombre}</strong><br>
                        <small>${item.cantidad} x $${item.precio.toFixed(2)}</small>
                    </div>
                    <span>$${subtotal.toFixed(2)}</span>
                `;
                contenedor.appendChild(itemDiv);
            });

            totalSpan.textContent = total.toFixed(2);
        }
    </script>
</body>
</html>