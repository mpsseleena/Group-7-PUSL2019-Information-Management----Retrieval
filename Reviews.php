<?php
session_start();
require_once "db.php";

$success_msg = "";
$error_msg = "";

$role = $_SESSION["role"] ?? "";
$client_id = $_SESSION["client_id"] ?? null;
$freelancer_id = $_SESSION["freelancer_id"] ?? null;

/* 1. HANDLE REVIEW SUBMISSION (POST) */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit_review"])) {
    $assignment_id = (int)($_POST["assignment_id"] ?? 0);
    $reviewer_type = $_POST["reviewer_type"] ?? "";
    $rating = (int)($_POST["rating"] ?? 0);
    $comment = trim($_POST["review_comment"] ?? "");

    if ($assignment_id <= 0 || !in_array($reviewer_type, ["Client", "Freelancer"]) || $rating < 1 || $rating > 5) {
        $error_msg = "Please select a valid assignment, reviewer role, and rating (1 to 5 stars).";
    } else {
        try {
            $checkStmt = $conn->prepare("SELECT COUNT(*) FROM Review WHERE Assignment_ID = ? AND Reviewer_Type = ?");
            $checkStmt->execute([$assignment_id, $reviewer_type]);

            if ($checkStmt->fetchColumn() > 0) {
                $error_msg = "A review from this $reviewer_type has already been submitted for Assignment #$assignment_id.";
            } else {
                $idStmt = $conn->query("SELECT ISNULL(MAX(Review_ID), 0) + 1 FROM Review");
                $next_review_id = (int)$idStmt->fetchColumn();

                $insertStmt = $conn->prepare("
                    INSERT INTO Review (Review_ID, Assignment_ID, Reviewer_Type, Rating, Review_Comment, Review_Date)
                    VALUES (?, ?, ?, ?, ?, CAST(GETDATE() AS DATE))
                ");
                $insertStmt->execute([$next_review_id, $assignment_id, $reviewer_type, $rating, $comment]);

                $success_msg = "Thank you! Your $rating-star review for Assignment #$assignment_id has been saved.";
            }
        } catch (PDOException $e) {
            $error_msg = "Database error: " . htmlspecialchars($e->getMessage());
        }
    }
}
?>