<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=], initial-scale=1.0">
    <title>Luxury Hotel Booking | Website | Html | CSS | Bootstap | JS| PHP| Mysql-Home</title>
    <?php require("asstes/inc/links.php")?>
    <!-- Swiper Main CSS-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
        
   
</head>
<body class="bg-light">

     <?php require("asstes/inc/header.php")?>

           <!-- Carousel Are Start Here -->
 <div class="container-fluid px-lg-4 mt-4">
          <!-- Swiper -->
            <div class="swiper swiper-container">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="asstes/image/Carousel/Carousel-1.png" class="w-100 d-block"/>
                    </div>
                    <div class="swiper-slide">
                        <img src="asstes/image/Carousel/Carousel-2.png" class="w-100 d-block"/>
                    </div>
                    <div class="swiper-slide">
                        <img src="asstes/image/Carousel/Carousel-3.png" class="w-100 d-block"/>
                    </div>
                    <div class="swiper-slide">
                        <img src="asstes/image/Carousel/Carousel-4.png" class="w-100 d-block"/>
                    </div>
                    <div class="swiper-slide">
                        <img src="asstes/image/Carousel/Carousel-5.png" class="w-100 d-block"/>
                    </div>
                    <div class="swiper-slide">
                        <img src="asstes/image/Carousel/Carousel-6.png" class="w-100 d-block"/>
                    </div>
                </div>
            </div>
 </div>
            <!-- Carousel Are End Here -->

     <!-- Chaek Availability Are Start Here --> 
     <div class="container Availability-form">
            <div class="row">
                <div class="col-lg-12 bg-white p-3 shadow rounded">
                    <h5 class="mb-4">Chaek Booking Availability</h5>
                    <form>
                        <div class="row align-items-end">
                            <div class="col-lg-3 mb-3">
                                <label class="form-label" style="font-weight: 500;">Chaek-In</label>
                                <input type="date" class="form-control shadow-none">
                            </div>
                            <div class="col-lg-3 mb-3">
                                <label class="form-label" style="font-weight: 500;">Chaek-Out</label>
                                <input type="date" class="form-control shadow-none">
                            </div>
                            <div class="col-lg-3 mb-3">
                                <label class="form-label" style="font-weight: 500;">Adult</label>
                                <select class="form-select shadow-none">
                                    <option value="1">One</option>
                                    <option value="2">Two</option>
                                    <option value="3">Three</option>
                                </select>
                            </div>
                            <div class="col-lg-2 mb-3">
                                <label class="form-label" style="font-weight: 500;">Children</label>
                                <select class="form-select shadow-none">
                                    <option value="1">One</option>
                                    <option value="2">Two</option>
                                    <option value="3">Three</option>
                                </select>
                            </div>
                            <div class="col-lg-1 mt-2 mb-lg-3">
                                <button type="submit" class="btn custom-bg shadow-none text-white">submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <!-- Chaek Availability Are End Here -->

    <!-- Our Rooms Are Start Here -->
    <section class="rooms-area pb-5">
      <h2 class="text-center h-font mt-5 pt-4 fw-bold mb-4">Our Rooms</h2>
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 my-3">
                        <div class="card border-0 shadow" style="max-width:350px; margin:auto;">
                            <img src="asstes/image/room/room-1.jpg" class="card-img-top">
                            <div class="card-body">
                              <h5 class="text-capitalize mb-3">simple room name</h5>
                              <h6 class="text-capitalize mb-4">₹200 per night</h6>
                                <div class="features mb-4">
                                    <h6 class="mb-1">Features</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">2 Rooms</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">1 Bathroom</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">1 Balcony</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">2 Sofa</span>
                                </div>
                                <div class="facilities mb-4">
                                    <h6 class="mb-1">Facilities</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">Wifi</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">Television</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">AC</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">Room heater</span>
                                </div>
                                <div class="guest mb-4">
                                    <h6 class="mb-2">Guests</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">5 Adults</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">4 Children</span>
                                </div>
                                <div class="ratig mb-4">
                                    <h6 class="mb-1">Rating</h6>
                                   <span class="badge rounded-pill bg-light">
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                   </span>
                                </div>
                                <div class="d-flex justify-content-evenly mb-2">
                                    <a href="#" class="btn btn-sm text-white custom-bg text-capitalize shadow-none fw-bold">book now</a>
                                    <a href="#" class="btn btn-sm btn-outline-dark text-capitalize shadow-none fw-bold">More detalis</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 my-3">
                        <div class="card border-0 shadow" style="max-width:350px; margin:auto;">
                            <img src="asstes/image/room/room-2.png" class="card-img-top">
                            <div class="card-body">
                              <h5 class="text-capitalize mb-3">simple room name</h5>
                              <h6 class="text-capitalize mb-4">₹200 per night</h6>
                                <div class="features mb-4">
                                    <h6 class="mb-1">Features</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">2 Rooms</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">1 Bathroom</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">1 Balcony</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">2 Sofa</span>
                                </div>
                                <div class="facilities mb-4">
                                    <h6 class="mb-1">Facilities</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">Wifi</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">Television</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">AC</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">Room heater</span>
                                </div>
                                <div class="guest mb-4">
                                    <h6 class="mb-2">Guests</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">5 Adults</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">4 Children</span>
                                </div>
                                <div class="ratig mb-4">
                                    <h6 class="mb-1">Rating</h6>
                                   <span class="badge rounded-pill bg-light">
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                   </span>
                                </div>
                                <div class="d-flex justify-content-evenly mb-2">
                                    <a href="#" class="btn btn-sm text-white custom-bg text-capitalize shadow-none fw-bold">book now</a>
                                    <a href="#" class="btn btn-sm btn-outline-dark text-capitalize shadow-none fw-bold">More detalis</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 my-3">
                        <div class="card border-0 shadow" style="max-width:350px; margin:auto;">
                            <img src="asstes/image/room/room-3.png" class="card-img-top">
                            <div class="card-body">
                              <h5 class="text-capitalize mb-3">simple room name</h5>
                              <h6 class="text-capitalize mb-4">₹200 per night</h6>
                                <div class="features mb-4">
                                    <h6 class="mb-1">Features</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">2 Rooms</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">1 Bathroom</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">1 Balcony</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">2 Sofa</span>
                                </div>
                                <div class="facilities mb-4">
                                    <h6 class="mb-1">Facilities</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">Wifi</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">Television</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">AC</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">Room heater</span>
                                </div>
                                <div class="guest mb-4">
                                    <h6 class="mb-2">Guests</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">5 Adults</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">4 Children</span>
                                </div>
                                <div class="ratig mb-4">
                                    <h6 class="mb-1">Rating</h6>
                                   <span class="badge rounded-pill bg-light">
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                   </span>
                                </div>
                                <div class="d-flex justify-content-evenly mb-2">
                                    <a href="#" class="btn btn-sm text-white custom-bg text-capitalize shadow-none fw-bold">book now</a>
                                    <a href="#" class="btn btn-sm btn-outline-dark text-capitalize shadow-none fw-bold">More detalis</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 text-center mt-5">
                        <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Rooms >>></a>
                    </div>
                </div>
            </div>
   </section>
    <!-- Our Room Are End Here -->

    <!-- Facilities Are Start Here -->
    <section class="facilities-area">
         <h2 class="text-center h-font mt-5 pt-4 fw-bold mb-4">Our Facilities</h2>
        <div class="container">
            <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
                <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                    <img src="asstes/image/wifi.svg" width="80px">
                    <h5 class="text-capitalize mt-3">wifi</h5>
                </div>
                <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                    <img src="asstes/image/wifi.svg" width="80px">
                    <h5 class="text-capitalize mt-3">wifi</h5>
                </div>
                <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                    <img src="asstes/image/wifi.svg" width="80px">
                    <h5 class="text-capitalize mt-3">wifi</h5>
                </div>
                <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                    <img src="asstes/image/wifi.svg" width="80px">
                    <h5 class="text-capitalize mt-3">wifi</h5>
                </div>
                <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                    <img src="asstes/image/wifi.svg" width="80px">
                    <h5 class="text-capitalize mt-3">wifi</h5>
                </div>
            </div>
        </div>
    </section>
    <!--Facilities Are Start Here -->

   <!-- Testimonials Are Start Here -->
   <section class="testimonials-area">
        <h2 class="text-center h-font mt-5 pt-4 fw-bold mb-4">Our Testimonials</h2>
        <div class="container mt-5">
                            <!-- Swiper -->
                <div class="swiper swiper-testimonials">
                    <div class="swiper-wrapper mb-5">
                        <div class="swiper-slide bg-white p-4 rounded">
                            <div class="profile d-flex align-items-center mb-3">
                                <img src="asstes/image/star.svg" width="30px">
                                <h6 class="text-capitalize m-0 ms-2 fw-semibold">rendom user-1</h6>
                            </div>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Delectus at maiores iure nulla modi deleniti. Quasi recusandae ullam facere maxime.</p>
                            <div class="rating">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                            </div>
                        </div>
                        <div class="swiper-slide bg-white p-4 rounded">
                            <div class="profile d-flex align-items-center mb-3">
                                <img src="asstes/image/star.svg" width="30px">
                                <h6 class="text-capitalize m-0 ms-2 fw-semibold">rendom user-1</h6>
                            </div>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Delectus at maiores iure nulla modi deleniti. Quasi recusandae ullam facere maxime.</p>
                            <div class="rating">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                            </div>
                        </div>
                        <div class="swiper-slide bg-white p-4 rounded">
                            <div class="profile d-flex align-items-center mb-3">
                                <img src="asstes/image/star.svg" width="30px">
                                <h6 class="text-capitalize m-0 ms-2 fw-semibold">rendom user-1</h6>
                            </div>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Delectus at maiores iure nulla modi deleniti. Quasi recusandae ullam facere maxime.</p>
                            <div class="rating">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
                <div class="col-lg-12 text-center mt-5">
                    <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none text-capitalize">know more>>></a>
                </div>
        </div>
    </section>
    <!-- Testimonials Are End Here -->

    <!-- Reach US Are Start Here -->
    <section class="reach-us-area">
        <h2 class="text-center h-font mt-5 pt-4 fw-bold mb-4">Reach US</h2>
            <div class="container">
                <div class="row py-4">
                    <div class="col-lg-8 col-md-8 p-4 mb-3 bg-white rounded mb-lg-0 border-top">
                        <iframe class="w-100 rounded" height="320px" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d115806.14064337769!2d91.77863405690312!3d24.899963521003848!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x375054d3d270329f%3A0xf58ef93431f67382!2sSylhet!5e0!3m2!1sen!2sbd!4v1731924419669!5m2!1sen!2sbd" loading="lazy"></iframe>
                    </div>
                    <div class="col-lg-4 col-md-4">
                        <div class="bg-white p-4 rounded mb-3">
                            <h4 class="text-capitalize">call us</h4>
                            <a href="tell: +01949584858" class="text-decoration-none d-inline-block text-dark mb-2"><i class="bi bi-telephone-plus-fill"></i> +01949584858</a>
                            <br>
                            <a href="tell: +01949584858" class="text-decoration-none d-inline-block text-dark"><i class="bi bi-telephone-plus-fill"></i> +01949584858</a>
                        </div>
                        <div class="bg-white p-4 rounded mb-4">
                            <h4 class="text-capitalize">follow us</h4>
                            <a href="#" class="d-inline-block mb-2"><span class="badge text-dark bg-light fs-6 py-2 text-capitalize"><i class="bi bi-twitter me-1"></i> twitter</span></a>
                            <br>
                            <a href="#" class="d-inline-block mb-2"><span class="badge text-dark bg-light fs-6 py-2 text-capitalize"><i class="bi bi-facebook me-1"></i> facebook</span></a>
                            <br>
                            <a href="#" class="d-inline-block"><span class="badge text-dark bg-light fs-6 py-2 text-capitalize"><i class="bi bi-instagram me-1"></i> instagram</span></a>
                        </div>
                    </div>
                </div>
            </div>
     </section>
    <!-- Reach US Are End Here -->

    <?php require("asstes/inc/footer.php")?>
    

    <!-- Bootstrap JS  -->
    <script src="asstes/js/bootstrap.bundle.min.js"></script>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
            <!-- Main JS  -->
     <script src="asstes/js/main.js"></script>
    <script>
            var swiper = new Swiper(".swiper-container", {
                spaceBetween: 30,
                effect: "fade",
                loop:true,
                autoplay:{
                    dilay:3500,
                    disableOnInteraction:false,
                }
            });
            var swiper = new Swiper(".swiper-testimonials", {
                effect: "coverflow",
                grabCursor: true,
                centeredSlides: true,
                slidesPerView: "auto",
                slidesPerView:"3",
                loop: true,
                coverflowEffect: {
                    rotate: 50,
                    stretch: 0,
                    depth: 100,
                    modifier: 1,
                    slideShadows: false,
                },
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
                        slidesPerView:2,
                    },
                    1024:{
                        slidesPerView:3,
                    },
                }
            });
  </script>
</body>
</html>