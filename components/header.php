<?php
// Bootstrap Carousel (full 12 columns)
// Use $baseUrl (set by nested pages) to keep asset paths correct.
$assetPrefix = isset($baseUrl) ? (string)$baseUrl : '';
?>
<div class="col-12">
    <div id="homeCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?php echo $assetPrefix; ?>uploads/foto1.jpg" class="d-block w-100" alt="Welcome slide">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Welcome</h5>
                    <p>My profile, studies, and contact links.</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="<?php echo $assetPrefix; ?>uploads/foto2.jpg" class="d-block w-100" alt="About slide">
                <div class="carousel-caption d-none d-md-block">
                    <h5>About Me</h5>
                    <p>Hobbies, favorite menu, and organizational experience.</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="<?php echo $assetPrefix; ?>uploads/foto3.jpg" class="d-block w-100" alt="Studies slide">
                <div class="carousel-caption d-none d-md-block">
                    <h5>My Studies</h5>
                    <p>Manage levels and studies using MySQL.</p>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

