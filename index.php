<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FIFA 17 Dashboard - Analytics & Visualization</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a1f26 0%, #2d3440 50%, #1a1f26 100%);
            color: #b0b8c1;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            min-height: 10vh;
            font-size: 14px; /* Reduced overall font size */
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, #2d3440 0%, #1a1f26 100%);
            padding: 25px;
            box-shadow: 0 0 30px rgba(45, 52, 64, 0.5);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(200, 168, 88, 0.1);
            z-index: 1000;
        }

        .logo h1 {
            color: #c8a858;
            font-size: 1.8rem;
            margin-bottom: 8px;
            text-shadow: 0 0 10px rgba(200, 168, 88, 0.5);
        }

        .logo p {
            color: #7da9cc;
            font-size: 0.95rem;
            opacity: 0.8;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin-top: 40px;
        }

        .nav-item {
            margin-bottom: 12px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 15px 18px;
            color: #b0b8c1;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(200, 168, 88, 0.2), transparent);
            transition: left 0.5s;
        }

        .nav-link:hover::before, .nav-link.active::before {
            left: 100%;
        }

        .nav-link:hover, .nav-link.active {
            background: linear-gradient(135deg, #c8a858 0%, #a67c00 100%);
            color: #1a1f26;
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(200, 168, 88, 0.3);
        }

        .nav-link i {
            margin-right: 12px;
            width: 22px;
            font-size: 1.1rem;
        }

        .main-content {
            margin-left: 280px;
            padding: 20px; /* Reduced padding */
            min-height: 100vh;
            background: transparent;
        }

        .page-header {
            margin-bottom: 25px; /* Reduced margin */
            text-align: center;
        }

        .page-header h2 {
            color: #c8a858;
            font-size: 1.8rem; /* Reduced font size */
            margin-bottom: 8px; /* Reduced margin */
            text-shadow: 0 0 20px rgba(200, 168, 88, 0.3);
            font-weight: 700;
        }

        .page-header p {
            color: #7da9cc;
            font-size: 0.9rem; /* Reduced font size */
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); /* Further reduced min width */
            gap: 10px; /* Reduced gap */
            margin-bottom: 30px; /* Increased margin for better spacing */
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(45, 52, 64, 0.95) 0%, rgba(26, 31, 38, 0.95) 100%);
            padding: 10px; /* Reduced padding */
            border-radius: 10px; /* Smaller border-radius */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(200, 168, 88, 0.2);
            text-align: center;
            backdrop-filter: blur(8px); /* Reduced blur */
            border: 1px solid rgba(200, 168, 88, 0.2);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-1px); /* Reduced transform */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(200, 168, 88, 0.4);
        }

        .stat-icon {
            font-size: 1.2rem; /* Further reduced size */
            color: #c8a858;
            margin-bottom: 5px; /* Reduced margin */
            text-shadow: 0 0 15px rgba(200, 168, 88, 0.5);
        }

        .stat-value {
            font-size: 1.1rem; /* Further reduced size */
            font-weight: 600; /* Reduced weight */
            color: #ffffff;
            margin-bottom: 2px; /* Reduced margin */
        }

        .stat-label {
            color: #7da9cc;
            font-size: 0.7rem; /* Further reduced size */
            font-weight: 400; /* Reduced weight */
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); /* Reduced min width */
            gap: 12px; /* Reduced gap */
            margin-bottom: 20px; /* Reduced margin */
            margin-top: 15px; /* Increased top margin for better spacing between chart sections */
        }

        .chart-card {
            background: linear-gradient(135deg, rgba(45, 52, 64, 0.95) 0%, rgba(26, 31, 38, 0.95) 100%);
            padding: 12px; /* Reduced padding */
            border-radius: 12px; /* Smaller border-radius */
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(200, 168, 88, 0.2);
            backdrop-filter: blur(10px); /* Reduced blur */
            border: 1px solid rgba(200, 168, 88, 0.2);
            transition: all 0.3s ease;
            position: relative;
        }

        .chart-card:hover {
            transform: translateY(-1px); /* Reduced transform */
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(200, 168, 88, 0.4);
        }

        .chart-card h3 {
            color: #c8a858;
            margin-bottom: 10px; /* Reduced margin */
            font-size: 1rem; /* Smaller font size */
            font-weight: 600;
            text-shadow: 0 0 10px rgba(200, 168, 88, 0.3);
        }
        
        .top-nationalities-title {
            margin-bottom: 25px; /* Increased spacing */
        }

        .chart-card canvas {
            max-height: 250px; /* Tingkatkan sedikit agar grafik lebih terlihat */
        }

        /* CONTAINER UNTUK CHART DENGAN SIDE-LEGEND (BARU/MODIFIKASI) */
        .chart-with-legend {
            display: flex;
            gap: 10px; /* Reduced gap */
            align-items: center; /* Perubahan: Tengah secara vertikal */
        }

        .chart-container {
            position: relative;
            width: 100%; /* Full width when legend is below */
        }

        /* MODIFIKASI: Legenda rating (posisi absolut) */
        .chart-legend {
            position: absolute;
            right: 15px;
            top: 15px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            max-width: 160px;
            padding: 8px;
            background: rgba(26, 31, 38, 0.9);
            border-radius: 6px;
            border: 1px solid rgba(200, 168, 88, 0.2);
            backdrop-filter: blur(10px);
            z-index: 10;
            font-size: 0.75rem;
        }

        /* MODIFIKASI: Legenda Nasionalitas (Posisi statis, dibagi dua kolom) */
        .chart-legend-split {
            display: flex;
            gap: 10px;
            padding: 10px; /* Tambahkan padding */
            background: rgba(26, 31, 38, 0.9);
            border-radius: 10px; /* Tambahkan border-radius */
            border: 1px solid rgba(200, 168, 88, 0.2);
            backdrop-filter: blur(10px);
            font-size: 0.7rem; /* Make text smaller */
            position: static;
        }
        
        /* Rating Distribution Legend (Vertical layout) */
        .chart-legend-vertical {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 10px;
            background: rgba(26, 31, 38, 0.9);
            border-radius: 10px;
            border: 1px solid rgba(200, 168, 88, 0.2);
            backdrop-filter: blur(10px);
            font-size: 0.7rem;
            margin-top: 10px;
        }

        .legend-column {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 6px; /* Tingkatkan jarak antar item */
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 4px; /* Reduced gap */
            font-size: 0.6rem; /* Smaller font */
            color: #ffffff;
            font-weight: normal; /* Remove bold styling */
            line-height: 1.2; /* Tighter line height */
            text-shadow: 0 0 5px rgba(255, 255, 255, 0.3);
        }

        .legend-color {
            width: 10px; /* Smaller width */
            height: 10px; /* Smaller height */
            border-radius: 50%;
            flex-shrink: 0;
        }

        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px; /* Match the new chart height */
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(200, 168, 88, 0.1);
            border-top: 4px solid #c8a858;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            box-shadow: 0 0 20px rgba(200, 168, 88, 0.3);
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 1200px) { /* Tambahkan breakpoint untuk tata letak horizontal di desktop */
            .chart-with-legend {
                flex-direction: column; /* Ubah menjadi vertikal */
                align-items: stretch;
            }
            .chart-container, .chart-legend-split {
                max-width: 100%; /* Lebar penuh */
                flex: 1 1 100%;
            }
            .chart-legend-split {
                flex-direction: row; /* Tetap dua kolom untuk legenda */
            }
            .chart-card canvas {
                max-height: 250px; /* Sesuaikan tinggi grafik */
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .page-header h2 {
                font-size: 2rem;
            }
            .charts-grid {
                grid-template-columns: 1fr;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .chart-legend-split {
                flex-direction: column; /* Ubah menjadi satu kolom di layar sangat kecil */
            }
        }
    </style>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <h1><i class="fas fa-futbol"></i> FIFA 17</h1>
            <p>Analytics Dashboard</p>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="index.php" class="nav-link active">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="players.php" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Players Database</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="analytics.php" class="nav-link">
                    <i class="fas fa-chart-pie"></i>
                    <span>Advanced Analytics</span>
                </a>
            </li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="page-header" data-aos="fade-down">
            <h2><i class="fas fa-trophy"></i> Dashboard Overview</h2>
            <p>Comprehensive FIFA 17 Player Statistics & Analytics</p>
        </div>

        <div class="stats-grid" id="statsGrid">
            <div class="loading">
                <div class="spinner"></div>
            </div>
        </div>

        <div class="charts-grid">
            <div class="chart-card" data-aos="fade-up">
                <h3><i class="fas fa-star"></i> Rating Distribution</h3>
                <div class="chart-with-legend">
                    <div class="chart-container" style="flex: 1 1 50%; max-width: 50%;">
                        <canvas id="ratingChart" style="max-height: 200px;"></canvas> <!-- Reduced height -->
                    </div>
                    <div id="ratingLegend" class="chart-legend-split" style="flex: 1 1 50%; max-width: 50%;">
                    </div>
                </div>
            </div>

            <div class="chart-card" data-aos="fade-up" data-aos-delay="100">
                <h3><i class="fas fa-birthday-cake"></i> Age Distribution</h3>
                <canvas id="ageChart" style="max-height: 200px;"></canvas> <!-- Reduced height --> </div>
        </div>

        <div class="chart-card" data-aos="fade-up" data-aos-delay="200" style="margin-bottom: 15px;">
            <h3><i class="fas fa-crown"></i> Top 10 Players by Overall Rating</h3>
            <canvas id="topPlayersChart" style="max-height: 200px;"></canvas> <!-- Further reduced height --> </div>

        <div class="charts-grid">
            <div class="chart-card" data-aos="fade-up" data-aos-delay="300">
                <h3><i class="fas fa-shield-alt"></i> Top Clubs by Average Rating</h3>
                <canvas id="topClubsChart" style="max-height: 200px;"></canvas> <!-- Reduced height -->
            </div>

            <div class="chart-card" data-aos="fade-up" data-aos-delay="400">
                <h3 class="top-nationalities-title"><i class="fas fa-flag"></i> Top Nationalities</h3>
                <div class="chart-with-legend">
                    <div class="chart-container" style="flex: 1 1 50%; max-width: 50%;">
                        <canvas id="topNationalitiesChart" style="max-height: 200px;"></canvas> <!-- Reduced height -->
                    </div>
                    <div id="nationalitiesLegend" class="chart-legend-split">
                        </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });

        // Chart.js default configuration
        Chart.defaults.color = '#b0b8c1';
        Chart.defaults.borderColor = '#2d3440';
        Chart.defaults.font.family = 'Poppins';

        // ... (Fungsi loadStats, loadRatingChart, loadAgeChart, loadTopPlayersChart, loadTopClubsChart tetap sama)

        // Load statistics
        function loadStats() {
            $.getJSON('api.php?action=stats', function(data) {
                const statsHtml = `
                    <div class="stat-card" data-aos="zoom-in">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-value">${Number(data.total_players).toLocaleString()}</div>
                        <div class="stat-label">Total Players</div>
                    </div>
                    
                    <div class="stat-card" data-aos="zoom-in" data-aos-delay="100">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-value">${data.avg_overall}</div>
                        <div class="stat-label">Average Overall Rating</div>
                    </div>
                    
                    <div class="stat-card" data-aos="zoom-in" data-aos-delay="200">
                        <div class="stat-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="stat-value">${Number(data.total_clubs).toLocaleString()}</div>
                        <div class="stat-label">Total Clubs</div>
                    </div>
                    
                    <div class="stat-card" data-aos="zoom-in" data-aos-delay="300">
                        <div class="stat-icon">
                            <i class="fas fa-flag"></i>
                        </div>
                        <div class="stat-value">${Number(data.total_nationalities).toLocaleString()}</div>
                        <div class="stat-label">Nationalities</div>
                    </div>
                `;
                $('#statsGrid').html(statsHtml);
                AOS.refresh();
            });
        }

        // Load rating distribution chart
        function loadRatingChart() {
            $.getJSON('api.php?action=rating_distribution', function(data) {
                const ctx = document.getElementById('ratingChart').getContext('2d');
                const colors = ['#c8a858', '#2d8659', '#4aba7f', '#5a7e9c', '#7da9cc', '#7a7a7a'];

                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: data.map(d => `${d.rating_range} (${d.count} players)`),
                        datasets: [{
                            data: data.map(d => d.count),
                            backgroundColor: colors,
                            borderWidth: 2,
                            borderColor: '#1a1f26'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(45, 52, 64, 0.95)',
                                titleColor: '#c8a858',
                                bodyColor: '#b0b8c1',
                                borderColor: 'rgba(200, 168, 88, 0.3)',
                                borderWidth: 1,
                                cornerRadius: 8,
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = ((value / total) * 100).toFixed(1);
                                        return `${label}: ${percentage}%`;
                                    }
                                }
                            }
                        }
                    }
                });

                // Create custom legend with two columns
                const legendContainer = document.getElementById('ratingLegend');
                legendContainer.innerHTML = ''; // Clear existing content

                // Split data into two columns (for 6 rating ranges, use 3/3 split)
                const midPoint = Math.ceil(data.length / 2);
                const leftColumnData = data.slice(0, midPoint);
                const rightColumnData = data.slice(midPoint);

                // Create left column
                const leftCol = document.createElement('div');
                leftCol.className = 'legend-column';
                const total = data.reduce((sum, d) => sum + d.count, 0);

                leftColumnData.forEach((item, index) => {
                    const legendItem = document.createElement('div');
                    legendItem.className = 'legend-item';

                    const colorBox = document.createElement('div');
                    colorBox.className = 'legend-color';
                    colorBox.style.backgroundColor = colors[index];

                    const percentage = ((item.count / total) * 100).toFixed(1);
                    const text = document.createTextNode(`${item.rating_range} (${item.count}) - ${percentage}%`);

                    legendItem.appendChild(colorBox);
                    legendItem.appendChild(text);
                    leftCol.appendChild(legendItem);
                });

                // Create right column
                const rightCol = document.createElement('div');
                rightCol.className = 'legend-column';
                rightColumnData.forEach((item, index) => {
                    const legendItem = document.createElement('div');
                    legendItem.className = 'legend-item';

                    const colorBox = document.createElement('div');
                    colorBox.className = 'legend-color';
                    colorBox.style.backgroundColor = colors[index + midPoint];

                    const percentage = ((item.count / total) * 100).toFixed(1);
                    const text = document.createTextNode(`${item.rating_range} (${item.count}) - ${percentage}%`);

                    legendItem.appendChild(colorBox);
                    legendItem.appendChild(text);
                    rightCol.appendChild(legendItem);
                });

                legendContainer.appendChild(leftCol);
                legendContainer.appendChild(rightCol);
            });
        }

        // Load age distribution chart
        function loadAgeChart() {
            $.getJSON('api.php?action=age_distribution', function(data) {
                const ctx = document.getElementById('ageChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.map(d => d.age_range),
                        datasets: [{
                            label: 'Number of Players',
                            data: data.map(d => d.count),
                            backgroundColor: 'rgba(45, 134, 89, 0.8)',
                            borderColor: '#c8a858',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { 
                                beginAtZero: true,
                                grid: { color: '#2d3440' }
                            },
                            x: {
                                grid: { display: false }
                            }
                        }
                    }
                });
            });
        }

        // Load top players chart
        function loadTopPlayersChart() {
            $.getJSON('api.php?action=top_players&limit=10', function(data) {
                const ctx = document.getElementById('topPlayersChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.map(p => p.name),
                        datasets: [{
                            label: 'Overall Rating',
                            data: data.map(p => p.overall),
                            backgroundColor: 'rgba(200, 168, 88, 0.8)',
                            borderColor: '#c8a858',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: { 
                                min: 85, /* Changed from beginning at zero to start at 85 */
                                max: 95, /* Changed from 100 to 95 */
                                grid: { color: '#2d3440' }
                            },
                            y: {
                                grid: { display: false }
                            }
                        }
                    }
                });
            });
        }

        // Load top clubs chart
        function loadTopClubsChart() {
            $.getJSON('api.php?action=top_clubs&limit=10', function(data) {
                const ctx = document.getElementById('topClubsChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.map(c => c.club.length > 12 ? c.club.substr(0, 12) + '...' : c.club),
                        datasets: [{
                            label: 'Avg Rating',
                            data: data.map(c => c.avg_overall),
                            backgroundColor: 'rgba(200, 168, 88, 0.1)',
                            borderColor: '#c8a858',
                            borderWidth: 3,
                            pointBackgroundColor: '#c8a858',
                            pointBorderColor: '#1a1f26',
                            pointBorderWidth: 2,
                            pointRadius: 6,
                            pointHoverRadius: 8,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(45, 52, 64, 0.95)',
                                titleColor: '#c8a858',
                                bodyColor: '#b0b8c1',
                                borderColor: 'rgba(200, 168, 88, 0.3)',
                                borderWidth: 1,
                                cornerRadius: 8,
                                callbacks: {
                                    title: function(context) {
                                        return data[context[0].dataIndex].club;
                                    },
                                    label: function(context) {
                                        return `Average Rating: ${context.parsed.y.toFixed(1)}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: false,
                                min: 75,
                                max: 80,
                                grid: { color: '#2d3440' },
                                ticks: {
                                    color: '#b0b8c1',
                                    font: { size: 11 },
                                    stepSize: 1  /* Change from 5 to 1 */
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: {
                                    color: '#b0b8c1',
                                    font: { size: 10 },
                                    maxRotation: 45,
                                    minRotation: 45
                                }
                            }
                        }
                    }
                });
            });
        }

        // Load top nationalities chart
        function loadTopNationalitiesChart() {
            $.getJSON('api.php?action=top_nationalities&limit=10', function(data) {
                const ctx = document.getElementById('topNationalitiesChart').getContext('2d');
                // Tambahkan lebih banyak warna jika perlu, karena ada 10 negara
                const colors = [
                    '#c8a858', '#2d8659', '#4aba7f', '#5a7e9c', '#7da9cc', 
                    '#c85858', '#8659c8', '#58c8c8', '#c858c8', '#a67c00'
                ];

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: data.map(n => n.nationality), // Label di Chart.js cukup nama negara saja
                        datasets: [{
                            data: data.map(n => n.player_count),
                            backgroundColor: colors.slice(0, data.length), // Gunakan hanya warna sebanyak data
                            borderWidth: 2,
                            borderColor: '#1a1f26'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '60%',
                        plugins: {
                            legend: {
                                display: false // Sembunyikan legenda default
                            },
                            tooltip: {
                                backgroundColor: 'rgba(45, 52, 64, 0.95)',
                                titleColor: '#c8a858',
                                bodyColor: '#b0b8c1',
                                borderColor: 'rgba(200, 168, 88, 0.3)',
                                borderWidth: 1,
                                cornerRadius: 8,
                                callbacks: {
                                    label: function(context) {
                                        const name = context.label || '';
                                        const value = context.parsed;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = ((value / total) * 100).toFixed(1);
                                        return `${name} (${value}): ${percentage}%`;
                                    }
                                }
                            }
                        }
                    }
                });

                // Create custom legend with two columns
                const legendContainer = document.getElementById('nationalitiesLegend');
                legendContainer.innerHTML = ''; // Clear existing content

                // Split data into two columns (jika data 10, bagi 5/5)
                const midPoint = Math.ceil(data.length / 2);
                const leftColumnData = data.slice(0, midPoint);
                const rightColumnData = data.slice(midPoint);

                // Create left column
                const leftCol = document.createElement('div');
                leftCol.className = 'legend-column';
                const total = data.reduce((sum, n) => sum + n.player_count, 0);

                leftColumnData.forEach((item, index) => {
                    const legendItem = document.createElement('div');
                    legendItem.className = 'legend-item';

                    const colorBox = document.createElement('div');
                    colorBox.className = 'legend-color';
                    colorBox.style.backgroundColor = colors[index];

                    const percentage = ((item.player_count / total) * 100).toFixed(1);
                    const text = document.createTextNode(`${item.nationality} - ${percentage}% (${item.player_count})`);

                    legendItem.appendChild(colorBox);
                    legendItem.appendChild(text);
                    leftCol.appendChild(legendItem);
                });

                // Create right column
                const rightCol = document.createElement('div');
                rightCol.className = 'legend-column';
                rightColumnData.forEach((item, index) => {
                    const legendItem = document.createElement('div');
                    legendItem.className = 'legend-item';

                    const colorBox = document.createElement('div');
                    colorBox.className = 'legend-color';
                    colorBox.style.backgroundColor = colors[index + midPoint];

                    const percentage = ((item.player_count / total) * 100).toFixed(1);
                    const text = document.createTextNode(`${item.nationality} - ${percentage}% (${item.player_count})`);

                    legendItem.appendChild(colorBox);
                    legendItem.appendChild(text);
                    rightCol.appendChild(legendItem);
                });

                legendContainer.appendChild(leftCol);
                legendContainer.appendChild(rightCol);
            });
        }

        // Initialize on page load
        $(document).ready(function() {
            loadStats();
            loadRatingChart();
            loadAgeChart();
            loadTopPlayersChart();
            loadTopClubsChart();
            loadTopNationalitiesChart();
        });
    </script>
</body>
</html>