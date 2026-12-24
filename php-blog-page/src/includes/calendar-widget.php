<?php
/**
 * Calendar Widget - Displays article publication dates
 * Shows which days have articles and allows navigation by date
 */

function generate_calendar($pdo, $month = null, $year = null) {
    if ($month === null) $month = date('n');
    if ($year === null) $year = date('Y');
    
    // Validate month and year
    $month = (int)$month;
    $year = (int)$year;
    if ($month < 1 || $month > 12) $month = date('n');
    if ($year < 2000 || $year > 2100) $year = date('Y');
    
    // Get articles for this month
    $start_date = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
    $end_date = date('Y-m-t', strtotime($start_date));
    
    try {
        $stmt = $pdo->prepare("
            SELECT DATE(article_timestamp) as pub_date, COUNT(*) as count
            FROM articles
            WHERE DATE(article_timestamp) BETWEEN ? AND ?
            GROUP BY DATE(article_timestamp)
        ");
        $stmt->execute([$start_date, $end_date]);
        $articles_by_date = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $articles_by_date[$row['pub_date']] = $row['count'];
        }
    } catch (Exception $e) {
        $articles_by_date = [];
    }
    
    $first_day = new DateTime("$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01");
    $last_day = new DateTime($end_date);
    $start_week_day = (int)$first_day->format('w'); // 0 = Sunday
    $days_in_month = (int)$first_day->format('t');
    
    // Month name
    $month_name = $first_day->format('F');
    
    // Previous/Next month links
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
    <div class="card mt-4 mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Article Calendar - ' . $month_name . ' ' . $year . '</h5>
        </div>
        <div class="card-body">
            <div class="text-center mb-3">
                <a href="?month=' . $prev_month . '&year=' . $prev_year . '" class="btn btn-sm btn-secondary">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
                <span class="mx-3"><strong>' . $month_name . ' ' . $year . '</strong></span>
                <a href="?month=' . $next_month . '&year=' . $next_year . '" class="btn btn-sm btn-secondary">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-sm text-center">
                    <thead class="bg-light">
                        <tr>
                            <th>Sun</th>
                            <th>Mon</th>
                            <th>Tue</th>
                            <th>Wed</th>
                            <th>Thu</th>
                            <th>Fri</th>
                            <th>Sat</th>
                        </tr>
                    </thead>
                    <tbody>';
    
    // Empty cells before first day
    for ($i = 0; $i < $start_week_day; $i++) {
        $html .= '<td class="text-muted bg-light"></td>';
    }
    
    // Days of month
    $current_day = 1;
    $cell_count = $start_week_day;
    
    for ($day = 1; $day <= $days_in_month; $day++) {
        $date_str = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . str_pad($day, 2, '0', STR_PAD_LEFT);
        $has_articles = isset($articles_by_date[$date_str]);
        $count = $has_articles ? $articles_by_date[$date_str] : 0;
        
        $class = $has_articles ? 'bg-info text-white' : '';
        $title = $has_articles ? $count . ' article' . ($count > 1 ? 's' : '') : 'No articles';
        
        $html .= '<td class="' . $class . ' py-2" title="' . $title . '">';
        
        if ($has_articles) {
            $html .= '<a href="?date=' . $date_str . '" class="text-white font-weight-bold" style="text-decoration: none;">';
            $html .= '<span class="badge badge-light">' . $day . '</span>';
            if ($count > 1) {
                $html .= '<br><small>(' . $count . ')</small>';
            }
            $html .= '</a>';
        } else {
            $html .= $day;
        }
        
        $html .= '</td>';
        
        $cell_count++;
        if ($cell_count % 7 == 0 && $day < $days_in_month) {
            $html .= '</tr><tr>';
        }
    }
    
    // Empty cells after last day
    while ($cell_count % 7 != 0) {
        $html .= '<td class="text-muted bg-light"></td>';
        $cell_count++;
    }
    
    $html .= '
                    </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3 alert alert-info">
                <small><i class="fas fa-info-circle"></i> Blue dates have articles. Click to view articles for that day.</small>
            </div>
        </div>
    </div>';
    
    return $html;
}
?>
