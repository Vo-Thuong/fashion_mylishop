<?php
$slides = mysqli_query($conn, "SELECT * FROM slides WHERE status = 1 ORDER BY id ASC");
if(mysqli_num_rows($slides) > 0):
?>
<div id="mainSlider" class="carousel slide mb-5" data-bs-ride="carousel">
    <!-- Indicators -->
    <div class="carousel-indicators">
        <?php for($i=0; $i<mysqli_num_rows($slides); $i++): ?>
        <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="<?= $i ?>" <?= $i==0 ? 'class="active"' : '' ?>></button>
        <?php endfor; ?>
    </div>

    <!-- Slides -->
    <div class="carousel-inner rounded-3 shadow">
        <?php 
        $count = 0;
        while($slide = mysqli_fetch_assoc($slides)): 
        ?>
        <div class="carousel-item <?= $count++ == 0 ? 'active' : '' ?>">
            <img src="<?= htmlspecialchars($slide['image']) ?>" class="d-block w-100" alt="Slide <?= $count ?>" style="height: 400px; object-fit: cover;">
        </div>
        <?php endwhile; ?>
    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
<?php endif; ?>