// Menunggu seluruh halaman dimuat sebelum menjalankan skrip
document.addEventListener('DOMContentLoaded', (event) => {

    // Cari elemen kartu login di dalam halaman
    const card = document.querySelector('.interactive-card');

    // Jika kartu tidak ditemukan, hentikan skrip
    if (!card) return;

    // Mendapatkan ukuran layar
    const { width, height } = card.getBoundingClientRect();
    
    // Fungsi untuk menangani pergerakan mouse
    function handleMove(e) {
        // Mendapatkan posisi mouse X dan Y
        const xVal = e.layerX;
        const yVal = e.layerY;

        // Menghitung rotasi sumbu Y dan X
        // Semakin mouse ke kanan, rotasi Y semakin besar
        // Semakin mouse ke bawah, rotasi X semakin negatif
        const yRotation = 20 * ((xVal - width / 2) / width);
        const xRotation = -20 * ((yVal - height / 2) / height);

        // Menerapkan transformasi CSS ke kartu
        const string = `perspective(500px) rotateX(${xRotation}deg) rotateY(${yRotation}deg)`;
        card.style.transform = string;
    }

    // Menambahkan event listener saat mouse bergerak di atas kartu
    card.addEventListener('mousemove', handleMove);

    // Fungsi untuk mereset posisi kartu saat mouse keluar
    card.addEventListener('mouseout', function() {
        card.style.transform = 'perspective(500px) rotateX(0) rotateY(0)';
    });

    // Fungsi untuk mengembalikan kartu ke posisi datar saat mouse masuk
     card.addEventListener('mouseover', function() {
        card.style.transition = 'transform 0.1s';
    });

});
