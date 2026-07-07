<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Digital Scrapbook</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        :root {
            --lavender: #E6E6FA;
            --soft-purple: #B19CD9;
            --dusty-pink: #DCAE96;
            --cream-white: #FDFBF7;
            --warm-gray: #8A8A8D;
            --deep-navy: #1B1B2F;
            --cyan-glow: #00FFFF;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.15);
            --soft-pink: #FFB6C1;
            --light-blue: #48CAE4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            -webkit-user-select: none;
            user-select: none;
        }

        body {
            background-color: var(--deep-navy);
            color: var(--cream-white);
            overflow: hidden; /* Mengunci scroll layar agar tidak bisa digeser-geser */
            background-image:
                radial-gradient(circle at 15% 50%, rgba(72, 202, 228, 0.15), transparent 30%),
                radial-gradient(circle at 85% 30%, rgba(255, 182, 193, 0.15), transparent 30%);
            background-attachment: fixed;
            height: 100vh;
            width: 100vw;
        }

        /* Ambient Background */
        #ambient-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: -1;
            pointer-events: none;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            animation: floatBlob 20s infinite alternate ease-in-out;
        }

        .blob1 { width: 400px; height: 400px; background: var(--light-blue); top: -100px; left: -100px; }
        .blob2 { width: 350px; height: 350px; background: var(--soft-pink); bottom: -100px; right: -100px; animation-delay: -5s; }

        @keyframes floatBlob {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(100px, 50px) scale(1.2); }
        }

        /* Top Navigation */
        .top-nav {
            position: fixed;
            top: 25px;
            left: 30px;
            right: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
        }

        .go-back {
            padding: 10px 25px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            color: var(--cream-white);
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .go-back:hover {
            box-shadow: 0 0 15px var(--light-blue);
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.1);
        }

        /* Indikator Halaman di Atas */
        .page-counter {
            background: rgba(0, 0, 0, 0.4);
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            border: 1px solid var(--glass-border);
            letter-spacing: 1px;
        }

        /* Book Container */
        .book-container {
            width: 100%;
            height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page {
            position: absolute;
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 5%;
            opacity: 0;
            visibility: hidden;
            pointer-events: none; /* Mencegah halaman tidak aktif menghalangi klik */
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        /* Halaman yang sedang aktif mendapat izin interaksi klik */
        .page.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        /* Scrapbook Glassmorphism Panel */
        .scrapbook-panel {
            width: 95%;
            max-width: 1100px;
            height: 80vh;
            background: rgba(28, 37, 65, 0.75);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            box-shadow: 20px 20px 40px rgba(0, 0, 0, 0.5);
            position: relative;
            padding: 40px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background-image: url('https://www.transparenttextures.com/patterns/soft-paper-texture.png');
            background-blend-mode: overlay;
        }

        /* Binder Rings Decorator */
        .binder-rings {
            position: absolute;
            left: 12px;
            top: 5%;
            height: 90%;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            z-index: 10;
        }

        .ring {
            width: 12px;
            height: 32px;
            border: 2px solid #777;
            border-radius: 50%;
            background: linear-gradient(90deg, #bbb, #fff, #444);
            box-shadow: 2px 2px 4px rgba(0,0,0,0.4);
        }

        /* Section 1: Connection & Avatar Flow */
        .timeline-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            width: 100%;
            margin-top: 5vh;
            position: relative;
        }

        .avatar {
            width: 130px;
            height: 130px;
            border-radius: 16px;
            border: 4px solid var(--cream-white);
            object-fit: cover;
            box-shadow: 0 8px 25px rgba(0,0,0,0.4);
            background: var(--warm-gray);
        }

        .connection-svg-box {
            flex-grow: 1;
            height: 100px;
            position: relative;
        }

        .animated-path {
            stroke: var(--light-blue);
            stroke-dasharray: 6;
            animation: strokeDashMove 25s linear infinite;
        }

        @keyframes strokeDashMove {
            to { stroke-dashoffset: -1000; }
        }

        .heart {
            font-size: 32px;
            color: var(--soft-pink);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -65%);
            text-shadow: 0 0 15px var(--soft-pink);
            animation: heartbeat 1.3s infinite ease-in-out;
            z-index: 5;
        }

        /* Section 2: Layout Notebook */
        .notebook-layout {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            align-items: center;
            height: 100%;
            gap: 40px;
            padding-left: 20px;
        }

        .photo-wrapper {
            background: var(--cream-white);
            padding: 15px 15px 40px 15px;
            box-shadow: 5px 15px 30px rgba(0,0,0,0.5);
            transform: rotate(-3deg);
            transition: transform 0.3s ease;
            max-width: 380px;
            justify-self: center;
        }

        .photo-wrapper:hover {
            transform: rotate(0deg) scale(1.03);
        }

        .photo-wrapper img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .text-wrapper {
            display: flex;
            flex-direction: column;
        }

        .scrolling-msg-box {
            max-height: 240px;
            overflow-y: auto;
            padding-right: 15px;
        }

        .scrolling-msg-box::-webkit-scrollbar { width: 4px; }
        .scrolling-msg-box::-webkit-scrollbar-thumb { background: var(--light-blue); border-radius: 4px; }
        .message-p { margin-bottom: 12px; line-height: 1.6; font-size: 1.05rem; color: #e0e0e0; }

        /* Section 3: Jukebox Playlist */
        .playlist-layout {
            display: grid;
            grid-template-columns: 0.9fr 1.3fr;
            width: 100%;
            height: 100%;
            gap: 20px;
            align-items: center;
        }

        .vinyl-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .vinyl-record {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, #2c2c2c 2px, #000 4px, #111 30%, #222 40%, #000 50%, #111 60%, #000 70%);
            border-radius: 50%;
            box-shadow: -10px 15px 35px rgba(0,0,0,0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .vinyl-record::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: repeating-radial-gradient(rgba(255,255,255,0.02), rgba(0,0,0,0.08) 2px, rgba(255,255,255,0.02) 4px);
        }

        .vinyl-label-center {
            width: 100px;
            height: 100px;
            background: var(--soft-pink);
            border-radius: 50%;
            border: 3px solid var(--cream-white);
            z-index: 5;
            overflow: hidden;
        }

        .vinyl-label-center img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .spinning {
            animation: spin 4s linear infinite;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        .track-list {
            max-height: 360px;
            overflow-y: auto;
            padding-right: 10px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .track-list::-webkit-scrollbar { width: 4px; }
        .track-list::-webkit-scrollbar-thumb { background: var(--soft-pink); border-radius: 4px; }

        .track-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            padding: 12px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .track-card:hover, .track-card.active-play {
            background: rgba(255, 255, 255, 0.15);
            border-color: var(--light-blue);
            transform: translateX(5px);
        }

        .track-main-details {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .track-card img {
            width: 45px;
            height: 45px;
            border-radius: 8px;
            object-fit: cover;
        }

        .track-info h4 { font-size: 0.95rem; margin-bottom: 2px; }
        .track-info p { font-size: 0.75rem; color: var(--warm-gray); }

        .action-indicator {
            color: var(--light-blue);
            font-size: 1.2rem;
            font-weight: bold;
        }

        /* Floating Controller Bottom Navigation Buttons */
        .bottom-controls {
            position: fixed;
            bottom: 35px;
            display: flex;
            gap: 20px;
            z-index: 100;
        }

        .btn-nav {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: bold;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .btn-nav:hover {
            background: var(--light-blue);
            color: var(--deep-navy);
            box-shadow: 0 0 20px var(--light-blue);
            transform: translateY(-2px);
        }

        .btn-nav:disabled {
            opacity: 0.3;
            cursor: not-allowed;
            background: rgba(255,255,255,0.05);
            color: var(--warm-gray);
            box-shadow: none;
            transform: none;
        }

        .title { font-size: 2.2rem; margin-bottom: 5px; }
        .subtitle { color: var(--light-blue); letter-spacing: 2px; font-size: 0.9rem; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div id="ambient-bg">
        <div class="blob blob1"></div>
        <div class="blob blob2"></div>
    </div>

    <div class="top-nav">
        <a href="halaman-selanjutnya" class="go-back">
            <span>&larr;</span> Back
        </a>
        <div class="page-counter" id="pageIndicator">Halaman 1 / 3</div>
    </div>

    <div class="book-container">

        <section class="page active" id="page1">
            <div class="scrapbook-panel">
                <div class="binder-rings">
                    <div class="ring"></div><div class="ring"></div><div class="ring"></div><div class="ring"></div>
                </div>
                <div style="text-align: center; margin-top: 30px;">
                    <h1 class="title">You & Me</h1>
                    <p class="subtitle">Every moment spent with you became a memory I'll always treasure.</p>
                </div>

                <div class="timeline-container">
                    <img src="{{ asset('foto/i.jpeg') }}" alt="Avatar 1" class="avatar">
                    <div class="connection-svg-box">
                        <svg width="100%" height="100%" viewBox="0 0 400 100" preserveAspectRatio="none" style="overflow: visible;">
                            <path d="M 0 50 Q 100 0, 200 50 T 400 50" fill="none" class="animated-path" stroke-width="3"/>
                        </svg>
                        <div class="heart">💙</div>
                    </div>
                    <img src="{{ asset('foto/u.jpeg') }}" alt="Avatar 2" class="avatar">
                </div>
            </div>
        </section>

        <section class="page" id="page2">
            <div class="scrapbook-panel">
                <div class="binder-rings">
                    <div class="ring"></div><div class="ring"></div><div class="ring"></div><div class="ring"></div>
                </div>
                <div class="notebook-layout">
                    <div class="photo-wrapper">
                        <img src="https://i.pinimg.com/736x/3f/7e/7d/3f7e7dbc4fbfa524f4209667ac01086d.jpg" alt="My Profile Photo">
                    </div>
                    <div class="text-wrapper">
                        <h1 class="title">Always</h1>
                        <p class="subtitle">here for you</p>
                        <div class="scrolling-msg-box">
                            <p class="message-p">Sayang, aku cuma mau kamu tau kalau aku selalu ada buat kamu.</p>
                            <p class="message-p">Tapi “selalu ada” bukan berarti aku harus selalu di samping kamu setiap waktu, selalu chat setiap detik, atau selalu menelepon berjam-jam setiap hari.</p>
                            <p class="message-p">Aku juga punya batas energi, ada saatnya aku butuh istirahat dan waktu untuk diri sendiri. Bukan karena aku ga peduli, bukan karena aku bosan, dan bukan berarti rasa sayangku berkurang.</p>
                            <p class="message-p">Buat aku, selalu ada berarti ketika kamu butuh seseorang, aku akan berusaha hadir. Saat kamu capek, punya masalah, ingin cerita, atau bahkan cuma ingin berbagi hal kecil tentang hari kamu, aku ingin jadi seseorang yang bisa kamu datangi. Mungkin aku ga selalu bisa menemani setiap saat, tapi aku tetap peduli dan tetap ingin tau tentang kamu.</p>
                            <p class="message-p">Aku tau kita ga selalu punya hari yang mudah. Kadang ada salah paham, kadang kita sibuk dengan dunia masing-masing. Tapi aku harap kamu tetap ingat kalau ada seseorang yang selalu mendukung kamu, percaya sama kamu, dan ingin melihat kamu bahagia.</p>
                            <p class="message-p">Jangan terlalu keras sama diri mu sendiri ya, sayang. Kamu sudah berusaha sejauh ini, dan aku bangga sama kamu. Tetap jadi diri mu sendiri, terus berkembang, dan jangan lupa kalau kamu ga harus menghadapi semuanya sendirian.</p>
                            <p class="message-p">Aku mungkin ga selalu ada 24 jam, tapi aku akan selalu punya tempat buat kamu.</p>
                            <p class="message-p">Always here for you, Sayangg. Love You 🤍</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="page" id="page3">
            <div class="scrapbook-panel">
                <div class="binder-rings">
                    <div class="ring"></div><div class="ring"></div><div class="ring"></div><div class="ring"></div>
                </div>
                <div class="playlist-layout">
                    <div class="vinyl-container">
                        <div class="vinyl-record" id="vinyl">
                            <div class="vinyl-label-center">
                                <img id="vinylCover" src="https://images.unsplash.com/photo-1470225620780-dba8ba36b745?q=80&w=150" alt="Label">
                            </div>
                        </div>
                    </div>
                    <div>
                        <h2 class="title" style="font-size: 2rem; margin-bottom: 15px;">Playlist Kita</h2>
                        <div class="track-list" id="playlistContainer">
                            </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <div class="bottom-controls">
        <button class="btn-nav" id="btnPrev" onclick="changePage(-1)" disabled>Sebelumnya</button>
        <button class="btn-nav" id="btnNext" onclick="changePage(1)">Selanjutnya</button>
    </div>

    <audio id="audioPlayer"></audio>

    <script>
        // --- 1. DATA TRACK AUDIO LOKAL ---
        // Silakan sesuaikan isi "src" jika file Anda ditaruh langsung tanpa folder "audio/"
        const songs = [
            { title: "About You", artist: "The 1975", src: "audio/About-You.mp3", img: "https://i.pinimg.com/control1/1200x/0b/f1/2e/0bf12e92b4bf087e6103e51053042df4.jpg" },
            { title: "Sunflower - Spider-Man:Into The Spider-Verse", artist: "Post Malone, Swae Lee", src: "audio/sunflower.mp3", img: "https://i.pinimg.com/control1/1200x/09/74/90/09749040e0241fdb5169f77611f6d07a.jpg" },
            { title: "No 1 Party Anthem", artist: "Arctic Monkeys", src: "audio/No-1-Party-Anthem.mp3", img: "https://i.pinimg.com/736x/08/c1/2e/08c12e470ed2e5ab5e9176955b1ce0e4.jpg" },
            { title: "All We Know", artist: "The Chainsmokers, Phoebe Ryan", src: "audio/All-We-Know.mp3", img: "https://i.pinimg.com/736x/2e/6e/42/2e6e42e27784ebdf924f7db6f7d5b5e2.jpg" },
            { title: "Duvet", artist: "Bôa", src: "audio/Duvet.mp3", img: "https://i.pinimg.com/1200x/84/42/38/8442380e541af03476390018970650df.jpg" },
            { title: "Blue", artist: "Yung Kai", src: "audio/blue.mp3", img: "https://i.pinimg.com/control1/1200x/e2/f6/ae/e2f6ae83772ded957cf97a8a4dc87577.jpg" },
            { title: "Double Take", artist: "Dhruv", src: "audio/double-take.mp3", img: "https://i.pinimg.com/736x/e4/30/90/e4309003c951aa9271fdc5f925ff5a8a.jpg" },
            { title: "A Thousand Years", artist: "James Arthur", src: "audio/A-Thousand-Years.mp3", img: "https://i.pinimg.com/1200x/75/c0/ab/75c0ab44f1041222d51b721850a0217a.jpg" },
            { title: "Eyes Blue x Heather", artist: "Nicotine", src: "audio/eyes-blue-x-heather.mp3", img: "https://i.pinimg.com/736x/58/a5/8c/58a58c196124e709eca301b2ab4c6643.jpg" },
            { title: "Love For You", artist: "Loveli Lori, Ovg", src: "audio/Love-For-You.mp3", img: "https://i.pinimg.com/control1/736x/d0/4b/76/d04b7635fd8285cd8ebd6d72e4d3a0f4.jpg" },
            { title: "Welcome and Goodbye", artist: "Dream, Ivory", src: "audio/welcome-and-goodbye.mp3", img: "https://i.pinimg.com/1200x/2c/e2/31/2ce23117e301d50f7daf0386584ee942.jpg" },
            { title: "All of Me", artist: "John Legend", src: "audio/All-of-Me.mp3", img: "https://i.pinimg.com/control1/736x/3f/ff/10/3fff10811cdac8dba2efdb74444e5236.jpg" },
            { title: "Love Me Not", artist: "Bird's Eye", src: "audio/Love-Me-Not.mp3", img: "https://i.pinimg.com/736x/d0/76/99/d076994da3713af797cd26d62e7e3bd0.jpg" },
            { title: "K", artist: "Cigarettes After Sex", src: "audio/K.mp3", img: "https://i.pinimg.com/736x/82/03/06/820306ad46bc659219c3f5f184e27730.jpg" },
            { title: "Sunsetz", artist: "Ciggaretes After Sex", src: "audio/Sunsetz.mp3", img: "https://i.pinimg.com/control1/736x/5d/d9/32/5dd93265cf5dfa8dd0bd5dc97c93a8a9.jpg" },
            { title: "Apocalypse", artist: "Ciggaretes After Sex", src: "audio/Apocalypse.mp3", img: "https://i.pinimg.com/736x/43/02/dc/4302dceac105bfbfdc8aa38bd661b428.jpg" },
            { title: "The Earth is a Very Small Dot", artist: "Matt Maltese", src: "audio/The-Earth-is-a-Very-Small-Dot.mp3", img: "https://i.pinimg.com/736x/40/ec/54/40ec54b66d16ff7c2651d433d1f4c60d.jpg" },
            { title: "Sanctuary", artist: "Joji", src: "audio/Sanctuary.mp3", img: "https://i.pinimg.com/control1/1200x/de/8c/da/de8cdadf1a44c9011cdd29536dda1701.jpg" },
            { title: "Strawberries Cigarettes", artist: "Troye Sivan", src: "audio/Strawberries-Cigarettes.mp3", img: "https://i.pinimg.com/control1/736x/85/3e/91/853e91949ade28257b46d2f9ba1849f9.jpg" },
            { title: "Never Mine", artist: "After Nourway", src: "audio/Never-Mine.mp3", img: "https://i.pinimg.com/736x/11/51/be/1151be9dbca466fbabbed17a85c8f1f2.jpg" },
            { title: "ILYSB", artist: "Lany", src: "audio/ILYSB.mp3", img: "https://i.pinimg.com/736x/0b/37/9f/0b379f961d54af36cc69dadb5d084c1d.jpg" },
            { title: "Ocean Eyes", artist: "Billie Eilish", src: "audio/ocean-eyes.mp3", img: "https://i.pinimg.com/736x/90/8b/86/908b862dc6d083ba1efff63be6eb7d91.jpg" },
            { title: "Hoodie", artist: "Hey Violet", src: "audio/Hoodie.mp3", img: "https://i.pinimg.com/736x/9a/52/63/9a5263ba3fcfe277c17f4d3f948fa4df.jpg" },
            { title: "Fresh Eyes", artist: "Andy Grammer", src: "audio/Fresh-Eyes.mp3", img: "https://i.pinimg.com/736x/ad/7e/61/ad7e612a846a9a898e298feef175c126.jpg" },
            { title: "My Love", artist: "Westlife", src: "audio/My-Love.mp3", img: "https://i.pinimg.com/control1/1200x/71/fe/8f/71fe8f90787f3a1fa9f4c5562d8c4b8c.jpg" },
            { title: "I've Always Loved You", artist: "Arash Buana", src: "audio/ive-always-loved-you.mp3", img: "https://i.pinimg.com/1200x/ff/e4/74/ffe47453cdf631077a354206fa283bdc.jpg" }
        ];

        let activeTrackIdx = 0;
        let isPlaying = false;
        const audioPlayer = document.getElementById('audioPlayer');
        const vinyl = document.getElementById('vinyl');
        const vinylCover = document.getElementById('vinylCover');
        const playlistContainer = document.getElementById('playlistContainer');

        // Render struktur list lagu secara dinamis
        songs.forEach((song, i) => {
            const card = document.createElement('div');
            card.className = 'track-card';
            card.id = `card-track-${i}`;
            card.setAttribute('onclick', `playSelectedTrack(${i})`);
            card.innerHTML = `
                <div class="track-main-details">
                    <img src="${song.img}" alt="cover">
                    <div class="track-info">
                        <h4>${song.title}</h4>
                        <p>${song.artist}</p>
                    </div>
                </div>
                <div class="action-indicator" id="action-ico-${i}">▶</div>
            `;
            playlistContainer.appendChild(card);
        });

        // Set up inisialisasi awal sumber lagu pertama
        audioPlayer.src = songs[activeTrackIdx].src;
        vinylCover.src = songs[activeTrackIdx].img;

        // --- 2. LOGIKA PEMUTARAN LAGU UTAMA ---
        function playSelectedTrack(index) {
            const targetCard = document.getElementById(`card-track-${index}`);
            const targetIco = document.getElementById(`action-ico-${index}`);

            // Jika mengklik lagu yang SAMA dan sedang berputar, lakukan fungsi Pause
            if (activeTrackIdx === index && isPlaying) {
                audioPlayer.pause();
                isPlaying = false;
                vinyl.classList.remove('spinning');
                targetIco.innerText = '▶';
                targetCard.classList.remove('active-play');
                return;
            }

            // Reset seluruh visual tombol lagu lain ke kondisi awal
            document.querySelectorAll('.track-card').forEach(c => c.classList.remove('active-play'));
            document.querySelectorAll('.action-indicator').forEach(ico => ico.innerText = '▶');

            // Ganti trek aktif ke lagu yang baru diklik
            activeTrackIdx = index;
            audioPlayer.src = songs[activeTrackIdx].src;
            vinylCover.src = songs[activeTrackIdx].img;

            // Berikan tanda visual aktif pada lagu terpilih
            targetCard.classList.add('active-play');
            targetIco.innerText = '⏸';

            // Jalankan audio player
            audioPlayer.play()
                .then(() => {
                    isPlaying = true;
                    vinyl.classList.add('spinning');
                })
                .catch(err => {
                    console.log("Pemutaran gagal karena izin browser atau path file salah:", err);
                    alert("Gagal memutar audio! Pastikan nama file Anda di folder benar & jalankan HTML ini menggunakan VS Code Live Server.");
                });
        }

        // Otomatis pindah ke lagu selanjutnya jika trek selesai berputar
        audioPlayer.onended = function() {
            let nextIndex = (activeTrackIdx + 1) % songs.length;
            playSelectedTrack(nextIndex);
        };

        // --- 3. SYSTEM NAVIGASI KLIK MANUAL (MENGGANTIKAN SCROLL) ---
        let currentPageIdx = 1;
        const totalPages = 3;

        function changePage(direction) {
            currentPageIdx += direction;

            // Jaga index halaman agar tetap di batas rentang 1 - 3
            if (currentPageIdx < 1) currentPageIdx = 1;
            if (currentPageIdx > totalPages) currentPageIdx = totalPages;

            // Perbarui seluruh class "active" pada elemen halaman
            for (let i = 1; i <= totalPages; i++) {
                const pageEl = document.getElementById(`page${i}`);
                if (i === currentPageIdx) {
                    pageEl.classList.add('active');
                } else {
                    pageEl.classList.remove('active');
                }
            }

            // Perbarui teks indikator navigasi di atas layar
            document.getElementById('pageIndicator').innerText = `Halaman ${currentPageIdx} / ${totalPages}`;

            // Kunci/Buka tombol navigasi bawah jika berada di ujung halaman
            document.getElementById('btnPrev').disabled = (currentPageIdx === 1);
            document.getElementById('btnNext').disabled = (currentPageIdx === totalPages);
        }

        // --- ANIMASI PARALLAX MOUSE KURSOR ---
        document.addEventListener('mousemove', (e) => {
            const horizontalForce = (e.clientX / window.innerWidth - 0.5) * 12;
            const verticalForce = (e.clientY / window.innerHeight - 0.5) * 12;

            gsap.to('.page.active .scrapbook-panel', {
                rotationY: horizontalForce,
                rotationX: -verticalForce,
                ease: 'power1.out',
                duration: 0.6
            });
        });
    </script>
</body>
</html>
