<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Afsan Ideal</title>

    <!-- Favicon -->
    <link rel="icon" type="favicon/png" href="/images/favicon.png"/>

    {{-- Font Modern --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Fade In Up Animation */
        .fade-in-up {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.7s forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* NAV ACTIVE STYLE */
        .nav-active {
            color: #256C42 !important;
            font-weight: 700 !important;
            border-bottom: 3px solid #256C42;
            padding-bottom: 6px;
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-gray-100">

    {{-- NAVBAR --}}
    <nav id="navbar"
        class="fixed top-0 left-0 w-full z-50 transition-all duration-300 backdrop-blur bg-white/70 shadow">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            {{-- Logo --}}
            <div class="flex items-center gap-3">
            <img src="/images/favicon.png" alt="Logo AFSAN" class="h-10 w-auto rounded-md">
            <h1 class="text-2xl font-extrabold text-[#2E7D4F]">AFSAN Ideal</h1>
        </div>

            {{-- Menu --}}
            <div class="hidden md:flex gap-10 text-lg font-semibold">
                <a href="/" class="nav-link text-[#2E7D4F]">Home</a>
                <a href="#features" class="nav-link text-[#2E7D4F]">Fitur</a>
                <a href="#kontak" class="nav-link text-[#2E7D4F]">Kontak</a>
            </div>

            {{-- Login --}}
            <a href="/login"
                class="bg-[#2E7D4F] text-white px-5 py-2 rounded-full hover:bg-[#256C42] shadow-md transition">
                Login
            </a>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="pt-28">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-[#256C42] text-white text-center py-6 mt-20">
        <p class="font-semibold text-lg">© 2025 AFSAN Ideal</p>
        <p class="opacity-75 text-sm">Sehat itu mudah, Dimulai dari langkah kecil.</p>
    </footer>

    {{-- SCRIPT ACTIVE NAVBAR --}}
    <script>
        const navbar = document.getElementById('navbar');
        const sections = document.querySelectorAll("section");
        const navLinks = document.querySelectorAll(".nav-link");

        // Navbar solid saat scroll
        window.addEventListener("scroll", () => {
            if (window.scrollY > 20) {
                navbar.classList.add("bg-white", "shadow-lg");
            } else {
                navbar.classList.remove("bg-white", "shadow-lg");
            }
        });

        // Highlight menu aktif
        const options = { threshold: 0.6 };
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    navLinks.forEach(link => link.classList.remove("nav-active"));
                    const activeLink = document.querySelector(`a[href="#${entry.target.id}"]`);
                    if (activeLink) activeLink.classList.add("nav-active");
                }
            });
        }, options);

        sections.forEach(section => observer.observe(section));
    </script>

</body>

</html>
