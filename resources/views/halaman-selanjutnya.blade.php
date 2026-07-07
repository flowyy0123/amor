<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terserah</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=MedievalSharp&display=swap" rel="stylesheet">

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cinzel', serif;
            overflow: hidden;
            background: #000;
        }

        .click-hint {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,0,0,0.75);
            color: white;
            font-size: 1.5rem;
            font-family: 'Cinzel', serif;
            letter-spacing: 2px;
            z-index: 9999;
            animation: fadeIn 0.5s ease;
        }

        .click-hint.hidden {
            opacity: 0;
            pointer-events: none;
            transition: 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* ==================== VIDEO BACKGROUND ==================== */
        .video-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            overflow: hidden;
        }

        .video-container video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Dark overlay untuk membuat teks terlihat */
        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2;
        }

        /* ==================== OPENING ANIMATION ==================== */
        .opening-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .opening-light {
            position: absolute;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0;
            transform: scale(0);
        }

        /* ==================== CONTENT CONTAINER ==================== */
        .content-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 60px;
            pointer-events: none;
        }

        /* ==================== TITLE STYLING ==================== */
        .title-container {
            opacity: 0;
            transform: translateY(-50px);
            margin-bottom: 80px;
        }

        .title-main {
            font-family: 'MedievalSharp', cursive;
            font-size: 4.5rem;
            font-weight: 900;
            color: #d4d4d8;
            text-shadow:
                0 0 20px rgba(255, 255, 255, 0.5),
                0 0 40px rgba(100, 150, 255, 0.3),
                0 4px 8px rgba(0, 0, 0, 0.8);
            letter-spacing: 0.15em;
            line-height: 1.2;
            text-transform: uppercase;
            max-width: 600px;
        }

        /* ==================== BUTTON STYLING ==================== */
        .chapters-container {
            display: flex;
            flex-direction: column;
            gap: 30px;
            pointer-events: auto;
        }

        .chapter-button {
            position: relative;
            padding: 18px 50px;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: #fff;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #1e3c72 100%);
            border: 2px solid #4a90e2;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 50%, calc(100% - 20px) 100%, 0 100%, 20px 50%);
            font-family: 'Cinzel', serif;
            text-transform: uppercase;
            opacity: 0;
            transform: translateX(-50px);
            box-shadow:
                0 0 20px rgba(74, 144, 226, 0.3),
                inset 0 0 20px rgba(255, 255, 255, 0.05);
            overflow: hidden;
        }

        .chapter-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
            z-index: -1;
        }

        .chapter-button:hover::before {
            left: 100%;
        }

        .chapter-button:hover {
            transform: translateX(30px);
            background: linear-gradient(135deg, #5B61B2 0%, #DEC1DB 50%, #6DA0E1 100%);
            border-color: #EEE2DF;
            box-shadow:
                0 0 30px rgba(212, 55, 110, 0.8),
                0 0 60px rgba(55, 188, 212, 0.5),
                inset 0 0 20px rgba(255, 255, 255, 0.2);
            color: #1e3c72;
        }

        .chapter-button:active {
            transform: translateX(25px);
        }

        /* ==================== PARTICLE EFFECTS ==================== */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 3;
            pointer-events: none;
        }

        .star {
            position: absolute;
            width: 2px;
            height: 2px;
            background: #fff;
            border-radius: 50%;
            opacity: 0.6;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.8);
        }

        /* ==================== LIGHT ORBS ==================== */
        .light-orb {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(100, 150, 255, 0.4) 0%, transparent 70%);
            filter: blur(60px);
            pointer-events: none;
            z-index: 3;
        }

        .light-orb-1 {
            width: 400px;
            height: 400px;
            top: -200px;
            left: 10%;
        }

        .light-orb-2 {
            width: 300px;
            height: 300px;
            bottom: -150px;
            right: 15%;
            background: radial-gradient(circle, rgba(150, 100, 255, 0.3) 0%, transparent 70%);
        }

        /* ==================== TRANSITION EFFECTS ==================== */
        .page-transition {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000;
            z-index: 200;
            opacity: 0;
            pointer-events: none;
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 768px) {
            .title-main {
                font-size: 2.5rem;
            }

            .content-container {
                padding: 30px;
            }

            .chapter-button {
                padding: 14px 35px;
                font-size: 0.95rem;
            }

            .chapters-container {
                gap: 20px;
            }
        }

        /* ==================== SPARKLE EFFECT ==================== */
        @keyframes sparkle {
            0%, 100% {
                opacity: 0;
            }
            50% {
                opacity: 1;
            }
        }

        .sparkle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: #fff;
            border-radius: 50%;
            animation: sparkle 1.5s ease-in-out infinite;
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.8);
        }
    </style>
</head>
<body>
    <div id="clickHint" class="click-hint">
        ✦ Klik di mana saja untuk memulai ✦
    </div>
    <audio id="bgAudio" loop autoplay muted>
        <source src="{{ asset('audio/menugame2.mp3') }}" type="audio/mpeg">
    </audio>
    <!-- ==================== VIDEO BACKGROUND ==================== -->
    <div class="video-container">
        <video autoplay muted loop playsinline>
            <source src="{{ asset('video/eyesanime.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="video-overlay"></div>
    </div>

    <!-- ==================== LIGHT ORBS (Background Effect) ==================== -->
    <div class="light-orb light-orb-1" id="orb1"></div>
    <div class="light-orb light-orb-2" id="orb2"></div>

    <!-- ==================== PARTICLE STARS ==================== -->
    <div class="particles" id="particlesContainer"></div>

    <!-- ==================== OPENING SCREEN ==================== -->
    <div class="opening-screen" id="openingScreen">
        <div class="opening-light" id="openingLight"></div>
    </div>

    <!-- ==================== PAGE TRANSITION ==================== -->
    <div class="page-transition" id="pageTransition"></div>

    <!-- ==================== MAIN CONTENT ==================== -->
    <div class="content-container">
        <!-- TITLE -->
        <div class="title-container" id="titleContainer">
            <h1 class="title-main">
                A THOUSAND<br>MEMORIES
            </h1>
        </div>

        <!-- CHAPTER BUTTONS -->
        <div class="chapters-container" id="chaptersContainer">
            <a href="{{ route('chapter.one') }}" class="chapter-button">
                ✦ THE FIRST CHAPTER
            </a>
            <a href="{{ route('chapter.two') }}" class="chapter-button">
                ✦ THE SECOND CHAPTER
            </a>
            <a href="{{ route('chapter.final') }}" class="chapter-button">
                ✦ THE FINAL LETTER
            </a>
        </div>
    </div>

    <script>
        const hint = document.getElementById('clickHint');
        const audio = document.getElementById('bgAudio');

        function startExperience() {
            if (!audio) return;

            audio.volume = 0.5;

            audio.play().catch(err => {
                console.log("Masih diblok browser");
            });

            hint.classList.add('hidden');

            // hapus listener biar cuma sekali
            document.removeEventListener('click', startExperience);
        }

        document.addEventListener('click', startExperience);
        // Script untuk memulai audio setelah user melakukan interaksi klik pertama
        window.addEventListener('click', () => {
            const audio = document.getElementById('bgAudio');

            audio.muted = false;
            audio.play().catch(err => {
                console.log("Autoplay diblok browser");
            });
        }, { once: true });
        // ==================== ANIMATION TIMELINE ====================

        // Registrasi GSAP plugins
        gsap.registerPlugin();

        // Timeline utama
        const masterTimeline = gsap.timeline();

        // ==================== 1. OPENING ANIMATION ====================
        // Cahaya putih muncul dari tengah dan membesar
        masterTimeline.to('#openingLight', {
            duration: 1.5,
            opacity: 1,
            scale: 3,
            ease: 'power2.out'
        }, 0);

        // Video background fade in (dengan efek gelap berkurang)
        masterTimeline.to('.video-overlay', {
            duration: 2,
            opacity: 0.5,
            ease: 'power2.inOut'
        }, 0.3);

        // Opening screen menghilang
        masterTimeline.to('#openingScreen', {
            duration: 1.5,
            opacity: 0,
            ease: 'power2.inOut',
            pointerEvents: 'none'
        }, 1.5);

        // ==================== 2. TITLE ANIMATION ====================
        // Judul muncul dengan fade + slide dari atas
        masterTimeline.to('#titleContainer', {
            duration: 1.2,
            opacity: 1,
            y: 0,
            ease: 'cubic.out'
        }, 1.8);

        // ==================== 3. BUTTON ANIMATION ====================
        // Tombol muncul satu per satu dari kiri
        const buttons = document.querySelectorAll('.chapter-button');
        buttons.forEach((button, index) => {
            masterTimeline.to(button, {
                duration: 0.8,
                opacity: 1,
                x: 0,
                ease: 'cubic.out'
            }, 2.2 + (index * 0.2));
        });

        // ==================== 4. LIGHT ORBS ANIMATION ====================
        // Cahaya bergerak perlahan di background (loop)
        gsap.to('#orb1', {
            duration: 8,
            y: 100,
            x: 50,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        gsap.to('#orb2', {
            duration: 10,
            y: -80,
            x: -60,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        // ==================== 5. PARTICLE GENERATION ====================
        function createParticles() {
            const container = document.getElementById('particlesContainer');
            const particleCount = 100;

            for (let i = 0; i < particleCount; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                const x = Math.random() * window.innerWidth;
                const y = Math.random() * window.innerHeight;
                star.style.left = x + 'px';
                star.style.top = y + 'px';
                star.style.opacity = Math.random() * 0.6 + 0.3;
                container.appendChild(star);

                // Animasi bergerak perlahan
                gsap.to(star, {
                    duration: Math.random() * 3 + 2,
                    y: Math.random() * 100 - 50,
                    x: Math.random() * 100 - 50,
                    opacity: Math.random() * 0.4 + 0.1,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut'
                });
            }
        }

        createParticles();

        // ==================== 6. HOVER BUTTON EFFECTS ====================
        buttons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                // Efek sparkle pada hover
                createSparkleEffect(this);
            });

            button.addEventListener('click', function(e) {
                e.preventDefault();

                // Transition keluar
                const href = this.getAttribute('href');

                gsap.to('#pageTransition', {
                    duration: 0.8,
                    opacity: 1,
                    ease: 'power2.inOut',
                    onComplete: () => {
                        window.location.href = href;
                    }
                });
            });
        });

        // ==================== 7. SPARKLE EFFECT FUNCTION ====================
        function createSparkleEffect(element) {
            const rect = element.getBoundingClientRect();
            const sparkles = 8;

            for (let i = 0; i < sparkles; i++) {
                const sparkle = document.createElement('div');
                sparkle.className = 'sparkle';
                sparkle.style.left = (rect.left + Math.random() * rect.width) + 'px';
                sparkle.style.top = (rect.top + Math.random() * rect.height) + 'px';
                document.body.appendChild(sparkle);

                gsap.to(sparkle, {
                    duration: 0.6,
                    opacity: 0,
                    y: -30,
                    x: (Math.random() - 0.5) * 60,
                    onComplete: () => {
                        sparkle.remove();
                    }
                });
            }
        }

        // ==================== 8. WINDOW RESIZE HANDLER ====================
        window.addEventListener('resize', () => {
            // Recreate particles on resize untuk responsive
            // Uncomment jika perlu:
            // document.getElementById('particlesContainer').innerHTML = '';
            // createParticles();
        });

        // ==================== 9. FADE IN ANIMATION ON PAGE LOAD ====================
        // Untuk efek fade in ketika halaman baru dibuka
        gsap.from('body', {
            duration: 0.5,
            opacity: 0,
            ease: 'power2.out'
        });

        console.log('✦ A Thousand Memories - Opening Animation Loaded ✦');
    </script>
</body>
</html>====
    CREATE FLOATING PARTICLES
================================= */
function createParticles(){
    const scene =
    document.querySelector(".scene");
    const amount = 45;
    for(let i = 0; i < amount; i++){
        let particle =
        document.createElement("div");
        particle.style.position =
        "absolute";
        particle.style.width =
        Math.random()*4 + "px";
        particle.style.height =
        particle.style.width;
        particle.style.background =
        "rgba(255,255,255,0.8)";
        particle.style.borderRadius =
        "50%";
        particle.style.left =
        Math.random()*100 + "%";
        particle.style.top =
        Math.random()*100 + "%";
        particle.style.opacity =
        Math.random();
        particle.style.zIndex =
        "2";
        scene.appendChild(particle);
        gsap.to(particle,{
            y:
            "-=" + (Math.random()*150+50),
            x:
            "+=" + (Math.random()*80-40),
            duration:
            Math.random()*5+5,
            repeat:-1,
            yoyo:true,
            ease:
            "sine.inOut"
        });
    }
}

/* =================================
    OPENING CINEMATIC ANIMATION
================================= */
function openingAnimation(){
    const timeline =
    gsap.timeline();

    /*
        1.
        Cahaya muncul dari tengah
    */
    timeline.to(
        ".intro-light",
        {
            opacity:1,
            scale:8,
            duration:1.8,
            ease:"power4.out"
        }
    );

    /*
        2.
        Layar hitam menghilang
    */
    timeline.to(
        ".intro",
        {
            opacity:0,
            duration:1,
            ease:"power2.out",
            onComplete(){
                document
                .querySelector(".intro")
                .remove();
            }
        }
    );

    /*
        3.
        Video berubah terang
    */
    timeline.to(
        ".bg-video",
        {
            filter:
            "brightness(1)",
            duration:2,
            ease:"power2.out"
        },
        "-=0.5"
    );

    /*
        4.
        Title muncul
    */
    timeline.from(
        "#mainTitle",
        {
            opacity:0,
            y:-80,
            duration:1.5,
            ease:"power3.out"
        }
    );

    /*
        5.
        Button muncul satu-satu
    */
    timeline.from(
        "#chapterMenu .chapter",
        {
            opacity:0,
            x:-150,
            stagger:0.25,
            duration:1,
            ease:
            "back.out(1.5)"
        },
        "-=0.8"
    );
}

/* =================================
    BUTTON HOVER EFFECT
================================= */
function buttonHover(){
    const buttons =
    document.querySelectorAll(".chapter");
    buttons.forEach(button=>{
        button.addEventListener(
        "mouseenter",
        ()=>{
            gsap.to(
            button,
            {
                x:20,
                scale:1.05,
                duration:.4,
                background:
                "linear-gradient(90deg, rgba(180,134,11,.85), rgba(37,99,235,.8))",
                boxShadow:
                "0 0 30px rgba(245,158,11,.5)",
                ease:
                "power2.out"
            });
        });

        button.addEventListener(
        "mouseleave",
        ()=>{
            gsap.to(
            button,
            {
                x:0,
                scale:1,
                duration:.4,
                background:
                "linear-gradient(90deg, rgba(17,24,39,.85), rgba(30,58,138,.75))",
                boxShadow:
                "none",
                ease:
                "power2.out"
            });
        });

        /*
            Klik tombol
            fade sebelum pindah halaman
        */
        button.addEventListener(
        "click",
        function(e){
            e.preventDefault();
            let destination =
            this.href;
            let exit =
            gsap.timeline(
            {
                onComplete(){
                    window.location.href =
                    destination;
                }
            });
            exit.to(
            ".scene",
            {
                opacity:0,
                scale:1.05,
                duration:1,
                ease:"power2.inOut"
            });
        });
    });
}

</script>
</body>
</html>
