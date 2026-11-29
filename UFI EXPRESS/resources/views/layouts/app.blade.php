<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UFI Express Logistics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Extreme Animated 3D Background Shapes -->
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>
    <div class="bg-shape shape-3"></div>

    <nav class="navbar">
        <div class="container">
            <a href="/" class="navbar-brand">UFI EXPRESS</a>
            <div class="nav-links">
                <a href="{{ route('shipments.index') }}">Shipments</a>
                <a href="{{ route('invoices.index') }}">Invoices</a>
                <a href="{{ route('companies.index') }}">Companies</a>
                <a href="{{ route('rates.index') }}">Rates</a>
            </div>
        </div>
    </nav>

    <main class="main-content container">
        @yield('content')
    </main>

    @stack('scripts')
    
    <!-- Floating Background Particles Container -->
    <div id="particles-container"></div>
    <style>
        #particles-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }
        .particle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.7;
            animation: float-particle linear infinite;
        }
        @keyframes float-particle {
            0% { transform: translateY(0) translateX(0) scale(1); opacity: 0; }
            10% { opacity: 0.8; }
            50% { transform: translateY(-50vh) translateX(20px) scale(1.5); }
            90% { opacity: 0.8; }
            100% { transform: translateY(-100vh) translateX(-20px) scale(0.5); opacity: 0; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Generate Floating Particles
            const colors = ['#0ea5e9', '#38bdf8', '#4f46e5', '#818cf8', '#6366f1'];
            const container = document.getElementById('particles-container');
            const particleCount = 50; // Number of floating dots

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                // Make particles tiny and subtle
                const size = Math.random() * 3 + 2; // 2px to 5px
                const color = colors[Math.floor(Math.random() * colors.length)];
                const left = Math.random() * 100; // 0 to 100 vw
                const duration = Math.random() * 60 + 30; // 30s to 90s (much slower)
                const delay = Math.random() * -60; // Start immediately at random points
                const top = Math.random() * 100 + 100; // Start below the screen
                
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.background = color;
                particle.style.left = `${left}vw`;
                particle.style.top = `${top}vh`;
                particle.style.animationDuration = `${duration}s`;
                particle.style.animationDelay = `${delay}s`;
                particle.style.boxShadow = `0 0 ${size}px ${color}`; // Add a tiny glow to each particle
                
                container.appendChild(particle);
            }

            // ONLY apply extreme tilt to cards marked with .tiltable so forms/tables remain usable
            const tiltableCards = document.querySelectorAll('.card.tiltable');

            tiltableCards.forEach(card => {
                card.addEventListener('mousemove', e => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    // Set CSS variables for glow effect
                    card.style.setProperty('--mouse-x', `${x}px`);
                    card.style.setProperty('--mouse-y', `${y}px`);
                    
                    // Calculate EXTREME 3D tilt
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    const rotateX = ((y - centerY) / centerY) * -25; // Max 25 deg tilt
                    const rotateY = ((x - centerX) / centerX) * 25;
                    
                    card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.05)`;
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'rotateX(0) rotateY(0) scale(1)';
                });
            });
            
            // Highlight active nav link
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-links a');
            navLinks.forEach(link => {
                if(link.getAttribute('href').includes(currentPath) && currentPath !== '/') {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
