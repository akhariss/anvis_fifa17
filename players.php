<?php
// Get search parameters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$orderBy = isset($_GET['orderBy']) ? $_GET['orderBy'] : 'overall';
$orderDir = isset($_GET['orderDir']) ? $_GET['orderDir'] : 'DESC';
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;

// For the API, we need to use the correct parameters that match the API function
$page = 1; // Get first page
$per_page = $limit; 

// Try to fetch players from API
$apiUrl = "api.php?action=players";
if (!empty($search)) {
    $apiUrl .= "&search=" . urlencode($search);
}
// Use the API parameters as defined in the getPlayers function
$apiUrl .= "&page=1&per_page=" . $per_page;
$apiUrl .= "&orderBy=" . urlencode($orderBy);
$apiUrl .= "&orderDir=" . urlencode($orderDir);

$players = [];
$apiError = false;
$message = '';

// In case we can't use the API, we'll use a default set of players
if (!file_exists('api.php')) {
    $apiError = true;
    $message = 'API file does not exist';
} else {
    $apiResponse = @file_get_contents($apiUrl);
    if ($apiResponse === false) {
        $apiError = true;
        $message = 'Could not reach API';
    } else {
        $data = json_decode($apiResponse, true);
        if ($data === null || !isset($data['players'])) {
            $apiError = true;
            $message = 'Invalid API response';
        } else {
            $players = $data['players'];
            // Check if API returned an error message
            if (isset($data['message'])) {
                $message = $data['message'];
                if (strpos($data['message'], 'Database table not available') !== false) {
                    $apiError = true; // Force fallback
                }
            }
        }
    }
}

// Fallback data if API is not available
if ($apiError) {
    $players = [
        ['id' => 1, 'name' => 'Lionel Messi', 'age' => 30, 'position' => 'CAM', 'overall' => 94, 'potential' => 94, 'club' => 'FC Barcelona', 'nationality' => 'Argentina', 'value' => '110.5M', 'wage' => '565K', 'photo' => '', 'flag' => '', 'club_logo' => '', 'preferred_foot' => 'Left'],
        ['id' => 2, 'name' => 'Cristiano Ronaldo', 'age' => 32, 'position' => 'ST', 'overall' => 94, 'potential' => 94, 'club' => 'Real Madrid', 'nationality' => 'Portugal', 'value' => '71.5M', 'wage' => '405K', 'photo' => '', 'flag' => '', 'club_logo' => '', 'preferred_foot' => 'Right'],
        ['id' => 3, 'name' => 'Neymar Jr', 'age' => 25, 'position' => 'LW', 'overall' => 92, 'potential' => 94, 'club' => 'FC Barcelona', 'nationality' => 'Brazil', 'value' => '118.5M', 'wage' => '290K', 'photo' => '', 'flag' => '', 'club_logo' => '', 'preferred_foot' => 'Right'],
        ['id' => 4, 'name' => 'Manuel Neuer', 'age' => 31, 'position' => 'GK', 'overall' => 91, 'potential' => 92, 'club' => 'Bayern Munich', 'nationality' => 'Germany', 'value' => '55.5M', 'wage' => '230K', 'photo' => '', 'flag' => '', 'club_logo' => '', 'preferred_foot' => 'Right'],
        ['id' => 5, 'name' => 'Sergio Ramos', 'age' => 31, 'position' => 'CB', 'overall' => 89, 'potential' => 89, 'club' => 'Real Madrid', 'nationality' => 'Spain', 'value' => '61.5M', 'wage' => '330K', 'photo' => '', 'flag' => '', 'club_logo' => '', 'preferred_foot' => 'Right'],
        ['id' => 6, 'name' => 'Toni Kroos', 'age' => 27, 'position' => 'CM', 'overall' => 89, 'potential' => 90, 'club' => 'Real Madrid', 'nationality' => 'Germany', 'value' => '75.5M', 'wage' => '360K', 'photo' => '', 'flag' => '', 'club_logo' => '', 'preferred_foot' => 'Right'],
        ['id' => 7, 'name' => 'Kylian Mbappé', 'age' => 18, 'position' => 'ST', 'overall' => 87, 'potential' => 95, 'club' => 'AS Monaco', 'nationality' => 'France', 'value' => '45.5M', 'wage' => '60K', 'photo' => '', 'flag' => '', 'club_logo' => '', 'preferred_foot' => 'Right'],
        ['id' => 8, 'name' => 'Paul Pogba', 'age' => 24, 'position' => 'CM', 'overall' => 88, 'potential' => 92, 'club' => 'Manchester United', 'nationality' => 'France', 'value' => '88.5M', 'wage' => '290K', 'photo' => '', 'flag' => '', 'club_logo' => '', 'preferred_foot' => 'Right'],
        ['id' => 9, 'name' => 'Gareth Bale', 'age' => 27, 'position' => 'LW', 'overall' => 89, 'potential' => 90, 'club' => 'Real Madrid', 'nationality' => 'Wales', 'value' => '67.5M', 'wage' => '385K', 'photo' => '', 'flag' => '', 'club_logo' => '', 'preferred_foot' => 'Left'],
        ['id' => 10, 'name' => 'Sadio Mané', 'age' => 25, 'position' => 'RW', 'overall' => 87, 'potential' => 91, 'club' => 'Liverpool', 'nationality' => 'Senegal', 'value' => '73.5M', 'wage' => '130K', 'photo' => '', 'flag' => '', 'club_logo' => '', 'preferred_foot' => 'Right']
    ];
    
    // Apply client-side search
    if (!empty($search)) {
        $searchLower = strtolower($search);
        $players = array_filter($players, function($player) use ($searchLower) {
            return (strpos(strtolower($player['name']), $searchLower) !== false ||
                    strpos(strtolower($player['position']), $searchLower) !== false ||
                    strpos(strtolower($player['club']), $searchLower) !== false ||
                    strpos(strtolower($player['nationality']), $searchLower) !== false);
        });
    }
    
    // Apply client-side sorting based on original parameters
    usort($players, function($a, $b) use ($orderBy, $orderDir) {
        // Make sure the field exists in the player object before sorting
        $fieldA = $a[$orderBy] ?? 0;
        $fieldB = $b[$orderBy] ?? 0;
        
        if ($orderDir === 'ASC') {
            return $fieldA <=> $fieldB;
        } else {
            return $fieldB <=> $fieldA;
        }
    });
    
    // Apply client-side limit
    $players = array_slice($players, 0, $limit);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FIFA 17 - Players Database</title>
    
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
            padding: 30px;
            min-height: 100vh;
            background: transparent;
        }

        .page-header {
            margin-bottom: 40px;
            text-align: center;
        }

        .page-header h2 {
            color: #c8a858;
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 0 0 20px rgba(200, 168, 88, 0.3);
            font-weight: 700;
        }

        .page-header p {
            color: #7da9cc;
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .search-container {
            background: linear-gradient(135deg, rgba(45, 52, 64, 0.95) 0%, rgba(26, 31, 38, 0.95) 100%);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(200, 168, 88, 0.2);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(200, 168, 88, 0.2);
            margin-bottom: 30px;
        }
        
        .search-input {
            background: rgba(26, 31, 38, 0.9);
            border: 1px solid rgba(200, 168, 88, 0.3);
            color: #b0b8c1;
            padding: 10px 15px;
            border-radius: 8px;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #c8a858;
            box-shadow: 0 0 10px rgba(200, 168, 88, 0.3);
        }
        
        .controls-row {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .control-group {
            flex: 1;
            min-width: 200px;
        }
        
        .control-label {
            display: block;
            margin-bottom: 8px;
            color: #c8a858;
            font-weight: 500;
        }
        
        .control-select {
            background: rgba(26, 31, 38, 0.9);
            border: 1px solid rgba(200, 168, 88, 0.3);
            color: #b0b8c1;
            padding: 8px 12px;
            border-radius: 8px;
            width: 100%;
        }
        
        .btn-search {
            background: linear-gradient(135deg, #c8a858 0%, #a67c00 100%);
            color: #1a1f26;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 28px;
        }
        
        .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(200, 168, 88, 0.4);
        }

        .table-container {
            background: linear-gradient(135deg, rgba(45, 52, 64, 0.95) 0%, rgba(26, 31, 38, 0.95) 100%);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(200, 168, 88, 0.2);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(200, 168, 88, 0.2);
            overflow-x: auto;
        }
        
        .player-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .player-table th,
        .player-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid rgba(200, 168, 88, 0.2);
        }
        
        .player-table th {
            color: #c8a858;
            font-weight: 600;
            background-color: rgba(26, 31, 38, 0.7);
        }
        
        .player-table tr:hover {
            background-color: rgba(200, 168, 88, 0.1);
        }
        
        .player-name {
            color: #c8a858;
            font-weight: 600;
        }
        
        .player-rating {
            font-weight: 700;
            color: #ffffff;
        }
        
        .position-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .position-gk { background-color: rgba(200, 168, 88, 0.2); color: #c8a858; }
        .position-def { background-color: rgba(45, 134, 89, 0.2); color: #2d8659; }
        .position-mid { background-color: rgba(90, 126, 156, 0.2); color: #5a7e9c; }
        .position-att { background-color: rgba(125, 169, 204, 0.2); color: #7da9cc; }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 10px;
        }
        
        .pagination a, .pagination span {
            display: inline-block;
            padding: 8px 15px;
            background: linear-gradient(135deg, rgba(45, 52, 64, 0.95) 0%, rgba(26, 31, 38, 0.95) 100%);
            color: #b0b8c1;
            text-decoration: none;
            border-radius: 8px;
            border: 1px solid rgba(200, 168, 88, 0.2);
        }
        
        .pagination a:hover {
            background: linear-gradient(135deg, #c8a858 0%, #a67c00 100%);
            color: #1a1f26;
        }
        
        .pagination .current {
            background: linear-gradient(135deg, #c8a858 0%, #a67c00 100%);
            color: #1a1f26;
        }

        /* Responsive */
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
            .controls-row {
                flex-direction: column;
                gap: 10px;
            }
            .btn-search {
                margin-top: 0;
            }
        }
    </style>
</head>
<body>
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
                <a href="players.php" class="nav-link active">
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
            <h2><i class="fas fa-users"></i> Players Database</h2>
            <p>Explore the complete database of FIFA 17 players</p>
        </div>

        <div class="search-container" data-aos="fade-up">
            <form method="GET" action="players.php">
                <div class="mb-3">
                    <label class="control-label"><i class="fas fa-search"></i> Search Players</label>
                    <input type="text" name="search" class="search-input" placeholder="Search by name, club, nationality, or position..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <div class="controls-row">
                    <div class="control-group">
                        <label class="control-label"><i class="fas fa-sort"></i> Sort By</label>
                        <select name="orderBy" class="control-select">
                            <option value="overall" <?php echo $orderBy === 'overall' ? 'selected' : ''; ?>>Overall Rating</option>
                            <option value="name" <?php echo $orderBy === 'name' ? 'selected' : ''; ?>>Name</option>
                            <option value="age" <?php echo $orderBy === 'age' ? 'selected' : ''; ?>>Age</option>
                            <option value="potential" <?php echo $orderBy === 'potential' ? 'selected' : ''; ?>>Potential</option>
                            <option value="club" <?php echo $orderBy === 'club' ? 'selected' : ''; ?>>Club</option>
                            <option value="nationality" <?php echo $orderBy === 'nationality' ? 'selected' : ''; ?>>Nationality</option>
                        </select>
                    </div>
                    
                    <div class="control-group">
                        <label class="control-label"><i class="fas fa-exchange-alt"></i> Order</label>
                        <select name="orderDir" class="control-select">
                            <option value="DESC" <?php echo $orderDir === 'DESC' ? 'selected' : ''; ?>>Descending</option>
                            <option value="ASC" <?php echo $orderDir === 'ASC' ? 'selected' : ''; ?>>Ascending</option>
                        </select>
                    </div>
                    
                    <div class="control-group">
                        <label class="control-label"><i class="fas fa-list"></i> Results Limit</label>
                        <select name="limit" class="control-select">
                            <option value="25" <?php echo $limit === 25 ? 'selected' : ''; ?>>25</option>
                            <option value="50" <?php echo $limit === 50 ? 'selected' : ''; ?>>50</option>
                            <option value="100" <?php echo $limit === 100 ? 'selected' : ''; ?>>100</option>
                            <option value="200" <?php echo $limit === 200 ? 'selected' : ''; ?>>200</option>
                        </select>
                    </div>
                    
                    <div class="control-group">
                        <button type="submit" class="btn-search"><i class="fas fa-search"></i> Apply Filters</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-container" data-aos="fade-up" data-aos-delay="100">
            <table class="player-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Position</th>
                        <th>Overall</th>
                        <th>Potential</th>
                        <th>Club</th>
                        <th>Nationality</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($players)): ?>
                        <?php $rank = 1; ?>
                        <?php foreach ($players as $player): ?>
                        <tr>
                            <td><?php echo $rank++; ?></td>
                            <td class="player-name"><?php echo htmlspecialchars($player['name'] ?? 'Unknown'); ?></td>
                            <td><?php echo $player['age'] ?? 'N/A'; ?></td>
                            <td>
                                <span class="position-badge 
                                    <?php 
                                        $pos = strtolower($player['position'] ?? '');
                                        if (strpos($pos, 'gk') !== false) echo 'position-gk';
                                        elseif (strpos($pos, 'cb') !== false || strpos($pos, 'lb') !== false || strpos($pos, 'rb') !== false || strpos($pos, 'sw') !== false) echo 'position-def';
                                        elseif (strpos($pos, 'cm') !== false || strpos($pos, 'lm') !== false || strpos($pos, 'rm') !== false || strpos($pos, 'cdm') !== false || strpos($pos, 'cam') !== false) echo 'position-mid';
                                        else echo 'position-att';
                                    ?>
                                "><?php echo htmlspecialchars($player['position'] ?? 'N/A'); ?></span>
                            </td>
                            <td class="player-rating"><?php echo $player['overall'] ?? 'N/A'; ?></td>
                            <td><?php echo $player['potential'] ?? 'N/A'; ?></td>
                            <td><?php echo htmlspecialchars($player['club'] ?? 'Unknown'); ?></td>
                            <td><?php echo htmlspecialchars($player['nationality'] ?? 'Unknown'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: #c8a858;">No players found matching your search criteria</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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
    </script>
</body>
</html>