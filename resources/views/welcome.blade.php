<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Happy New Year 2027</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-ambient: #070b12;
            --glass-bg: rgba(12, 18, 28, 0.56);
            --glass-border: rgba(255, 232, 198, 0.22);
            --text-primary: #fffaf2;
            --text-secondary: rgba(255, 245, 230, 0.88);
            --accent-gold: #ffd27d;
            --accent-warm: #ff9d6c;
            --yes-start: #f6b85c;
            --yes-end: #ec6f66;
            --no-bg: rgba(255, 255, 255, 0.16);
            --no-border: rgba(255, 255, 255, 0.34);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        html,
        body {
            height: 100%;
            width: 100%;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg-ambient);
            color: var(--text-primary);
        }

        .desktop-stage {
            position: relative;
            width: 100%;
            height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(circle at 20% 20%, rgba(255, 196, 120, 0.14), transparent 45%),
                radial-gradient(circle at 80% 80%, rgba(120, 175, 255, 0.12), transparent 50%),
                var(--bg-ambient);
        }

        .mobile-shell {
            position: relative;
            width: 100%;
            height: 100dvh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: max(22px, env(safe-area-inset-top)) 20px max(28px, env(safe-area-inset-bottom));
            background-image:
                linear-gradient(
                    180deg,
                    rgba(7, 12, 20, 0.78) 0%,
                    rgba(7, 12, 20, 0.34) 44%,
                    rgba(7, 12, 20, 0.62) 74%,
                    rgba(7, 12, 20, 0.88) 100%
                ),
                url('{{ asset('images/bg-newyear.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        @media (min-width: 481px) {
            .mobile-shell {
                max-width: 420px;
                height: min(850px, 94dvh);
                border-radius: 36px;
                border: 1px solid rgba(255, 255, 255, 0.16);
                box-shadow:
                    0 28px 80px rgba(0, 0, 0, 0.68),
                    0 0 0 8px rgba(255, 255, 255, 0.04);
            }
        }

        /* Snow & fairy particles */
        .particles-layer,
        .confetti-layer {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 1;
        }

        .confetti-layer {
            z-index: 25;
        }

        .snowflake {
            position: absolute;
            top: -12px;
            border-radius: 999px;
            background: rgba(255, 248, 232, 0.85);
            box-shadow: 0 0 8px rgba(255, 224, 165, 0.75);
            animation: snowFall linear infinite;
        }

        @keyframes snowFall {
            0% {
                transform: translate3d(0, -10px, 0);
                opacity: 0;
            }
            15% {
                opacity: 0.85;
            }
            85% {
                opacity: 0.85;
            }
            100% {
                transform: translate3d(18px, 102dvh, 0);
                opacity: 0;
            }
        }

        .confetti-piece {
            position: absolute;
            top: -16px;
            width: 9px;
            height: 14px;
            border-radius: 3px;
            opacity: 0;
            animation: confettiDrop 2.8s cubic-bezier(0.22, 0.61, 0.36, 1) forwards;
        }

        @keyframes confettiDrop {
            0% {
                transform: translate3d(0, 0, 0) rotate(0deg) scale(0.9);
                opacity: 1;
            }
            100% {
                transform: translate3d(var(--drift, 24px), 95dvh, 0) rotate(var(--spin, 420deg)) scale(1);
                opacity: 0;
            }
        }

        /* Top text card */
        .text-card {
            position: relative;
            z-index: 10;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 18px 18px 20px;
            text-align: center;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.34);
            transition: transform 0.35s ease, opacity 0.35s ease;
        }

        .text-card.is-updating {
            animation: cardPop 0.38s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes cardPop {
            0% {
                transform: scale(0.96);
                opacity: 0.72;
            }
            60% {
                transform: scale(1.02);
                opacity: 1;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .title-text {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(1.38rem, 5.4vw, 1.65rem);
            font-weight: 700;
            line-height: 1.24;
            color: var(--text-primary);
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.45);
            margin-bottom: 10px;
        }

        .body-text {
            font-size: clamp(0.86rem, 3.6vw, 0.94rem);
            line-height: 1.58;
            color: var(--text-secondary);
            font-weight: 400;
        }

        .body-text strong {
            color: var(--accent-gold);
            font-weight: 700;
        }

        /* Middle GIF / Sticker area */
        .center-stage {
            position: relative;
            z-index: 10;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 12px 0;
        }

        .sticker-frame {
            position: relative;
            width: clamp(154px, 42vw, 188px);
            height: clamp(154px, 42vw, 188px);
            border-radius: 28px;
            padding: 10px;
            background: rgba(255, 252, 246, 0.9);
            border: 2px solid rgba(255, 224, 175, 0.75);
            box-shadow:
                0 18px 40px rgba(0, 0, 0, 0.45),
                0 0 28px rgba(255, 209, 134, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            animation: stickerFloat 2.8s ease-in-out infinite;
        }

        .sticker-frame.is-peeking {
            animation: stickerPeek 1.9s ease-in-out infinite;
            background: #ffffff;
        }

        .sticker-frame.is-celebrating {
            animation: stickerCelebrate 1.3s ease-in-out infinite;
        }

        @keyframes stickerFloat {
            0%, 100% {
                transform: translateY(0px) rotate(-1.5deg) scale(1);
            }
            50% {
                transform: translateY(-7px) rotate(1.5deg) scale(1.03);
            }
        }

        @keyframes stickerPeek {
            0%, 100% {
                transform: translateX(0px) rotate(0deg) scale(1);
            }
            35% {
                transform: translateX(-5px) rotate(-2deg) scale(1.03);
            }
            70% {
                transform: translateX(3px) rotate(1.5deg) scale(1.01);
            }
        }

        @keyframes stickerCelebrate {
            0%, 100% {
                transform: translateY(0) scale(1);
            }
            40% {
                transform: translateY(-10px) scale(1.06) rotate(-2deg);
            }
            70% {
                transform: translateY(-4px) scale(1.04) rotate(2deg);
            }
        }

        .sticker-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 20px;
            user-select: none;
            -webkit-user-drag: none;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .sticker-img.is-peek-crop {
            object-fit: cover;
            object-position: center;
        }

        /* Side-by-side Yes & No buttons */
        .actions-wrap {
            position: relative;
            z-index: 15;
            padding-bottom: 4px;
        }

        .button-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            width: 100%;
        }

        .btn {
            appearance: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.02em;
            border-radius: 999px;
            padding: 13px 28px;
            min-width: 124px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            user-select: none;
            transition:
                transform 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.25s ease,
                background 0.25s ease,
                left 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                top 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .btn:active {
            transform: scale(0.95);
        }

        .btn-yes {
            color: #241307;
            background: linear-gradient(135deg, #ffe08a 0%, #ffad66 55%, #ff8274 100%);
            box-shadow:
                0 10px 24px rgba(255, 148, 102, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.55);
        }

        .btn-yes:hover {
            box-shadow:
                0 12px 28px rgba(255, 148, 102, 0.55),
                inset 0 1px 0 rgba(255, 255, 255, 0.65);
        }

        .btn-no {
            color: #fffaf2;
            background: var(--no-bg);
            border: 1.5px solid var(--no-border);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.28);
        }

        .btn-no.is-dodging {
            position: absolute;
            z-index: 30;
            min-width: 112px;
            padding: 11px 22px;
        }

        .btn-continue {
            display: none;
            text-decoration: none;
            color: #241307;
            background: linear-gradient(135deg, #ffe08a 0%, #ffad66 55%, #ff8274 100%);
            box-shadow:
                0 10px 24px rgba(255, 148, 102, 0.42),
                inset 0 1px 0 rgba(255, 255, 255, 0.55);
        }

        .btn-continue.is-visible {
            display: inline-flex;
        }

        .hidden-btn {
            display: none !important;
        }
    </style>
</head>
<body>
    <main class="desktop-stage">
        <section class="mobile-shell" id="mobileShell" aria-label="Ucapan Tahun Baru 2027">
            <div class="particles-layer" id="particlesLayer" aria-hidden="true"></div>
            <div class="confetti-layer" id="confettiLayer" aria-hidden="true"></div>

            <!-- Text di atas -->
            <header class="text-card" id="textCard">
                <h1 class="title-text" id="titleText">Happy New Year 2027 Ayang🤍</h1>
                <p class="body-text" id="bodyText">
                    Sebelum tahun berganti, aku mau minta maaf setulusnya atas semua kesalahan yang pernah aku buat.
                    Di tahun 2027 nanti, mau kah kamu membuka <strong>lembaran baru</strong> bersamaku. Aku janji nggak akan mengulanginya lagi. Mau kan?
                </p>
            </header>

            <!-- GIF / Sticker di tengah -->
            <div class="center-stage" id="centerStage">
                <div class="sticker-frame" id="stickerFrame">
                    <img
                        src="{{ asset('images/sticker-bear.gif') }}"
                        alt="Stiker beruang lucu Tahun Baru"
                        class="sticker-img"
                        id="stickerImg"
                    >
                </div>
            </div>

            <!-- Tombol Yes dan No berdampingan -->
            <footer class="actions-wrap" id="actionsWrap">
                <div class="button-row" id="buttonRow">
                    <button type="button" class="btn btn-yes" id="btnYes">
                        <span>Yes</span>
                        <span aria-hidden="true">🤍</span>
                    </button>

                    <button type="button" class="btn btn-no" id="btnNo">
                        <span>No</span>
                        <span aria-hidden="true">🙅</span>
                    </button>

                    <a
                        href="https://wa.me/6281224581295?text=Halo%20ayang%2C%20aku%20udah%20maafin%20dan%20klik%20Yes%20nih.%20Yuk%20buka%20lembaran%20baru%20di%202027%20%F0%9F%A4%8D"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-continue"
                        id="btnContinue"
                    >
                        <span>Lanjut</span>
                        <span aria-hidden="true">💬</span>
                    </a>
                </div>
            </footer>
        </section>
    </main>

    <script>
        (function () {
            const shell = document.getElementById('mobileShell');
            const textCard = document.getElementById('textCard');
            const titleText = document.getElementById('titleText');
            const bodyText = document.getElementById('bodyText');
            const stickerFrame = document.getElementById('stickerFrame');
            const stickerImg = document.getElementById('stickerImg');
            const btnYes = document.getElementById('btnYes');
            const btnNo = document.getElementById('btnNo');
            const btnContinue = document.getElementById('btnContinue');
            const particlesLayer = document.getElementById('particlesLayer');
            const confettiLayer = document.getElementById('confettiLayer');

            const ASSETS = {
                initial: @json(asset('images/sticker-bear.gif'), JSON_UNESCAPED_SLASHES),
                persuade: @json(asset('images/sticker-peek.gif'), JSON_UNESCAPED_SLASHES),
                yes: @json(asset('images/sticker-hug.gif'), JSON_UNESCAPED_SLASHES),
            };

            const PERSUADE_STAGES = [
                {
                    title: 'Kamu yakin gamau? 🥺',
                    body: '',
                    noLabel: 'No 😅',
                },
                {
                    title: 'Beneran yakin gamau nih? 🤍',
                    body: '',
                    noLabel: 'No 🙈',
                },
                {
                    title: 'Pikirin baik baik ayaang... ✨',
                    body: '',
                    noLabel: 'Yakin No? 👀',
                },
                {
                    title: 'Kamu yakin masih gamau? kasih aku kesempatan ayaang 🙏',
                    body: '',
                    noLabel: 'Eits geser 😜',
                },
            ];

            let noClickCount = 0;
            let lastNoPos = null;

            function spawnSnowParticles() {
                particlesLayer.innerHTML = '';
                for (let i = 0; i < 24; i++) {
                    const flake = document.createElement('span');
                    flake.className = 'snowflake';
                    const size = 2.5 + Math.random() * 4;
                    flake.style.width = `${size}px`;
                    flake.style.height = `${size}px`;
                    flake.style.left = `${Math.random() * 100}%`;
                    flake.style.animationDuration = `${6 + Math.random() * 7}s`;
                    flake.style.animationDelay = `${-Math.random() * 10}s`;
                    flake.style.opacity = `${0.35 + Math.random() * 0.55}`;
                    particlesLayer.appendChild(flake);
                }
            }

            function spawnConfetti() {
                confettiLayer.innerHTML = '';
                const colors = ['#ffd27d', '#ff8577', '#9be7c4', '#ffffff', '#ffb8d1'];
                for (let i = 0; i < 42; i++) {
                    const piece = document.createElement('span');
                    piece.className = 'confetti-piece';
                    piece.style.left = `${4 + Math.random() * 92}%`;
                    piece.style.background = colors[i % colors.length];
                    piece.style.setProperty('--drift', `${(Math.random() - 0.5) * 140}px`);
                    piece.style.setProperty('--spin', `${240 + Math.random() * 460}deg`);
                    piece.style.animationDelay = `${Math.random() * 0.55}s`;
                    confettiLayer.appendChild(piece);
                }
            }

            function animateCardUpdate() {
                textCard.classList.remove('is-updating');
                void textCard.offsetWidth;
                textCard.classList.add('is-updating');
            }

            function rectsOverlap(a, b, padding = 12) {
                return !(
                    a.right + padding < b.left ||
                    a.left - padding > b.right ||
                    a.bottom + padding < b.top ||
                    a.top - padding > b.bottom
                );
            }

            function moveNoButtonSafely() {
                const shellRect = shell.getBoundingClientRect();
                const cardRect = textCard.getBoundingClientRect();
                const stickerRect = stickerFrame.getBoundingClientRect();
                const yesRect = btnYes.getBoundingClientRect();

                if (!btnNo.classList.contains('is-dodging')) {
                    const currentRect = btnNo.getBoundingClientRect();
                    btnNo.classList.add('is-dodging');
                    shell.appendChild(btnNo);
                    btnNo.style.left = `${currentRect.left - shellRect.left}px`;
                    btnNo.style.top = `${currentRect.top - shellRect.top}px`;
                    void btnNo.offsetWidth;
                }

                const noWidth = btnNo.offsetWidth || 116;
                const noHeight = btnNo.offsetHeight || 44;

                const marginX = 16;
                const minY = Math.max(cardRect.bottom - shellRect.top + 14, shellRect.height * 0.34);
                const maxY = shellRect.height - noHeight - 22;
                const maxX = shellRect.width - noWidth - marginX;

                const cardRel = {
                    left: cardRect.left - shellRect.left,
                    top: cardRect.top - shellRect.top,
                    right: cardRect.right - shellRect.left,
                    bottom: cardRect.bottom - shellRect.top,
                };
                const stickerRel = {
                    left: stickerRect.left - shellRect.left,
                    top: stickerRect.top - shellRect.top,
                    right: stickerRect.right - shellRect.left,
                    bottom: stickerRect.bottom - shellRect.top,
                };
                const yesRel = {
                    left: yesRect.left - shellRect.left,
                    top: yesRect.top - shellRect.top,
                    right: yesRect.right - shellRect.left,
                    bottom: yesRect.bottom - shellRect.top,
                };

                let chosen = null;

                for (let attempt = 0; attempt < 60; attempt++) {
                    const x = marginX + Math.random() * Math.max(10, maxX - marginX);
                    const y = minY + Math.random() * Math.max(10, maxY - minY);
                    const candidate = {
                        left: x,
                        top: y,
                        right: x + noWidth,
                        bottom: y + noHeight,
                    };

                    if (rectsOverlap(candidate, cardRel, 10) || rectsOverlap(candidate, yesRel, 16)) {
                        continue;
                    }

                    if (attempt < 45 && rectsOverlap(candidate, stickerRel, 8)) {
                        continue;
                    }

                    if (lastNoPos) {
                        const dist = Math.hypot(x - lastNoPos.x, y - lastNoPos.y);
                        if (dist < 72 && attempt < 35) {
                            continue;
                        }
                    }

                    chosen = { x, y };
                    break;
                }

                if (!chosen) {
                    const fallbackX = lastNoPos && lastNoPos.x < shellRect.width / 2
                        ? Math.max(marginX, maxX - 10)
                        : marginX + 10;
                    const fallbackY = Math.min(maxY, Math.max(minY, shellRect.height * 0.52));
                    chosen = { x: fallbackX, y: fallbackY };
                }

                lastNoPos = chosen;
                btnNo.style.left = `${chosen.x}px`;
                btnNo.style.top = `${chosen.y}px`;
            }

            btnNo.addEventListener('click', function () {
                const stageIndex = Math.min(noClickCount, PERSUADE_STAGES.length - 1);
                const stage = PERSUADE_STAGES[stageIndex];
                noClickCount += 1;

                // Ubah ke gift nomor 1 (beruang ngintip) & teks meyakinkan
                titleText.textContent = stage.title;
                bodyText.innerHTML = stage.body;
                animateCardUpdate();

                stickerImg.src = ASSETS.persuade;
                stickerImg.alt = 'Stiker beruang mengintip meyakinkan';
                stickerImg.classList.add('is-peek-crop');
                stickerFrame.classList.remove('is-celebrating');
                stickerFrame.classList.add('is-peeking');

                btnNo.innerHTML = `<span>${stage.noLabel}</span>`;

                // Sedikit perbesar tombol Yes supaya makin mengundang
                const yesScale = Math.min(1 + noClickCount * 0.05, 1.18);
                btnYes.style.transform = `scale(${yesScale})`;

                // Geser tombol No ke posisi acak yang aman
                moveNoButtonSafely();
            });

            btnYes.addEventListener('click', function () {
                titleText.textContent = 'Makasih Banyak Ya Ayang 🤍';
                bodyText.innerHTML = 'Makasih sudah mau maafin aku dan kasih kesempatan buat buka <strong>lembaran baru</strong> di tahun 2027. Aku harus nya paham situasi kamu akhir-akhir ini sibuk, dan ga seharusnya juga aku terlalu ngekang kamu. Aku janji nggak bakal mengulangi kesalahanku lagi dan lebih pengertian lagi sama kamu. Selamat Tahun Baru 2027, sayang! ✨';
                animateCardUpdate();

                stickerImg.src = ASSETS.yes;
                stickerImg.alt = 'Stiker beruang berpelukan penuh cinta';
                stickerImg.classList.add('is-peek-crop');
                stickerFrame.classList.remove('is-peeking');
                stickerFrame.classList.add('is-celebrating');

                btnYes.classList.add('hidden-btn');
                btnNo.classList.add('hidden-btn');
                btnContinue.classList.add('is-visible');

                spawnConfetti();
            });

            spawnSnowParticles();
        })();
    </script>
</body>
</html>
