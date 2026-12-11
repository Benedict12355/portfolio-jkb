</main> <!-- (Make sure this is above the footer) -->

<footer id="footer" class="footer position-relative light-background">
    <div class="container text-center py-4">
        <p>© <?= date('Y') ?> Our Team. All Rights Reserved.</p>
    </div>
</footer>

<!-- Vendor JS Files -->
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/aos/aos.js') ?>"></script>
<script src="<?= base_url('assets/vendor/typed.js/typed.umd.js') ?>"></script>
<script src="<?= base_url('assets/vendor/purecounter/purecounter_vanilla.js') ?>"></script>
<script src="<?= base_url('assets/vendor/waypoints/noframework.waypoints.js') ?>"></script>
<script src="<?= base_url('assets/vendor/glightbox/js/glightbox.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/isotope-layout/isotope.pkgd.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/swiper/swiper-bundle.min.js') ?>"></script>

<script src="<?= base_url('assets/js/main.js') ?>"></script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    if(typeof AOS !== 'undefined') {
      AOS.init({
        duration: 600,
        once: true
      });
    }
  });
</script>
</body>
</html>