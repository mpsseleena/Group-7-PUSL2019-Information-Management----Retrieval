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