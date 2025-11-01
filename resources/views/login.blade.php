<!doctype html>
<html lang="en">

    <head>

        <meta charset="utf-8" />
        <title>Login | AeroZeta Engineering</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesdesign" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/logo-aerozeta-block.png">



        <!-- Bootstrap Css -->
        <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />

        <style>
            #slideshow-container {
                position: relative;
                width: 100%;
                height: 100vh; /* agar full tinggi layar */
                overflow: hidden; /* cegah scroll */
            }

            #slideshow {
                position: absolute;
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: opacity 2s ease-in-out;
                opacity: 1;
            }

            .bg-overlay {
                position: absolute;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.3); /* opsional: efek gelap */
                z-index: 2;
            }
        </style>

    </head>

    <body class="auth-body-bg">

        <div>
            <div class="container-fluid p-0">
                <div class="row g-0">
                    <div class="col-lg-4">
                        <div class="authentication-page-content p-4 d-flex align-items-center min-vh-100">
                            <div class="w-100">
                                <div class="row justify-content-center">
                                    <div class="col-lg-9">
                                        <div>
                                            <div class="text-center">
                                                <div>
                                                    <a href="index.html" class="authentication-logo">
                                                        <img src="assets/images/logo-aerozeta.png" alt="" height="50" class="auth-logo logo-dark mx-auto">
                                                        <img src="assets/images/logo-light.png" alt="" height="20" class="auth-logo logo-light mx-auto">
                                                    </a>
                                                </div>

                                                <h4 class="font-size-18 mt-4">Welcome Back !</h4>
                                                <p class="text-muted">Sign in to continue to AeroZeta.</p>
                                            </div>

                                            <div class="p-2 mt-5">
                                                <form class="" action="{{ route('login_check') }}" method="post">
                                                    @csrf
                                                    <div class="mb-3 auth-form-group-custom mb-4">
                                                        <i class="ri-user-2-line auti-custom-input-icon"></i>
                                                        <label for="email" class="fw-semibold">Email</label>
                                                        <input type="text" class="form-control" id="email" name="email" placeholder="Enter Email">
                                                    </div>

                                                    <div class="mb-3 auth-form-group-custom mb-4">
                                                        <i class="ri-lock-2-line auti-custom-input-icon"></i>
                                                        <label for="password">Password</label>
                                                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter password">
                                                    </div>

                                                    @if (session('error'))
                                                        <div class="alert alert-error">
                                                            {{ session('error') }}
                                                        </div>

                                                    @endif
                                                    {{-- <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" id="customControlInline">
                                                        <label class="form-check-label" for="customControlInline">Remember me</label>
                                                    </div> --}}

                                                    <div class="mt-4 text-center">
                                                        <button class="btn btn-primary w-md waves-effect waves-light" type="submit">Log In</button>
                                                    </div>

                                                    {{-- <div class="mt-4 text-center">
                                                        <a href="auth-recoverpw.html" class="text-muted"><i class="mdi mdi-lock me-1"></i> Forgot your password?</a>
                                                    </div> --}}
                                                </form>
                                            </div>

                                            {{-- <div class="mt-5 text-center">
                                                <p>Don't have an account ? <a href="auth-register.html" class="fw-medium text-primary"> Register </a> </p>
                                                <p>© <script>document.write(new Date().getFullYear())</script> Nazox. Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesdesign</p>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div id="slideshow-container">
                            <img id="slideshow">
                            <div class="bg-overlay"></div>
                        </img>
                    </div>
                </div>
            </div>
        </div>



        <!-- JAVASCRIPT -->
        <script src="assets/libs/jquery/jquery.min.js"></script>
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/node-waves/waves.min.js"></script>

        <script src="assets/js/app.js"></script>

        <script>
            const images = [
                'assets/images/backlog/backlog0.jpg',
                'assets/images/backlog/backlog1.jpg',
                'assets/images/backlog/backlog2.jpg',
                'assets/images/backlog/backlog3.jpg',
                'assets/images/backlog/backlog4.jpg',
                'assets/images/backlog/backlog5.jpg',
                'assets/images/backlog/backlog6.jpg',
                'assets/images/backlog/backlog7.jpg',
                'assets/images/backlog/backlog8.jpg',
                'assets/images/backlog/backlog9.jpg'
            ];

            let current = Math.floor(Math.random() * images.length); // gambar pertama random
            const slideshow = document.getElementById('slideshow');
            slideshow.src = images[current]; // tampilkan gambar random pertama

            setInterval(() => {
                slideshow.style.opacity = 0;

                setTimeout(() => {
                    current = (current + 1) % images.length;
                    slideshow.src = images[current];
                    slideshow.style.opacity = 1;
                }, 2000);
            }, 7000);
        </script>

    </body>
</html>
