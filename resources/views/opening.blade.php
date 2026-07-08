<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waff's Up</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body, html {
            height: 100%;
        }
        .snowflake {
            position: fixed;
            top: -10px;
            color: white;
            font-size: 10em;
            pointer-events: none;
            user-select: none;
            animation: fall linear forwards;
            z-index: 9999;
        }

        @keyframes fall {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0.2;
            }
        }

        .hero {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
        }

        .show {
            opacity: 1;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(191, 13, 13, 0.211), rgba(9, 150, 4, 0.204));
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            animation: fadeDown 1.5s ease-out forwards;
            opacity: 0;
        }

        @keyframes fadeDown {
            0% { opacity: 0; transform: translateY(-30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .hero-logo {
            width: 300px;
            height: auto;
            margin-bottom: 20px;
        }

        @keyframes float {
            0% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
            100% { transform: translateY(0); }
        }

        .btn-login {
            padding: 20px 70px;
            font-size: 20px;
            border-radius: 30px;
            background: #fff;
            color: #000;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;

            animation: fadeUp 2s ease-out forwards;
            opacity: 0;
        }

        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .btn-login:hover {
            background: #f1c40f;
            color: #000;
        }
    </style>
</head>
<body>

    <div class="hero text-center wow fadeInUp" data-wow-delay="0.2s">

        <div class="hero-bg" style="background-image: url('assets/herobg.png');"></div>
        <div class="hero-bg" style="background-image: url('assets/herobg2.png');"></div>
        <div class="hero-bg" style="background-image: url('assets/herobg3.png');"></div>
        <div class="hero-bg" style="background-image: url('assets/herobg4.png');"></div>
        <div class="hero-bg" style="background-image: url('assets/herobg5.png');"></div>

        <div class="overlay"></div>

        <div class="hero-content">
            <img src="assets/logojalan.gif" class="hero-logo" alt="Logo">
            <a href="http://127.0.0.1:8000/login" class="btn-login">Log In</a>
        </div>
    </div>


    <script>
        const slides = document.querySelectorAll(".hero-bg");
        let index = 0;

        function showSlide() {
            slides.forEach(s => s.classList.remove("show"));
            slides[index].classList.add("show");
            index = (index + 1) % slides.length;
        }

        showSlide();
        setInterval(showSlide, 2000);
        
        function createSnow() {
            const snow = document.createElement("div");
            snow.classList.add("snowflake");
            snow.innerHTML = "❄"; 
            snow.style.left = Math.random() * window.innerWidth + "px";

            snow.style.fontSize = (Math.random() * 15 + 15) + "px";

            const duration = Math.random() * 3 + 4;
            snow.style.animationDuration = duration + "s";

            document.body.appendChild(snow);

            setTimeout(() => {
                snow.remove();
            }, duration * 1000);
        }

        setInterval(createSnow, 150);

    </script>

</body>
</html>
