import Chart from 'chart.js/auto';

// ANALITIK DASHBOARD ADMIN
document.addEventListener('DOMContentLoaded', () => {

    // Mengambil pilihan periode analitik.
    const periodSelector = document.getElementById(
        'dashboardAnalyticsPeriod'
    );

    // Mengambil seluruh canvas grafik dashboard.
    const chartElements = document.querySelectorAll(
        '[data-dashboard-chart]'
    );

    // Menyimpan instance grafik yang sedang ditampilkan.
    const chartInstances = new Map();

    // Membuat atau memperbarui grafik berdasarkan periode.
    const updateDashboardCharts = (period) => {

        chartElements.forEach((canvas) => {

            let chartData;

            // Membaca konfigurasi grafik dari Blade.
            try {
                chartData = JSON.parse(
                    canvas.dataset.dashboardChart
                );
            } catch (error) {
                console.error(
                    'Konfigurasi grafik tidak valid:',
                    canvas.id,
                    error
                );

                return;
            }

            // Mengambil konfigurasi sesuai periode pilihan.
            const chartConfig = chartData[period];

            if (!chartConfig) {
                console.error(
                    'Konfigurasi periode tidak ditemukan:',
                    canvas.id,
                    period
                );

                return;
            }

            // Menghapus grafik sebelumnya jika sudah ada.
            if (chartInstances.has(canvas.id)) {
                chartInstances.get(canvas.id).destroy();
            }

            // Membuat grafik baru.
            const chart = new Chart(canvas, chartConfig);

            // Menyimpan instance grafik.
            chartInstances.set(canvas.id, chart);
        });
    };

    // Menampilkan grafik pertama kali.
    if (periodSelector) {
        updateDashboardCharts(periodSelector.value);

        // Memperbarui kedua grafik ketika periode diganti.
        periodSelector.addEventListener('change', (event) => {
            updateDashboardCharts(event.target.value);
        });
    } else {
        console.warn(
            'Pilihan periode analitik tidak ditemukan.'
        );
    }

});
