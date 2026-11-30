const canvas = document.getElementById('canvas');
const context = canvas.getContext('2d');
const panel = document.getElementById('control-panel');
const toggleButton = document.getElementById('toggle-panel');
const colorInputs = ['color1', 'color2', 'color3'].map((id) => document.getElementById(id));
const multiColor = document.getElementById('multiColor');
const speedRange = document.getElementById('speedRange');

const phrase = 'TE AMO';
const palettes = [
    ['#ff4d6d', '#ff99aa', '#ff1a66'],
    ['#6dd5ed', '#2193b0', '#05386b'],
    ['#fcb045', '#fd1d1d', '#833ab4'],
    ['#8e44ad', '#3498db', '#2ecc71'],
];

let width = 0;
let height = 0;
let fontSize = 12;
let columns = 0;
let drops = [];
let speeds = [];
let particles = [];
let currentGradient;
let paletteTimer;
let animationFrame;

function makeGradient(colors) {
    const gradient = context.createLinearGradient(0, 0, width, height);
    gradient.addColorStop(0, colors[0]);
    gradient.addColorStop(0.5, colors[1]);
    gradient.addColorStop(1, colors[2]);
    return gradient;
}

function setRandomGradient() {
    const palette = palettes[Math.floor(Math.random() * palettes.length)];
    currentGradient = makeGradient(palette);
}

function updatePalette() {
    window.clearInterval(paletteTimer);

    if (multiColor.checked) {
        setRandomGradient();
        paletteTimer = window.setInterval(setRandomGradient, 5000);
        return;
    }

    currentGradient = makeGradient(colorInputs.map((input) => input.value));
}

function resizeCanvas() {
    const pixelRatio = window.devicePixelRatio || 1;
    width = window.innerWidth;
    height = window.innerHeight;
    canvas.width = Math.floor(width * pixelRatio);
    canvas.height = Math.floor(height * pixelRatio);
    canvas.style.width = `${width}px`;
    canvas.style.height = `${height}px`;
    context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);

    fontSize = Math.max(12, Math.floor(width / 80));
    columns = Math.ceil(width / fontSize);
    drops = Array.from({ length: columns }, () => 1);
    speeds = Array.from({ length: columns }, () => 0.5 + Math.random() * 2);
    updatePalette();
}

function triggerExplosion(x, y) {
    for (let index = 0; index < 30; index += 1) {
        const angle = Math.random() * Math.PI * 2;
        const speed = 2 + Math.random() * 3;
        particles.push({
            x,
            y,
            vx: Math.cos(angle) * speed,
            vy: Math.sin(angle) * speed,
            alpha: 1,
            life: 60,
        });
    }
}

function draw() {
    context.fillStyle = 'rgba(0, 0, 0, 0.2)';
    context.fillRect(0, 0, width, height);
    context.fillStyle = currentGradient;
    context.font = `${fontSize}px "Segoe UI", sans-serif`;

    for (let index = 0; index < drops.length; index += 1) {
        context.fillText(phrase, index * fontSize, drops[index] * fontSize);
        drops[index] += speeds[index] * Number(speedRange.value);

        if (drops[index] * fontSize > height && Math.random() > 0.975) {
            drops[index] = 0;
        }
    }

    particles = particles.filter((particle) => particle.life > 0);
    for (const particle of particles) {
        context.globalAlpha = particle.alpha;
        context.fillText(phrase, particle.x, particle.y);
        particle.x += particle.vx;
        particle.y += particle.vy;
        particle.alpha = Math.max(0, particle.alpha - 1 / particle.life);
        particle.life -= 1;
    }
    context.globalAlpha = 1;

    animationFrame = window.requestAnimationFrame(draw);
}

window.addEventListener('pointerdown', (event) => {
    if (event.target.closest('.control-panel, .page-header')) return;

    triggerExplosion(event.clientX, event.clientY);
});

toggleButton.addEventListener('click', () => {
    const willHide = !panel.hidden;
    panel.hidden = willHide;
    toggleButton.setAttribute('aria-expanded', String(!willHide));
    toggleButton.textContent = willHide ? 'Mostrar controles' : 'Ocultar controles';
});

colorInputs.forEach((input) => input.addEventListener('input', updatePalette));
multiColor.addEventListener('change', updatePalette);
window.addEventListener('resize', resizeCanvas);
window.addEventListener('pagehide', () => {
    window.cancelAnimationFrame(animationFrame);
    window.clearInterval(paletteTimer);
});

resizeCanvas();
draw();
