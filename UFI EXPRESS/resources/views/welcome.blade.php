@extends('layouts.app')

@section('content')
<!-- CDNs for 3D and Scroll Animations -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

<!-- Dark Mode Overrides & Layout Styles specifically for Welcome Page -->
<style>
    /* Global dark theme is now handled in style.css */
    /* Fixed 3D Canvas Background */
    #webgl-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: -1;
        pointer-events: none;
    }
    
    /* Scroll Content Sections */
    .scroll-container {
        position: relative;
        z-index: 10;
        overflow-x: hidden;
    }
    
    .section {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 0 10%;
        position: relative;
    }
    
    /* Typography */
    .hero-title { 
        font-size: clamp(3rem, 6vw, 6rem); 
        font-weight: 800; 
        line-height: 1.1; 
        margin-bottom: 1.5rem; 
        letter-spacing: -1px;
    }
    
    /* Neon Glow Effect */
    .hero-title span.neon-glow { 
        color: #fff;
        -webkit-text-fill-color: #fff; 
        background: none;
        text-shadow: 
            0 0 5px #fff,
            0 0 10px #fff,
            0 0 20px #0ea5e9,
            0 0 40px #0ea5e9,
            0 0 80px #0ea5e9,
            0 0 90px #4f46e5;
        animation: neonPulse 2s infinite alternate;
    }
    
    @keyframes neonPulse {
        0% {
            text-shadow: 
                0 0 5px #fff,
                0 0 10px #fff,
                0 0 20px #0ea5e9,
                0 0 40px #0ea5e9,
                0 0 80px #0ea5e9;
        }
        100% {
            text-shadow: 
                0 0 2px #fff,
                0 0 5px #fff,
                0 0 10px #38bdf8,
                0 0 20px #38bdf8,
                0 0 40px #38bdf8;
        }
    }

    .hero-subtitle { 
        font-size: clamp(1.2rem, 2vw, 1.5rem); 
        max-width: 600px; 
        color: #94a3b8; 
        margin-bottom: 2.5rem; 
        line-height: 1.6;
    }
    .section-title {
        font-size: clamp(2.5rem, 4vw, 4rem); 
        font-weight: 700; 
        margin-bottom: 1rem; 
        color: #fff;
        line-height: 1.1;
    }
    
    .glass-card-icon {
        font-size: 3.5rem; 
        margin-bottom: 1.5rem;
        filter: drop-shadow(0 10px 20px rgba(0,0,0,0.5));
    }
</style>

<!-- Background Canvas -->
<div id="webgl-container"></div>

<div class="scroll-container">
    <!-- Section 1: Hero -->
    <div class="section hero-section">
        <h1 class="hero-title gsap-reveal">Orchestrating the Future of<br><span class="neon-glow">Global Supply Chains</span></h1>
        <p class="hero-subtitle gsap-reveal">Experience the power of intelligent shipping, automated invoicing, and corporate fleet management within an ultra-modern logistics matrix.</p>
        <div class="flex gap-4 gsap-reveal">
            <a href="{{ route('shipments.index') }}" class="btn">Explore Shipments</a>
            <a href="{{ route('invoices.index') }}" class="btn-secondary" style="padding: 1.2rem 2.5rem; border-radius: 50px; font-size: 1.1rem;">Manage Invoices</a>
        </div>
    </div>
    
    <!-- Section 2: Shipments (Right aligned) -->
    <div class="section features-section" style="align-items: flex-end; text-align: right;">
        <div style="max-width: 500px; display: flex; flex-direction: column; align-items: flex-end;">
            <h2 class="section-title">Global Freight<br>Tracking</h2>
            <p style="color: #94a3b8; font-size: 1.2rem; margin-bottom: 2rem;">Real-time visibility across land, air, and sea. Monitor your cargo with unprecedented precision.</p>
            <div class="card" style="text-align: left;">
                <div class="glass-card-icon">📦</div>
                <h3 style="font-size: 1.75rem; color: #fff; margin-bottom: 0.5rem; font-weight: 700;">Shipments</h3>
                <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5;">Track and manage your freight shipments globally with instant status updates.</p>
                <a href="{{ route('shipments.index') }}" class="btn" style="width: 100%; text-align: center;">View Shipments</a>
            </div>
        </div>
    </div>
    
    <!-- Section 3: Invoicing (Left aligned) -->
    <div class="section billing-section" style="align-items: flex-start; text-align: left;">
        <div style="max-width: 500px;">
            <h2 class="section-title">Automated<br>Invoicing</h2>
            <p style="color: #94a3b8; font-size: 1.2rem; margin-bottom: 2rem;">Seamless billing cycles, automated generation, and instant payment tracking designed for scale.</p>
            <div class="card">
                <div class="glass-card-icon">📄</div>
                <h3 style="font-size: 1.75rem; color: #fff; margin-bottom: 0.5rem; font-weight: 700;">Invoices</h3>
                <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5;">Automated billing and seamless invoice tracking for all your corporate clients.</p>
                <a href="{{ route('invoices.index') }}" class="btn" style="width: 100%; text-align: center;">Manage Invoices</a>
            </div>
        </div>
    </div>
    
    <!-- Section 4: Companies (Center aligned) -->
    <div class="section partners-section" style="align-items: center; text-align: center;">
        <h2 class="section-title">Powerful<br>Partnerships</h2>
        <p style="color: #94a3b8; font-size: 1.2rem; margin-bottom: 3rem; max-width: 600px;">Connect with global carriers and manage your corporate network effortlessly.</p>
        <div class="card" style="text-align: left; max-width: 500px; width: 100%;">
            <div class="glass-card-icon" style="text-align: center;">🏢</div>
            <h3 style="font-size: 1.75rem; color: #fff; margin-bottom: 0.5rem; font-weight: 700; text-align: center;">Companies</h3>
            <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5; text-align: center;">Manage partners, clients, and corporate data in one unified dashboard.</p>
            <a href="{{ route('companies.index') }}" class="btn-secondary" style="width: 100%; text-align: center; border-radius: 50px;">View Companies</a>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Register GSAP ScrollTrigger
        gsap.registerPlugin(ScrollTrigger);

        // Text Reveals for Hero Section
        gsap.from(".gsap-reveal", {
            y: 30,
            opacity: 0,
            duration: 1.2,
            stagger: 0.2,
            ease: "power3.out",
            delay: 0.2
        });
        
        // Card Reveals on Scroll
        gsap.utils.toArray('.card').forEach(card => {
            gsap.from(card, {
                scrollTrigger: {
                    trigger: card,
                    start: "top 85%", // Trigger when top of card hits 85% of viewport
                    toggleActions: "play none none reverse"
                },
                y: 80,
                opacity: 0,
                duration: 1.2,
                ease: "power3.out"
            });
        });

        // ==========================================
        // THREE.JS SCENE SETUP
        // ==========================================
        const container = document.getElementById('webgl-container');
        const scene = new THREE.Scene();
        
        // Add subtle fog for depth feeling
        scene.fog = new THREE.FogExp2(0x050505, 0.03);

        const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
        
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2)); // optimize for high DPI
        container.appendChild(renderer.domElement);

        // Core Object - Abstract Icosahedron to represent a logistics "Node"
        const geometry = new THREE.IcosahedronGeometry(2, 2);
        
        // Glowing Wireframe Material
        const material = new THREE.MeshBasicMaterial({ 
            color: 0x0ea5e9, 
            wireframe: true,
            transparent: true,
            opacity: 0.25
        });
        const sphere = new THREE.Mesh(geometry, material);
        
        // Inner Points Material for a data-particle effect
        const pointsMaterial = new THREE.PointsMaterial({
            color: 0x4f46e5,
            size: 0.05,
            transparent: true,
            opacity: 0.8,
            blending: THREE.AdditiveBlending
        });
        const points = new THREE.Points(geometry, pointsMaterial);
        
        // Group them for easier manipulation
        const objectGroup = new THREE.Group();
        objectGroup.add(sphere);
        objectGroup.add(points);
        scene.add(objectGroup);

        // Initial Positioning (Hero Section)
        // Position it to the right so text on the left is clear
        camera.position.z = 6;
        objectGroup.position.set(2.5, 0, 0);

        // Background Star/Data Particles for depth
        const particlesGeometry = new THREE.BufferGeometry();
        const particlesCount = 1000;
        const posArray = new Float32Array(particlesCount * 3);
        
        for(let i = 0; i < particlesCount * 3; i++) {
            // Spread across a wide area
            posArray[i * 3] = (Math.random() - 0.5) * 30; // x
            posArray[i * 3 + 1] = (Math.random() - 0.5) * 30; // y
            posArray[i * 3 + 2] = (Math.random() - 0.5) * 30 - 10; // z (push back)
        }
        particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
        const bgParticlesMat = new THREE.PointsMaterial({
            size: 0.03,
            color: 0x38bdf8,
            transparent: true,
            opacity: 0.4,
            blending: THREE.AdditiveBlending
        });
        const bgParticles = new THREE.Points(particlesGeometry, bgParticlesMat);
        scene.add(bgParticles);

        // Handle Window Resize
        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });

        // Continuous Animation Loop (Runs independent of scroll)
        const clock = new THREE.Clock();
        function animate() {
            requestAnimationFrame(animate);
            const elapsedTime = clock.getElapsedTime();
            
            // Subtle constant rotation of the node
            objectGroup.rotation.y += 0.003;
            objectGroup.rotation.x += 0.002;
            
            // Make the background particles slowly drift
            bgParticles.rotation.y = elapsedTime * 0.02;
            bgParticles.rotation.x = elapsedTime * 0.01;
            
            // Add a gentle hover effect to the main object
            objectGroup.position.y += Math.sin(elapsedTime * 2) * 0.005;

            renderer.render(scene, camera);
        }
        animate();

        // ==========================================
        // GSAP SCROLL-DRIVEN 3D ANIMATIONS
        // ==========================================
        
        // Ensure the scene matches initial state on reload
        ScrollTrigger.refresh();

        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: ".scroll-container",
                start: "top top",
                end: "bottom bottom",
                scrub: 1.5 // smooth scrubbing (1.5 seconds to catch up)
            }
        });

        // The timeline maps from scroll progress 0% to 100%
        // We have 4 sections, meaning 3 transitions.
        
        // Transition 1: Hero -> Shipments (Section 1 to 2)
        // User scrolls down: Object moves to the left side, rotates dramatically, scales down slightly
        tl.to(objectGroup.position, { 
            x: -2.5, 
            y: 0, 
            z: 1, 
            ease: "power2.inOut" 
        }, 0)
        .to(objectGroup.rotation, { 
            x: Math.PI / 4, 
            z: Math.PI / 6, 
            ease: "power2.inOut" 
        }, 0);
          
        // Transition 2: Shipments -> Invoices (Section 2 to 3)
        // User scrolls down: Object moves to the right side, scales down further
        tl.to(objectGroup.position, { 
            x: 2.5, 
            y: -1, 
            z: -1, 
            ease: "power2.inOut" 
        }, 1)
        .to(objectGroup.rotation, { 
            x: -Math.PI / 4, 
            z: -Math.PI / 8, 
            ease: "power2.inOut" 
        }, 1);
          
        // Transition 3: Invoices -> Companies (Section 3 to 4)
        // User scrolls down: Object moves to center, pushes back, scales up massive behind the card
        tl.to(objectGroup.position, { 
            x: 0, 
            y: 1.5, 
            z: 2, 
            ease: "power2.inOut" 
        }, 2)
        .to(objectGroup.rotation, { 
            x: 0, 
            y: Math.PI * 2, // Full spin
            z: 0, 
            ease: "power2.inOut" 
        }, 2);
    });
</script>
@endsection
