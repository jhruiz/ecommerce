<?php require_once __DIR__ . '/../theme.php'; ?>
<footer class="apple-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col footer-brand">
                <h5 class="footer-title"><?= ui_e(ui_store_name()) ?></h5>
                <p class="footer-text"><?= ui_e(ui_footer_description()) ?></p>
                <div class="footer-socials">
                    <a href="#" id="link-facebook" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                    <a href="#" id="link-instagram" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                    <a href="#" id="link-linkedin" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa fa-linkedin" aria-hidden="true"></i></a>
                    <a href="#" id="link-youtube" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa fa-youtube" aria-hidden="true"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h6 class="footer-subtitle">Tienda</h6>
                <ul class="footer-links">
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="about-us.php">Sobre nosotros</a></li>
                    <li><a href="login.php">Mi cuenta</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h6 class="footer-subtitle">Ayuda</h6>
                <ul class="footer-links">
                    <li><a href="legal/terms.php">Términos y condiciones</a></li>
                    <li><a href="my-orders.php">Mis pedidos</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h6 class="footer-subtitle">Contacto</h6>
                <ul class="footer-links-contact">
                    <li id="li-email"><i class="fa fa-envelope-o" aria-hidden="true"></i> <span></span></li>
                    <li id="li-telefono"><i class="fa fa-phone" aria-hidden="true"></i> <span></span></li>
                    <li id="li-direccion"><i class="fa fa-map-marker" aria-hidden="true"></i> <span></span></li>
                </ul>
            </div>
        </div>

        <div class="footer-payments" aria-label="Medios de pago">
            <span class="footer-payments-label">Medios de pago</span>
            <ul class="payment-pills">
<?php foreach (ui_payment_methods() as $m) { ?>
                <li><?= ui_e($m) ?></li>
<?php } ?>
            </ul>
        </div>

        <div class="footer-bottom">
            <p class="copyright">Copyright © <?php echo date('Y')?> Miggo Solutions S.A. Todos los derechos reservados.</p>
            <p class="footer-credit">Desarrollado por <strong>Miggo Solutions</strong></p>
        </div>
    </div>
</footer>

<!-- Bootstrap core JavaScript -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/5.5.2/bootbox.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/mgalante/jquery.redirect@1.2.0/jquery.redirect.js"></script>

<!-- Additional Scripts -->
<script src="assets/js/general.js?v=3"></script>
<script src="assets/js/index/index.js?v=3"></script>
<script src="assets/js/ui/ui-enhance.js?v=3"></script>
<script src="assets/js/login/login.js?v=3"></script>
<script src="assets/js/footer/footer.js?v=3"></script>
</body>
</html>
