<?php
session_start();
require_once "db.php";

$role = $_SESSION["role"] ?? "";
$error_msg = "";

$kpis = [
    "total_revenue" => 0.00,
    "total_projects" => 0,
    "completed_assignments" => 0,
    "avg_platform_rating" => 0.00
];

$category_report = [];
$monthly_report = [];
$freelancer_report = [];
try {
    /* 1. KPI METRICS */
    $revStmt = $conn->query("SELECT ISNULL(SUM(Amount), 0.00) FROM Payment WHERE Payment_Status = 'Completed'");
    $kpis["total_revenue"] = (float)$revStmt->fetchColumn();

    $projStmt = $conn->query("SELECT COUNT(*) FROM Project");
    $kpis["total_projects"] = (int)$projStmt->fetchColumn();

    $assignStmt = $conn->query("SELECT COUNT(*) FROM Project_Assignment WHERE Assignment_Status = 'Completed'");
    $kpis["completed_assignments"] = (int)$assignStmt->fetchColumn();

    $rateStmt = $conn->query("SELECT ISNULL(AVG(CAST(Rating AS DECIMAL(3,2))), 0.00) FROM Review");
    $kpis["avg_platform_rating"] = (float)$rateStmt->fetchColumn();

    /* 2. SQL VIEW 2: AI CATEGORY ANALYTICS */
    $catStmt = $conn->query("SELECT * FROM dbo.vw_AICategoryAnalyticsReport ORDER BY Total_Collected_Revenue DESC");
    $category_report = $catStmt->fetchAll(PDO::FETCH_ASSOC);

    /* 3. MONTHLY COMPLETED REVENUE TREND */
    $monthStmt = $conn->query("
        SELECT FORMAT(Payment_Date, 'yyyy-MM') AS Payment_Month, SUM(Amount) AS Monthly_Revenue
        FROM Payment
        WHERE Payment_Status = 'Completed'
        GROUP BY FORMAT(Payment_Date, 'yyyy-MM')
        ORDER BY Payment_Month ASC
    ");
    $monthly_report = $monthStmt->fetchAll(PDO::FETCH_ASSOC);

    /* 4. SQL VIEW 1: FREELANCER PERFORMANCE SUMMARY */
    $freeStmt = $conn->query("SELECT * FROM dbo.vw_FreelancerPerformanceSummary ORDER BY Average_Rating DESC, Total_Earnings DESC");
    $freelancer_report = $freeStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error_msg = "Database error: " . htmlspecialchars($e->getMessage());
}
?>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Platform Analytics & Reports | AI Freelance</title>
        <script src="https://jsdelivr.net"></script>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, Helvetica, sans-serif; }
            body { background: #f5f8fa; color: #17251f; }
            a { text-decoration: none; }
            .navbar { height: 75px; display: flex; align-items: center; justify-content: space-between; padding: 0 7%; background: white; border-bottom: 1px solid #eeeeee; position: sticky; top: 0; z-index: 1000; }
            .logo { font-size: 23px; font-weight: bold; color: #202d27; }
            .logo span { color: #2eb872; }
            .logo small { display: block; font-size: 9px; font-weight: normal; color: #777; letter-spacing: .5px; }
            .nav-links { display: flex; gap: 27px; }
            .nav-links a { color: #444; font-size: 13px; transition: .3s; }
            .nav-links a:hover, .nav-links .active { color: #2eb872; font-weight: bold; }
            .nav-buttons { display: flex; gap: 10px; align-items: center; }
            .nav-buttons a { padding: 10px 18px; border-radius: 5px; font-size: 13px; }
            .login-btn { border: 1px solid #999; color: #333; }
            .signup-btn { background: #2eb872; color: white; }
            .container { width: 88%; max-width: 1200px; margin: 40px auto; }
            .page-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
            .page-header span { color: #2eb872; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; }
            .page-header h1 { font-size: 30px; margin: 8px 0; }
            .page-header p { color: #666; font-size: 14px; }
            .print-btn { background: #17251f; color: white; border: none; padding: 11px 18px; border-radius: 6px; font-size: 13px; font-weight: bold; cursor: pointer; }
            .print-btn:hover { background: #2eb872; }
            .alert-error { background: #fdeaea; color: #a72e2e; border: 1px solid #f5c2c2; padding: 14px; border-radius: 7px; margin-bottom: 20px; font-size: 14px; }
            .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
            @media (max-width: 900px) { .kpi-grid { grid-template-columns: repeat(2, 1fr); } }
            @media (max-width: 520px) { .kpi-grid { grid-template-columns: 1fr; } }
            .kpi-card { background: white; padding: 24px; border-radius: 10px; border: 1px solid #eeeeee; border-left: 4px solid #2eb872; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
            .kpi-card small { color: #777; font-size: 12px; text-transform: uppercase; letter-spacing: .5px; }
            .kpi-card h2 { font-size: 28px; color: #17251f; margin-top: 8px; }
            .charts-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 30px; }
            @media (max-width: 900px) { .charts-grid { grid-template-columns: 1fr; } }
            .panel-card { background: white; padding: 25px; border-radius: 10px; border: 1px solid #eeeeee; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 25px; }
            .panel-card h3 { font-size: 17px; margin-bottom: 6px; color: #17251f; }
            .panel-card p { font-size: 12px; color: #777; margin-bottom: 18px; }
            .table-wrap { overflow-x: auto; }
            table { width: 100%; border-collapse: collapse; font-size: 13px; }
            th { background: #17251f; color: white; text-align: left; padding: 12px 14px; }
            td { padding: 12px 14px; border-bottom: 1px solid #eeeeee; color: #333; }
            tr:hover td { background: #f9fcfa; }
            .rating-badge { background: #fff8e6; color: #b7791f; padding: 4px 9px; border-radius: 5px; font-weight: bold; }
            footer { background: #17251f; color: #bdc7c1; text-align: center; padding: 22px; margin-top: 60px; font-size: 12px; }
        </style>
    </head>
    <body>
        <header class="navbar">
            <div class="logo">
                <span>AI</span> Freelance
                <small>AI Projects & Services Platform</small>
            </div>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="Reviews.php">Reviews</a>
                <a href="Analytics.php" class="active">Analytics</a>
            </nav>
            <div class="nav-buttons">
                <?php if ($role !== ""): ?>
                    <span style="font-size:13px; color:#555;">Logged in as <strong><?php echo htmlspecialchars($role); ?></strong></span>
                    <a href="login.php" class="login-btn">Switch Account</a>
                <?php else: ?>
                    <a href="login.php" class="login-btn">Log In</a>
                    <a href="register.php" class="signup-btn">Sign Up</a>
                <?php endif; ?>
            </div>
        </header>
    </body>
</html>