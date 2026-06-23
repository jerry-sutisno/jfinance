document.addEventListener('DOMContentLoaded', function() {
    const chartDataEl = document.getElementById('chart-data');
    if (!chartDataEl) return;

    const chartData = JSON.parse(chartDataEl.textContent);
    const financeChartEl = document.getElementById('financeChart');
    if (!financeChartEl) return;
    
    const ctx = financeChartEl.getContext('2d');
    
    // Gradient Setup
    const gradientIn = ctx.createLinearGradient(0, 0, 0, 300);
    gradientIn.addColorStop(0, 'rgba(16, 185, 129, 0.2)'); // emerald-500
    gradientIn.addColorStop(1, 'rgba(16, 185, 129, 0)');
    
    const gradientOut = ctx.createLinearGradient(0, 0, 0, 300);
    gradientOut.addColorStop(0, 'rgba(244, 63, 94, 0.2)'); // rose-500
    gradientOut.addColorStop(1, 'rgba(244, 63, 94, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: chartData.pemasukan,
                    borderColor: '#10b981', // emerald-500
                    backgroundColor: gradientIn,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#10b981',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Pengeluaran',
                    data: chartData.pengeluaran,
                    borderColor: '#f43f5e', // rose-500
                    backgroundColor: gradientOut,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#f43f5e',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 8,
                        font: { family: 'Inter', weight: '500' }
                    }
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    titleFont: { family: 'Inter', size: 13 },
                    bodyFont: { family: 'Inter', size: 14, weight: 'bold' },
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { font: { family: 'Inter' }, color: '#64748b' }
                },
                y: {
                    grid: { color: '#f1f5f9', drawBorder: false, borderDash: [5, 5] },
                    ticks: {
                        font: { family: 'Inter' }, color: '#64748b',
                        callback: function(value) {
                            return 'Rp ' + (value/1000000) + 'M';
                        }
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
        }
    });
});
