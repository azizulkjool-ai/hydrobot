import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', () => {
    
    // Setup Gradient (Sama)
    const createGradient = (ctx, colorStart, colorEnd) => {
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, colorStart);
        gradient.addColorStop(1, colorEnd);
        return gradient;
    };

    const ctxPh = document.getElementById('phChart').getContext('2d');
    const ctxTds = document.getElementById('tdsChart').getContext('2d');

    // KONFIGURASI CHART KHUSUS DARK MODE
    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: { 
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(15, 23, 42, 0.9)', // Tooltip Gelap
                titleColor: '#fff',
                bodyColor: '#94a3b8',
                borderColor: 'rgba(255,255,255,0.1)',
                borderWidth: 1,
                padding: 10,
                displayColors: false,
            }
        },
        scales: {
            x: { 
                grid: { display: false }, 
                ticks: { color: '#94a3b8', font: { size: 10 } } // Warna Teks Sumbu X Terang
            },
            y: { 
                // Warna Garis Grid Putih Transparan
                grid: { color: 'rgba(255, 255, 255, 0.05)', borderDash: [5, 5] }, 
                ticks: { color: '#94a3b8', font: { size: 10 } }, 
                border: { display: false } 
            }
        },
        elements: {
            point: { radius: 0, hitRadius: 10, hoverRadius: 5 },
            line: { tension: 0.4 }
        }
    };

    // Init pH
    let phChart = new Chart(ctxPh, {
        type: 'line',
        data: {
            labels: window.chartLabels || [],
            datasets: [{
                label: 'pH Air',
                data: window.chartPhData || [],
                borderColor: '#10B981', // Emerald Neon
                borderWidth: 3,
                fill: true,
                backgroundColor: createGradient(ctxPh, 'rgba(16, 185, 129, 0.2)', 'rgba(16, 185, 129, 0)')
            }]
        },
        options: commonOptions
    });

    // Init TDS
    let tdsChart = new Chart(ctxTds, {
        type: 'line',
        data: {
            labels: window.chartLabels || [],
            datasets: [{
                label: 'TDS (PPM)',
                data: window.chartTdsData || [],
                borderColor: '#F59E0B', // Amber Neon
                borderWidth: 3,
                fill: true,
                backgroundColor: createGradient(ctxTds, 'rgba(245, 158, 11, 0.2)', 'rgba(245, 158, 11, 0)')
            }]
        },
        options: commonOptions
    });

    // Real-time Update (Sama)
    const updateDashboard = async () => {
        try {
            const alertRes = await fetch(window.routes.alerts);
            const alertHtml = await alertRes.text();
            const container = document.getElementById('alerts-container');
            if(container) container.innerHTML = alertHtml;

            const chartRes = await fetch(window.routes.chartData);
            const data = await chartRes.json();
            
            phChart.data.labels = data.labels;
            phChart.data.datasets[0].data = data.ph;
            phChart.update('none');

            tdsChart.data.labels = data.labels;
            tdsChart.data.datasets[0].data = data.tds;
            tdsChart.update('none');

        } catch (e) { console.error('Sync error:', e); }
    };

    setInterval(updateDashboard, 60000);
    updateDashboard();
});