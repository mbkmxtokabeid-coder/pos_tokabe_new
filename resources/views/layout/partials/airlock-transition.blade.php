@php
    $shouldPlayAirlockOpen = session()->pull('tkb_airlock_open', false) ? true : false;
@endphp

<style>
    /* =========================================================================
       TOKABE AIRLOCK BLAST DOORS + ASTRONAUT (HIJAU & PUTIH TKB — PC & MOBILE)
       ========================================================================= */
    #tkb-airlock-stage {
        position: fixed;
        inset: 0;
        z-index: 99999;
        pointer-events: none;
        overflow: hidden;
        display: none;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }
    #tkb-airlock-stage.active {
        display: block;
        pointer-events: all;
    }
    #tkb-airlock-stage .airlock-door {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 50.2vw;
        background: linear-gradient(135deg, #006B30 0%, #008F40 52%, #007A37 100%);
        border: 5px solid #005C29;
        box-shadow: inset 0 0 56px rgba(0, 48, 22, 0.55), 0 0 36px rgba(0, 48, 22, 0.45);
        display: flex;
        align-items: center;
        z-index: 22;
        will-change: transform;
        box-sizing: border-box;
    }
    #tkb-airlock-left {
        left: 0;
        justify-content: flex-end;
        border-right: 6px solid #f59e0b;
        transform: translateX(-105%);
    }
    #tkb-airlock-right {
        right: 0;
        justify-content: flex-start;
        border-left: 6px solid #f59e0b;
        transform: translateX(105%);
    }
    /* Saat baru berhasil login: langsung render tertutup pada first paint (anti-flicker) */
    #tkb-airlock-stage.init-closed #tkb-airlock-left,
    #tkb-airlock-stage.init-closed #tkb-airlock-right {
        transform: translateX(0%);
    }
    #tkb-airlock-stage .hazard-stripe {
        width: 18px;
        height: 100%;
        flex-shrink: 0;
        background: repeating-linear-gradient(
            -45deg,
            #f59e0b,
            #f59e0b 14px,
            #0f172a 14px,
            #0f172a 28px
        );
    }
    #tkb-airlock-stage .airlock-label-left {
        margin-right: clamp(20px, 4vw, 46px);
        padding-left: 12px;
        text-align: right;
        max-width: calc(100% - 42px);
    }
    #tkb-airlock-stage .airlock-label-right {
        margin-left: clamp(20px, 4vw, 46px);
        padding-right: 12px;
        text-align: left;
        max-width: calc(100% - 42px);
    }
    #tkb-airlock-stage .airlock-kicker {
        margin: 0 0 5px 0;
        font-size: clamp(9.5px, 1.5vw, 12.5px);
        font-weight: 700;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #D1FAE5 !important;
        text-shadow: 0 1px 4px rgba(0, 48, 22, 0.45);
    }
    #tkb-airlock-stage .airlock-heading {
        margin: 0;
        font-size: clamp(16px, 3.2vw, 30px);
        font-weight: 800;
        letter-spacing: 0.06em;
        color: #FFFFFF !important;
        line-height: 1.15;
        text-shadow: 0 2px 10px rgba(0, 48, 22, 0.4);
        word-break: break-word;
    }
    @media (max-width: 639.98px) {
        #tkb-airlock-stage .hazard-stripe {
            width: 10px;
        }
        #tkb-airlock-stage .airlock-label-left {
            margin-right: 10px;
            padding-left: 8px;
        }
        #tkb-airlock-stage .airlock-label-right {
            margin-left: 10px;
            padding-right: 8px;
        }
        #tkb-actor-astronaut {
            width: 112px !important;
            height: 112px !important;
        }
    }
    #tkb-airlock-particles {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 32;
    }
    #tkb-airlock-stage .spark-particle {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        z-index: 32;
    }
    #tkb-actor-astronaut {
        position: absolute;
        width: 175px;
        height: 175px;
        top: 0;
        left: 0;
        display: none;
        will-change: transform, opacity;
        filter: drop-shadow(0 16px 26px rgba(0, 48, 22, 0.45));
        z-index: 35;
        pointer-events: none;
    }
    #tkb-actor-astronaut svg {
        width: 100%;
        height: 100%;
        display: block;
    }
</style>

<div id="tkb-airlock-stage" class="{{ $shouldPlayAirlockOpen ? 'active init-closed' : '' }}" aria-hidden="true">
    <div id="tkb-airlock-left" class="airlock-door">
        <div class="airlock-label-left">
            <p class="airlock-kicker" id="tkb-airlock-left-kicker">{{ $shouldPlayAirlockOpen ? 'PT. TOTAL KARYA BERKAH' : 'PT. TOTAL KARYA BERKAH' }}</p>
            <p class="airlock-heading" id="tkb-airlock-left-heading">WELCOME TO</p>
        </div>
        <div class="hazard-stripe"></div>
    </div>

    <div id="tkb-airlock-right" class="airlock-door">
        <div class="hazard-stripe"></div>
        <div class="airlock-label-right">
            <p class="airlock-kicker" id="tkb-airlock-status-label">{{ $shouldPlayAirlockOpen ? 'ACCESS GRANTED' : 'LOGOUT • SEALED' }}</p>
            <p class="airlock-heading" id="tkb-airlock-main-label">POS TOKABE</p>
        </div>
    </div>

    <div id="tkb-airlock-particles"></div>

    <div id="tkb-actor-astronaut">
        <svg viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="tkbAstroVisor" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#34d399"/>
                    <stop offset="50%" stop-color="#008f40"/>
                    <stop offset="100%" stop-color="#064e3b"/>
                </linearGradient>
            </defs>
            <!-- Ransel -->
            <rect x="64" y="96" width="52" height="68" rx="14" fill="#e2efe7" stroke="#006b30" stroke-width="3.5"/>
            <!-- Kaki -->
            <path d="M98 164 L76 198 C72 204 76 212 84 212 L98 212 C104 212 107 206 106 200 L114 168" fill="#ffffff" stroke="#14532d" stroke-width="3.5" stroke-linejoin="round"/>
            <path d="M138 164 L126 202 C124 208 130 214 138 214 L152 214 C158 214 160 206 158 200 L152 164" fill="#ffffff" stroke="#14532d" stroke-width="3.5" stroke-linejoin="round"/>
            <!-- Badan -->
            <rect x="90" y="98" width="66" height="72" rx="22" fill="#ffffff" stroke="#14532d" stroke-width="3.5"/>
            <rect x="91" y="144" width="64" height="9" fill="#008f40"/>
            <!-- Panel Dada -->
            <rect x="108" y="114" width="32" height="22" rx="5" fill="#ecfdf5" stroke="#006b30" stroke-width="2.5"/>
            <circle cx="117" cy="125" r="3.5" fill="#008f40"/>
            <circle cx="128" cy="122" r="2.5" fill="#34d399"/>
            <circle cx="134" cy="122" r="2.5" fill="#10b981"/>
            <!-- Tangan -->
            <path d="M92 114 L52 98 C44 96 42 104 46 110 C50 116 58 118 64 118 L92 128" fill="#ffffff" stroke="#14532d" stroke-width="3.5" stroke-linejoin="round"/>
            <circle cx="50" cy="106" r="9.5" fill="#008f40" stroke="#14532d" stroke-width="3"/>
            <path d="M152 114 L196 106 C204 104 208 112 204 118 C200 124 192 126 186 126 L150 132" fill="#ffffff" stroke="#14532d" stroke-width="3.5" stroke-linejoin="round"/>
            <circle cx="198" cy="114" r="9.5" fill="#008f40" stroke="#14532d" stroke-width="3"/>
            <!-- Helm -->
            <circle cx="124" cy="68" r="42" fill="#ffffff" stroke="#14532d" stroke-width="3.5"/>
            <line x1="158" y1="50" x2="172" y2="30" stroke="#006b30" stroke-width="3.5" stroke-linecap="round"/>
            <circle cx="173" cy="28" r="4.5" fill="#34d399"/>
            <!-- Visor -->
            <rect x="96" y="44" width="62" height="44" rx="20" fill="url(#tkbAstroVisor)" stroke="#064e3b" stroke-width="3"/>
            <path d="M106 58 C109 51, 118 49, 128 49" stroke="white" stroke-width="3.5" stroke-linecap="round" opacity="0.85"/>
        </svg>
    </div>
</div>

<script>
(function () {
    'use strict';

    var stage = document.getElementById('tkb-airlock-stage');
    var doorLeft = document.getElementById('tkb-airlock-left');
    var doorRight = document.getElementById('tkb-airlock-right');
    var leftHeading = document.getElementById('tkb-airlock-left-heading');
    var statusLabel = document.getElementById('tkb-airlock-status-label');
    var mainLabel = document.getElementById('tkb-airlock-main-label');
    var actor = document.getElementById('tkb-actor-astronaut');
    var particlesLayer = document.getElementById('tkb-airlock-particles');
    var isAirlockRunning = false;
    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function easeInOutCubic(t) {
        return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
    }

    function spawnAirlockSparks(cx, cy, count) {
        if (!particlesLayer) return;
        var colors = ['#ffffff', '#d1fae5', '#34d399', '#10b981'];
        for (var i = 0; i < count; i++) {
            var p = document.createElement('div');
            p.className = 'spark-particle';
            var size = Math.random() * 9 + 4;
            p.style.width = size + 'px';
            p.style.height = size + 'px';
            p.style.left = cx + 'px';
            p.style.top = cy + 'px';
            var color = colors[Math.floor(Math.random() * colors.length)];
            p.style.background = color;
            p.style.boxShadow = '0 0 12px ' + color;
            particlesLayer.appendChild(p);

            var angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.4;
            var dist = 75 + Math.random() * 145;
            if (p.animate) {
                p.animate([
                    { transform: 'translate(-50%, -50%) scale(1)', opacity: 1 },
                    { transform: 'translate(' + (Math.cos(angle) * dist) + 'px, ' + (Math.sin(angle) * dist) + 'px) scale(0.1)', opacity: 0 }
                ], { duration: 580, easing: 'ease-out', fill: 'forwards' });
            }
            (function (el) { setTimeout(function () { el.remove(); }, 620); })(p);
        }
    }

    function resetAirlockStage() {
        if (!stage) return;
        stage.classList.remove('active', 'init-closed');
        if (actor) {
            actor.style.display = 'none';
            actor.style.opacity = '1';
        }
        if (particlesLayer) particlesLayer.innerHTML = '';
        isAirlockRunning = false;
    }

    function getAstroBasePos(w, h) {
        var isMobile = w < 640;
        var astroSize = isMobile ? 112 : 175;
        var ax = isMobile ? (w * 0.5 - astroSize / 2) : (w * 0.06);
        var ay = isMobile ? (h * 0.24 - astroSize / 2) : (h * 0.5 - astroSize / 2);
        return { x: ax, y: ay, isMobile: isMobile };
    }

    // 1. BUKA PINTU SAAT BERHASIL LOGIN
    function runAirlockOpen() {
        if (!stage || !doorLeft || !doorRight || !actor) return;
        if (prefersReduced) {
            resetAirlockStage();
            return;
        }

        isAirlockRunning = true;
        var w = window.innerWidth;
        var h = window.innerHeight;
        var pos = getAstroBasePos(w, h);
        var duration = 1000;
        var startTime = performance.now();

        stage.classList.add('active');
        stage.classList.remove('init-closed');
        doorLeft.style.transform = 'translateX(0%)';
        doorRight.style.transform = 'translateX(0%)';
        actor.style.display = 'block';
        actor.style.transform = 'translate(' + pos.x + 'px, ' + pos.y + 'px) rotate(8deg)';
        if (leftHeading) leftHeading.textContent = 'WELCOME TO';
        if (statusLabel) statusLabel.textContent = 'ACCESS GRANTED';
        if (mainLabel) mainLabel.textContent = 'POS TOKABE';

        var sparked = false;

        function frameOpen(now) {
            var t = Math.min((now - startTime) / duration, 1);

            if (t < 0.25) {
                if (!sparked) {
                    spawnAirlockSparks(w / 2, h / 2, 18);
                    sparked = true;
                }
                doorLeft.style.transform = 'translateX(0%)';
                doorRight.style.transform = 'translateX(0%)';
            } else {
                var p = easeInOutCubic((t - 0.25) / 0.75);
                doorLeft.style.transform = 'translateX(' + (-p * 105) + '%)';
                doorRight.style.transform = 'translateX(' + (p * 105) + '%)';
                if (pos.isMobile) {
                    actor.style.transform = 'translate(' + pos.x + 'px, ' + (pos.y - p * 180) + 'px) rotate(' + (8 - p * 18) + 'deg)';
                } else {
                    actor.style.transform = 'translate(' + (pos.x - p * 260) + 'px, ' + pos.y + 'px) rotate(' + (8 - p * 18) + 'deg)';
                }
                actor.style.opacity = String(Math.max(0, 1 - p * 1.15));
            }

            if (t < 1) {
                requestAnimationFrame(frameOpen);
            } else {
                resetAirlockStage();
            }
        }
        requestAnimationFrame(frameOpen);
    }

    // 2. TUTUP PINTU SAAT LOGOUT
    window.triggerTokabeLogout = function (event) {
        if (event) event.preventDefault();
        var logoutForm = document.getElementById('logout-form');
        if (!logoutForm) return;

        if (isAirlockRunning) return;
        if (!stage || !doorLeft || !doorRight || !actor || prefersReduced) {
            logoutForm.submit();
            return;
        }

        isAirlockRunning = true;
        var w = window.innerWidth;
        var h = window.innerHeight;
        var pos = getAstroBasePos(w, h);
        var duration = 880;
        var startTime = performance.now();

        stage.classList.remove('init-closed');
        stage.classList.add('active');
        doorLeft.style.transform = 'translateX(-105%)';
        doorRight.style.transform = 'translateX(105%)';
        actor.style.display = 'block';
        actor.style.opacity = '1';
        if (leftHeading) leftHeading.textContent = 'GOODBYE';
        if (statusLabel) statusLabel.textContent = 'LOGOUT • SEALED';
        if (mainLabel) mainLabel.textContent = 'POS TOKABE';

        var sealed = false;

        function frameClose(now) {
            var t = Math.min((now - startTime) / duration, 1);

            if (t < 0.72) {
                var p = easeInOutCubic(t / 0.72);
                doorLeft.style.transform = 'translateX(' + (-105 + p * 105) + '%)';
                doorRight.style.transform = 'translateX(' + (105 - p * 105) + '%)';
                actor.style.transform = 'translate(' + pos.x + 'px, ' + (pos.y - Math.sin(p * Math.PI) * 32) + 'px) rotate(' + (p * 10) + 'deg)';
            } else {
                if (!sealed) {
                    spawnAirlockSparks(w / 2, h / 2, 20);
                    sealed = true;
                }
                doorLeft.style.transform = 'translateX(0%)';
                doorRight.style.transform = 'translateX(0%)';
            }

            if (t < 1) {
                requestAnimationFrame(frameClose);
            } else {
                logoutForm.submit();
            }
        }
        requestAnimationFrame(frameClose);
    };

    @if ($shouldPlayAirlockOpen)
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', runAirlockOpen);
        } else {
            runAirlockOpen();
        }
    @endif
})();
</script>
