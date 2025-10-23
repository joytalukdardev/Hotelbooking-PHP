<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=], initial-scale=1.0">
    <title>Luxury Hotel Booking - About-US</title>
    <!-- Swiper Main CSS-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <?php require("asstes/inc/links.php")?>
   
</head>
<body class="bg-light">

     <?php require("asstes/inc/header.php")?>

        <section class="about-page-area">
                <div class="container">
                    <div class="row">
                        <div class="about-title">
                            <div class="col-lg-12 col-md-12">
                                <div class="my-5 px-4">
                                    <h2 class="fw-bold text-uppercase h-font text-center">our about</h2>
                                    <div class="h-line bg-dark">
                                    </div>
                                    <p class="text-center mt-3">Lorem ipsum dolor sit amet consectetur adipisicing elit. Non sapiente <br>amet et ea dignissimos laboriosam illo natus doloribus, corrupti quam.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6 col-md-5 mb-4 order-2 order-lg-1 order-md-1">
                            <div class="about-content">
                                <h4 class="text-uppercase fw-bold">about title</h4>
                                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Dolores quisquam sed modi omnis provident, repudiandae ab!</p>
                            </div>
                        </div>
                        <div class="col-lg-5 col-md-5 mb-4 order-1 order-lg-2 order-md-2">
                            <div class="about-img">
                                <img src="asstes/image/about.jpg" class="w-100 rounded">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-4 px-4">
                            <div class="about-box bg-white rounded shadow p-4 border-top border-4 text-center border-dark">
                                <img src="asstes/image/hotel.svg" width="70px">
                                <h4 class="text-uppercase">100+ room</h4>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-4 px-4">
                            <div class="about-box bg-white rounded shadow p-4 border-top border-4 text-center border-dark">
                                <img src="asstes/image/customers.svg" width="70px">
                                <h4 class="text-uppercase">200+customer</h4>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-4 px-4">
                            <div class="about-box bg-white rounded shadow p-4 border-top border-4 text-center border-dark">
                                <img src="asstes/image/rating.svg" width="70px">
                                <h4 class="text-uppercase">150+ reviews</h4>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-4 px-4">
                            <div class="about-box bg-white rounded shadow p-4 border-top border-4 text-center border-dark">
                                <img src="asstes/image/staff.svg" width="70px">
                                <h4 class="text-uppercase">200+ staffs</h4>
                            </div>
                        </div>
                    </div>
                    <h3 class="fw-bold h-font text-center text-uppercase my-5">menagment team</h3>
                    <div class="swiper mySwiper px-4">
                            <div class="swiper-wrapper mb-5">
                                    <div class="swiper-slide text-center rounded bg-white overflow-hidden">
                                        <img src="asstes/image/mengment.jpg" class="w-100">
                                        <h5 class="mt-2 text-capitalize fw-bold">rendom name</h5>
                                    </div>
                                    <div class="swiper-slide text-center rounded bg-white overflow-hidden">
                                        <img src="asstes/image/mengment.jpg" class="w-100">
                                        <h5 class="mt-2 text-capitalize fw-bold">rendom name</h5>
                                    </div>
                                    <div class="swiper-slide text-center rounded bg-white overflow-hidden">
                                        <img src="asstes/image/mengment.jpg" class="w-100">
                                        <h5 class="mt-2 text-capitalize fw-bold">rendom name</h5>
                                    </div>
                                    <div class="swiper-slide text-center rounded bg-white overflow-hidden">
                                        <img src="asstes/image/mengment.jpg" class="w-100">
                                        <h5 class="mt-2 text-capitalize fw-bold">rendom name</h5>
                                    </div>
                                    <div class="swiper-slide text-center rounded bg-white overflow-hidden">
                                        <img src="asstes/image/mengment.jpg" class="w-100">
                                        <h5 class="mt-2 text-capitalize fw-bold">rendom name</h5>
                                    </div>
                                    <div class="swiper-slide text-center rounded bg-white overflow-hidden">
                                        <img src="asstes/image/mengment.jpg" class="w-100">
                                        <h5 class="mt-2 text-capitalize fw-bold">rendom name</h5>
                                    </div>
                                    <div class="swiper-slide text-center rounded bg-white overflow-hidden">
                                        <img src="asstes/image/mengment.jpg" class="w-100">
                                        <h5 class="mt-2 text-capitalize fw-bold">rendom name</h5>
                                    </div>
                            </div>
                        <div class="swiper-pagination"></div>
                 </div>
                </div>
        </section>
    <?php require("asstes/inc/footer.php")?>

      <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
<script>
  var swiper = new Swiper(".mySwiper", {
        slidesPerView:4,
        spaceBetween:40,
        pagination: {
             el: ".swiper-pagination",
        },
        breakpoints:{
            320:{
                slidesPerView:1,
            },
            640:{
                slidesPerView:1,
            },
            768:{
                slidesPerView:3,
            },
            1024:{
                slidesPerView:3,
            },
        }
  });
</script>

</body>
</html>