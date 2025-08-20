<?php
$banners = mysqli_query($conn, "SELECT * FROM slides WHERE status = 2 ORDER BY id ASC LIMIT 3");
if(mysqli_num_rows($banners) > 0):
?>
<div class="container mb-5">
    <div class="row g-4">
        <?php while($banner = mysqli_fetch_assoc($banners)): ?>
        <div class="col-md-4">
            <div class="banner-item rounded-3 overflow-hidden shadow-sm">
                <img src="<?= htmlspecialchars($banner['image']) ?>" class="w-100" alt="Banner" style="height: 200px; object-fit: cover;">
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php endif; ?>