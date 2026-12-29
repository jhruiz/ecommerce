<?php require_once __DIR__ . '/includes/theme.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title id="nombreEmpresa"><?= ui_e(ui_store_name()) ?></title>
    <link rel="icon" href="assets/images/favicon.ico">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/tokens.css?v=3">
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/components.css?v=3">
    <link rel="stylesheet" href="assets/css/checkout/checkout.css?v=3">
    <style id="brand-theme"><?= ui_theme_css() ?></style>
</head>
<body>

<nav class="checkout-header mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <img src="assets/images/logo.png" height="35">
        <span class="secure-text"><i class="fa fa-lock"></i> Pago Seguro</span>
        <a href="index.php" class="back-link">Volver a la tienda</a>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-lg-7">
            <div class="apple-card">
                <h2 class="step-title"><span>1</span> Información de Envío</h2>
                <div class="client-data-box">
                    <h5 id="check-nombre-cliente" class="font-weight-bold mb-1">Cargando...</h5>
                    <p id="check-direccion-cliente" class="mb-0 text-muted"></p>
                    <p id="check-ciudad-telefono" class="text-muted"></p>
                    <button class="btn-apple-secondary" onclick="abrirModalDireccion()">Cambiar mi información</button>
                </div>
            </div>

            <div class="apple-card mt-4">
                <h2 class="step-title"><span>2</span> Método de Pago</h2>
                <div class="payment-options">
                    <label class="payment-item">
                        <input type="radio" name="metodo_pago" value="wompi" checked>
                        <span class="ml-2">Tarjeta / Nequi / PSE (Wompi)</span>
                    </label>
                    <label class="payment-item">
                        <input type="radio" name="metodo_pago" value="contraentrega">
                        <span class="ml-2">Pago Contra-entrega</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="apple-card sticky-top" style="top: 20px;">
                <h4 class="font-weight-bold mb-4">Resumen de tu pedido</h4>
                
                <div id="checkout-items-list" class="mb-4">
                    </div>

                <div class="summary-totals pt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span id="check-subtotal" class="font-weight-bold"></span> 
                    </div>
                    <div class="d-flex justify-content-between total-row pt-3">
                        <span>Total</span>
                        <span id="check-total">$ 0</span>
                    </div>
                </div>

                <button class="btn-apple-primary w-100 mt-4" onclick="procesarPedido()">
                    Finalizar Pedido
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDireccion" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content apple-card" style="border: none;">
            <div class="modal-header border-0">
                <h5 class="modal-title font-weight-bold">Cambiar datos de envío</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-cambio-direccion">
                    <div class="form-group">
                        <label class="small text-muted">País*</label>
                        <select id="countries" class="form-control apple-input"></select>
                    </div>
                    <div class="form-group">
                        <label class="small text-muted">Departamento*</label>
                        <select id="dptos" class="form-control apple-input"></select>
                    </div>
                    <div class="form-group">
                        <label class="small text-muted">Ciudad*</label>
                        <select id="cities" class="form-control apple-input"></select>
                    </div>
                    <div class="form-group">
                        <label class="small text-muted">Dirección exacta*</label>
                        <input type="text" id="new-direction" class="form-control apple-input" placeholder="Ej: Calle 10 # 5-20">
                    </div>
                    <div class="form-group">
                        <label class="small text-muted">Teléfono Celular*</label>
                        <input type="text" id="new-cellphone" class="form-control apple-input" placeholder="Ej: 3001234567">
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 10px;">Cancelar</button>
                <button type="button" class="btn btn-dark" onclick="guardarNuevaDireccion()" style="border-radius: 10px; background: #000;">Actualizar y Guardar</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/general.js?v=3"></script>
<script src="assets/js/checkout/checkout.js"></script>
<script src="assets/js/ui/ui-enhance.js?v=3"></script>
<script type="text/javascript" src="https://checkout.wompi.co/widget.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>