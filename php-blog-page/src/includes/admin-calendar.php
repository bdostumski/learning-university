<?php
/**
 * Admin Calendar Widget - Unique implementation for admin panel
 * Shows article publication timeline with filtering and statistics
 */

function render_admin_calendar($pdo, $month = null, $year = null) {
    if ($month === null) $month = date('n');
    if ($year === null) $year = date('Y');
    
    // Validate
    $month = max(1, min(12, (int)$month));
    $year = max(2000, min(2100, (int)$year));
    
    // Get articles statistics for this month
    $start_date = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
    $end_date = date('Y-m-t', strtotime($start_date));
    
    try {
        $stmt = $pdo->prepare("
            SELECT 
                DATE(article_timestamp) as pub_date,
                COUNT(*) as article_count,
                GROUP_CONCAT(article_id) as article_ids,
                GROUP_CONCAT(article_title SEPARATOR '||') as titles
            FROM articles
            WHERE DATE(article_timestamp) BETWEEN ? AND ?
            GROUP BY DATE(article_timestamp)
            ORDER BY pub_date
        ");
        $stmt->execute([$start_date, $end_date]);
        $articles_by_date = [];
        $total_articles = 0;
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $articles_by_date[$row['pub_date']] = [
                'count' => $row['article_count'],
                'ids' => explode(',', $row['article_ids']),
                'titles' => array_filter(explode('||', $row['titles']))
            ];
            $total_articles += $row['article_count'];
        }
    } catch (Exception $e) {
        $articles_by_date = [];
        $total_articles = 0;
    }
    
    $first_day = new DateTime("$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01");
    $start_week_day = (int)$first_day->format('w');
    $days_in_month = (int)$first_day->format('t');
    $month_name = $first_day->format('F');
    
    // Navigation
    $prev_month = $month - 1;
    $prev_year = $year;
    if ($prev_month < 1) {
        $prev_month = 12;
        $prev_year--;
    }
    
    $next_month = $month + 1;
    $next_year = $year;
    if ($next_month > 12) {
        $next_month = 1;
        $next_year++;
    }
    
    $html = '
    <style>
        .admin-calendar { margin-top: 15px; }
        .calendar-day { 
            padding: 8px; 
            border: 1px solid #dee2e6;
            min-height: 60px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .calendar-day:hover { background-color: #f8f9fa; }
        .calendar-day.has-articles { 
            background-color: #17a2b8;
            color: white;
            font-weight: bold;
        }
        .calendar-day.has-articles:hover {
            background-color: #138496;
            box-shadow: 0 0 8px rgba(23, 162, 184, 0.5);
        }
        .calendar-empty { 
            background-color: #f8f9fa;
            color: #6c757d;
        }
        .article-count-badge {
            display: inline-block;
            background: #ff6b6b;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            line-height: 24px;
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            margin-top: 4px;
        }
        .calendar-stats {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .stat-item {
            display: inline-block;
            margin-right: 20px;
        }
        .stat-label {
            font-size: 12px;
            color: #6c757d;
        }
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #17a2b8;
        }
    </style>
    
    <div class="admin-calendar">
        <div class="card-header bg-info text-white mb-3">
            <h6 class="mb-0"><i class="fas fa-calendar-alt"></i> Article Publication Calendar</h6>
        </div>
        
        <!-- Statistics -->
        <div class="calendar-stats">
            <div class="stat-item">
                <div class="stat-label">Articles This Month</div>
                <div class="stat-value">' . $total_articles . '</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Days with Articles</div>
                <div class="stat-value">' . count($articles_by_date) . '</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Avg per Day</div>
                <div class="stat-value">' . (count($articles_by_date) > 0 ? number_format($total_articles / count($articles_by_date), 1) : '0') . '</div>
            </div>
        </div>
        
        <!-- Month Navigation -->
        <div class="text-center mb-3">
            <a href="?month=' . $prev_month . '&year=' . $prev_year . '" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-chevron-left"></i> Prev
            </a>
            <span class="mx-3" style="font-weight: bold;">' . $month_name . ' ' . $year . '</span>
            <a href="?month=' . $next_month . '&year=' . $next_year . '" class="btn btn-sm btn-outline-secondary">
                Next <i class="fas fa-chevron-right"></i>
            </a>
        </div>
        
        <!-- Calendar Grid -->
        <div class="table-responsive">
            <table class="table table-sm table-bordered" style="margin-bottom: 0;">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center" style="width: 14.28%;">Sun</th>
                        <th class="text-center" style="width: 14.28%;">Mon</th>
                        <th class="text-center" style="width: 14.28%;">Tue</th>
                        <th class="text-center" style="width: 14.28%;">Wed</th>
                        <th class="text-center" style="width: 14.28%;">Thu</th>
                        <th class="text-center" style="width: 14.28%;">Fri</th>
                        <th class="text-center" style="width: 14.28%;">Sat</th>
                    </tr>
                </thead>
                <tbody>';
    
    // Empty cells before first day
    for ($i = 0; $i < $start_week_day; $i++) {
        $html .= '<td class="calendar-day calendar-empty"></td>';
    }
    
    $cell_count = $start_week_day;
    
    for ($day = 1; $day <= $days_in_month; $day++) {
        $date_str = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . str_pad($day, 2, '0', STR_PAD_LEFT);
        $has_articles = isset($articles_by_date[$date_str]);
        
        if ($has_articles) {
            $data = $articles_by_date[$date_str];
            $count = $data['count'];
            $tooltip = $count . ' article' . ($count > 1 ? 's' : '') . ' - ' . implode(', ', array_slice($data['titles'], 0, 2));
            
            $html .= '<td class="calendar-day has-articles" title="' . htmlspecialchars($tooltip) . '">';
            $html .= '<strong>' . $day . '</strong>';
            if ($count > 0) {
                $html .= '<div class="article-count-badge">' . $count . '</div>';
            }
            $html .= '</td>';
        } else {
            $html .= '<td class="calendar-day">' . $day . '</td>';
        }
        
        $cell_count++;
        if ($cell_count % 7 == 0 && $day < $days_in_month) {
            $html .= '</tr><tr>';
        }
    }
    
    // Empty cells after last day
    while ($cell_count % 7 != 0) {
        $html .= '<td class="calendar-day calendar-empty"></td>';
        $cell_count++;
    }
    
    $html .= '</tr></tbody></table></div>
        
        <div class="mt-3 alert alert-info mb-0" style="font-size: 12px;">
            <strong><i class="fas fa-info-circle"></i> Legend:</strong> 
            <span style="background: #17a2b8; color: white; padding: 2px 6px; border-radius: 3px; margin-left: 8px;">
                Blue dates have articles
            </span>
        </div>
    </div>';
    
    return $html;
}
?>
