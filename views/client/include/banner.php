    <script src="../public/js/banner.js" defer></script>
    
    <?php
    $images = [
        '/TTTN_thang_vanh/public/img/banner/1.jpg',
        '/TTTN_thang_vanh/public/img/banner/2.jpg',
        '/TTTN_thang_vanh/public/img/banner/3.jpg',
        '/TTTN_thang_vanh/public/img/banner/4.jpg',
    ];
    ?>
    <div class="slider-container">
        <div class="slider">
            <?php foreach ($images as $image): ?>
                <div class="slide">
                    <img src="<?php echo $image; ?>" alt="Slide">
                </div>
            <?php endforeach; ?>
        </div>
        <button class="nav-button left">&#10094;</button>
        <button class="nav-button right">&#10095;</button>
    </div>