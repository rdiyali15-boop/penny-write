document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. INITIALIZATION & SCROLL FIX ---
    const initPage = () => {
        document.body.style.touchAction = 'auto';
        document.body.style.overflowY = 'auto'; 
        document.documentElement.style.touchAction = 'auto';
        console.log("Page initialized.");
    };
    initPage();

    // --- 2. IMAGE ERROR UTILITY ---
    // Fixes folder path mismatches (images/ vs image/) automatically
    const handleImageError = (img) => {
        if (!img || !img.src) return;
        const currentSrc = img.src;
        
        // Prevent infinite loops
        if (img.dataset.triedFallback === "true") {
            img.src = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 300 200'%3E%3Crect width='100%25' height='100%25' fill='%231e293b'/%3E%3Ctext x='50%25' y='50%25' fill='%2394a3b8' text-anchor='middle' font-family='sans-serif' font-size='14'%3EImage Not Found%3C/text%3E%3C/svg%3E";
            img.onerror = null;
            return;
        }

        img.dataset.triedFallback = "true";

        if (currentSrc.includes('/images/')) {
            img.src = currentSrc.replace('/images/', '/image/');
        } else if (currentSrc.includes('/image/')) {
            img.src = currentSrc.replace('/image/', '/images/');
        } else {
            img.onerror(); // trigger the placeholder
        }
    };

    // --- 3. MOBILE MENU ---
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const mobileMenu = document.querySelector('.mobile-menu');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('active');
            const spans = mobileMenuBtn.querySelectorAll('span');
            if (mobileMenu.classList.contains('active')) {
                spans[0].style.transform = 'rotate(45deg) translate(5px, 6px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(5px, -6px)';
                document.body.style.overflow = 'hidden';
            } else {
                spans.forEach(s => s.style.transform = 'none');
                spans[1].style.opacity = '1';
                document.body.style.overflow = '';
            }
        });

        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    }

    // --- 4. FLOATING MESSENGER ---
    const floatingMsgBtn = document.querySelector('.floating-message-btn');
    if (floatingMsgBtn) {
        floatingMsgBtn.addEventListener('click', function(e) {
            const url = this.getAttribute('href');
            if (url && url !== "#") {
                window.open(url, '_blank');
                e.preventDefault();
            }
        });
    }

    // --- 5. DEPOSIT MODAL ---
    const depositModal = document.getElementById('deposit-modal');
    // Targeted selector: specifically only the header button or direct 'Deposit Now' links
    const depositBtns = document.querySelectorAll('#deposit-btn, .nav-actions button, [data-open="deposit"]');
    const depositCloseBtn = document.querySelector('.deposit-close-btn');

    if (depositModal && depositBtns.length > 0) {
        depositBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                // Check if this is a calculator button by mistake
                if (btn.id === 'calculate-regular' || btn.id === 'calculate-referral' || btn.closest('.modal')) return;

                e.preventDefault();
                depositModal.style.display = 'flex';
                setTimeout(() => {
                    depositModal.classList.add('show');
                    document.body.style.overflow = 'hidden';
                }, 10);
            });
        });
    }

    const closeDeposit = () => {
        if (depositModal) {
            depositModal.classList.remove('show');
            setTimeout(() => {
                depositModal.style.display = 'none';
                document.body.style.overflow = '';
            }, 300);
        }
    };

    if (depositCloseBtn) depositCloseBtn.addEventListener('click', closeDeposit);
    
    // Payment Options Logic
    const paymentOptions = document.querySelectorAll('.payment-option');
    paymentOptions.forEach(option => {
        option.addEventListener('click', function() {
            paymentOptions.forEach(opt => opt.classList.remove('active'));
            this.classList.add('active');
            const type = this.getAttribute('data-payment');
            
            document.querySelectorAll('.payment-details').forEach(d => d.style.display = 'none');
            const noSelection = document.getElementById('no-selection');
            if (noSelection) noSelection.style.display = 'none';
            
            const targetDetail = document.getElementById(`${type}-details`);
            if (targetDetail) {
                targetDetail.style.display = 'block';
                // Check images in revealed section
                targetDetail.querySelectorAll('img').forEach(img => {
                    img.onerror = () => handleImageError(img);
                });
            }
        });
    });

    // --- 6. CALCULATOR MODAL ---
    const calcModal = document.getElementById('calculator-modal');
    const heroCalcBtn = document.getElementById('hero-calculator-btn');
    const calcCloseBtn = calcModal ? calcModal.querySelector('.close-btn') : null;

    if (heroCalcBtn && calcModal) {
        heroCalcBtn.addEventListener('click', (e) => {
            e.preventDefault();
            calcModal.style.display = 'flex';
            setTimeout(() => {
                calcModal.classList.add('show');
                document.body.style.overflow = 'hidden';
            }, 10);
        });
    }

    const closeCalc = () => {
        if (calcModal) {
            calcModal.classList.remove('show');
            setTimeout(() => {
                calcModal.style.display = 'none';
                document.body.style.overflow = '';
            }, 300);
        }
    };

    if (calcCloseBtn) calcCloseBtn.addEventListener('click', closeCalc);

    // Tab Logic
    const tabBtns = document.querySelectorAll('.tab-btn');
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            tabBtns.forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            const target = document.getElementById(`${btn.dataset.tab}-tab`);
            if (target) target.classList.add('active');
        });
    });

    // Calc Formulas
    const setupCalc = (btnId, formula) => {
        const btn = document.getElementById(btnId);
        if (btn) btn.addEventListener('click', (e) => {
            e.stopPropagation(); // Prevent modal overlap issues
            formula();
        });
    };

    setupCalc('calculate-regular', () => {
        const dep = parseFloat(document.getElementById('regular-deposit').value) || 0;
        const win = parseFloat(document.getElementById('regular-winnings').value) || 0;
        const min = dep * 3;
        const max = dep * 10;
        let final = win < min ? 0 : (win <= max ? win : max + (dep * 0.10));
        document.getElementById('regular-min').textContent = `$${min.toFixed(2)}`;
        document.getElementById('regular-max').textContent = `$${max.toFixed(2)}`;
        document.getElementById('regular-final').textContent = `$${final.toFixed(2)}`;
    });

    setupCalc('calculate-referral', () => {
        const dep = parseFloat(document.getElementById('referral-deposit').value) || 0;
        const win = parseFloat(document.getElementById('referral-winnings').value) || 0;
        const min = dep * 4;
        const max = dep * 8;
        let final = win < min ? 0 : Math.min(win, max);
        document.getElementById('referral-min').textContent = `$${min.toFixed(2)}`;
        document.getElementById('referral-max').textContent = `$${max.toFixed(2)}`;
        document.getElementById('referral-final').textContent = `$${final.toFixed(2)}`;
    });

    setupCalc('calculate-freeplay', () => {
        const count = parseInt(document.getElementById('freeplay-deposits').value);
        let payout = count >= 5 ? 20 : (count >= 3 ? 10 : 0);
        document.getElementById('freeplay-payout').textContent = `$${payout.toFixed(2)}`;
    });

    // --- 7. COPY TAG LOGIC ---
    const copyTagBtn = document.getElementById('copy-tag-btn');
    if (copyTagBtn) {
        copyTagBtn.addEventListener('click', function() {
            const tag = "$Kenneth-here-69"; 
            navigator.clipboard.writeText(tag).then(() => {
                const confirm = document.getElementById('copy-confirmation');
                if (confirm) {
                    confirm.classList.add('show');
                    setTimeout(() => confirm.classList.remove('show'), 2000);
                }
            });
        });
    }

    // --- 8. GAME LOADING ENGINE (CRITICAL) ---
    const gameData = [
        { name: "Fire Kirin", image: "image/firekirin.jpg", description: "Exciting fish shooting game with amazing graphics and big wins!", link: "http://start.firekirin.xyz:8580/" },
        { name: "Juwa", image: "image/juwa.jpg", description: "Classic slots with exciting bonus features and jackpots", link: "https://dl.juwa777.com/" },
        { name: "Game Vault", image: "image/gamevault.png", description: "Your ultimate gaming experience with diverse game selection", link: "https://download.gamevault999.com/" },
        { name: "Mr. All In One", image: "image/mrallinone.jpeg", description: "All your favorite games in one convenient platform", link: "https://www.mrallinone777.com/" },
        { name: "Milkyway", image: "image/mikyways.webp", description: "Embark on a space-themed slot adventure with cosmic wins", link: "https://milkywayapp.xyz/" },
        { name: "Orion Star", image: "image/orionstar.jpeg", description: "Stellar gaming experience with massive progressive jackpots", link: "https://start.orionstars.vip:8888/index.html" },
        { name: "Gameroom", image: "image/gameroom.webp", description: "Endless entertainment with a variety of mini-games", link: "https://www.gameroom777.com/" },
        { name: "Pandamaster", image: "image/pandamaster.png", description: "Train your panda and score amazing rewards", link: "https://pandamaster.vip:8888/index.html" },
        { name: "Riversweep", image: "image/riversweep.jpg", description: "Collect treasures and enjoy thrilling wins on the river", link: "https://river777.com/" }
    ];

    async function loadGames() {
        const grid = document.getElementById('games-grid');
        if (!grid) return;

        // Show skeleton briefly or just clear
        await new Promise(r => setTimeout(r, 600));
        grid.innerHTML = '';
        
        gameData.forEach(game => {
            const card = document.createElement('article');
            card.className = 'game-card';
            
            const img = document.createElement('img');
            img.src = game.image;
            img.alt = game.name;
            img.loading = "lazy";
            img.onerror = () => handleImageError(img);
            
            const info = document.createElement('div');
            info.className = 'game-info';
            info.innerHTML = `
                <h3>${game.name}</h3>
                <p>${game.description}</p>
                <a href="${game.link}" class="play-btn" target="_blank">Play Now</a>
            `;

            card.append(img, info);
            card.addEventListener('click', (e) => {
                if (!e.target.classList.contains('play-btn')) window.open(game.link, '_blank');
            });
            
            grid.appendChild(card);
        });
        console.log("Games loaded successfully.");
    }

    // Final trigger
    loadGames().catch(err => console.error("Game Load Failed:", err));

    // Global Modal Click-away
    window.addEventListener('click', (e) => {
        if (e.target === depositModal) closeDeposit();
        if (e.target === calcModal) closeCalc();
    });
});