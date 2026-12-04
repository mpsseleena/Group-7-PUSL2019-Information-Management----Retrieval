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

?>