<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    <link rel="stylesheet" href="{asset('css/style.css')}">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }
        a {
            text-decoration: none;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            color: white;
            padding: 60px 20px;
            text-align: center;
            position: relative;
        }
        header h1 {
            font-size: 2.8rem;
            margin: 0;
        }
        header p {
            font-size: 1.3rem;
            margin-top: 10px;
        }
        nav {
            margin-top: 25px;
        }
        nav ul {
            list-style: none;
            padding: 0;
        }
        nav ul li {
            display: inline-block;
            margin: 0 15px;
        }
        nav ul li a {
            text-decoration: none;
            color: white;
            font-size: 1rem;
            font-weight: bold;
            transition: color 0.3s ease;
        }
        nav ul li a:hover {
            color: #ffd700;
        }
        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            overflow: hidden;
            margin: 20px auto 10px;
            border: 5px solid white;
        }
        .profile-image img {
            width: 100%;
            height: auto;
        }

        /* Section About */
        #about {
            background-color: #f9f9f9;
            padding: 40px 20px;
            text-align: center;
        }
        #about h2 {
            font-size: 2rem;
            margin-bottom: 20px;
        }
        #about p {
            font-size: 1.1rem;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <!-- Foto Profil -->
            <div class="profile-image">
                    <div class="profile-image">
    <img src="{{ asset('aset/poto.jpg') }}" alt="Foto Profil">
</div>

            </div>
            <h1>Muhamad Nurardiansyah</h1>
            <p>Mahasiswa Teknik Informatika</p>
            <!-- Navigasi -->
            <nav>
                <ul>
                    <li><a href="#about">About Me</a></li>
                    <li><a href="#skills">Skills</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Section About -->
    <section id="about">
        <div class="container">
            <h2>About Me</h2>
            <p>
                Halo! Saya iyan seorang mahasiswa yang sedang mempelajari dan mengembangkan website.
                Saat ini, saya mendalami HTML, CSS, dan JavaScript, dengan tujuan menjadi web developer.
            </p>
        </div>
    </section>

    <!-- Section Skills -->
<section id="skills">
    <div class="container">
        <h2>Skills</h2>
        <div class="logos-container">
            <!-- Logo HTML - Dapat diklik dan menuju ke halaman HTML -->
            <div class="logo">
                <a href="html.html">
                    <img src="aset/html-logo.png" alt="HTML Logo">
                    <p>HTML</p>
                </a>
            </div>
            <!-- Logo CSS - Dapat diklik dan menuju ke halaman CSS -->
            <div class="logo">
                <a href="css.html">
                    <img src="aset/css-logo.png" alt="CSS Logo">
                    <p>CSS</p>
                </a>
            </div>
            <!-- Logo JavaScript - Dapat diklik dan menuju ke halaman JavaScript -->
            <div class="logo">
                <a href="js.html">
                    <img src="aset/js-logo.png" alt="JavaScript Logo">
                    <p>JavaScript</p>
                </a>
            </div>
        </div>
    </div>
</section>


   <!-- Section Contact -->
<section id="contact">
    <div class="container">
        <h2>Contact</h2>
        <form id="contactForm">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Gmail:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </div>
</section>


    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2025 Muhamad Nurardiansyah. </p>
        </div>
    </footer>
    <script src="script.js"></script>
</body>
</html>
