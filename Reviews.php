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
$assignments = [];
try {
    if ($role === "Client" && $client_id) {
        $stmt = $conn->prepare("
            SELECT pa.Assignment_ID, p.Project_Title, f.Full_Name AS Freelancer_Name, c.Organization_Name
            FROM Project_Assignment pa
            INNER JOIN Project p ON pa.Project_ID = p.Project_ID
            INNER JOIN Freelancer f ON pa.Freelancer_ID = f.Freelancer_ID
            INNER JOIN Client c ON p.Client_ID = c.Client_ID
            WHERE p.Client_ID = ?
              AND NOT EXISTS (
                  SELECT 1 FROM Review r WHERE r.Assignment_ID = pa.Assignment_ID AND r.Reviewer_Type = 'Client'
              )
            ORDER BY pa.Assignment_ID DESC
        ");
        $stmt->execute([$client_id]);
        $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } elseif ($role === "Freelancer" && $freelancer_id) {
        $stmt = $conn->prepare("
            SELECT pa.Assignment_ID, p.Project_Title, f.Full_Name AS Freelancer_Name, c.Organization_Name
            FROM Project_Assignment pa
            INNER JOIN Project p ON pa.Project_ID = p.Project_ID
            INNER JOIN Freelancer f ON pa.Freelancer_ID = f.Freelancer_ID
            INNER JOIN Client c ON p.Client_ID = c.Client_ID
            WHERE pa.Freelancer_ID = ?
              AND NOT EXISTS (
                  SELECT 1 FROM Review r WHERE r.Assignment_ID = pa.Assignment_ID AND r.Reviewer_Type = 'Freelancer'
              )
            ORDER BY pa.Assignment_ID DESC
        ");
        $stmt->execute([$freelancer_id]);
        $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $conn->query("
            SELECT pa.Assignment_ID, p.Project_Title, f.Full_Name AS Freelancer_Name, c.Organization_Name
            FROM Project_Assignment pa
            INNER JOIN Project p ON pa.Project_ID = p.Project_ID
            INNER JOIN Freelancer f ON pa.Freelancer_ID = f.Freelancer_ID
            INNER JOIN Client c ON p.Client_ID = c.Client_ID
            ORDER BY pa.Assignment_ID DESC
        ");
        $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    $error_msg = "Could not load assignments: " . htmlspecialchars($e->getMessage());
}
$reviews = [];
try {
    $revStmt = $conn->query("
        SELECT 
            r.Review_ID,
            r.Assignment_ID,
            r.Reviewer_Type,
            r.Rating,
            r.Review_Comment,
            r.Review_Date,
            p.Project_Title,
            f.Freelancer_ID,
            f.Full_Name AS Freelancer_Name,
            c.Organization_Name AS Client_Name,
            dbo.fn_GetFreelancerAvgRating(f.Freelancer_ID) AS Freelancer_Avg_Rating
        FROM Review r
        INNER JOIN Project_Assignment pa ON r.Assignment_ID = pa.Assignment_ID
        INNER JOIN Project p ON pa.Project_ID = p.Project_ID
        INNER JOIN Freelancer f ON pa.Freelancer_ID = f.Freelancer_ID
        INNER JOIN Client c ON p.Client_ID = c.Client_ID
        ORDER BY r.Review_Date DESC, r.Review_ID DESC
    ");
    $reviews = $revStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_msg = "Could not load reviews: " . htmlspecialchars($e->getMessage());
}
?>