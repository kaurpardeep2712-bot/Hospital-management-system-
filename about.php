<?php
include('component/header.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
   <link rel="stylesheet" href="/hospital/css/about.css">
</head>

<body>
    <div class="container-fluid cover-background">
        <div class="row">
            <div class="col about ">
                <h1 class="text-white">ABOUT</h1>
            </div>
        </div>
    </div>
    <div class="container mt-4">
        <div class="row d-flex flex-wrap">
            <div class="col  mt-4">
                <img src="./assets/img/aboutpatient.jpg" class="rounded-4" alt="" srcset="">
            </div>
            <div class="col  p-1 mt-4">
                <h4>---ABOUT US---</h4>
                <h1>We Provide The Highest Level Of Care</h1>
                <p class="text-primary fs-5 p-1">We provide all kinds of medical services to our patients according to
                    their
                    daily needs.</p>
                <div class="d-flex">
                    <i class="fa-solid fa-user-doctor fs-1  m-3" style="color: #3bab1c;"></i>
                    <h4 class="mt-3 fs-3 ">Expert Doctors</h4>
                </div>
                <p class="p-1 ms-5" style="color: gray;">We have gathered only qualified specialists with extensive
                    experience in the hospital field.</p>
                <div class="d-flex">
                    <i class="fa-solid fa-bed-pulse fs-1 m-3" style="color: #339617;"></i>
                    <h4 class="mt-3 fs-3">High-quality tools</h4>
                </div>
                <p class="p-1 ms-5" style="color: gray;">We have gathered only qualified specialists with extensive
                    experience in the hospital field. We will help you with any problem.</p>
                <h3 class="p-1 ms-5">Our Successful Work Story</h3>
                <div class="progress" role="progressbar" aria-label="Warning example" aria-valuenow="75"
                    aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar bs-primary-bg-subtitle text-dark" style="width: 75%">85%</div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="container">
            <div class="row">
                <div class="col mt-5">
                    <h3 style="text-align: center; color:#34C5A1" class="mt-5">-- Our Process --</h3>
                    <h2 style="text-align: center;" class="mt-2">Our Workig Best Processs</h2>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col d-flex mt-5  justify-content-around">
                    <div class="text-center">
                        <img src="./assets/img/process-02.jpg" class="rounded-circle"
                            alt="" style="width: 200px;" class="center">
                        <h2 class="fw-bold ">Emergency Care</h2>
                        <p style="width:361px; margin-right: 10px;">Emergency health care
                            provides immediate medical treatment for critical conditions. </p>
                    </div>
                    <div class="text-center">
                        <img src="./assets/img/process-03.jpg" class="rounded-circle"
                            alt="" style="width: 200px;" class="center">
                        <h2 class="fw-bold ">Operation Theatre</h2>
                        <p style="width:361px; margin-right: 10px;">An Operation Theatre (OT) is a sterile environment in a hospital where surgeries are performed.</p>
                    </div>
                    <div class="text-center">
                        <img src="./assets/img/process-04.jpg" class="rounded-circle"
                            alt="" style="width: 200px;" class="center">
                        <h2 class="fw-bold ">Blood Test</h2>
                        <p style="width:361px; margin-right: 10px;">A blood test is a diagnostic procedure where a small sample of blood is taken to analyze various health indicators.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-light">
        <div class="container py-5">
            <h2 class="text-center mb-5 text-success">-- Testimonial --</h2>
            <h2 class="text-center  ">What Our Patient Say</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="testimonial-card p-4 p-md-5">
                                    <i class="bi bi-quote quote-icon position-absolute top-0 start-0 mt-3 ms-3"></i>
                                    <div class="text-center mb-4">
                                        <img src="./assets/img/32.jpg" alt="Avatar" class="avatar mb-3">
                                        <h5 class="mb-1">sarvesh kumar</h5>
                                    </div>
                                    <p class="lead text-center mb-0">“Medical is worth much more than I paid. I will refer everyone I know. After using medical my business skyrocketed! I am really satisfied with my medical. Medical did exactly what you said it does.”</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="testimonial-card p-4 p-md-5">
                                    <i class="bi bi-quote quote-icon position-absolute top-0 start-0 mt-3 ms-3"></i>
                                    <div class="text-center mb-4">
                                        <img src="./assets/img/47.jpg" alt="Avatar" class="avatar mb-3">
                                        <h5 class="mb-1">maddy</h5>
                                    </div>
                                    <p class="lead text-center mb-0">“Hospital is exactly what our business has been lacking. We can't understand how we've been living without hospital. Hospital is worth much more than I paid. Buy this now. I was amazed at the quality of hospital.”</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="testimonial-card p-4 p-md-5">
                                    <i class="bi bi-quote quote-icon position-absolute top-0 start-0 mt-3 ms-3"></i>
                                    <div class="text-center mb-4">
                                        <img src="./assets/img/65.jpg" alt="Avatar" class="avatar mb-3">
                                        <h5 class="mb-1">preeti sharma</h5>
                                    </div>
                                    <p class="lead text-center mb-0">“Medical is worth much more than I paid. I will refer everyone I know. After using medical my business skyrocketed! I am really satisfied with my medical. Medical did exactly what you said it does.”</p>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
include('./component/footer.php');
?>