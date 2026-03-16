/**
 * CONFIGURATION PERSONNELLE
 */
const MON_NOM_A_MOI = "Arnold Mutombo"; 

// --- 1. GESTION DE LA SESSION ---
function initialiserSession() {
    const input = document.getElementById('visitor-name');
    const nomVisiteur = input.value.trim();
    const landing = document.getElementById('landing-page');
    const content = document.getElementById('portfolio-content');
    const welcomeH1 = document.getElementById('dynamic-welcome');

    if (nomVisiteur !== "") {
        // Animation de sortie
        landing.style.opacity = "0";
        landing.style.transform = "scale(0.95)";

        setTimeout(() => {
            landing.style.display = "none";
            content.classList.remove('hidden');
            content.style.display = "block";

            // Message de bienvenue magnifique
            if (welcomeH1) {
                welcomeH1.innerText = `Bonjour ${nomVisiteur}, bienvenue sur le portfolio de ${MON_NOM_A_MOI}`;
                welcomeH1.style.animation = "glow 2s infinite alternate";
            }

            // Animation d'entrée du contenu
            setTimeout(() => { content.style.opacity = "1"; }, 50);
        }, 800);
    } else {
        input.classList.add('error');
        alert("Authentification requise pour l'accès terminal.");
    }
}

// --- 2. NAVIGATION PAR ONGLETS ---
function switchTab(tabId, btn = null) {
    // 1. Masquer toutes les sections
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
        tab.style.display = "none";
    });

    // 2. Afficher la section demandée
    const targetSection = document.getElementById(tabId);
    if (targetSection) {
        targetSection.classList.add('active');
        targetSection.style.display = "block";
    }

    // 3. Gérer l'état visuel des boutons
    if (btn) {
        document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }
}

// --- 3. EFFET NOTIFICATION (JS) ---
function showNotification(message) {
    const notif = document.createElement('div');
    notif.className = 'cyber-notification';
    notif.innerHTML = `<div class="notif-text">${message}</div><div class="notif-progress"></div>`;
    document.body.appendChild(notif);
    
    setTimeout(() => {
        notif.style.transform = "translateX(150%)";
        setTimeout(() => notif.remove(), 500);
    }, 4000);
}

// --- 4. PARTICULES BACKGROUND (CANVAS) ---
const canvas = document.getElementById('particleCanvas');
if (canvas) {
    const ctx = canvas.getContext('2d');
    let particlesArray;

    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        initParticles();
    }

    window.addEventListener('resize', resizeCanvas);

    class Particle {
        constructor(x, y, directionX, directionY, size, color) {
            this.x = x; this.y = y;
            this.directionX = directionX; this.directionY = directionY;
            this.size = size; this.color = color;
        }
        draw() { ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2); ctx.fillStyle = this.color; ctx.fill(); }
        update() {
            if (this.x > canvas.width || this.x < 0) this.directionX = -this.directionX;
            if (this.y > canvas.height || this.y < 0) this.directionY = -this.directionY;
            this.x += this.directionX; this.y += this.directionY;
            this.draw();
        }
    }

    function initParticles() {
        particlesArray = [];
        let numberOfParticles = (canvas.height * canvas.width) / 12000;
        for (let i = 0; i < numberOfParticles; i++) {
            let size = Math.random() * 1.5 + 1;
            let x = Math.random() * innerWidth;
            let y = Math.random() * innerHeight;
            let directionX = (Math.random() * 0.3) - 0.15;
            let directionY = (Math.random() * 0.3) - 0.15;
            let color = 'rgba(10, 132, 255, 0.2)'; 
            particlesArray.push(new Particle(x, y, directionX, directionY, size, color));
        }
    }

    function animate() { requestAnimationFrame(animate); ctx.clearRect(0, 0, innerWidth, innerHeight); particlesArray.forEach(p => p.update()); }
    resizeCanvas(); animate();
}