// resources/js/welcome-custom.js

document.addEventListener('DOMContentLoaded', () => {
    
    // 1. INIT AOS (Animasi Scroll)
    if (typeof AOS !== 'undefined') {
        AOS.init({
            once: false, 
            mirror: true, 
            offset: 10, 
            duration: 800,
            easing: 'ease-in-out-cubic',
            anchorPlacement: 'top-bottom', 
        });
    }

    // 2. LOGIKA 3D TILT (Efek Gambar Gerak Ikut Mouse)
    const heroImage = document.getElementById('hero-image-container');
    if (heroImage) {
        heroImage.addEventListener('mousemove', (e) => {
            const { offsetWidth: width, offsetHeight: height } = heroImage;
            const { offsetX: x, offsetY: y } = e;
            
            const moveX = (x / width - 0.5) * 30; // Kekuatan miring X
            const moveY = (y / height - 0.5) * 30; // Kekuatan miring Y

            heroImage.style.transform = `rotateY(${moveX}deg) rotateX(${-moveY}deg)`;
        });

        heroImage.addEventListener('mouseleave', () => {
            heroImage.style.transform = 'rotateY(0deg) rotateX(0deg)';
            heroImage.style.transition = 'transform 0.5s ease';
        });
        
        heroImage.addEventListener('mouseenter', () => {
            heroImage.style.transition = 'none';
        });
    }

    // 3. LOGIKA COUNTER UP (Angka Berjalan)
    const counters = document.querySelectorAll('.counter');
    const speed = 200; // Semakin kecil semakin cepat

    const runCounter = () => {
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const inc = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(updateCount, 20);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        });
    };

    // Jalankan counter saat user scroll sampai ke section hero
    // Atau jalankan langsung karena ini di header
    runCounter();
});

// 4. Chatbot Logic (Tetap)
window.chatbot = function() {
    // ... (kode chatbot kamu yang lama biarkan saja di sini) ...
    return {
        open: false,
        messages: [{ from: 'bot', text: 'Hai! 👋 Ada yang bisa saya bantu?' }],
        questions: [
            { q: 'Apa itu HydroBot?', a: 'Sistem monitoring hidroponik berbasis IoT.' },
            { q: 'Cara beli?', a: 'Daftar akun -> Menu Pembelian -> Checkout.' }
        ],
        toggleOpen() { this.open = !this.open; if(this.open) this.scrollToBottom(); },
        askQuestion(q, a) {
            this.messages.push({ from: 'user', text: q });
            this.scrollToBottom();
            setTimeout(() => {
                this.messages.push({ from: 'bot', text: a });
                this.scrollToBottom();
            }, 600);
        },
        scrollToBottom() { this.$nextTick(() => { this.$refs.chatBody.scrollTop = this.$refs.chatBody.scrollHeight; }); }
    }
}