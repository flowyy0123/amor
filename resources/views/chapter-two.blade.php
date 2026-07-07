<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chapter Two - Your Memories</title>

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <style>
        :root {
            --primary-glow: rgba(147, 197, 253, 0.5); /* Soft Blue Glow */
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0c4a6e 100%);
            color: #f8fafc;
            overflow-x: hidden;
            min-height: 100vh;
            cursor: default;
        }

        .font-cinzel { font-family: 'Cinzel', serif; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #3b82f6; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #60a5fa; }

        /* Glassmorphism Utilities */
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        /* Cinematic Text Glow */
        .text-glow {
            text-shadow: 0 0 20px rgba(147, 197, 253, 0.6), 0 0 40px rgba(147, 197, 253, 0.3);
        }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }

        /* Masonry Grid Fixes */
        .masonry-item {
            break-inside: avoid;
            margin-bottom: 1.5rem;
        }

        /* Image Hover Effects */
        .memory-card img {
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1), filter 0.5s ease;
        }
        .memory-card:hover img {
            transform: scale(1.05);
            filter: brightness(1.1);
        }
        .memory-card::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            box-shadow: 0 0 0 0 transparent;
            transition: box-shadow 0.5s ease;
            pointer-events: none;
        }
        .memory-card:hover::after {
            box-shadow: 0 0 25px var(--primary-glow) inset;
        }

        /* Particle System Setup */
        #particles-container {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 0;
        }
        .particle {
            position: absolute;
            border-radius: 50%;
            background: white;
            opacity: 0;
            pointer-events: none;
        }

        /* Cursor Sparkle */
        .cursor-sparkle {
            position: absolute;
            width: 4px; height: 4px;
            background: #93c5fd;
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            box-shadow: 0 0 10px #93c5fd, 0 0 20px #bfdbfe;
        }

        /* Soundwave Animation */
        @keyframes soundwave {
            0%, 100% { height: 4px; }
            50% { height: 16px; }
        }
        .bar { width: 3px; background: #93c5fd; border-radius: 2px; transition: height 0.2s ease; }
        .playing .bar { animation: soundwave 1s ease-in-out infinite; }
        .playing .bar:nth-child(1) { animation-delay: 0.1s; }
        .playing .bar:nth-child(2) { animation-delay: 0.3s; }
        .playing .bar:nth-child(3) { animation-delay: 0.0s; }
        .playing .bar:nth-child(4) { animation-delay: 0.2s; }
    </style>
</head>
<body class="relative antialiased selection:bg-blue-500 selection:text-white">

    <div id="particles-container"></div>

    <div id="intro-overlay" class="fixed inset-0 bg-[#0f172a] z-[100] flex flex-col items-center justify-center">
        <div class="w-16 h-16 border-t-2 border-r-2 border-blue-400 rounded-full animate-spin mb-4" id="intro-spinner"></div>
        <p class="font-cinzel tracking-[0.3em] text-blue-200 text-sm uppercase opacity-0" id="intro-text">Recalling Memories...</p>
    </div>

    <a href="{{ url('chapter-one') }}" class="fixed top-6 left-6 z-50 glass px-5 py-2.5 rounded-full flex items-center gap-3 hover:bg-white/10 transition-all duration-300 group opacity-0 init-hidden">
        <i class="fa-solid fa-arrow-left text-blue-300 group-hover:-translate-x-1 transition-transform"></i>
        <span class="text-sm font-medium tracking-wide">Back Chapter One</span>
    </a>

    <div class="fixed bottom-6 right-6 z-50 glass p-4 rounded-2xl flex items-center gap-4 hover:shadow-[0_0_20px_rgba(59,130,246,0.3)] transition-all duration-300 animate-float opacity-0 init-hidden" id="music-player">
        <button id="play-pause-btn" class="w-10 h-10 rounded-full bg-blue-500/20 text-blue-300 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-colors border border-blue-400/30">
            <i class="fa-solid fa-play"></i>
        </button>
        <div class="flex flex-col">
            <span class="text-xs font-medium tracking-wider text-blue-100">Sunflower</span>
            <div class="flex items-end gap-1 h-4 mt-1" id="soundwave">
                <div class="bar h-1"></div><div class="bar h-1"></div><div class="bar h-1"></div><div class="bar h-1"></div>
            </div>
        </div>
        <audio id="bg-audio" src="{{ asset('audio/sunflower.mp3') }}" loop></audio>
    </div>

    <main class="relative z-10 px-6 py-24 max-w-7xl mx-auto">

        <header class="text-center mb-24 opacity-0 init-hidden" id="hero-section">
            <h1 class="font-cinzel text-5xl md:text-7xl font-semibold mb-6 text-glow tracking-wide text-white">
                Golden Memories
            </h1>
            <p class="text-blue-200/80 max-w-2xl mx-auto text-sm md:text-base font-light tracking-wide leading-relaxed">
                "Di balik setiap foto, ada senyuman, cerita, dan kebahagiaan yang pernah kita ciptakan bersama. <br> Terima kasih sudah menjadi bagian dari semuanya."
            </p>
        </header>

        <div class="columns-1 sm:columns-2 lg:columns-3 gap-6 space-y-6" id="gallery-grid">

            <div class="masonry-item memory-card glass rounded-2xl p-2 relative overflow-hidden cursor-pointer group opacity-0" onclick="openLightbox('{{ asset('foto/photo1.jpeg') }}', 'The day everything started.')">
                <div class="overflow-hidden rounded-xl">
                    <img src="{{ asset('foto/photo1.jpeg') }}" alt="Memory 1" class="w-full h-auto object-cover">
                </div>
                <div class="absolute bottom-0 left-0 w-full p-4 bg-gradient-to-t from-black/80 to-transparent translate-y-full group-hover:translate-y-0 transition-transform duration-300 rounded-b-2xl">
                    <p class="text-sm font-medium text-blue-100">The day everything started. 02-Oktober-2025</p>
                </div>
            </div>

            <div class="masonry-item memory-card glass rounded-2xl p-2 relative overflow-hidden cursor-pointer group opacity-0" onclick="openLightbox('{{ asset('foto/photo2.jpeg') }}', 'Beautiful day together.')">
                <div class="overflow-hidden rounded-xl">
                    <img src="{{ asset('foto/photo2.jpeg') }}" alt="Memory 2" class="w-full aspect-[3/4] object-cover">
                </div>
                <div class="absolute bottom-0 left-0 w-full p-4 bg-gradient-to-t from-black/80 to-transparent translate-y-full group-hover:translate-y-0 transition-transform duration-300 rounded-b-2xl">
                    <p class="text-sm font-medium text-blue-100">Beautiful day together. 24-Mei-2026</p>
                </div>
            </div>

            <div class="masonry-item memory-card glass rounded-2xl p-2 relative overflow-hidden cursor-pointer group opacity-0" onclick="openLightbox('{{ asset('foto/photo3.jpeg') }}', 'One of my favorite moments.')">
                <div class="overflow-hidden rounded-xl">
                    <img src="{{ asset('foto/photo3.jpeg') }}" alt="Memory 3" class="w-full h-auto object-cover">
                </div>
                <div class="absolute bottom-0 left-0 w-full p-4 bg-gradient-to-t from-black/80 to-transparent translate-y-full group-hover:translate-y-0 transition-transform duration-300 rounded-b-2xl">
                    <p class="text-sm font-medium text-blue-100">One of my favorite moments. 2026</p>
                </div>
            </div>

            <div class="masonry-item memory-card glass rounded-2xl p-2 relative overflow-hidden cursor-pointer group opacity-0" onclick="openLightbox('{{ asset('foto/photo4.jpeg') }}', 'Just you and me.')">
                <div class="overflow-hidden rounded-xl">
                    <img src="{{ asset('foto/photo4.jpeg') }}" alt="Memory 4" class="w-full h-auto object-cover">
                </div>
                <div class="absolute bottom-0 left-0 w-full p-4 bg-gradient-to-t from-black/80 to-transparent translate-y-full group-hover:translate-y-0 transition-transform duration-300 rounded-b-2xl">
                    <p class="text-sm font-medium text-blue-100">Just you and me. 2025</p>
                </div>
            </div>

        </div>

        <div class="mt-32 flex justify-center opacity-0 init-hidden" id="footer-nav">
            <a href="{{ url('halaman-selanjutnya') }}" class="glass px-10 py-4 rounded-full text-white font-cinzel font-medium tracking-widest uppercase hover:bg-blue-600/30 hover:border-blue-400 hover:shadow-[0_0_30px_rgba(59,130,246,0.5)] transition-all duration-500 relative overflow-hidden group">
                <span class="relative z-10">Back Menu</span>
                <div class="absolute inset-0 bg-blue-500/20 translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
            </a>
        </div>
    </main>

    <div id="lightbox" class="fixed inset-0 z-[200] bg-black/90 backdrop-blur-md hidden items-center justify-center flex-col opacity-0 transition-opacity duration-500">
        <button onclick="closeLightbox()" class="absolute top-8 right-8 text-white/50 hover:text-white hover:rotate-90 transition-all duration-300">
            <i class="fa-solid fa-xmark text-3xl"></i>
        </button>
        <img id="lightbox-img" src="" alt="Expanded Memory" class="max-w-[90%] max-h-[80vh] object-contain rounded-xl shadow-2xl border border-white/10 scale-90 transition-transform duration-500">
        <p id="lightbox-caption" class="mt-6 text-blue-200 font-cinzel text-lg tracking-wide opacity-0 transform translate-y-4 transition-all duration-500 delay-200"></p>
    </div>

    <script>
        // --- 1. Opening Cinematic Animation ---
        window.addEventListener('load', () => {
            const tl = gsap.timeline();

            // Spinner & Text appear
            tl.to("#intro-spinner", { opacity: 0, duration: 0.5, delay: 0.5 })
              .to("#intro-text", { opacity: 1, duration: 1, ease: "power2.inOut" })
              .to("#intro-text", { opacity: 0, duration: 1, delay: 0.5 })
              // Overlay fades out
              .to("#intro-overlay", { opacity: 0, duration: 1.5, ease: "power2.inOut", onComplete: () => {
                  document.getElementById('intro-overlay').style.display = 'none';
              }})
              // UI Elements Fade In
              .to(".init-hidden", { opacity: 1, duration: 1, stagger: 0.2, ease: "power2.out" }, "-=0.5")
              // Gallery Stagger In
              .to(".memory-card", {
                  opacity: 1,
                  y: -20,
                  duration: 0.8,
                  stagger: 0.15,
                  ease: "back.out(1.7)"
              }, "-=0.5");
        });

        // --- 2. Ambient Floating Particles ---
        const container = document.getElementById('particles-container');
        for (let i = 0; i < 40; i++) {
            createParticle();
        }

        function createParticle() {
            const el = document.createElement('div');
            el.classList.add('particle');
            // Random styling (dots and occasional tiny hearts)
            const isHeart = Math.random() > 0.8;
            if(isHeart) {
                el.innerHTML = '<i class="fa-solid fa-heart text-blue-300"></i>';
                el.style.background = 'transparent';
                el.style.fontSize = Math.random() * 10 + 6 + 'px';
            } else {
                const size = Math.random() * 3 + 1;
                el.style.width = size + 'px';
                el.style.height = size + 'px';
                el.style.boxShadow = '0 0 10px #93c5fd';
            }

            el.style.left = Math.random() * 100 + 'vw';
            el.style.top = Math.random() * 100 + 'vh';
            container.appendChild(el);

            animateParticle(el);
        }

        function animateParticle(el) {
            gsap.to(el, {
                y: `-=${Math.random() * 100 + 50}`,
                x: `+=${(Math.random() - 0.5) * 50}`,
                opacity: Math.random() * 0.5 + 0.1,
                duration: Math.random() * 10 + 10,
                ease: "none",
                onComplete: () => {
                    el.style.top = '110vh'; // reset to bottom
                    el.style.left = Math.random() * 100 + 'vw';
                    animateParticle(el);
                }
            });
        }

        // --- 3. Cursor Sparkle Effect ---
        let throttleTimer;
        document.addEventListener('mousemove', (e) => {
            if (throttleTimer) return;
            throttleTimer = setTimeout(() => {
                const sparkle = document.createElement('div');
                sparkle.className = 'cursor-sparkle';
                sparkle.style.left = e.pageX + 'px';
                sparkle.style.top = e.pageY + 'px';
                document.body.appendChild(sparkle);

                gsap.to(sparkle, {
                    y: "+=20",
                    opacity: 0,
                    scale: 0,
                    duration: 1,
                    onComplete: () => sparkle.remove()
                });
                throttleTimer = null;
            }, 50); // limit creation rate
        });

        // --- 4. Music Player Logic ---
        const audio = document.getElementById('bg-audio');
        const playBtn = document.getElementById('play-pause-btn');
        const icon = playBtn.querySelector('i');
        const soundwave = document.getElementById('soundwave');
        let isPlaying = false;

        playBtn.addEventListener('click', () => {
            if (isPlaying) {
                audio.pause();
                icon.classList.remove('fa-pause');
                icon.classList.add('fa-play');
                soundwave.classList.remove('playing');
            } else {
                audio.play().catch(e => console.log("Audio play prevented by browser"));
                icon.classList.remove('fa-play');
                icon.classList.add('fa-pause');
                soundwave.classList.add('playing');
            }
            isPlaying = !isPlaying;
        });

        // --- 5. Lightbox Interactions ---
        const lightbox = document.getElementById('lightbox');
        const lbImg = document.getElementById('lightbox-img');
        const lbCap = document.getElementById('lightbox-caption');

        function openLightbox(src, caption) {
            lbImg.src = src;
            lbCap.innerText = caption;

            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');

            // Allow CSS transition to catch up
            setTimeout(() => {
                lightbox.classList.remove('opacity-0');
                lbImg.classList.remove('scale-90');
                lbImg.classList.add('scale-100');
                lbCap.classList.remove('opacity-0', 'translate-y-4');
            }, 50);
        }

        function closeLightbox() {
            lightbox.classList.add('opacity-0');
            lbImg.classList.remove('scale-100');
            lbImg.classList.add('scale-90');
            lbCap.classList.add('opacity-0', 'translate-y-4');

            setTimeout(() => {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
            }, 500); // match duration
        }

        // Close lightbox on clicking outside image
        lightbox.addEventListener('click', (e) => {
            if(e.target === lightbox) closeLightbox();
        });
    </script>
</body>
</html>
