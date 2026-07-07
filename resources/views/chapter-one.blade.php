<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The First Chapter</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Inter:wght@300;400;500;600&family=MedievalSharp&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Custom Scrollbar untuk kontainer chat */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(217, 70, 239, 0.3);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(217, 70, 239, 0.6);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f0c20 0%, #15102a 40%, #1a103c 100%);
            color: #f3f4f6;
            overflow-x: hidden;
            position: relative;
            min-height: 100vh;
        }

        /* ==================== OPENING TRANSITION ==================== */
        .opening-black {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #0b071e;
            z-index: 9999;
            opacity: 1;
        }

        /* ==================== MAIN LAYOUT ==================== */
        .chapter-layout {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            max-width: 1300px;
            margin: 0 auto;
            padding: 140px 40px 60px 40px;
            position: relative;
            z-index: 10;
            min-height: 100vh;
            gap: 60px;
        }

        .left-side {
            width: 45%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .right-side {
            width: 45%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* ==================== HEADER - DATE TITLE ==================== */
        .date-title {
            position: absolute;
            top: 40px;
            left: 50%;
            font-family: 'MedievalSharp', cursive;
            font-size: 2.8rem;
            color: #f472b6;
            letter-spacing: 0.15em;
            text-align: center;
            text-shadow:
                0 0 20px rgba(244, 114, 182, 0.6),
                0 0 40px rgba(217, 70, 239, 0.3);
            opacity: 0;
            transform: translateX(-50%) scale(0.9);
            font-weight: 900;
            z-index: 20;
        }

        @keyframes neon-glow {
            0%, 100% { text-shadow: 0 0 20px rgba(244, 114, 182, 0.6), 0 0 40px rgba(217, 70, 239, 0.3); color: #f472b6; }
            50% { text-shadow: 0 0 35px rgba(244, 114, 182, 0.9), 0 0 70px rgba(217, 70, 239, 0.5); color: #fae8ff; }
        }

        .date-title.active {
            animation: neon-glow 3s ease-in-out infinite;
        }

        /* ==================== IG PHOTOS (LEFT SIDE) ==================== */
        .photos-container {
            position: relative;
            width: 100%;
            max-width: 400px;
            height: 460px;
            margin-bottom: 30px;
        }

        .ig-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            width: 290px;
            position: absolute;
            opacity: 0;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), z-index 0.3s;
        }

        .ig-card:hover {
            transform: scale(1.05) rotate(0deg) !important;
            z-index: 10 !important;
        }

        /* Perbaikan sintaks posisi & typo dari kode asal */
        .photo-1 {
            top: 0;
            left: 10px;
            z-index: 1;
        }

        .photo-2 {
            top: 50px;
            left: 100px;
            z-index: 2;
        }

        .ig-header {
            padding: 10px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            border-bottom: 1px solid #f3f4f6;
        }

        .ig-user { display: flex; align-items: center; gap: 10px; }
        .ig-user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            overflow: hidden;
            background: #e5e7eb;
            border: 1.5px solid #ec4899;
        }

        .ig-user-name { font-size: 0.85rem; font-weight: 600; color: #1f2937; font-family: 'Inter', sans-serif; }
        .ig-menu-dots { color: #9ca3af; cursor: pointer; }

        .ig-image-wrapper {
            width: 100%;
            height: 290px;
            background: #f3f4f6;
            position: relative;
        }

        .ig-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ig-actions {
            padding: 10px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            color: #374151;
        }
        .action-icons { display: flex; gap: 14px; font-size: 1.1rem; }
        .action-icons i { cursor: pointer; transition: color 0.2s; }
        .action-icons i:hover { color: #ec4899; }

        .likes-comments { padding: 0 14px 12px; font-size: 0.8rem; color: #4b5563; background: #fff; font-weight: 500; }
        .stat-badge { background: linear-gradient(135deg, #f472b6, #db2777); color: #fff; padding: 2px 8px; border-radius: 20px; margin-right: 4px; font-weight: 600; font-size: 0.75rem; }

        /* ==================== GLASSMORPHISM AUDIO PLAYER ==================== */
        .audio-player-custom {
            width: 100%;
            max-width: 380px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 18px;
            backdrop-filter: blur(16px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            opacity: 0;
            transform: translateY(30px);
        }

        .player-header { font-size: 0.75rem; color: #f472b6; margin-bottom: 12px; font-weight: 700; letter-spacing: 0.15em; font-family: 'Cinzel', serif; }
        .player-controls { display: flex; align-items: center; gap: 14px; }

        .play-pause-btn {
            width: 44px; height: 44px; background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);
            border: none; border-radius: 50%; cursor: pointer; color: #fff; font-size: 1rem;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 15px rgba(236, 72, 153, 0.4); transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .play-pause-btn:hover { transform: scale(1.1); box-shadow: 0 0 25px rgba(236, 72, 153, 0.7); }

        .progress-container { flex: 1; display: flex; flex-direction: column; gap: 6px; }
        .progress-bar { width: 100%; height: 5px; background: rgba(255, 255, 255, 0.1); border-radius: 10px; cursor: pointer; position: relative; }
        .progress-fill { height: 100%; background: linear-gradient(90deg, #f472b6 0%, #db2777 100%); border-radius: 10px; width: 0%; pointer-events: none; box-shadow: 0 0 8px rgba(244, 114, 182, 0.5); }
        .time-display { display: flex; justify-content: space-between; font-size: 0.75rem; color: #9ca3af; font-weight: 500; }

        /* ==================== GLASSMORPHISM SEARCH BAR ==================== */
        .search-container {
            width: 100%;
            max-width: 450px;
            margin-bottom: 30px;
            opacity: 0;
            transform: translateY(-20px);
        }

        .search-bar {
            width: 100%;
            padding: 12px 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
            outline: none;
            backdrop-filter: blur(10px);
            box-shadow: inset 0 1px 2px rgba(255, 255, 255, 0.05), 0 10px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
            letter-spacing: 0.05em;
        }

        /* ==================== CHARACTER ICONS ==================== */
        .character-section {
            display: flex;
            gap: 50px;
            margin-bottom: 25px;
            justify-content: center;
            width: 100%;
            max-width: 450px;
        }

        .character { display: flex; flex-direction: column; align-items: center; gap: 8px; }
        .character-avatar {
            width: 70px; height: 70px; border-radius: 50%;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, rgba(147, 51, 234, 0.2) 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.15);
            display: flex; align-items: center; justify-content: center; font-size: 2rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2); opacity: 0; transform: scale(0);
        }

        .character:nth-child(2) .character-avatar {
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.2) 0%, rgba(217, 70, 239, 0.2) 100%);
        }

        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-8px); } }
        .character-avatar.active { animation: float 4s ease-in-out infinite; border-color: rgba(244, 114, 182, 0.4); }
        .character-name { font-size: 0.8rem; color: #9ca3af; letter-spacing: 0.1em; text-transform: uppercase; font-weight: 600; }

        /* ==================== ROOM CHAT BUBBLES ==================== */
        .chat-section {
            width: 100%;
            max-width: 450px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            height: 380px; /* Batasan tinggi ruang chat agar rapi */
            overflow-y: auto;
            padding: 10px 5px;
            scroll-behavior: smooth;
        }

        .chat-bubble {
            padding: 12px 16px;
            border-radius: 18px;
            max-width: 75%;
            font-size: 0.9rem;
            line-height: 1.5;
            opacity: 0;
            transform: translateY(15px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            font-family: 'Inter', sans-serif;
            font-weight: 400;
        }

        .chat-bubble.from-p {
            background: linear-gradient(135deg, #3b82f6 0%, #215dde 50%, rgb(32, 16, 118));
            color: #fff;
            align-self: flex-start;
            border-bottom-left-radius: 4px;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .chat-bubble.from-girl {
            background: linear-gradient(135deg, #ec4899 0%, #e70068 50%, rgb(107, 12, 63));
            color: #fff;
            align-self: flex-end;
            border-bottom-right-radius: 4px;
            border: 1px solid rgba(236, 72, 153, 0.3);
        }

        /* Typing indicator glassmorphism style */
        .typing-indicator {
            display: flex; gap: 5px; padding: 12px 18px;
            background: rgba(255, 255, 255, 0.06); backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 18px; width: fit-content;
            opacity: 0; transform: translateY(15px);
        }
        @keyframes typing { 0%, 100% { opacity: 0.3; transform: scale(0.9); } 50% { opacity: 1; transform: scale(1.1); } }
        .typing-dot { width: 7px; height: 7px; border-radius: 50%; background: #f472b6; animation: typing 1s infinite; }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }

        /* ==================== SAKURA PARTICLES ==================== */
        .sakura-container {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 5; overflow: hidden;
        }
        .sakura { position: absolute; width: 20px; height: 20px; opacity: 0.6; }
        .sakura::before { content: '✿'; font-size: 1.3rem; color: #f472b6; text-shadow: 0 0 8px rgba(244, 114, 182, 0.5); }

        /* ==================== BACK BUTTON ==================== */
        .back-button {
            position: fixed; bottom: 40px; left: 40px; padding: 10px 24px;
            background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.15); color: #9ca3af;
            border-radius: 50px; cursor: pointer; font-family: 'Cinzel', serif; font-size: 0.8rem;
            letter-spacing: 0.1em; backdrop-filter: blur(5px);
            transition: all 0.4s ease; z-index: 50; opacity: 0;
            display: flex; align-items: center; gap: 8px;
        }
        .back-button:hover { background: rgba(236, 72, 153, 0.15); border-color: #ec4899; color: #fff; box-shadow: 0 0 15px rgba(236, 72, 153, 0.2); }

        /* ==================== RESPONSIVE (MOBILE) ==================== */
        @media (max-width: 968px) {
            .chapter-layout { flex-direction: column; align-items: center; padding-top: 140px; gap: 40px; }
            .left-side, .right-side { width: 100%; align-items: center; }
            .date-title { font-size: 1.8rem; top: 30px; width: 90%; }
            .photos-container { height: 420px; }
            .ig-card { width: 260px; }
            .photo-2 { left: 60px; top: 60px;}
        }
    </style>
</head>
<body>

    <div class="opening-black" id="openingBlack"></div>

    <div class="sakura-container" id="sakuraContainer"></div>

    <div class="date-title" id="dateTitle">21 - OKTOBER - 2024</div>

    <div class="chapter-layout">

        <div class="left-side">
            <div class="photos-container">
                <div class="ig-card photo-1" id="igCard1">
                    <div class="ig-header">
                        <div class="ig-user">
                            <div class="ig-user-avatar">
                                <img src="https://i.pinimg.com/736x/c2/ce/f8/c2cef850402258daeebf5d6e1807151e.jpg" alt="Avatar L">
                            </div>
                            <div class="ig-user-name">L</div>
                        </div>
                        <div class="ig-menu-dots"><i class="fa-solid fa-ellipsis"></i></div>
                    </div>
                    <div class="ig-image-wrapper">
                        <img src="https://i.pinimg.com/736x/e6/46/75/e64675aae24dad15feb98fc41b94f149.jpg" alt="Foto 1">
                    </div>
                    <div class="ig-actions">
                        <div class="action-icons">
                            <i class="fa-regular fa-heart"></i>
                            <i class="fa-regular fa-comment"></i>
                            <i class="fa-solid fa-paper-plane"></i>
                        </div>
                        <i class="fa-regular fa-bookmark"></i>
                    </div>
                    <div class="likes-comments"><span class="stat-badge">97K Likes</span></div>
                </div>

                <div class="ig-card photo-2" id="igCard2">
                    <div class="ig-header">
                        <div class="ig-user">
                            <div class="ig-user-avatar">
                                <img src="https://i.pinimg.com/736x/e2/0d/fb/e20dfbca84a387a4bb2932f6cfc370cc.jpg" alt="Avatar Gita">
                            </div>
                            <div class="ig-user-name">gitaa</div>
                        </div>
                        <div class="ig-menu-dots"><i class="fa-solid fa-ellipsis"></i></div>
                    </div>
                    <div class="ig-image-wrapper">
                        <img src="https://i.pinimg.com/736x/4d/d3/6c/4dd36caf9d759e4fe0b2a20d8de9b00b.jpg" alt="Foto 2">
                    </div>
                    <div class="ig-actions">
                        <div class="action-icons">
                            <i class="fa-regular fa-heart"></i>
                            <i class="fa-regular fa-comment"></i>
                            <i class="fa-solid fa-paper-plane"></i>
                        </div>
                        <i class="fa-regular fa-bookmark"></i>
                    </div>
                    <div class="likes-comments"><span class="stat-badge">222K Likes</span></div>
                </div>
            </div>

            <div class="audio-player-custom" id="audioPlayer">
                <div class="player-header"><i class="fa-solid fa-music mr-1.5"></i> Song - Sunflower</div>
                <div class="player-controls">
                    <button class="play-pause-btn" id="playPauseBtn"><i class="fa-solid fa-play"></i></button>
                    <div class="progress-container">
                        <div class="progress-bar" id="progressBar"><div class="progress-fill" id="progressFill"></div></div>
                        <div class="time-display"><span id="currentTime">0:00</span><span id="duration">0:00</span></div>
                    </div>
                </div>
                <audio id="audioElement" src="{{ asset('audio/sunflower.mp3') }}" preload="metadata"></audio>
            </div>
        </div>

        <div class="right-side">
            <div class="search-container" id="searchContainer">
                <input type="text" class="search-bar" placeholder="🔍 Search Kenangan Kita..." readonly>
            </div>

            <div class="character-section" id="characterSection">
                <div class="character">
                    <div class="character-avatar" id="boyAvatar">👦</div>
                    <div class="character-name">Pria</div>
                </div>
                <div class="character">
                    <div class="character-avatar" id="girlAvatar">👧</div>
                    <div class="character-name">Wanita</div>
                </div>
            </div>

            <div class="chat-section" id="chatSection">
                </div>
        </div>
    </div>

    <button class="back-button" id="backButton"><i class="fa-solid fa-arrow-left"></i> BACK</button>

    <script>
        // ==================== CONFIG DATA CHAT ====================
        const chatMessages = [
            { type: 'p', text: 'p'},
            { type: 'p', text: 'gurunya udah masuk belum?' },
            { type: 'girl', text: 'hah? gatau' },
            { type: 'p', text: 'anjir tadi susah banget' },
            { type: 'p', text: 'ujian mu error ga?' },
            { type: 'p', text: 'punya ku tadi error' },
            { type: 'p', text: 'bisa ga kamu ujiannya?' },
            { type: 'girl', text: 'hah? enggak' },
            { type: 'girl', text: 'bisa bisa, aman' }
        ];

        // ==================== ANIMATION TIMELINE (GSAP) ====================
        // 1. Memudarkan tirai hitam pembuka halaman
        gsap.to('#openingBlack', { duration: 1.5, opacity: 0, ease: 'power2.inOut', onComplete: () => { document.getElementById('openingBlack').style.display = 'none'; } });

        // 2. Foto IG 1 & 2 meluncur anggun dengan rotasi estetik
        gsap.to('#igCard1', { duration: 1.2, opacity: 1, x: 0, rotation: -8, ease: 'back.out(1.4)', delay: 0.8 });
        gsap.to('#igCard2', { duration: 1.2, opacity: 1, x: 0, rotation: 6, ease: 'back.out(1.4)', delay: 1.2 });

        // 3. Audio Player & Tombol Back memudar masuk bersamaan
        gsap.to('#audioPlayer', { duration: 0.8, opacity: 1, y: 0, ease: 'power2.out', delay: 1.8 });
        gsap.to('#backButton', { duration: 0.8, opacity: 1, ease: 'power2.out', delay: 1.8 });

        // 4. Bar pencarian turun perlahan
        gsap.to('#searchContainer', { duration: 0.8, opacity: 1, y: 0, ease: 'power2.out', delay: 2.2 });

        // 5. Pop-up avatar karakter pria dan wanita
        gsap.to('#boyAvatar', { duration: 0.6, opacity: 1, scale: 1, ease: 'back.out(1.5)', delay: 2.5 });
        gsap.to('#girlAvatar', { duration: 0.6, opacity: 1, scale: 1, ease: 'back.out(1.5)', delay: 2.8, onComplete: () => {
            document.getElementById('boyAvatar').classList.add('active');
            document.getElementById('girlAvatar').classList.add('active');
        }});

        // 6. Jalur Simulasi Ketikan Chat Otomatis berantai
        const chatSection = document.getElementById('chatSection');
        let currentDelay = 3.2; // Memulai chat setelah avatar siap

        chatMessages.forEach((msg) => {
            // Membuat element pembungkus indikator ketik bergaya kaca
            const typing = document.createElement('div');
            typing.className = 'typing-indicator';
            typing.style.alignSelf = msg.type === 'p' ? 'flex-start' : 'flex-end';
            typing.innerHTML = '<div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div>';

            // Masukkan indikator ketik
            setTimeout(() => {
                chatSection.appendChild(typing);
                gsap.to(typing, { duration: 0.3, opacity: 1, y: 0 });
                chatSection.scrollTop = chatSection.scrollHeight;
            }, currentDelay * 1000);

            currentDelay += 1.5; // Mengatur lama durasi animasi mengetik (detik)

            // Mengganti indikator ketik menjadi gelembung pesan asli
            const bubble = document.createElement('div');
            bubble.className = `chat-bubble from-${msg.type}`;
            bubble.textContent = msg.text;

            setTimeout(() => {
                gsap.to(typing, { duration: 0.2, opacity: 0, y: -10, onComplete: () => {
                    typing.remove();
                    chatSection.appendChild(bubble);
                    gsap.to(bubble, { duration: 0.4, opacity: 1, y: 0, ease: 'back.out(1.2)' });
                    chatSection.scrollTop = chatSection.scrollHeight;
                }});
            }, currentDelay * 1000);

            currentDelay += 1.2; // Waktu jeda kosong sebelum lanjut memicu antrean chat berikutnya
        });

        // 7. Judul Tanggal muncul paling belakang sebagai penyelesaian cerita
        gsap.to('#dateTitle', {
            duration: 1.5,
            opacity: 1,
            scale: 1,
            ease: 'elastic.out(1, 0.6)',
            delay: currentDelay + 0.5,
            onComplete: () => { document.getElementById('dateTitle').classList.add('active'); }
        });

        // ==================== LOGIKA SUARA / AUDIO PLAYER ====================
        const audio = document.getElementById('audioElement');
        const playBtn = document.getElementById('playPauseBtn');
        const progressFill = document.getElementById('progressFill');
        const progressBar = document.getElementById('progressBar');
        const currentEl = document.getElementById('currentTime');
        const durationEl = document.getElementById('duration');

        function formatTime(sec) {
            const m = Math.floor(sec / 60);
            const s = Math.floor(sec % 60);
            return `${m}:${s < 10 ? '0' : ''}${s}`;
        }

        let audioDuration = 225; // Durasi patokan bawaan (3:45) jika berkas belum termuat sempurna
        durationEl.textContent = formatTime(audioDuration);

        audio.addEventListener('loadedmetadata', () => {
            audioDuration = audio.duration;
            durationEl.textContent = formatTime(audioDuration);
        });

        playBtn.addEventListener('click', () => {
            if (audio.paused) {
                audio.play().catch(err => console.log("Audio Play Interrupted"));
                playBtn.innerHTML = '<i class="fa-solid fa-pause"></i>';
            } else {
                audio.pause();
                playBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
            }
        });

        audio.addEventListener('timeupdate', () => {
            const percent = (audio.currentTime / audioDuration) * 100;
            progressFill.style.width = percent + '%';
            currentEl.textContent = formatTime(audio.currentTime);
        });

        progressBar.addEventListener('click', (e) => {
            const rect = progressBar.getBoundingClientRect();
            const percent = (e.clientX - rect.left) / rect.width;
            audio.currentTime = percent * audioDuration;
        });

        // ==================== BACKGROUND KELOPAK SAKURA BERGUGURAN ====================
        function createSakura() {
            const container = document.getElementById('sakuraContainer');
            for (let i = 0; i < 25; i++) {
                const sakura = document.createElement('div');
                sakura.className = 'sakura';
                sakura.style.left = Math.random() * 100 + 'vw';
                sakura.style.top = -30 + 'px';
                sakura.style.opacity = Math.random() * 0.4 + 0.3;
                sakura.style.transform = `scale(${Math.random() * 0.4 + 0.4})`;
                container.appendChild(sakura);

                gsap.to(sakura, {
                    duration: Math.random() * 6 + 7,
                    y: window.innerHeight + 50,
                    x: (Math.random() - 0.5) * 150,
                    rotation: Math.random() * 360,
                    ease: 'none',
                    repeat: -1,
                    delay: Math.random() * 6
                });
            }
        }
        createSakura();

        // Logika Klik Tombol Kembali
        document.getElementById('backButton').addEventListener('click', () => {
            gsap.to('body', {
                duration: 0.4,
                opacity: 0,
                onComplete: () => {
                    window.location.href = document.referrer || '/halaman-selanjutnya';
                }
            });
        });
    </script>
</body>
</html>
