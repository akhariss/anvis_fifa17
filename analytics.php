<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Analytics - FIFA 17 Dashboard</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/style.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">
            <h1><i class="fas fa-futbol"></i> FIFA 17</h1>
            <p>Analytics Dashboard</p>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="index.php" class="nav-link">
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
                <a href="analytics.php" class="nav-link active">
                    <i class="fas fa-chart-pie"></i>
                    <span>Advanced Analytics</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header" data-aos="fade-down">
            <h2><i class="fas fa-chart-pie"></i> Advanced Analytics</h2>
            <p>Deep dive into player statistics and skill analysis</p>
        </div>

        <!-- Position Statistics -->
        <div class="chart-card" data-aos="fade-up">
            <h3><i class="fas fa-map-marker-alt"></i> Player Distribution by Position</h3>
            <canvas id="positionChart"></canvas>
        </div>

        <!-- Skill Comparison Section -->
        <div class="chart-card" data-aos="fade-up" data-aos-delay="100">
            <h3><i class="fas fa-chart-radar"></i> Top Players Skill Comparison</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
                Comparing the top 5 players across key attributes: Pace, Shooting, Passing, Dribbling, Defending, and Physical
            </p>
            <canvas id="skillRadarChart"></canvas>
        </div>

        <!-- Additional Analytics -->
        <div class="charts-grid">
            <div class="chart-card" data-aos="fade-up" data-aos-delay="200">
                <h3><i class="fas fa-running"></i> Pace vs. Overall Rating</h3>
                <p style="color: var(--text-secondary); font-size: 0.9rem;">
                    Analyzing how speed attributes correlate with overall player ratings
                </p>
                <canvas id="paceVsOverallChart"></canvas>
            </div>
            
            <div class="chart-card" data-aos="fade-up" data-aos-delay="300">
                <h3><i class="fas fa-bullseye"></i> Shooting Skills Distribution</h3>
                <p style="color: var(--text-secondary); font-size: 0.9rem;">
                    Distribution of shooting abilities across all players
                </p>
                <canvas id="shootingDistChart"></canvas>
            </div>
        </div>
    </main>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        AOS.init({ duration: 800, once: true });

        Chart.defaults.color = '#b0b8c1';
        Chart.defaults.borderColor = '#2d3440';
        Chart.defaults.font.family = 'Poppins';

        // Load position statistics chart
        function loadPositionChart() {
            $.getJSON('api.php?action=position_stats', function(data) {
                const ctx = document.getElementById('positionChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.map(p => p.clean_position),
                        datasets: [{
                            label: 'Number of Players',
                            data: data.map(p => p.count),
                            backgroundColor: 'rgba(45, 134, 89, 0.7)',
                            borderColor: '#2d8659',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    afterLabel: function(context) {
                                        const index = context.dataIndex;
                                        return 'Avg Rating: ' + data[index].avg_overall;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { 
                                beginAtZero: true,
                                grid: { color: '#2d3440' },
                                title: {
                                    display: true,
                                    text: 'Number of Players',
                                    color: '#b0b8c1'
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: {
                                    maxRotation: 45,
                                    minRotation: 45
                                }
                            }
                        }
                    }
                });
            });
        }

        // Load skill radar chart for top players
        function loadSkillRadarChart() {
            $.getJSON('api.php?action=top_players&limit=5', function(players) {
                const playerIds = players.map(p => p.id || 0).filter(id => id > 0);
                
                if (playerIds.length === 0) {
                    console.error('No valid player IDs found');
                    return;
                }
                
                $.getJSON('api.php?action=player_comparison&ids=' + playerIds.join(','), function(data) {
                    const ctx = document.getElementById('skillRadarChart').getContext('2d');
                    
                    const colors = [
                        'rgba(200, 168, 88, 0.6)',
                        'rgba(45, 134, 89, 0.6)',
                        'rgba(74, 186, 127, 0.6)',
                        'rgba(90, 126, 156, 0.6)',
                        'rgba(125, 169, 204, 0.6)'
                    ];
                    
                    const borderColors = [
                        '#c8a858',
                        '#2d8659',
                        '#4aba7f',
                        '#5a7e9c',
                        '#7da9cc'
                    ];
                    
                    const datasets = data.map((player, index) => ({
                        label: player.name,
                        data: [
                            player.pace || 0,
                            player.shooting || 0,
                            player.passing || 0,
                            player.dribbling || 0,
                            player.defending || 0,
                            player.physical || 0
                        ],
                        backgroundColor: colors[index],
                        borderColor: borderColors[index],
                        borderWidth: 2,
                        pointBackgroundColor: borderColors[index],
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: borderColors[index]
                    }));
                    
                    new Chart(ctx, {
                        type: 'radar',
                        data: {
                            labels: ['Pace', 'Shooting', 'Passing', 'Dribbling', 'Defending', 'Physical'],
                            datasets: datasets
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        padding: 15,
                                        font: { size: 12 }
                                    }
                                }
                            },
                            scales: {
                                r: {
                                    beginAtZero: true,
                                    max: 100,
                                    grid: { color: '#2d3440' },
                                    angleLines: { color: '#2d3440' },
                                    pointLabels: {
                                        color: '#c8a858',
                                        font: { 
                                            size: 13,
                                            weight: 'bold'
                                        }
                                    },
                                    ticks: {
                                        backdropColor: 'transparent',
                                        color: '#b0b8c1'
                                    }
                                }
                            }
                        }
                    });
                });
            });
        }

        // Load pace vs overall scatter plot (simplified as bar chart)
        function loadPaceVsOverallChart() {
            $.getJSON('api.php?action=top_players&limit=20', function(players) {
                const ctx = document.getElementById('paceVsOverallChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: players.map((p, i) => (i + 1)),
                        datasets: [{
                            label: 'Overall Rating',
                            data: players.map(p => p.overall),
                            borderColor: '#c8a858',
                            backgroundColor: 'rgba(200, 168, 88, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: true },
                            tooltip: {
                                callbacks: {
                                    title: function(context) {
                                        const index = context[0].dataIndex;
                                        return players[index].name;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { 
                                beginAtZero: false,
                                min: 80,
                                max: 100,
                                grid: { color: '#2d3440' }
                            },
                            x: {
                                grid: { display: false },
                                title: {
                                    display: true,
                                    text: 'Top Players Rank',
                                    color: '#b0b8c1'
                                }
                            }
                        }
                    }
                });
            });
        }

        // Load shooting distribution
        function loadShootingDistChart() {
            $.getJSON('api.php?action=top_players&limit=50', function(players) {
                // Create distribution buckets
                const buckets = {
                    '90-100': 0,
                    '80-89': 0,
                    '70-79': 0,
                    '60-69': 0,
                    '< 60': 0
                };
                
                players.forEach(p => {
                    const overall = p.overall;
                    if (overall >= 90) buckets['90-100']++;
                    else if (overall >= 80) buckets['80-89']++;
                    else if (overall >= 70) buckets['70-79']++;
                    else if (overall >= 60) buckets['60-69']++;
                    else buckets['< 60']++;
                });
                
                const ctx = document.getElementById('shootingDistChart').getContext('2d');
                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: Object.keys(buckets),
                        datasets: [{
                            data: Object.values(buckets),
                            backgroundColor: [
                                '#c8a858',
                                '#2d8659',
                                '#4aba7f',
                                '#5a7e9c',
                                '#7a7a7a'
                            ],
                            borderWidth: 2,
                            borderColor: '#1a1f26'
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { padding: 15 }
                            }
                        }
                    }
                });
            });
        }

        // Initialize all charts
        $(document).ready(function() {
            loadPositionChart();
            loadSkillRadarChart();
            loadPaceVsOverallChart();
            loadShootingDistChart();
        });
    </script>
</body>
</html>
