<?php 
  $pagina_actual = 'inicio'; 
  include 'includes/layout/header.php'; 
?>



<div class="products call-to-action orders-page">
    <div class="container-fluid orders-inner">
        <div class="row">
            
            <div class="col-lg-4 col-md-5">
                <div class="apple-card">
                    <div class="p-3 border-bottom"><h5 class="mb-0 font-weight-bold">Mis Pedidos</h5></div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th># Pedido</th>
                                    <th>Estado</th>
                                    <th class="text-right">Fecha</th>
                                </tr>
                            </thead>
                            <tbody id="det_pedidos">
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 col-md-7">
                <div id="wrapper-detalle" class="apple-card orders-detail">
                    
                    <div id="instruccion-seleccion" class="p-5 text-center orders-empty">
                        <i class="fa fa-search fa-3x mb-3 orders-empty-icon" aria-hidden="true"></i>
                        <h5 class="text-muted">Selecciona un pedido para ver el detalle</h5>
                    </div>

                    <div id="info-pedido-dinamica" style="display: none;" class="p-5">
                        <h4 class="font-weight-bold mb-4">Orden <span id="num_pedido" class="text-primary"></span></h4>
                        
                        <div class="time-line mb-5"></div> <div class="row mb-4">
                            <div class="col-md-12">
                                <h6 class="font-weight-bold border-bottom pb-2">Resumen</h6>
                                <table class="table table-sm table-borderless">
                                    <tbody id="det-res-pedido"></tbody>
                                </table>
                            </div>
                        </div>

                        <h6 class="font-weight-bold mb-3">Productos</h6>
                        <table class="table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Cant.</th>
                                    <th class="text-right">Unitario</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="det_pedido"></tbody>
                            <tfoot id="det_pago"></tfoot>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php  
  include 'includes/layout/whatsapp.php'; 
  include 'includes/layout/footer.php'; 
?>
<script src="assets/js/orders/my_orders.js"></script>