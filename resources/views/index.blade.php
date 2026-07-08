<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Waff’s Up</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="orders-history-url" content="{{ route('orders.history') }}">
    <meta name="order-post-url" content="{{ route('order.store') }}">
    <meta name="user-id" content="{{ auth()->id() ?? '' }}">

    <link href="img/favicon.ico" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&family=Pacifico&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <link href="/css/bootstrap.min.css" rel="stylesheet">

    <link href="css/style.css" rel="stylesheet">
</head>


<body>
    <div class="container-xxl bg-white p-0">

        <div class="social-sidebar">
            <a href="https://wa.me/628590678895" target="_blank"><i class="fab fa-whatsapp"></i></a>
            <a href="https://www.instagram.com/yo.waffsup/" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://share.google/xgeIlIuk3JeEB7ipy" target="_blank"><i class="fas fa-map-marker-alt"></i></a>
        </div>

        <div class="container-xxl position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 px-lg-5 py-3 py-lg-0">
                <a href="" class="navbar-brand d-flex align-items-center">
                <img src="assets/logojalan.gif" alt="Logo" class="me-2" style="height:60px;">
                <h1 class="text-light m-0">WAFF'S UP</h1>
            </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0 pe-4">
                        <a href="#aboutus" class="nav-item nav-link">About</a>
                        <a href="#menu" class="nav-item nav-link">Menu</a>
                        <a href="#orderHistory" class="nav-item nav-link">History</a>
                    </div>
                    <a href="#menu" class="btn btn-primary py-2 px-4">Order Now</a>
                </div>
            </nav>

            <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container my-5 py-5">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6 text-center text-lg-start">
                            <h1 class="display-3 animated slideInLeft" style="margin-left: 25px; color:whitesmoke;" >End Year<br>WINTER SALE</h1>
                            <p class="text-white animated slideInLeft mb-4 pb-2" style="margin-left: 25px;">Waff’s Up menghadirkan croffle edisi akhir tahun yang tersedia dalam jumlah sangat terbatas. Varian spesial dengan topping premium dan hanya hadir untuk periode singkat<br>Grab yours before it’s gone!<br>Available until 30 December 2025</p>
                            <a href="#menu" class="btn btn-primary py-sm-3 px-sm-5 me-3 animated slideInLeft" style="margin-left: 25px;">See More</a>
                        </div>
                        <div class="col-lg-6 text-center text-lg-end overflow-hidden">
                            <img class="img-fluid" src="assets/hero3.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="container-xxl py-5" id="aboutus">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="row g-3">
                            <div class="col-6 text-start">
                                <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.1s" src="assets/tim.png">
                            </div>
                            <div class="col-6 text-start">
                                <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.3s" src="assets/abotus2.png" style="margin-top: 25%;">
                            </div>
                            <div class="col-6 text-end">
                                <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.5s" src="assets/menu/9.png">
                            </div>
                            <div class="col-6 text-end">
                                <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.7s" src="assets/abotus4.png">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h5 class="section-title ff-secondary text-start text-primary fw-normal">About Us</h5>
                        <h1 class="mb-4">Welcome to <i class="fa fa-utensils text-primary me-2"></i>Waff's Up</h1>
                        <p class="mb-4">Berawal dari passion untuk membuat comfort food yang simple tapi memorable, Waff’s Up lahir sebagai brand F&B yang menyajikan waffle dengan sentuhan rasa khas kami dengan berbagai variasi. Dari dapur kecil menjadi booth bazar, produk kami berkembang hingga diterima di berbagai kesempatan.</p>
                        <p class="mb-4">Kami percaya inovasi, kualitas, dan pengalaman pelanggan adalah kunci. Itulah yang membuat Waff’s Up terus tumbuh dan berusaha menjadi brand FnB lokal yang relevan, kreatif, dan selalu dekat dengan pelanggan.</p>
                        <div class="row g-4 mb-4">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                                    <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">5</h1>
                                    <div class="ps-4">
                                        <p class="mb-0">Core Team</p>
                                        <h6 class="text-uppercase mb-0">Member</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                                    <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">12</h1>
                                    <div class="ps-4">
                                        <p class="mb-0">Released</p>
                                        <h6 class="text-uppercase mb-0">Product Innovations</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="container-xxl py-5" id="menu">
            <div class="container">
                <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                    <h1 class="section-title ff-secondary text-center text-primary fw-normal">Waff's Up Menu</h1>
                    <h1 class="mb-5"></h1>
                </div>
            </div> 

        <div class="tab-content">
            <div id="tab-1" class="tab-pane fade show p-0 active">
                @foreach($menu as $item)
                <div class="menu-item mb-4" data-id="{{ $item->id }}">
                    <div class="col-lg-12">
                        <div class="d-flex align-items-center">
                            <img class="flex-shrink-0 img-fluid rounded"
                                src="{{ asset('storage/' . $item->gambar) }}"
                                alt="{{ $item->nama }}"
                                style="width: 150px;">
                            <div class="w-100 d-flex flex-column text-start ps-4">
                                <h3 class="d-flex justify-content-between border-bottom pb-2">
                                    <span class="menu-name">{{ $item->nama }}</span>
                                    <span class="price text-primary" data-price="{{ $item->harga }}">
                                        Rp {{ number_format($item->harga) }} K
                                    </span>
                                </h3>

                                <small class="fst-italic">{{ $item->deskripsi }}</small>

                                <h4>
                                    Stok: <span class="stock">{{ $item->stok }}</span>
                                </h4>

                                <div class="counter"
                                    data-id="{{ $item->id }}"
                                    data-stock="{{ $item->stok }}">
                                    <button class="minus"><i class="fas fa-minus"></i></button>
                                    <span class="value">0</span>
                                    <button class="plus"><i class="fas fa-plus"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="text-center wow fadeInUp" data-wow-delay="0.1s" id="cart">
            <button class="order-btn mt-3" id="orderButton">
                <i class="fas fa-shopping-cart"></i> Add to Cart
            </button>

            <div id="orderList" style="margin-top:20px; font-size:18px; font-weight:600;"></div>

            <button id="confirmOrderBtn" class="btn btn-success mt-3" style="display:none;">
                <i class="fas fa-check"></i> Confirm Order
            </button>
        </div>
        </div>

        <div id="orderMessage" class="mt-2"></div>

        <div id="orderHistory" class="mt-2 mb-4 fw-bold" style="font-size:large;"></div>

        <div id="qrisOverlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.85); z-index:9999; justify-content:center; align-items:center; flex-direction:column; padding:20px;">

            <img src="/assets/qris.png" alt="QRIS" style="width:300px; border-radius:12px; max-width:80%;">

            <span id="userName" data-name="{{ auth()->user()->name ?? '-' }}" style="color:white;margin-top:15p;font-size:18px;"></span>
            <span id="userPhone" data-phone="{{ auth()->user()->phone ?? '-'  }}" style="color:white;font-size:18px;"></span>

            <p id="qrisText" style="color:white;font-size:18px;"></p>

            <input type="file"
                id="paymentImage"
                accept="image/*"
                style="display:none;"
                onchange="fileSelected()">

            <button onclick="document.getElementById('paymentImage').click()" 
                style="margin-top:10px;padding:10px 20px;border:none;background:#333;color:white;border-radius:8px;">
                Pilih Gambar
            </button>

            <button onclick="sendPaymentProof()"
                style="margin-top:10px;padding:10px 20px;border:none;background:#4CAF50;color:white;border-radius:8px;">
                Kirim Bukti Pembayaran
            </button>

            <button onclick="closeQris()"
                style="margin-top:10px;padding:10px 20px;border:none;background:white;border-radius:8px;">
                Tutup
            </button>
        </div>


        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>


        <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container-fluid py-0">
                <div class="row g-5">
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Contact</h4>
                        <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Anderson Apartments Tower, Pakuwon Mall</p>
                        <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+62 851 9067 8895</p>
                        <p class="mb-2"><i class="fa fa-envelope me-3"></i>waffsup.contactcenter@gmail.com</p>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Opening</h4>
                        <h5 class="text-light fw-normal">Monday - Saturday</h5>
                        <p>09AM - 09PM</p>
                        <h5 class="text-light fw-normal">Sunday</h5>
                        <p>10AM - 08PM</p>
                    </div>
                    
                </div>
            </div>
            <div class="container-fluid">
                <div class="copyright">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                            &copy; <a class="border-bottom" href="#">Waff’s Up</a>, All Right Reserved. 
                    </div>
                </div>
            </div>
        </div>


    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <script src="js/main.js"></script>
    
</body>

</html>