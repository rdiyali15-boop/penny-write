<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casino Royale: Wheel of Fortune</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Roboto+Condensed:wght@700&display=swap');

        :root {
            --gold: #FFD700;
            --gold-dim: #C5A000;
            --red-velvet: #800020;
            --felt-green: #355E3B;
            --neon-blue: #00f3ff;
            --neon-pink: #ff00ff;
        }

        body {
            background-color: #1a1a1a;
            background-image: 
                radial-gradient(circle at 50% 50%, #2a2a2a 0%, #111 100%),
                repeating-linear-gradient(45deg, rgba(0,0,0,0.1) 0px, rgba(0,0,0,0.1) 10px, transparent 10px, transparent 20px);
            font-family: 'Roboto Condensed', sans-serif;
            overflow-x: hidden;
            color: white;
        }

        .casino-text {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(to bottom, #fff 0%, #ffd700 50%, #b8860b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5));
        }

        .wheel-container {
            position: relative;
            width: 90vw;
            max-width: 500px;
            aspect-ratio: 1;
            margin: 0 auto;
            filter: drop-shadow(0 0 20px rgba(0,0,0,0.8));
        }

        .wheel-outer-rim {
            position: absolute;
            top: -15px;
            left: -15px;
            right: -15px;
            bottom: -15px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ffd700, #b8860b, #ffd700);
            box-shadow: 
                inset 0 0 20px rgba(0,0,0,0.8),
                0 0 15px rgba(255, 215, 0, 0.5);
            z-index: 0;
        }

        /* Bulb Lights around the rim */
        .bulb-track {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
        }

        .bulb {
            position: absolute;
            width: 12px;
            height: 12px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 0 10px #fff;
            top: 50%;
            left: 50%;
            transform-origin: 0 0; /* will be offset in JS */
        }
        
        .bulb.on {
            background: #ffeb3b;
            box-shadow: 0 0 15px #ffeb3b, 0 0 30px #ff9800;
        }

        canvas {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            transform: rotate(0deg); /* Initial rotation */
        }

        /* The Pointer */
        .pointer-container {
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.5));
        }

        .pointer {
            width: 0; 
            height: 0; 
            border-left: 20px solid transparent;
            border-right: 20px solid transparent;
            border-top: 40px solid #ff3333; /* Main pointer color */
            position: relative;
        }
        
        .pointer::after {
            content: '';
            position: absolute;
            top: -45px;
            left: -20px;
            width: 40px;
            height: 40px;
            background: radial-gradient(circle at 30% 30%, #ff6666, #cc0000);
            border-radius: 50%;
            border: 2px solid white;
        }

        /* Center Hub */
        .center-hub {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            height: 60px;
            background: radial-gradient(circle at 30% 30%, #fff, #ffd700, #b8860b);
            border-radius: 50%;
            z-index: 5;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #5c4000;
            border: 2px solid white;
        }

        /* Controls */
        .spin-btn {
            background: linear-gradient(to bottom, #ff3333 0%, #990000 100%);
            border: 4px solid #ffd700;
            color: white;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 900;
            font-size: 1.5rem;
            padding: 1rem 3rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 
                0 10px 0 #550000,
                0 15px 20px rgba(0,0,0,0.4);
            position: relative;
            overflow: hidden;
        }

        .spin-btn:active {
            transform: translateY(10px);
            box-shadow: 
                0 0 0 #550000,
                0 5px 10px rgba(0,0,0,0.4);
        }

        .spin-btn:disabled {
            filter: grayscale(1);
            cursor: not-allowed;
            transform: translateY(10px);
            box-shadow: none;
        }

        .spin-btn::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(rgba(255,255,255,0.4), transparent);
            transform: rotate(45deg) translateY(-100%);
            animation: sheen 3s infinite;
        }

        @keyframes sheen {
            0% { transform: rotate(45deg) translateY(-100%); }
            20% { transform: rotate(45deg) translateY(100%); }
            100% { transform: rotate(45deg) translateY(100%); }
        }

        /* Result Modal */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 100;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .modal-content {
            background: linear-gradient(135deg, #222, #000);
            border: 2px solid #ffd700;
            padding: 3rem;
            border-radius: 20px;
            text-align: center;
            transform: scale(0.8);
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 0 50px rgba(255, 215, 0, 0.2);
            max-width: 90%;
        }

        .modal-overlay.active .modal-content {
            transform: scale(1);
        }

        .win-amount {
            font-size: 3rem;
            font-family: 'Playfair Display', serif;
            color: #ffd700;
            margin: 1rem 0;
            text-shadow: 0 0 10px rgba(255,215,0,0.5);
        }

        .error-message {
            color: #ff4444;
            margin-top: 1rem;
            font-size: 0.9rem;
            display: none;
        }

        /* Confetti */
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            background-color: #f00;
            z-index: 99;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center py-8">

    <!-- Header -->
    <header class="text-center mb-8 relative z-10">
        <h1 class="text-4xl md:text-6xl font-black casino-text tracking-wider uppercase mb-2">Daily Spin</h1>
        <p class="text-yellow-500 tracking-widest text-sm font-bold">SPIN TO WIN REAL PRIZES</p>
    </header>

    <!-- The Wheel Area -->
    <div class="relative z-10 mb-12">
        <div class="wheel-container">
            <div class="wheel-outer-rim"></div>
            <div class="bulb-track" id="bulbTrack"></div>
            
            <div class="pointer-container">
                <div class="pointer"></div>
            </div>

            <canvas id="wheelCanvas" width="500" height="500"></canvas>
            
            <div class="center-hub">
                <span class="text-yellow-600 font-bold">$</span>
            </div>
        </div>
    </div>

    <!-- Controls -->
    <div class="relative z-10 text-center">
        <button id="spinBtn" class="spin-btn">Spin Now!</button>
        <p id="errorMsg" class="error-message"></p>
    </div>

    <!-- Background Decor -->
    <div class="fixed top-0 left-0 w-full h-full pointer-events-none z-0 overflow-hidden">
        <div class="absolute top-10 left-10 w-32 h-32 bg-purple-500 rounded-full mix-blend-screen filter blur-3xl opacity-20"></div>
        <div class="absolute bottom-10 right-10 w-64 h-64 bg-yellow-500 rounded-full mix-blend-screen filter blur-3xl opacity-10"></div>
    </div>

    <!-- Result Modal -->
    <div id="resultModal" class="modal-overlay">
        <div class="modal-content">
            <h2 id="resultTitle" class="text-2xl font-bold text-white uppercase tracking-wider mb-2"></h2>
            <div class="text-sm text-gray-400 mb-4">You have won</div>
            <div id="resultValue" class="win-amount"></div>
            <button onclick="closeModal()" class="bg-yellow-500 hover:bg-yellow-400 text-black font-bold py-2 px-8 rounded-full transition-colors mt-4">Continue</button>
        </div>
    </div>

    <script>
        // --- Configuration Mapped to PHP ---
        // Must match the order in your spin.php
        const segments = [
            { id: 0, label: "$3", sub: "Freeplay", type: "freeplay_3", color: "#4169E1", isWin: true },
            { id: 1, label: "$5", sub: "Freeplay", type: "freeplay_5", color: "#8A2BE2", isWin: true },
            { id: 2, label: "15%", sub: "Bonus",   type: "bonus_15%",  color: "#228B22", isWin: true },
            { id: 3, label: "Try", sub: "Again",   type: "none",       color: "#333333", isWin: false },
            { id: 4, label: "30%", sub: "Bonus",   type: "bonus_30%",  color: "#FFD700", isWin: true },
            { id: 5, label: "$5", sub: "Cash",     type: "cash_$5",    color: "#DC143C", isWin: true },
            { id: 6, label: "$10", sub: "Cash",    type: "cash_$10",   color: "#00CED1", isWin: true },
            { id: 7, label: "Try", sub: "Again",   type: "none",       color: "#333333", isWin: false },
        ];

        const CANVAS_SIZE = 500;
        const CENTER = CANVAS_SIZE / 2;
        const RADIUS = CANVAS_SIZE / 2 - 20; 
        
        let currentRotation = 0; // Degrees
        let isSpinning = false;

        // Elements
        const canvas = document.getElementById('wheelCanvas');
        const ctx = canvas.getContext('2d');
        const spinBtn = document.getElementById('spinBtn');
        const errorMsg = document.getElementById('errorMsg');
        const modal = document.getElementById('resultModal');
        const resultValueEl = document.getElementById('resultValue');
        const resultTitleEl = document.getElementById('resultTitle');

        // --- Drawing the Wheel ---
        function drawWheel() {
            const arcSize = (2 * Math.PI) / segments.length;

            ctx.clearRect(0, 0, CANVAS_SIZE, CANVAS_SIZE);
            
            segments.forEach((segment, i) => {
                const angle = i * arcSize;
                
                ctx.beginPath();
                ctx.moveTo(CENTER, CENTER);
                ctx.arc(CENTER, CENTER, RADIUS, angle, angle + arcSize);
                ctx.closePath();
                
                ctx.fillStyle = segment.color;
                ctx.fill();
                ctx.strokeStyle = "#fff";
                ctx.lineWidth = 2;
                ctx.stroke();

                // Inner Shadow
                ctx.save();
                ctx.clip();
                const gradient = ctx.createRadialGradient(CENTER, CENTER, 0, CENTER, CENTER, RADIUS);
                gradient.addColorStop(0.5, 'rgba(0,0,0,0)');
                gradient.addColorStop(1, 'rgba(0,0,0,0.2)');
                ctx.fillStyle = gradient;
                ctx.fill();
                ctx.restore();

                // Text
                ctx.save();
                ctx.translate(CENTER, CENTER);
                ctx.rotate(angle + arcSize / 2);
                ctx.textAlign = "right";
                ctx.fillStyle = "#fff";
                ctx.font = "bold 32px 'Roboto Condensed'";
                ctx.shadowColor = "rgba(0,0,0,0.8)";
                ctx.shadowBlur = 4;
                ctx.fillText(segment.label, RADIUS - 40, 10);
                
                // Subtext
                ctx.font = "14px 'Roboto Condensed'";
                ctx.fillText(segment.sub, RADIUS - 40, 30);
                ctx.restore();
            });

            // Inner Ring
            ctx.beginPath();
            ctx.arc(CENTER, CENTER, 40, 0, 2 * Math.PI);
            ctx.fillStyle = "#222";
            ctx.fill();
            ctx.strokeStyle = "#ffd700";
            ctx.lineWidth = 4;
            ctx.stroke();
        }

        // --- Bulb Lights ---
        function createBulbs() {
            const track = document.getElementById('bulbTrack');
            const bulbCount = 24;
            const radius = 265; 

            for(let i=0; i<bulbCount; i++) {
                const angle = (i / bulbCount) * 2 * Math.PI;
                const x = 250 + radius * Math.cos(angle);
                const y = 250 + radius * Math.sin(angle);
                
                const bulb = document.createElement('div');
                bulb.className = 'bulb';
                bulb.style.left = `${x}px`;
                bulb.style.top = `${y}px`;
                bulb.style.transform = `translate(-50%, -50%)`;
                track.appendChild(bulb);
            }
        }

        function animateBulbs() {
            const bulbs = document.querySelectorAll('.bulb');
            let counter = 0;
            setInterval(() => {
                bulbs.forEach((b, i) => {
                    b.classList.remove('on');
                    if ((i + counter) % 2 === 0) b.classList.add('on');
                });
                counter++;
            }, 500);
        }

        // --- Logic ---
        function easeOutCubic(t) { return 1 - Math.pow(1 - t, 3); }

        async function triggerSpin() {
            if (isSpinning) return;
            errorMsg.style.display = 'none';
            spinBtn.disabled = true;
            spinBtn.innerText = "Processing...";

            try {
                // CALL YOUR PHP SCRIPT
                const response = await fetch('spin.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
                });

                const data = await response.json();

                if (!data.success) {
                    handleError(data.reason);
                    return;
                }

                // Success! Start Animation
                spinBtn.innerText = "Spinning...";
                isSpinning = true;
                startWheelAnimation(data.prize_type, data.prize_label);

            } catch (error) {
                console.error("Spin error:", error);
                handleError("connection_error");
            }
        }

        function handleError(reason) {
            spinBtn.disabled = false;
            spinBtn.innerText = "Spin Now!";
            errorMsg.style.display = 'block';
            
            const messages = {
                'not_logged_in': 'Please log in to spin.',
                'user_not_found': 'User account not found.',
                'not_approved': 'Your account is not approved yet.',
                'already_spun': 'You have already spun today! Come back tomorrow.',
                'invalid_method': 'Invalid request.',
                'connection_error': 'Server connection failed. Try again.'
            };
            
            errorMsg.innerText = messages[reason] || "An unexpected error occurred.";
        }

        function startWheelAnimation(prizeType, prizeLabel) {
            // Find all segments that match the prize type
            const matchingIndices = segments
                .map((seg, index) => seg.type === prizeType ? index : -1)
                .filter(index => index !== -1);

            // If multiple segments match (e.g. "Try Again"), pick one randomly so visuals vary
            const targetIndex = matchingIndices[Math.floor(Math.random() * matchingIndices.length)];
            const targetSegment = segments[targetIndex];

            // Math to Calculate Rotation
            // 0 deg on canvas (CSS rotation 0) places segment 0 at 3 o'clock.
            // Pointer is at 12 o'clock (270 deg relative to 3 o'clock).
            // To land Segment X at 12 o'clock, we need to rotate the canvas.
            
            const arcSize = 360 / segments.length; // 45 deg
            
            // Randomize landing spot within the segment (avoid landing on lines)
            const randomOffset = (Math.random() * arcSize * 0.8) - (arcSize * 0.4); 
            
            // Formula to land specific index at top (270deg)
            // TargetRotation = 270 - (Index * Arc) - (Arc/2 for center)
            const landingAngle = 270 - (targetIndex * arcSize) - (arcSize / 2);
            
            // Add multiple full spins (5 spins = 1800 deg)
            const totalSpins = 360 * 5; 
            
            // Current rotation is starting point. Add spins and adjustment.
            // We calculate target relative to current to ensure smooth forward spin
            // We need to modulo current rotation to keep numbers sane, but for CSS transition simply adding is smoother
            
            // Calculate a target that is definitely greater than current rotation
            const targetRotation = currentRotation + totalSpins + (landingAngle - (currentRotation % 360));
            
            // Adjust if calculation results in negative or backward movement (rare edge case in modular math)
            const finalRotation = targetRotation + 360 + randomOffset;

            // Animate
            const duration = 5000;
            const startTime = performance.now();

            function animate(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const easedProgress = easeOutCubic(progress);

                const currentAngle = currentRotation + (finalRotation - currentRotation) * easedProgress;
                canvas.style.transform = `rotate(${currentAngle}deg)`;

                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    isSpinning = false;
                    currentRotation = currentAngle; // Save state
                    finishSpin(targetSegment);
                }
            }

            requestAnimationFrame(animate);
        }

        function finishSpin(segment) {
            spinBtn.disabled = true; // Keep disabled until page reload or manual reset if allowed
            spinBtn.innerText = "Spin Complete";

            if (segment.isWin) {
                resultTitleEl.innerText = "Congratulations!";
                resultTitleEl.style.color = "#ffd700";
                resultValueEl.innerText = `${segment.label} ${segment.sub}`;
                createConfetti();
            } else {
                resultTitleEl.innerText = "Bad Luck!";
                resultTitleEl.style.color = "#ff4444";
                resultValueEl.innerText = "Better Luck Next Time";
            }

            setTimeout(() => {
                modal.classList.add('active');
            }, 500);
        }

        function closeModal() {
            modal.classList.remove('active');
            document.querySelectorAll('.confetti').forEach(c => c.remove());
            // Optional: Reload page to update user balance in header if you have PHP rendering it
            // window.location.reload(); 
        }

        function createConfetti() {
            const colors = ['#f00', '#0f0', '#00f', '#ff0', '#0ff', '#f0f'];
            for (let i = 0; i < 100; i++) {
                const conf = document.createElement('div');
                conf.className = 'confetti';
                conf.style.left = Math.random() * 100 + 'vw';
                conf.style.top = -10 + 'px';
                conf.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                conf.style.transform = `rotate(${Math.random() * 360}deg)`;
                
                const duration = Math.random() * 3 + 2;
                conf.style.transition = `top ${duration}s ease-in, transform ${duration}s linear`;
                
                document.body.appendChild(conf);

                setTimeout(() => {
                    conf.style.top = '110vh';
                    conf.style.transform = `rotate(${Math.random() * 360 + 720}deg)`;
                }, 100);

                setTimeout(() => conf.remove(), duration * 1000);
            }
        }

        // --- Init ---
        window.addEventListener('load', () => {
            drawWheel();
            createBulbs();
            animateBulbs();
            spinBtn.addEventListener('click', triggerSpin);
        });

    </script>
</body>
</html>