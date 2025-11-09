<?php
// API Endpoints for FIFA 17 Dashboard
require_once 'config.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Access-Control-Allow-Origin: *');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'stats':
        getStats();
        break;
    
    case 'top_players':
        getTopPlayers();
        break;
    
    case 'rating_distribution':
        getRatingDistribution();
        break;
    
    case 'age_distribution':
        getAgeDistribution();
        break;
    
    case 'top_clubs':
        getTopClubs();
        break;
    
    case 'top_nationalities':
        getTopNationalities();
        break;
    
    case 'players':
        getPlayers();
        break;
    
    case 'player_detail':
        getPlayerDetail();
        break;
    
    case 'position_stats':
        getPositionStats();
        break;
    
    case 'filters':
        getFilters();
        break;
    
    case 'player_comparison':
        getPlayerComparison();
        break;
    
    default:
        jsonResponse(['error' => 'Invalid action'], 400);
}

// Get overall statistics
function getStats() {
    $sql = "
        SELECT 
            COUNT(*) as total_players,
            ROUND(AVG(overall), 1) as avg_overall,
            MAX(overall) as max_overall,
            MIN(overall) as min_overall,
            COUNT(DISTINCT club) as total_clubs,
            COUNT(DISTINCT nationality) as total_nationalities,
            COUNT(DISTINCT position) as total_positions,
            ROUND(AVG(age), 1) as avg_age
        FROM fifa17_players
        WHERE overall IS NOT NULL
    ";
    
    $stats = fetchOne($sql);
    jsonResponse($stats);
}

// Get top players by overall rating
function getTopPlayers() {
    $limit = $_GET['limit'] ?? 10;
    
    $sql = "
        SELECT name, club, nationality, overall, age, position, photo, flag
        FROM fifa17_players
        WHERE overall IS NOT NULL
        ORDER BY overall DESC, name ASC
        LIMIT ?
    ";
    
    $players = fetchAll($sql, [$limit]);
    jsonResponse($players);
}

// Get rating distribution
function getRatingDistribution() {
    $sql = "
        SELECT 
            CASE 
                WHEN overall >= 85 THEN '85+'
                WHEN overall >= 80 THEN '80-84'
                WHEN overall >= 75 THEN '75-79'
                WHEN overall >= 70 THEN '70-74'
                WHEN overall >= 65 THEN '65-69'
                ELSE '< 65'
            END as rating_range,
            COUNT(*) as count
        FROM fifa17_players
        WHERE overall IS NOT NULL
        GROUP BY rating_range
        ORDER BY MIN(overall) DESC
    ";
    
    $distribution = fetchAll($sql);
    jsonResponse($distribution);
}

// Get age distribution
function getAgeDistribution() {
    $sql = "
        SELECT 
            CASE 
                WHEN age < 20 THEN '< 20'
                WHEN age BETWEEN 20 AND 24 THEN '20-24'
                WHEN age BETWEEN 25 AND 29 THEN '25-29'
                WHEN age BETWEEN 30 AND 34 THEN '30-34'
                ELSE '35+'
            END as age_range,
            COUNT(*) as count
        FROM fifa17_players
        WHERE age IS NOT NULL
        GROUP BY age_range
        ORDER BY MIN(age) ASC
    ";
    
    $distribution = fetchAll($sql);
    jsonResponse($distribution);
}

// Get top clubs by average overall
function getTopClubs() {
    $limit = $_GET['limit'] ?? 10;
    
    $sql = "
        SELECT 
            club,
            COUNT(*) as player_count,
            ROUND(AVG(overall), 1) as avg_overall,
            MAX(overall) as max_overall
        FROM fifa17_players
        WHERE club IS NOT NULL AND club != '' AND overall IS NOT NULL
        GROUP BY club
        ORDER BY avg_overall DESC, player_count DESC
        LIMIT ?
    ";
    
    $clubs = fetchAll($sql, [$limit]);
    jsonResponse($clubs);
}

// Get top nationalities
function getTopNationalities() {
    $limit = $_GET['limit'] ?? 10;
    
    $sql = "
        SELECT 
            nationality,
            flag,
            COUNT(*) as player_count,
            ROUND(AVG(overall), 1) as avg_overall,
            MAX(overall) as max_overall
        FROM fifa17_players
        WHERE nationality IS NOT NULL AND overall IS NOT NULL
        GROUP BY nationality, flag
        ORDER BY player_count DESC
        LIMIT ?
    ";
    
    $nationalities = fetchAll($sql, [$limit]);
    jsonResponse($nationalities);
}

// Get players with filtering, search, pagination
function getPlayers() {
    $search = $_GET['search'] ?? '';
    $position = $_GET['position'] ?? '';
    $club = $_GET['club'] ?? '';
    $nationality = $_GET['nationality'] ?? '';
    $min_overall = $_GET['min_overall'] ?? 0;
    $max_overall = $_GET['max_overall'] ?? 100;
    // Handle orderBy and orderDir parameters from players.php
    $orderBy = $_GET['orderBy'] ?? 'overall';
    $orderDir = $_GET['orderDir'] ?? 'DESC';
    $page = max(1, intval($_GET['page'] ?? 1));
    $per_page = min(100, max(10, intval($_GET['per_page'] ?? 25)));
    // Handle limit parameter from players.php (as an alternative to per_page)
    $limit = $_GET['limit'] ?? null;
    if ($limit !== null) {
        $per_page = (int)$limit;
    }
    
    $offset = ($page - 1) * $per_page;
    
    // Validate order parameters to prevent SQL injection
    $allowedOrderFields = ['name', 'age', 'overall', 'potential', 'club', 'nationality', 'position'];
    if (!in_array($orderBy, $allowedOrderFields)) {
        $orderBy = 'overall';
    }
    
    if ($orderDir !== 'ASC' && $orderDir !== 'DESC') {
        $orderDir = 'DESC';
    }
    
    // Build WHERE clause
    $where = ["overall IS NOT NULL"];
    $params = [];
    
    if ($search) {
        $where[] = "(name LIKE ? OR club LIKE ? OR nationality LIKE ?)";
        $search_term = "%$search%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
    }
    
    if ($position) {
        $where[] = "position LIKE ?";
        $params[] = "%$position%";
    }
    
    if ($club) {
        $where[] = "club = ?";
        $params[] = $club;
    }
    
    if ($nationality) {
        $where[] = "nationality = ?";
        $params[] = $nationality;
    }
    
    if ($min_overall > 0) {
        $where[] = "overall >= ?";
        $params[] = $min_overall;
    }
    
    if ($max_overall < 100) {
        $where[] = "overall <= ?";
        $params[] = $max_overall;
    }
    
    $where_clause = implode(' AND ', $where);
    
    // Get total count
    $count_sql = "SELECT COUNT(*) as total FROM fifa17_players WHERE $where_clause";
    $count = fetchOne($count_sql, $params);
    $total = $count ? $count['total'] : 0;
    
    // Get paginated data
    $sql = "
        SELECT 
            id, name, age, club, nationality, position, overall, potential,
            value, wage, photo, flag, club_logo, preferred_foot
        FROM fifa17_players
        WHERE $where_clause
        ORDER BY {$orderBy} {$orderDir}, name ASC
        LIMIT ? OFFSET ?
    ";
    
    $params[] = $per_page;
    $params[] = $offset;
    
    $players = fetchAll($sql, $params);
    
    // If no players found due to table missing or other error, return empty array
    if ($players === []) {
        // Try with a more general query to see if the table exists at all
        $check_sql = "SELECT COUNT(*) as total FROM fifa17_players";
        $check = fetchOne($check_sql);
        if (!$check) {
            // If table doesn't exist, return empty players array with basic pagination
            jsonResponse([
                'players' => [],
                'pagination' => [
                    'total' => 0,
                    'page' => $page,
                    'per_page' => $per_page,
                    'total_pages' => 0
                ],
                'message' => 'Database table not available'
            ]);
        } else {
            // Table exists but no matching records
            jsonResponse([
                'players' => [],
                'pagination' => [
                    'total' => $total,
                    'page' => $page,
                    'per_page' => $per_page,
                    'total_pages' => ceil($total / $per_page)
                ]
            ]);
        }
    } else {
        jsonResponse([
            'players' => $players,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'per_page' => $per_page,
                'total_pages' => ceil($total / $per_page)
            ]
        ]);
    }
}

// Get player detail
function getPlayerDetail() {
    $id = $_GET['id'] ?? 0;
    
    $sql = "SELECT * FROM fifa17_players WHERE id = ?";
    $player = fetchOne($sql, [$id]);
    
    if (!$player) {
        jsonResponse(['error' => 'Player not found'], 404);
    }
    
    jsonResponse($player);
}

// Get position statistics
function getPositionStats() {
    $sql = "
        SELECT 
            TRIM(BOTH FROM REGEXP_REPLACE(position, '<[^>]+>', '', 'g')) as clean_position,
            COUNT(*) as count,
            ROUND(AVG(overall), 1) as avg_overall
        FROM fifa17_players
        WHERE position IS NOT NULL AND overall IS NOT NULL
        GROUP BY clean_position
        HAVING COUNT(*) > 10
        ORDER BY count DESC
        LIMIT 20
    ";
    
    $positions = fetchAll($sql);
    jsonResponse($positions);
}

// Get filter options
function getFilters() {
    // Get unique clubs
    $clubs = fetchAll("
        SELECT DISTINCT club 
        FROM fifa17_players 
        WHERE club IS NOT NULL AND club != ''
        ORDER BY club
        LIMIT 100
    ");
    
    // Get unique nationalities
    $nationalities = fetchAll("
        SELECT DISTINCT nationality, flag 
        FROM fifa17_players 
        WHERE nationality IS NOT NULL
        ORDER BY nationality
        LIMIT 100
    ");
    
    // Get unique positions
    $positions = fetchAll("
        SELECT DISTINCT TRIM(BOTH FROM REGEXP_REPLACE(position, '<[^>]+>', '', 'g')) as position
        FROM fifa17_players 
        WHERE position IS NOT NULL
        ORDER BY position
        LIMIT 30
    ");
    
    jsonResponse([
        'clubs' => array_column($clubs, 'club'),
        'nationalities' => $nationalities,
        'positions' => array_column($positions, 'position')
    ]);
}

// Get player comparison data
function getPlayerComparison() {
    $ids = explode(',', $_GET['ids'] ?? '');
    $ids = array_filter(array_map('intval', $ids));
    
    if (empty($ids) || count($ids) > 5) {
        jsonResponse(['error' => 'Invalid player IDs (max 5)'], 400);
    }
    
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $sql = "
        SELECT 
            name, overall, pace, shooting, passing, dribbling, defending, physical,
            acceleration, sprint_speed, finishing, shot_power, short_passing, vision,
            ball_control, dribbling, marking, standing_tackle, jumping, strength
        FROM (
            SELECT 
                name, overall,
                ROUND((COALESCE(acceleration, 0) + COALESCE(sprint_speed, 0)) / 2) as pace,
                ROUND((COALESCE(finishing, 0) + COALESCE(shot_power, 0) + COALESCE(long_shots, 0)) / 3) as shooting,
                ROUND((COALESCE(short_passing, 0) + COALESCE(long_passing, 0) + COALESCE(vision, 0)) / 3) as passing,
                ROUND(COALESCE(dribbling, 0)) as dribbling,
                ROUND((COALESCE(marking, 0) + COALESCE(standing_tackle, 0) + COALESCE(sliding_tackle, 0)) / 3) as defending,
                ROUND((COALESCE(jumping, 0) + COALESCE(strength, 0) + COALESCE(stamina, 0)) / 3) as physical,
                acceleration, sprint_speed, finishing, shot_power, short_passing, vision,
                ball_control, marking, standing_tackle, jumping, strength
            FROM fifa17_players
            WHERE id IN ($placeholders)
        ) AS player_stats
    ";
    
    $players = fetchAll($sql, $ids);
    jsonResponse($players);
}
