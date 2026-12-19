</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h2 class="footer-heading"><?php bloginfo('name'); ?></h2>
                <p>Norra Kajen 14, 852 31 Sundsvall<br>
                    hej@polarmind.se · 060-12 34 56</p>
            </div>
            <div>
                <h2 class="footer-heading">Öppettider</h2>
                <p>Mån–Fre: 09:00 – 21:00<br>
                    Lör–Sön: 10:00 – 20:00</p>
            </div>
            <div>
                <h2 class="footer-heading">Navigation</h2>
                <!-- wp_nav_menu för sidfotsmenyn, ingen div container runt eller fallback om den inte finns -->
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'fallback_cb'    => false,
                ));
                ?>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Alla rättigheter förbehållna.</p>
        </div>
    </div>
</footer>

<script>
    // Mobilhamburgermeny
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.querySelector('.menu-toggle');
        const nav = document.querySelector('#primary-navigation');
        if (toggle && nav) {
            toggle.addEventListener('click', function() {
                const expanded = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!expanded));
                nav.classList.toggle('is-open');
            });
        }
    });
</script>

<?php wp_footer(); ?>
</body>

</html>