<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ches Olshope | Landing Page</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" href="../Logo/logo.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap');

        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: 'Lato', sans-serif;
            list-style: none;
            scroll-behavior: smooth;
        }

        body {
            background-image: url('../Logo/background.png');
            backdrop-filter: blur(5px);
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            padding: 3px 20px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: #333 0px 2px 5px;
        }

        .logo {
            display: flex;
            align-items: center;
            color: white;
        }

        .logo-name {
            font-size: 24px;
            color: #333;
        }

        .logo-img {
            height: 50px;
            /* Adjust logo height as needed */
            margin-right: 10px;
        }

        .auth-links {
            display: flex;
            align-items: center;
            color: #333;
        }

        .auth-links a {
            color: #333;
            text-decoration: none;
            margin-left: 10px;
            font-size: 20px;
            transition: scale 0.3s ease;
        }

        .about-section {
            padding: 20px;
            background-color: #fff;
            margin: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .about-section p {
            margin-right: 10px;
        }

        .about-section img {
            width: 100%;
            /* Full width */
            height: 200px;
            /* Fixed height for horizontal cropping */
            object-fit: cover;
            /* Crop the image to fit */
            border-radius: 5px;
        }

        footer {
            text-align: center;
            padding: 20px;
            background-color: #333;
            color: #fff;
            position: relative;
            bottom: 0;
            width: 100%;
        }

        p {
            color: black;
        }

        .auth-links .sign-in-button {
            background-color: transparent;
            color: #333;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            border: 2px solid #333;
            margin-right: 30px;
            margin-left: 30px;
        }

        .auth-links .sign-in-button:hover {
            background-color: #333;
            color: white;
            transform: scale(1.05);
        }

        .hero {
            background-image: url('hero-image.jpg');
            /* Replace with your hero image */
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            color: #fff;
        }

        .hero p {
            font-size: 24px;
            margin-bottom: 30px;
            color: #fff;
        }

        .hero .cta-button {
            background-color: transparent;
            color: #fff;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 20px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            border: #fff 2px solid;
        }

        .hero .cta-button:hover {
            background-color: #ff66c4;
            border:  #ff66c4 2px solid;
            color: #fff;
            
        }


        footer {
            text-align: center;
            padding: 20px;
            background-color: #333;
            color: #fff;
            position: relative;
            bottom: 0;
            width: 100%;
        }

        .testimonials {
            background-color: #fff;
            padding: 20px;
            margin: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .testimonial {
            margin-bottom: 15px;
            font-style: italic;
        }

        .testimonial-author {
            font-weight: bold;
            text-align: right;
        }

        .product-slider {
            width: 100%;
            max-width: 2000px;
            border-radius: 10px;
            overflow: hidden;
        }

        .slider-container {
            position: relative;
            width: 100%;
        }

        .slides {
            display: none;
            width: 100%;
        }

        .slides img {
            width: 100%;
            /* Full width */
            height: 200px;
            /* Fixed height for horizontal cropping */
            object-fit: cover;
            /* Crop the image to fit */
            border-radius: 5px;
        }

        .fade {
            animation-name: fade;
            animation-duration: 1.5s;
        }

        @keyframes fade {
            from {
                opacity: .4
            }

            to {
                opacity: 1
            }
        }
    </style>
</head>

<body>

    <header class="navbar">
        <div class="logo">
            <img src="../Logo/logo.png" alt="Logo" class="logo-img">
            <span class="logo-name">Ches Olshope</span>
        </div>
        <nav class="auth-links">
            <a href="#about">About</a>
            <a href="../Home/home.php">Orders</a>
            <a href="../Login/login.php">
                <button class="sign-in-button">Sign In</button>
            </a>
        </nav>
    </header>

    <section class="hero">
        <div>
            <h1>Welcome to Ches Olshope</h1>
            <p>Your one-stop shop for the latest fashion trends!</p>
            <a href="../Home/home.php">
                <button class="cta-button">Shop Now</button>
            </a>
        </div>
    </section>

    <section id="about" class="about-section">
        <h1 style="text-align: center; margin-bottom: 20px;">" CREATE YOUR OWN FASHION "</h1>
        <section class="product-slider">
            <div class="slider-container">
                <div class="slides fade">
                    <img src="1.jpg" alt="Product 1">
                </div>
                <div class="slides fade">
                    <img src="2.jpg" alt="Product 2">
                </div>
                <!-- Add more slides as needed -->
            </div>
        </section>
        <h1>Our History</h1>
        <p>Che's Olshope, founded in September 2020 by Ms. Cherry Anne Lucero, began amidst the surge of online selling during the pandemic, when businesses were adapting to the growing demand for virtual marketplaces. Initially, Ms. Lucero was a reseller, collaborating with a friend from 2019 to 2020, selling a variety of mixed items sourced from Divisoria, a renowned retail and wholesale hub in the Philippines. Inspired by a Facebook post and encouraged by the affordability of quality thrifted clothes, she decided to pivot her focus and take the entrepreneurial risk of purchasing her first "ukay-ukay" bundle for Php1,500. This decision marked the official shift in her business model to selling second-hand yet well-preserved clothes online, with Facebook serving as her primary platform where she engages her customers through posts and live selling sessions, ultimately building a thriving venture despite the challenges posed by the pandemic.
        </p>
    </section>


    <section id="about" class="about-section">
        <img src="Fashion.jpg" alt="Clothing Store"> <!-- Replace with your image URL -->
        <img src="Fashion2.jpg" alt="Clothing Store"> <!-- Replace with your image URL -->
        <h1 style="text-align: center;"> BUY AND STYLE </h1>
    </section>
 

    <footer>
        <p>&copy; 2023 Clothing Store. All rights reserved.</p>
    </footer>

</body>

</html>

<script>
    let slideIndex = 0;
    showSlides();

    function showSlides() {
        let slides = document.getElementsByClassName("slides");
        for (let i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) {
            slideIndex = 1
        }
        slides[slideIndex - 1].style.display = "block";
        setTimeout(showSlides, 3000); // Change image every 3 seconds
    }
</script>