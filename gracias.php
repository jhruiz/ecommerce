<?php 
  $pagina_actual = 'gracias'; 
  include 'includes/layout/header.php'; 

  // Capturamos el número de pedido de la URL
  $order_id = isset($_GET['order']) && is_string($_GET['order']) ? $_GET['order'] : 'N/A';
?>

<div class="container status-page">
    <div class="status-card">
        <div class="status-icon is-ok" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        </div>
        
        <h1 class="mb-3">¡Gracias por tu compra!</h1>
        <p class="text-muted mb-4 status-lead">
            Tu pedido <span class="font-weight-bold text-dark">#<?php echo htmlspecialchars($order_id, ENT_QUOTES, 'UTF-8'); ?></span> ha sido recibido con éxito bajo la modalidad de <strong>Pago Contra Entrega</strong>.
        </p>

        <div class="status-next text-left mb-4">
            <h6 class="font-weight-bold"><i class="fa fa-truck" aria-hidden="true"></i> ¿Qué sigue ahora?</h6>
            <ul class="small text-muted mt-2 pl-3 mb-0">
                <li>Estamos validando la disponibilidad de tus productos.</li>
                <li>Te contactaremos al celular registrado para confirmar el envío.</li>
                <li>Recuerda tener el dinero en efectivo listo al momento de recibir.</li>
            </ul>
        </div>

        <div class="status-actions">
            <a href="my-orders.php" class="btn-apple-primary px-4">Seguir mi pedido</a>
            <a href="index.php" class="btn-apple-secondary px-4">Volver a la tienda</a>
        </div>
    </div>
</div>

<?php  
  include 'includes/layout/whatsapp.php'; 
  include 'includes/layout/footer.php'; 
?>
