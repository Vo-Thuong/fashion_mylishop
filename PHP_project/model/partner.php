<?php
$partners = mysqli_query($conn, "SELECT * FROM slides WHERE status = 3 ORDER BY id ASC");
if(mysqli_num_rows($partners) > 0):
?>
<div class="partner-slider">
    <div class="owl-carousel owl-theme">
        <?php while($partner = mysqli_fetch_assoc($partners)): ?>
        <div class="item">
            <img src="<?= htmlspecialchars($partner['image']) ?>" alt="Partner Logo" class="img-fluid"
                style="height: 100px; object-fit: contain;">
        </div>
        <?php endwhile; ?>
    </div>
</div>

<style>
.partner-slider {
    padding: 20px 0;
    background-color: #f8f9fa;
    border-radius: 10px;
    display: flex;
}
</style>

<script>
$(document).ready(function() {
    $('.owl-carousel').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        responsive: {
            0: {
                items: 2
            },
            600: {
                items: 3
            },
            1000: {
                items: 5
            }
        }
    });
});
</script>
<?php endif; ?>