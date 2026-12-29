<?php 
  include 'includes/layout/header.php'; 
  $id_wompi = isset($_GET['id']) && is_string($_GET['id']) ? $_GET['id'] : 'N/A';
?>

<div class="container status-page">
    <div class="status-card">
        <div class="status-icon is-warn" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        </div>
        <h2>Transacción en proceso</h2>
        <p class="text-muted">Estamos validando tu pago con Wompi.</p>
        <p class="small text-muted">ID de transacción: <?php echo htmlspecialchars($id_wompi, ENT_QUOTES, 'UTF-8'); ?></p>
        
        <div class="alert alert-info py-2 small">
            Tan pronto Wompi nos confirme, verás el estado actualizado en "Mis Pedidos".
        </div>

        <a href="my-orders.php" class="btn-apple-primary mt-3">Ir a mis pedidos</a>
    </div>
</div>

<?php 
  include 'includes/layout/whatsapp.php'; 
  include 'includes/layout/footer.php'; 
?>
