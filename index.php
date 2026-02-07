<?php
    session_start();
    include "templates/header.php"
?>
<div class="container text-center mt-5 mb-5" style="height: 10vh;">
    <h1 class="display-4"> Добро пожаловать на сайт "Мой Не Сам"!</h1>
</div>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <div id="heroSlider" class="carousel slide shadow" data-bs-ride="carousel" data-bs-interval="3000">
                <div class="carousel-inner" style="border-radius: 15px; overflow: hidden;">
                    <div class="carousel-item active">
                        <img src="assets/img/slider/1.jpg" class="d-block w-100" style="height: 400px; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/slider/2.jpg" class="d-block w-100" style="height: 400px; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/slider/3.jpg" class="d-block w-100" style="height: 400px; object-fit: cover;">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>
<?php
    include "templates/footer.php"
?>