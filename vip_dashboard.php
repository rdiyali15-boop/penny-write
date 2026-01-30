<?php
session_start();
require_once __DIR__ . '/db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: vip_login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, name, status, last_spin_at FROM users WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: vip_login.php');
    exit;
}

$statusMessage = $user['status'] === 'approved'
    ? 'VIP Status: Approved'
    : 'Status: ' . htmlspecialchars($user['status']) . ' (Not Approved)';

$statusColor = $user['status'] === 'approved' ? 'text-green-400' : 'text-red-500';

$lastSpinInfo = empty($user['last_spin_at'])
    ? 'You have not spun the wheel yet.'
    : 'Last spin: ' . htmlspecialchars($user['last_spin_at']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

<!-- Meta tags to prevent caching -->
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">

<title>VIP Daily Spin</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Roboto+Condensed:wght@700&display=swap');

body {
    background-color: #050505;
    /* Static fallback */
    background-image: radial-gradient(circle at 50% 50%, #1a1a1a 0%, #000 100%);
    font-family:'Roboto Condensed',sans-serif;
    color:white;
    overflow-x:hidden;
    min-height: 100vh;
    position: relative;
}

/* Ambient Casino Background Effect */
.bg-spotlights {
    position: fixed;
    inset: 0;
    pointer-events: none;
    z-index: -1;
    background: 
        radial-gradient(circle at 10% 20%, rgba(65, 105, 225, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255, 215, 0, 0.05) 0%, transparent 50%);
    animation: moveSpotlights 8s ease-in-out infinite alternate;
}

@keyframes moveSpotlights {
    0% { opacity: 0.6; transform: scale(1); }
    100% { opacity: 1; transform: scale(1.1); }
}

.casino-text {
    font-family:'Playfair Display',serif;
    /* Shimmer Gradient */
    background: linear-gradient(90deg, #b8860b 0%, #ffd700 25%, #fff 50%, #ffd700 75%, #b8860b 100%);
    background-size: 200% auto;
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    animation: shimmer 3s linear infinite;
}

@keyframes shimmer {
    to { background-position: 200% center; }
}

.wheel-container {
    width:90vw;
    max-width:360px;
    aspect-ratio:1;
    position:relative;
    margin:auto;
    /* Breathing Glow */
    animation: wheelGlow 4s infinite ease-in-out;
}

@keyframes wheelGlow {
    0%, 100% { filter: drop-shadow(0 0 15px rgba(255, 215, 0, 0.05)); }
    50% { filter: drop-shadow(0 0 25px rgba(255, 215, 0, 0.25)); }
}

canvas {
    width:100%;
    height:100%;
    border-radius:50%;
    will-change:transform;
}

.pointer-container {
    position:absolute;
    top:-18px;
    left:50%;
    transform:translateX(-50%);
    z-index:10;
}

.pointer {
    width:0;height:0;
    border-left:14px solid transparent;
    border-right:14px solid transparent;
    border-top:28px solid #ff3333;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.8));
}

.spin-btn {
    background:linear-gradient(to bottom, #ff3333 0%, #cc0000 100%);
    border:3px solid #ffd700;
    border-radius:999px;
    padding:.8rem 2.2rem;
    font-size:1.2rem;
    font-weight:900;
    touch-action:manipulation;
    box-shadow: 
        0 4px 0 #550000,
        0 0 15px rgba(255, 51, 51, 0.3);
    transition: transform 0.1s, box-shadow 0.1s;
    text-shadow: 0 1px 2px rgba(0,0,0,0.3);
    position: relative;
    overflow: hidden;
}

/* Button sheen effect */
.spin-btn::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(to right, transparent, rgba(255,255,255,0.3), transparent);
    transform: rotate(45deg) translate(-100%, -100%);
    animation: btnSheen 3s infinite;
}

@keyframes btnSheen {
    0%, 80% { transform: rotate(45deg) translate(-100%, -100%); }
    100% { transform: rotate(45deg) translate(100%, 100%); }
}

.spin-btn:active {
    transform: translateY(4px);
    box-shadow: 0 0 5px rgba(255, 51, 51, 0.5);
}

.spin-btn:disabled {
    opacity:.6;
    transform: translateY(4px);
    box-shadow: none;
    filter: grayscale(1);
    animation: none;
}

.spin-btn:disabled::after {
    display: none;
}

.modal-overlay {
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.9);
    display:flex;
    align-items:center;
    justify-content:center;
    opacity:0;
    pointer-events:none;
    transition:.3s;
    z-index: 50;
    padding: 20px;
}

.modal-overlay.active {
    opacity:1;
    pointer-events:auto;
}

.modal-content {
    background:#111;
    border:2px solid #ffd700;
    border-radius:16px;
    padding:2rem;
    width: 100%;
    max-width: 320px;
    text-align:center;
    box-shadow: 0 0 50px rgba(255, 215, 0, 0.15);
}

.win-amount {
    font-size:2.2rem;
    color:#ffd700;
    font-family:'Playfair Display',serif;
    line-height: 1.2;
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
}

.confetti {
    position:fixed;
    width:8px;
    height:8px;
    z-index:99;
}

@media (prefers-reduced-motion: reduce) {
    .confetti, .bg-spotlights, .casino-text, .wheel-container, .spin-btn::after { 
        animation: none !important; 
    }
}
</style>
</head>

<body class="min-h-screen flex flex-col items-center justify-center py-6">

<!-- Ambient Background -->
<div class="bg-spotlights"></div>

<header class="text-center mb-6 px-4 w-full max-w-md relative z-10">
    <div class="flex justify-between items-center mb-4">
        <a href="/" class="text-yellow-500 text-xs font-bold uppercase tracking-widest border border-yellow-500 rounded px-2 py-1 hover:bg-yellow-500 hover:text-black transition-colors">Home</a>
    </div>
    
    <h1 class="text-4xl casino-text mb-2 font-black uppercase tracking-wider">Daily Spin</h1>
    <div class="bg-white/5 border border-white/10 backdrop-blur-md rounded-xl p-4 shadow-2xl">
        <p class="text-gray-300 text-sm">Welcome</p>
        <p class="text-xl text-yellow-400 font-bold font-serif tracking-wide"><?=htmlspecialchars($user['name'])?></p>
        <div class="h-px w-full bg-gradient-to-r from-transparent via-white/20 to-transparent my-2"></div>
        <p class="<?=$statusColor?> text-xs font-bold uppercase tracking-widest"><?=$statusMessage?></p>
        <p class="text-[10px] text-gray-500 mt-1 font-mono"><?=$lastSpinInfo?></p>
    </div>
</header>

<div class="wheel-container mb-8 z-10">
    <div class="pointer-container"><div class="pointer"></div></div>
    <canvas id="wheelCanvas"></canvas>
</div>

<div class="text-center w-full max-w-xs pb-10 z-10">
    <button id="spinBtn" class="spin-btn w-full">Spin Now</button>
    <p id="errorMsg" class="text-red-400 text-sm mt-3 hidden bg-black/80 backdrop-blur border border-red-500/30 p-2 rounded shadow-lg"></p>
</div>

<div id="resultModal" class="modal-overlay">
    <div class="modal-content">
        <h2 id="resultTitle" class="text-xl font-bold text-white mb-2 uppercase tracking-wider"></h2>
        <div class="h-0.5 w-12 bg-yellow-500 mx-auto mb-4"></div>
        <div id="resultValue" class="win-amount mb-6"></div>
        <button onclick="closeModal()" class="w-full bg-yellow-500 hover:bg-yellow-400 text-black font-bold py-3 rounded-xl uppercase tracking-widest text-sm shadow-lg transition-colors">Continue</button>
    </div>
</div>

<script>
const segments = [
 {label:"$3",sub:"Freeplay",type:"freeplay_3",color:"#4169E1",isWin:true},
 {label:"$5",sub:"Freeplay",type:"freeplay_5",color:"#8A2BE2",isWin:true},
 {label:"15%",sub:"Bonus",type:"bonus_15%",color:"#228B22",isWin:true},
 {label:"Try",sub:"Again",type:"none",color:"#333",isWin:false},
 {label:"30%",sub:"Bonus",type:"bonus_30%",color:"#FFD700",isWin:true},
 {label:"$5",sub:"Cash",type:"cash_$5",color:"#DC143C",isWin:true},
 {label:"$10",sub:"Cash",type:"cash_$10",color:"#00CED1",isWin:true},
 {label:"Try",sub:"Again",type:"none",color:"#333",isWin:false},
];

const canvas = document.getElementById('wheelCanvas');
const ctx = canvas.getContext('2d');
const spinBtn = document.getElementById('spinBtn');
const errorMsg = document.getElementById('errorMsg');
const modal = document.getElementById('resultModal');
const resultTitle = document.getElementById('resultTitle');
const resultValue = document.getElementById('resultValue');

let currentRotation = 0;
let isSpinning = false;

function resizeCanvas() {
    // Ensures sharp rendering on high DPI screens
    const dpr = window.devicePixelRatio || 1;
    // Calculate display size (max 360px or 90% of width)
    const rect = canvas.parentElement.getBoundingClientRect();
    const size = rect.width;
    
    // Set actual size in memory (scaled to account for extra pixel density)
    canvas.width = size * dpr;
    canvas.height = size * dpr;
    
    // Normalize coordinate system to use css pixels
    ctx.scale(dpr, dpr);
}

// Initial resize
resizeCanvas();
// Handle orientation changes/resizing
window.addEventListener('resize', () => {
    resizeCanvas();
    drawWheel(); // Redraw immediately after resize
});

function drawWheel() {
    // We use the CSS width because we scaled the context
    const size = canvas.width / (window.devicePixelRatio || 1);
    const center = size/2;
    const radius = center-5; // slightly less padding
    const arc = 2*Math.PI/segments.length;

    ctx.clearRect(0,0,size,size);

    segments.forEach((seg,i)=>{
        const angle = i*arc;
        ctx.beginPath();
        ctx.moveTo(center,center);
        ctx.arc(center,center,radius,angle,angle+arc);
        ctx.fillStyle=seg.color;
        ctx.fill();
        ctx.strokeStyle="#fff";
        ctx.lineWidth=2;
        ctx.stroke();

        ctx.save();
        ctx.translate(center,center);
        ctx.rotate(angle+arc/2);
        ctx.textAlign="right";
        ctx.fillStyle="#fff";
        
        // Responsive font size
        const fontSize = size < 300 ? 16 : 20;
        ctx.font=`bold ${fontSize}px Roboto Condensed`;
        ctx.fillText(seg.label,radius-20,5);
        
        ctx.font=`${fontSize * 0.6}px Roboto Condensed`;
        ctx.fillText(seg.sub,radius-20,20);
        ctx.restore();
    });
    
    // Center Hub with gradient
    const hubGradient = ctx.createRadialGradient(center, center, 5, center, center, size * 0.15);
    hubGradient.addColorStop(0, "#333");
    hubGradient.addColorStop(1, "#111");
    
    ctx.beginPath();
    ctx.arc(center, center, size * 0.15, 0, 2 * Math.PI);
    ctx.fillStyle = hubGradient;
    ctx.fill();
    ctx.strokeStyle = "#ffd700";
    ctx.lineWidth = 3;
    ctx.stroke();
    
    // Dollar Sign
    ctx.fillStyle = "#ffd700";
    ctx.font = `bold ${size * 0.15}px serif`;
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillText("$", center, center + 2);
}
drawWheel();

spinBtn.onclick = async ()=>{
    if(isSpinning) return;
    spinBtn.disabled=true;
    spinBtn.textContent = "Spinning...";
    errorMsg.classList.add('hidden');

    try{
        const r = await fetch('spin.php',{method:'POST'});
        // Handle non-JSON response gracefully
        const text = await r.text();
        let d;
        try {
            d = JSON.parse(text);
        } catch(e) {
            console.error("Server error:", text);
            throw "Server error. Please try again.";
        }
        
        if(!d.success) throw d.reason;

        isSpinning=true;
        animateSpin(d.prize_type);
    }catch(e){
        spinBtn.disabled=false;
        spinBtn.textContent = "Spin Now";
        
        // User friendly error mapping
        let msg = "Spin unavailable. Try again later.";
        if (e === 'not_approved') msg = "Your VIP status is not approved.";
        if (e === 'already_spun') msg = "You've already spun today! Come back tomorrow.";
        if (e === 'not_logged_in') msg = "Please log in again.";
        
        errorMsg.textContent = msg;
        errorMsg.classList.remove('hidden');
    }
};

function animateSpin(type){
    const matches = segments.map((s,i)=>s.type===type?i:-1).filter(i=>i>-1);
    // If multiple segments match (e.g. Try Again), pick one randomly
    const index = matches[Math.floor(Math.random()*matches.length)];
    
    const arc = 360/segments.length;
    // Calculate target angle to land the specific segment at the TOP (270 degrees)
    // Adding randomness within the wedge
    const randomOffset = (Math.random() * arc * 0.8) - (arc * 0.4); 
    const target = 270 - (index*arc + arc/2) + randomOffset;
    
    const spins = 360*5; // 5 full spins
    const start = performance.now();
    const duration = 4000;

    function frame(t){
        const p = Math.min((t-start)/duration,1);
        // Ease out cubic
        const ease = 1-Math.pow(1-p,3);
        const angle = currentRotation + (spins+target-currentRotation%360)*ease;
        canvas.style.transform=`rotate(${angle}deg)`;
        if(p<1) requestAnimationFrame(frame);
        else finishSpin(segments[index],angle);
    }
    requestAnimationFrame(frame);
}

function finishSpin(seg,angle){
    currentRotation=angle;
    isSpinning=false;
    spinBtn.textContent = "Completed";
    
    resultTitle.textContent=seg.isWin?"WINNER!":"Bad Luck";
    resultTitle.className = seg.isWin ? "text-xl font-bold text-yellow-400 mb-1 uppercase" : "text-xl font-bold text-gray-400 mb-1 uppercase";
    
    resultValue.textContent=seg.isWin?`${seg.label} ${seg.sub}`:"Better luck next time";
    modal.classList.add('active');
    if(seg.isWin) confetti();
}

function closeModal(){
    modal.classList.remove('active');
    setTimeout(()=>location.reload(),500);
}

function confetti(){
    // Reduced particle count for mobile
    const count = window.innerWidth < 640 ? 30 : 60;
    
    for(let i=0;i<count;i++){
        const c=document.createElement('div');
        c.className='confetti';
        c.style.left=Math.random()*100+'vw';
        c.style.top='-10px';
        c.style.backgroundColor=`hsl(${Math.random()*360},100%,50%)`;
        c.style.transform = `rotate(${Math.random()*360}deg)`;
        
        // Random fall duration
        const duration = 2 + Math.random() * 2;
        c.style.transition=`top ${duration}s linear, transform ${duration}s linear`;
        
        document.body.appendChild(c);
        
        // Trigger animation
        requestAnimationFrame(() => {
            c.style.top='110vh';
            c.style.transform = `rotate(${Math.random()*720}deg)`;
        });
        
        setTimeout(()=>c.remove(), duration * 1000);
    }
}
</script>
</body>
</html>