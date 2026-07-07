<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>amorru</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
    <style>
        /* ================================================ */
        /* CSS VARIABLES                                     */
        /* ================================================ */
        :root {
            --golden:        #d4a84b;
            --golden-glow:   #e8c46a;
            --golden-dim:    rgba(212, 168, 75, 0.35);
            --ink:           #3a2510;
            --ink-light:     #5c3d20;
            --parchment:     #f0ddb0;
            --wall-dark:     #1a1410;
        }

        /* ================================================ */
        /* RESET & BASE                                      */
        /* ================================================ */
        *, *::before, *::after {
            margin: 0; padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%; height: 100%;
            overflow: hidden;
            background: #000;
            font-family: 'Cormorant Garamond', 'Georgia', 'Garamond', serif;
        }

        /* ================================================ */
        /* SCENE                                             */
        /* ================================================ */
        #scene {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--wall-dark);
            animation: fadeInScene 4s ease-out forwards;
            overflow: hidden;
        }

        #canvas {
            position: relative;
            width: 100%; height: 100%;
            overflow: hidden;
        }

        /* ================================================ */
        /* LAYER BASE                                        */
        /* ================================================ */
        .layer {
            position: absolute;
            width: 100%; height: 100%;
            top: 0; left: 0;
            overflow: visible;
            user-select: none;
            pointer-events: none;
        }

        .layer img {
            position: absolute;
            width: 100%; height: 100%;
            object-fit: contain;
            object-position: center;
        }

        /* ================================================ */
        /* DINDING                                           */
        /* ================================================ */
        #layer-dinding { z-index: 1; }
        #layer-dinding img { object-fit: cover; }

        /* ================================================ */
        /* WINDOW AREA                                       */
        /* ================================================ */
        #bg-jendela {
            z-index: 3;
            position: absolute;
            top: 3%; left: 50%;
            transform: translateX(-50%);
            width: 54%; height: auto;
            pointer-events: none;
        }
        #bg-jendela img { width: 100%; height: auto; display: block; }

        #bingkai-jendela {
            z-index: 4;
            position: absolute;
            top: 1%; left: 48%;
            transform: translateX(-50%);
            width: 60%; height: auto;
            pointer-events: none;
        }
        #bingkai-jendela img { width: 100%; height: auto; display: block; }

        #jendela-kiri {
            z-index: 3;
            position: absolute;
            top: 6%; left: 14%;
            width: 17.3%; height: auto;
            pointer-events: none;
        }
        #jendela-kiri img { width: 100%; height: auto; display: block; }

        #jendela-kanan {
            z-index: 3;
            position: absolute;
            top: 6.8%; right: 25%;
            width: 11.2%; height: auto;
            pointer-events: none;
        }
        #jendela-kanan img { width: 100%; height: auto; display: block; }

        /* ================================================ */
        /* TIRAI                                             */
        /* ================================================ */
        #tirai-kiri {
            z-index: 9;
            position: absolute;
            top: 0%; left: 10%;
            width: 26%; height: auto;
            transform-origin: top center;
            animation: swayLeft 6s ease-in-out infinite;
            pointer-events: none;
        }
        #tirai-kiri img { width: 100%; height: auto; display: block; }

        #tirai-kanan {
            z-index: 11;
            position: absolute;
            top: 0%; right: 12%;
            width: 21%; height: auto;
            transform-origin: top center;
            animation: swayRight 6.5s ease-in-out infinite;
            pointer-events: none;
        }
        #tirai-kanan img { width: 100%; height: auto; display: block; }

        /* ================================================ */
        /* DECORATIVE ELEMENTS                               */
        /* ================================================ */
        #daun-dinding {
            z-index: 2;
            position: absolute;
            top: 0%; left: 0%;
            width: 10%; height: auto;
            pointer-events: none;
        }
        #daun-dinding img { width: 100%; height: auto; display: block; }

        #lentera-gantung {
            z-index: 7;
            position: absolute;
            top: -2%; left: 8%;
            width: 8%; height: auto;
            pointer-events: none;
        }
        #lentera-gantung img { width: 100%; height: auto; display: block; }

        #bunga-pojok {
            z-index: 2;
            position: absolute;
            top: 5%; right: 5%;
            width: 16%; height: auto;
            pointer-events: none;
        }
        #bunga-pojok img { width: 100%; height: auto; display: block; }

        /* ================================================ */
        /* MEJA                                              */
        /* ================================================ */
        #meja-container {
            z-index: 8;
            position: absolute;
            bottom: 0; left: 0;
            width: 100%; height: 22%;
            pointer-events: none;
        }
        #meja-container img { width: 100%; height: 100%; object-fit: cover; object-position: top; display: block; }

        #buku-pojok {
            z-index: 8;
            position: absolute;
            bottom: 3%; left: 1%;
            width: 20%; height: auto;
            pointer-events: none;
        }
        #buku-pojok img { width: 100%; height: auto; display: block; }

        /* ================================================ */
        /* LILIN                                             */
        /* ================================================ */
        #lilin-lampu {
            z-index: 10;
            position: absolute;
            bottom: 1%; left: 23%;
            width: 12%; height: auto;
            pointer-events: auto;
            cursor: pointer;
            animation: flicker 2.5s ease-in-out infinite;
            transform-origin: center;
            filter: drop-shadow(0 0 8px rgba(255, 179, 71, 0.6));
        }
        #lilin-lampu img { width: 100%; height: auto; display: block; }
        #lilin-lampu.off {
            opacity: 0.4;
            animation: none;
            filter: drop-shadow(0 0 2px rgba(255, 179, 71, 0.2));
        }

        /* ================================================ */
        /* TABLE ITEMS                                       */
        /* ================================================ */
        #jam-saku {
            z-index: 13;
            position: absolute;
            bottom: 1%; right: 4.5%;
            width: 9%; height: auto;
            pointer-events: none;
        }
        #jam-saku img { width: 100%; height: auto; display: block; }

        #surat-random {
            z-index: 11;
            position: absolute;
            bottom: 1%; right: 20%;
            width: 15%; height: auto;
            pointer-events: none;
        }
        #surat-random img { width: 100%; height: auto; display: block; }

        #pinggiran {
            z-index: 10;
            position: absolute;
            bottom: 5%; right: -4%;
            width: 11.5%; height: auto;
            pointer-events: none;
        }
        #pinggiran img { width: 100%; height: auto; display: block; }

        #vas-bunga {
            z-index: 9;
            position: absolute;
            bottom: 12%; right: 1%;
            width: 15.5%; height: auto;
            pointer-events: none;
        }
        #vas-bunga img { width: 100%; height: auto; display: block; }

        #bingkai-foto {
            z-index: 9;
            position: absolute;
            bottom: 14%; right: 16%;
            width: 8%; height: auto;
            pointer-events: none;
            transform: rotate(-3deg);
        }
        #bingkai-foto img { width: 100%; height: auto; display: block; }

        /* ================================================ */
        /* AMPLOP                                            */
        /* ================================================ */
        #envelope-wrapper {
            z-index: 20;
            position: absolute;
            bottom: 3%; left: 50%;
            transform: translateX(-50%);
            width: 16%; height: auto;
            pointer-events: auto;
            cursor: pointer;
            transition: all 1.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        #amplop-img {
            z-index: 23;
            position: relative;
            width: 100%; height: auto;
            display: block;
            filter: drop-shadow(0 0 5px rgba(255, 165, 0, 0.3));
        }

        .amplop4-state {
            width: 85% !important;
            transform: translateX(15px) translateY(20px);
        }

        .envelope-idle {
            animation: floatEnvelope 3s ease-in-out infinite,
                       glowEnvelope 3s ease-in-out infinite;
        }

        .envelope-move-down {
            bottom: -20% !important;
            transform: translateX(-50%) scale(0.85) !important;
            opacity: 0 !important;
        }

        .envelope-move-center {
            bottom: 40% !important;
            transform: translateX(-50%) scale(2.3) !important;
            opacity: 1 !important;
            filter: drop-shadow(0 0 25px rgba(255, 200, 100, 0.6)) !important;
            z-index: 50 !important;
        }

        .envelope-vibrate {
            animation: vibrateAnim 0.25s ease-in-out infinite alternate;
        }

        /* ================================================ */
        /* SURAT KELUAR                                      */
        /* ================================================ */
        #surat-keluar {
            z-index: 22;
            position: absolute;
            bottom: 3%; left: 50%;
            transform: translateX(-50%);
            width: 40%; height: auto;
            opacity: 0;
            transition: all 1.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            pointer-events: none;
        }
        #surat-keluar img {
            width: 100%; height: auto;
            display: block;
            filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));
        }

        /* ================================================ */
        /* ISI SURAT — TEXT OVERLAY ON LETTER PNG           */
        /* ================================================ */
        /*
         * This overlays precisely on top of the surat.png image.
         * The parchment PNG is ~40% wide; text area is centered inside.
         * We use a multi-page system: only the active page is visible.
         */
        #isi-surat {
            z-index: 60;
            position: absolute;

            /* Horizontally matches #surat-keluar (40% wide, centered) */
            left: 50%;
            transform: translateX(-50%);
            width: 28%;            /* text area inside parchment, narrower than PNG */

            /* Vertically: surat-keluar starts from bottom. When raised, its
               center sits roughly at ~40% from top. We position text inside. */
            top: 10%;
            bottom: 22%;

            opacity: 0;
            pointer-events: none;
            overflow: hidden;      /* NO scrollbar ever */
            transition: opacity 0.8s ease;

            /* Flex column to handle ornament + content + ornament */
            display: flex;
            flex-direction: column;
        }

        #isi-surat.visible {
            opacity: 1;
        }

        /* Top ornament */
        .surat-ornament-top,
        .surat-ornament-bottom {
            text-align: center;
            color: var(--ink-light);
            font-size: clamp(11px, 1.1vw, 15px);
            letter-spacing: 4px;
            flex-shrink: 0;
            padding: 6px 0 10px;
            opacity: 0.7;
        }

        .surat-ornament-bottom {
            padding: 10px 0 6px;
            margin-top: auto;
        }

        /* Pages container — only one page visible at a time */
        #pages-container {
            flex: 1;
            overflow: hidden;
            position: relative;
        }

        .surat-page {
            position: absolute;
            inset: 0;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s ease;
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .surat-page.active {
            opacity: 1;
            pointer-events: auto;
        }

        /* Salutation: centered, italic */
        .surat-salutation {
            font-size: clamp(14px, 1.5vw, 21px);
            font-style: italic;
            font-weight: 500;
            color: var(--ink);
            text-align: center;
            margin-bottom: 1.4em;
            line-height: 1.5;
        }

        /* Paragraphs: left-aligned */
        .surat-para {
            font-size: clamp(12px, 1.2vw, 17px);
            line-height: 1.85;
            color: var(--ink);
            text-align: left;
            margin-bottom: 1em;
            white-space: pre-wrap;
        }

        /* Closing / signature */
        .surat-closing {
            font-size: clamp(12px, 1.2vw, 17px);
            font-style: italic;
            color: var(--ink);
            text-align: left;
            margin-top: 0.5em;
            line-height: 1.7;
        }

        /* ================================================ */
        /* INLINE TYPING CURSOR                              */
        /*
         * The cursor is a real <span> inserted INSIDE the text node,
         * always at the end of the currently-typed content.
         * It uses a keyframe blink, no pseudo-element.
         */
        .cursor-blink {
            display: inline-block;
            width: 1.5px;
            height: 1.1em;
            background-color: var(--ink);
            margin-left: 1px;
            vertical-align: text-bottom;
            animation: cursorBlink 0.9s ease-in-out infinite;
            flex-shrink: 0;
        }

        @keyframes cursorBlink {
            0%, 45%  { opacity: 1; }
            55%, 100% { opacity: 0; }
        }

        /* ================================================ */
        /* VINTAGE ARROW NAVIGATION — SCREEN CORNERS        */
        /* ================================================ */
        .nav-arrow {
            position: fixed;
            bottom: 28px;
            z-index: 200;
            display: flex;
            align-items: center;
            gap: 10px;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.8s ease, transform 0.8s ease;
            cursor: pointer;
            text-decoration: none;
        }

        .nav-arrow.nav-show {
            opacity: 1;
            pointer-events: auto;
        }

        #nav-left  { left: 38px; }
        #nav-right { right: 38px; }

        /* Label text */
        .nav-label {
            font-family: 'Cormorant Garamond', 'Georgia', serif;
            font-size: clamp(13px, 1.3vw, 17px);
            font-weight: 500;
            letter-spacing: 4px;
            color: var(--golden);
            text-transform: uppercase;
            text-shadow: 0 0 12px rgba(212, 168, 75, 0.5);
            transition: text-shadow 0.3s ease, letter-spacing 0.3s ease;
        }

        /* SVG arrow icon */
        .nav-icon {
            width: clamp(36px, 3.5vw, 52px);
            height: clamp(20px, 2vw, 28px);
            flex-shrink: 0;
            filter: drop-shadow(0 0 4px rgba(212, 168, 75, 0.4));
            transition: filter 0.3s ease;
        }

        /* Feather ornament (inline SVG decorative line) */
        .nav-ornament {
            display: flex;
            align-items: center;
        }

        .nav-ornament svg {
            width: clamp(28px, 2.5vw, 40px);
            height: clamp(10px, 1vw, 14px);
            opacity: 0.55;
            transition: opacity 0.3s ease;
        }

        /* Hover effects */
        #nav-left:hover  .nav-label,
        #nav-right:hover .nav-label {
            text-shadow: 0 0 20px rgba(232, 196, 106, 0.9);
            letter-spacing: 5px;
        }

        #nav-left:hover  .nav-icon,
        #nav-right:hover .nav-icon {
            filter: drop-shadow(0 0 10px rgba(232, 196, 106, 0.8));
        }

        #nav-left:hover  .nav-ornament svg,
        #nav-right:hover .nav-ornament svg {
            opacity: 0.9;
        }

        /* Floating animation */
        #nav-left  { animation: floatNavLeft  3.5s ease-in-out infinite; }
        #nav-right { animation: floatNavRight 3.5s ease-in-out infinite; }

        #nav-left.nav-show  { animation: floatNavLeft  3.5s ease-in-out infinite; }
        #nav-right.nav-show { animation: floatNavRight 3.5s ease-in-out infinite; }

        @keyframes floatNavLeft {
            0%, 100% { transform: translateX(0); }
            50%       { transform: translateX(-4px); }
        }
        @keyframes floatNavRight {
            0%, 100% { transform: translateX(0); }
            50%       { transform: translateX(4px); }
        }

        /* Fade-in from bottom when showing */
        .nav-arrow {
            transform: translateY(10px);
        }
        .nav-arrow.nav-show {
            transform: translateY(0);
        }

        /* ================================================ */
        /* PAGE INDICATOR (subtle dots)                      */
        /* ================================================ */
        #page-indicator {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 200;
            display: flex;
            gap: 8px;
            opacity: 0;
            transition: opacity 0.8s ease;
            pointer-events: none;
        }

        #page-indicator.visible {
            opacity: 1;
        }

        .page-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--golden-dim);
            border: 1px solid var(--golden);
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .page-dot.active {
            background: var(--golden);
            transform: scale(1.3);
        }

        /* ================================================ */
        /* KEYFRAMES                                         */
        /* ================================================ */
        @keyframes fadeInScene {
            from { filter: brightness(0) blur(10px); }
            to   { filter: brightness(1) blur(0); }
        }

        @keyframes floatEnvelope {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50%       { transform: translateX(-50%) translateY(-8px); }
        }

        @keyframes glowEnvelope {
            0%, 100% { filter: drop-shadow(0 0 5px rgba(255, 165, 0, 0.4)); }
            50%       { filter: drop-shadow(0 0 20px rgba(255, 200, 100, 0.8)); }
        }

        @keyframes vibrateAnim {
            0%   { transform: translateX(-50%) rotate(-1.5deg) scale(2.3); }
            100% { transform: translateX(-50%) rotate(1.5deg) scale(2.3); }
        }

        @keyframes swayLeft {
            0%, 100% { transform: rotate(0deg); }
            50%       { transform: rotate(1.8deg); }
        }

        @keyframes swayRight {
            0%, 100% { transform: rotate(0deg); }
            50%       { transform: rotate(-1.8deg); }
        }

        @keyframes flicker {
            0%, 100% { opacity: 1; filter: drop-shadow(0 0 8px rgba(255,179,71,0.6)) brightness(1); }
            20%       { opacity: 0.9; filter: drop-shadow(0 0 10px rgba(255,179,71,0.7)) brightness(1.1); }
            60%       { opacity: 0.95; filter: drop-shadow(0 0 9px rgba(255,179,71,0.65)) brightness(1.05); }
        }

        @keyframes fadeOutScene {
            from { opacity: 1; filter: blur(0); }
            to   { opacity: 0; filter: blur(10px); }
        }

        body.fade-out {
            animation: fadeOutScene 1.5s ease forwards;
        }

        /* ================================================ */
        /* RESPONSIVE                                        */
        /* ================================================ */
        @media (max-width: 768px) {
            .nav-label { letter-spacing: 2px; font-size: 12px; }
            #nav-left  { left: 18px; }
            #nav-right { right: 18px; }
            #isi-surat { width: 34%; top: 12%; bottom: 24%; }
        }
    </style>
</head>
<body>
<div id="scene">
    <div id="canvas">

        <!-- Layer 1: DINDING -->
        <div class="layer" id="layer-dinding">
            <img src="{{ asset('assets/dinding.png') }}" alt="">
        </div>

        <!-- Layer 2: DAUN DINDING -->
        <div id="daun-dinding">
            <img src="{{ asset('assets/daun-dinding.png') }}" alt="">
        </div>

        <!-- Layer 2: BUNGA POJOK -->
        <div id="bunga-pojok">
            <img src="{{ asset('assets/bunga-pojok.png') }}" alt="">
        </div>

        <!-- Layer 3: BG JENDELA -->
        <div id="bg-jendela">
            <img src="{{ asset('assets/bg-jendela.png') }}" alt="">
        </div>

        <!-- Layer 4: BINGKAI JENDELA -->
        <div id="bingkai-jendela">
            <img src="{{ asset('assets/bingkai-jendela.png') }}" alt="">
        </div>

        <!-- Layer 5: JENDELA -->
        <div id="jendela-kiri">
            <img src="{{ asset('assets/jendela-kiri.png') }}" alt="">
        </div>
        <div id="jendela-kanan">
            <img src="{{ asset('assets/jendela-kanan.png') }}" alt="">
        </div>

        <!-- Layer 6: TIRAI -->
        <div id="tirai-kiri">
            <img src="{{ asset('assets/tirai-kiri.png') }}" alt="">
        </div>
        <div id="tirai-kanan">
            <img src="{{ asset('assets/tirai-kanan.png') }}" alt="">
        </div>

        <!-- Layer 7: LENTERA -->
        <div id="lentera-gantung">
            <img src="{{ asset('assets/lentera-gantung.png') }}" alt="">
        </div>

        <!-- Layer 8: MEJA -->
        <div id="meja-container">
            <img src="{{ asset('assets/meja.png') }}" alt="">
        </div>

        <!-- Layer 9: VAS & BINGKAI FOTO -->
        <div id="vas-bunga">
            <img src="{{ asset('assets/vas-bunga.png') }}" alt="">
        </div>
        <div id="bingkai-foto">
            <img src="{{ asset('assets/bingkai-foto.png') }}" alt="">
        </div>

        <!-- Layer 10: DEKORASI MEJA -->
        <div id="buku-pojok">
            <img src="{{ asset('assets/buku-pojok.png') }}" alt="">
        </div>
        <div id="lilin-lampu">
            <img src="{{ asset('assets/lilin-lampu.png') }}" alt="">
        </div>
        <div id="jam-saku">
            <img src="{{ asset('assets/jam-saku.png') }}" alt="">
        </div>
        <div id="pinggiran">
            <img src="{{ asset('assets/pinggiran.png') }}" alt="">
        </div>

        <!-- Layer 11: SURAT RANDOM -->
        <div id="surat-random">
            <img src="{{ asset('assets/surat-random.png') }}" alt="">
        </div>

        <!-- Layer 20: AMPLOP -->
        <div id="envelope-wrapper" class="envelope-idle">
            <img id="amplop-img" src="{{ asset('assets/amplop1.png') }}" alt="Amplop">
        </div>

        <!-- Layer 22: SURAT KELUAR (PNG kertas) -->
        <div id="surat-keluar">
            <img src="{{ asset('assets/surat.png') }}" alt="Surat">
        </div>

        <!-- Layer 60: ISI SURAT (text overlay on surat PNG) -->
        <div id="isi-surat">
            <div class="surat-ornament-top">─────── ❧ ───────</div>
            <div id="pages-container">
                <!-- Pages will be injected by JS -->
            </div>
            <div class="surat-ornament-bottom">─────── ❧ ───────</div>
        </div>

    </div><!-- #canvas -->
</div><!-- #scene -->

<!-- NAVIGATION ARROWS — fixed to viewport corners -->
<div id="nav-left" class="nav-arrow" onclick="actionSkip()">
    <!-- Left arrow SVG -->
    <svg class="nav-icon" viewBox="0 0 60 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <line x1="58" y1="12" x2="2" y2="12" stroke="#d4a84b" stroke-width="1.2"/>
        <polyline points="14,4 2,12 14,20" stroke="#d4a84b" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span class="nav-label">Lewati</span>
    <!-- Feather ornament -->
    <div class="nav-ornament">
        <svg viewBox="0 0 44 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M2 7 Q11 2 22 7 Q33 12 42 7" stroke="#d4a84b" stroke-width="1" fill="none"/>
            <path d="M2 7 Q11 10 22 7 Q33 4 42 7" stroke="#d4a84b" stroke-width="0.6" fill="none" opacity="0.5"/>
        </svg>
    </div>
</div>

<div id="nav-right" class="nav-arrow" onclick="actionNext()">
    <!-- Feather ornament -->
    <div class="nav-ornament">
        <svg viewBox="0 0 44 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M42 7 Q33 2 22 7 Q11 12 2 7" stroke="#d4a84b" stroke-width="1" fill="none"/>
            <path d="M42 7 Q33 10 22 7 Q11 4 2 7" stroke="#d4a84b" stroke-width="0.6" fill="none" opacity="0.5"/>
        </svg>
    </div>
    <span class="nav-label">Lanjut</span>
    <!-- Right arrow SVG -->
    <svg class="nav-icon" viewBox="0 0 60 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <line x1="2" y1="12" x2="58" y2="12" stroke="#d4a84b" stroke-width="1.2"/>
        <polyline points="46,4 58,12 46,20" stroke="#d4a84b" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</div>

<!-- Page dots indicator -->
<div id="page-indicator"></div>

<script>
// ================================================================
// LETTER CONTENT — split into pages
// Each page is an array of paragraph objects:
//   { type: 'salutation' | 'para' | 'closing', text: '...' }
// ================================================================
const LETTER_PAGES = [
    // Page 1
    [
        { type: 'salutation', text: 'Hai.' },
        { type: 'para', text: 'Kalau kamu sedang membaca ini, berarti kamu berhasil membuka surat kecil yang sudah aku siapkan.' },
        { type: 'para', text: 'Sebenarnya aku tidak terlalu pandai mengungkapkan banyak hal secara langsung. Kadang kata-kata terasa berantakan di kepala, lalu menghilang begitu saja ketika ingin diucapkan.' },
        { type: 'para', text: 'Karena itu aku membuat surat ini.' },
        { type: 'para', text: 'Bukan karena ada hal besar yang harus disampaikan, tetapi karena ada beberapa hal yang menurutku layak untuk disimpan sebentar lebih lama.' },
    ],
    // Page 2
    [
        { type: 'para', text: 'Terima kasih sudah hadir dalam sebagian cerita hidupku.' },
        { type: 'para', text: 'Terima kasih untuk setiap percakapan, tawa, perhatian, dan momen-momen sederhana yang mungkin terlihat biasa, tetapi ternyata meninggalkan banyak kenangan.' },
        { type: 'para', text: 'Dunia bergerak terlalu cepat. Orang-orang datang dan pergi. Hari-hari terus berganti tanpa memberi peringatan.' },
        { type: 'para', text: 'Jadi sebelum waktu membawa kita ke kesibukan masing-masing, aku hanya ingin meninggalkan satu hal:' },
    ],
    // Page 3
    [
        { type: 'salutation', text: 'Kamu berarti.' },
        { type: 'para', text: 'Mungkin tidak selalu terlihat.\nMungkin tidak selalu terucap.' },
        { type: 'para', text: 'Tetapi keberadaanmu membawa warna yang tidak bisa digantikan oleh siapa pun.' },
        { type: 'para', text: 'Semoga hari-harimu dipenuhi hal-hal baik.\nSemoga langkahmu selalu menemukan arah yang tepat.\nDan semoga ketika keadaan terasa berat, kamu tetap mengingat bahwa ada banyak alasan untuk terus maju.' },
        { type: 'para', text: 'Terima kasih sudah membaca sampai akhir, dengan tulus.' },
        { type: 'closing', text: 'bye.. byee..' },
    ],
];

// ================================================================
// STATE
// ================================================================
const envelopeWrapper = document.getElementById('envelope-wrapper');
const amplopImg       = document.getElementById('amplop-img');
const suratKeluar     = document.getElementById('surat-keluar');
const isiSurat        = document.getElementById('isi-surat');
const pagesContainer  = document.getElementById('pages-container');
const navLeft         = document.getElementById('nav-left');
const navRight        = document.getElementById('nav-right');
const pageIndicator   = document.getElementById('page-indicator');
const lilin           = document.getElementById('lilin-lampu');

let envState    = 0;
let isAnimating = false;
let lilinMenyala = true;

let currentPage   = 0;
let totalPages    = LETTER_PAGES.length;
let isTyping      = false;
let pageElements  = [];   // DOM element refs per page
let currentCursor = null; // the active cursor span

// ================================================================
// BUILD PAGE DOM (hidden initially)
// ================================================================
function buildPages() {
    pagesContainer.innerHTML = '';
    pageElements = [];

    // Build page indicator dots
    pageIndicator.innerHTML = '';
    for (let i = 0; i < totalPages; i++) {
        const dot = document.createElement('div');
        dot.className = 'page-dot' + (i === 0 ? ' active' : '');
        dot.dataset.index = i;
        pageIndicator.appendChild(dot);
    }

    LETTER_PAGES.forEach((paragraphs, pi) => {
        const page = document.createElement('div');
        page.className = 'surat-page' + (pi === 0 ? ' active' : '');
        page.dataset.page = pi;

        const refs = [];
        paragraphs.forEach((item, ii) => {
            const el = document.createElement('div');
            el.className = item.type === 'salutation' ? 'surat-salutation'
                         : item.type === 'closing'    ? 'surat-closing'
                         : 'surat-para';
            el.textContent = '';
            el.dataset.fulltext = item.text;
            page.appendChild(el);
            refs.push(el);
        });

        pagesContainer.appendChild(page);
        pageElements.push(refs);
    });
}

// ================================================================
// TYPING ENGINE — inline cursor that follows last character
// ================================================================
function delay(ms) {
    return new Promise(r => setTimeout(r, ms));
}

// Remove any existing cursor
function removeCursor() {
    if (currentCursor && currentCursor.parentNode) {
        currentCursor.parentNode.removeChild(currentCursor);
    }
    currentCursor = null;
}

// Create a new cursor span and append to element
function addCursorTo(el) {
    removeCursor();
    const span = document.createElement('span');
    span.className = 'cursor-blink';
    el.appendChild(span);
    currentCursor = span;
}

// Type a single element char by char
// The cursor is always the last child of the element, after text content.
function typeElement(el, text, speed) {
    return new Promise(resolve => {
        // Put cursor at start
        el.textContent = '';
        addCursorTo(el);

        let i = 0;
        function tick() {
            if (i < text.length) {
                // Insert text node before cursor
                const textBefore = text.slice(0, i + 1);
                // We keep the element as: textNode + cursor span
                // Remove cursor, set text, re-add cursor
                removeCursor();
                el.textContent = textBefore;
                addCursorTo(el);
                i++;
                setTimeout(tick, speed);
            } else {
                resolve();
            }
        }
        tick();
    });
}

// Type all paragraphs on a given page, in sequence
async function typePage(pageIndex) {
    isTyping = true;
    const refs = pageElements[pageIndex];

    for (let i = 0; i < refs.length; i++) {
        const el = refs[i];
        const text = el.dataset.fulltext;

        // Speed: salutation a touch slower, body normal
        const speed = el.classList.contains('surat-salutation') ? 65 : 42;

        await typeElement(el, text, speed);
        await delay(i < refs.length - 1 ? 550 : 300);
    }

    // Remove cursor at end of page
    removeCursor();
    isTyping = false;

    // Show navigation after last page finishes, or between pages
    showNavigation();
}

// ================================================================
// PAGE NAVIGATION
// ================================================================
function updatePageDots() {
    document.querySelectorAll('.page-dot').forEach((dot, i) => {
        dot.classList.toggle('active', i === currentPage);
    });
}

function showNavigation() {
    navLeft.classList.add('nav-show');
    navRight.classList.add('nav-show');
    pageIndicator.classList.add('visible');

    // On last page, right arrow = go to next URL; otherwise flip page
    // On first page, left arrow = skip; otherwise go back

    // Update labels dynamically
    navLeft.querySelector('.nav-label').textContent =
        currentPage === 0 ? 'Lewati' : 'Kembali';
    navRight.querySelector('.nav-label').textContent =
        currentPage === totalPages - 1 ? 'Lanjut' : 'Berikutnya';
}

function goToPage(index) {
    if (isTyping) return;
    if (index < 0 || index >= totalPages) return;

    // Hide current page
    const oldPage = pagesContainer.querySelector('.surat-page.active');
    if (oldPage) {
        oldPage.classList.remove('active');
        // Clear text of old page paragraphs
        pageElements[currentPage].forEach(el => { el.textContent = ''; });
    }

    currentPage = index;

    // Show new page
    const newPage = pagesContainer.querySelector(`.surat-page[data-page="${index}"]`);
    if (newPage) newPage.classList.add('active');

    updatePageDots();

    // Start typing new page
    typePage(currentPage);
}

// ================================================================
// ENVELOPE INTERACTION
// ================================================================
envelopeWrapper.addEventListener('click', handleEnvelopeClick);

function handleEnvelopeClick() {
    if (isAnimating) return;

    if (envState === 0) {
        // Move down then to center
        isAnimating = true;
        envState = 1;
        envelopeWrapper.classList.remove('envelope-idle');
        envelopeWrapper.classList.add('envelope-move-down');

        setTimeout(() => {
            envelopeWrapper.classList.remove('envelope-move-down');
            envelopeWrapper.classList.add('envelope-move-center');

            setTimeout(() => {
                envelopeWrapper.classList.add('envelope-vibrate');
                envState = 2;
                isAnimating = false;
            }, 1200);
        }, 800);
    }
    else if (envState === 2) {
        // Click 1 — slightly open
        envelopeWrapper.classList.remove('envelope-vibrate');
        amplopImg.src = '{{ asset("assets/amplop2.png") }}';
        envState = 3;
    }
    else if (envState === 3) {
        // Click 2 — more open
        amplopImg.src = '{{ asset("assets/amplopp3.png") }}';
        envState = 4;
    }
    else if (envState === 4) {
        // Click 3 — fully open, letter rises
        isAnimating = true;
        amplopImg.src = '{{ asset("assets/amplopp4.png") }}';
        amplopImg.classList.add('amplop4-state');
        envelopeWrapper.style.zIndex = '20';

        // Surat rises from amplop
        suratKeluar.style.zIndex = '50';
        suratKeluar.style.opacity = '1';
        suratKeluar.style.transition = 'all 1.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
        suratKeluar.style.transform = 'translateX(-50%) translateY(-120px) scale(1)';

        envState = 5;
        envelopeWrapper.style.cursor = 'default';
        envelopeWrapper.style.pointerEvents = 'none';

        // After surat animation settles, start text
        setTimeout(() => {
            isAnimating = false;
            startLetterExperience();
        }, 1800);
    }
}

// ================================================================
// START LETTER EXPERIENCE
// ================================================================
function startLetterExperience() {
    buildPages();

    // Small dramatic pause before text appears
    setTimeout(() => {
        isiSurat.classList.add('visible');

        // Another short delay, then start typing page 0
        setTimeout(() => {
            typePage(0);
        }, 400);
    }, 300);
}

// ================================================================
// NAVIGATION ACTIONS
// ================================================================
function actionNext() {
    if (isTyping) {
        // Skip typing animation — show full text immediately
        skipCurrentTyping();
        return;
    }

    if (currentPage < totalPages - 1) {
        goToPage(currentPage + 1);
    } else {
        // Last page — go to next chapter
        document.body.classList.add('fade-out');
        setTimeout(() => {
            window.location.href = '/halaman-selanjutnya';
        }, 1500);
    }
}

function actionSkip() {
    if (currentPage > 0 && !isTyping) {
        // Not first page — go back
        goToPage(currentPage - 1);
        return;
    }
    // First page or during typing — skip / exit
    document.body.classList.add('fade-out');
    setTimeout(() => {
        window.location.href = '/';
    }, 1500);
}

// Skip current typing — fill all remaining text immediately
function skipCurrentTyping() {
    isTyping = false;
    removeCursor();
    const refs = pageElements[currentPage];
    refs.forEach(el => {
        el.textContent = el.dataset.fulltext;
    });
    showNavigation();
}

// ================================================================
// LILIN TOGGLE
// ================================================================
lilin.addEventListener('click', (e) => {
    e.stopPropagation();
    lilinMenyala = !lilinMenyala;
    lilin.classList.toggle('off', !lilinMenyala);
});

// ================================================================
// LOAD
// ================================================================
window.addEventListener('load', () => {
    console.log('Scene loaded — awaiting interaction.');
});
</script>
</body>
</html>
