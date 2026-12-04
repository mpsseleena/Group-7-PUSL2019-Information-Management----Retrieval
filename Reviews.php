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
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ratings & Reviews | AI Freelance</title>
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
            .container { width: 88%; max-width: 1150px; margin: 40px auto; }
            .page-header { margin-bottom: 30px; }
            .page-header span { color: #2eb872; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; }
            .page-header h1 { font-size: 30px; margin: 8px 0; }
            .page-header p { color: #666; font-size: 14px; }
            .alert { padding: 14px 18px; border-radius: 7px; margin-bottom: 22px; font-size: 14px; }
            .alert-success { background: #e8f8ef; color: #176b4a; border: 1px solid #b6e6cb; }
            .alert-error { background: #fdeaea; color: #a72e2e; border: 1px solid #f5c2c2; }
            .main-grid { display: grid; grid-template-columns: 380px 1fr; gap: 30px; align-items: start; }
            @media (max-width: 900px) { .main-grid { grid-template-columns: 1fr; } }
            .form-card { background: white; padding: 28px; border-radius: 10px; border: 1px solid #eeeeee; box-shadow: 0 4px 18px rgba(0,0,0,0.04); }
            .form-card h2 { font-size: 19px; margin-bottom: 6px; }
            .form-card .sub { font-size: 13px; color: #777; margin-bottom: 20px; }
            .form-group { margin-bottom: 16px; }
            .form-group label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 7px; color: #333; }
            .form-group select, .form-group textarea { width: 100%; padding: 11px 12px; border: 1px solid #dcdcdc; border-radius: 6px; font-size: 13px; outline: none; }
            .form-group select:focus, .form-group textarea:focus { border-color: #2eb872; }
            .btn-submit { width: 100%; padding: 13px; background: #2eb872; color: white; border: none; border-radius: 6px; font-size: 14px; font-weight: bold; cursor: pointer; transition: .3s; }
            .btn-submit:hover { background: #23975c; }
            .feed-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; gap: 15px; flex-wrap: wrap; }
            .filter-bar { display: flex; gap: 10px; }
            .filter-bar input, .filter-bar select { padding: 10px 12px; border: 1px solid #dcdcdc; border-radius: 6px; font-size: 13px; background: white; }
            .reviews-list { display: flex; flex-direction: column; gap: 16px; }
            .review-card { background: white; padding: 24px; border-radius: 10px; border: 1px solid #eeeeee; box-shadow: 0 3px 12px rgba(0,0,0,0.03); }
            .review-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; gap: 10px; }
            .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; }
            .badge-client { background: #e8f8ef; color: #176b4a; }
            .badge-freelancer { background: #e8f1fb; color: #1e56a0; }
            .stars { color: #e7a52b; font-size: 16px; letter-spacing: 2px; }
            .review-project { font-size: 16px; font-weight: bold; color: #17251f; margin: 6px 0; }
            .review-comment { font-size: 14px; line-height: 1.6; color: #555; margin: 12px 0; }
            .review-meta { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; padding-top: 12px; border-top: 1px solid #f0f0f0; font-size: 12px; color: #777; }
            .avg-pill { background: #fff8e6; color: #b7791f; padding: 4px 10px; border-radius: 5px; font-weight: bold; }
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
                <a href="Reviews.php" class="active">Reviews</a>
                <a href="Analytics.php">Analytics</a>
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
        <div class="container">
            <div class="page-header">
                <span>Feedback & Quality Assurance</span>
                <h1>Project Ratings & Reviews</h1>
                <p>Submit verified feedback for project assignments and explore freelancer rating scores across the platform.</p>
            </div>

            <?php if ($success_msg !== ""): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
            <?php endif; ?>
            <?php if ($error_msg !== ""): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
            <?php endif; ?>

            <div class="main-grid">
                <div class="form-card">
                    <h2>Leave a Review</h2>
                    <p class="sub">Rate your experience on a project assignment.</p>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Select Project Assignment</label>
                            <select name="assignment_id" required>
                                <option value="">-- Choose Assignment --</option>
                                <?php foreach ($assignments as $a): ?>
                                    <option value="<?php echo (int)$a["Assignment_ID"]; ?>">
                                        #<?php echo (int)$a["Assignment_ID"]; ?> - <?php echo htmlspecialchars($a["Project_Title"]); ?>
                                        (<?php echo htmlspecialchars($a["Organization_Name"]); ?> / <?php echo htmlspecialchars($a["Freelancer_Name"]); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Reviewing As</label>
                            <?php if ($role === "Client" || $role === "Freelancer"): ?>
                                <input type="hidden" name="reviewer_type" value="<?php echo htmlspecialchars($role); ?>">
                                <select disabled>
                                    <option><?php echo htmlspecialchars($role); ?></option>
                                </select>
                            <?php else: ?>
                                <select name="reviewer_type" required>
                                    <option value="">-- Select Role --</option>
                                    <option value="Client">Client (Rating Freelancer)</option>
                                    <option value="Freelancer">Freelancer (Rating Client)</option>
                                </select>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label>Rating (1 to 5 Stars)</label>
                            <select name="rating" required>
                                <option value="5">★★★★★ (5 - Excellent)</option>
                                <option value="4">★★★★☆ (4 - Very Good)</option>
                                <option value="3">★★★☆☆ (3 - Good)</option>
                                <option value="2">★★☆☆☆ (2 - Fair)</option>
                                <option value="1">★☆☆☆☆ (1 - Poor)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Review Comment</label>
                            <textarea name="review_comment" rows="4" placeholder="Share details about work quality, communication, and deadlines..." required></textarea>
                        </div>

                        <button type="submit" name="submit_review" class="btn-submit">Submit Review</button>
                    </form>
                </div>

                <div>
                    <div class="feed-header">
                        <h2>Platform Reviews (<?php echo count($reviews); ?>)</h2>
                        <div class="filter-bar">
                            <input type="text" id="searchInput" placeholder="Search project or freelancer..." onkeyup="filterReviews()">
                            <select id="typeFilter" onchange="filterReviews()">
                                <option value="all">All Reviewers</option>
                                <option value="Client">Client Reviews</option>
                                <option value="Freelancer">Freelancer Reviews</option>
                            </select>
                        </div>
                    </div>

                    <div class="reviews-list" id="reviewsList">
                        <?php if (empty($reviews)): ?>
                            <div class="review-card">
                                <p style="color:#777;">No reviews found yet. Submit the first review using the form on the left!</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($reviews as $rev): ?>
                                <?php
                                    $stars = str_repeat("★", (int)$rev["Rating"]) . str_repeat("☆", 5 - (int)$rev["Rating"]);
                                    $badgeClass = ($rev["Reviewer_Type"] === "Client") ? "badge-client" : "badge-freelancer";
                                ?>
                                <div class="review-card" data-type="<?php echo htmlspecialchars($rev["Reviewer_Type"]); ?>">
                                    <div class="review-top">
                                        <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($rev["Reviewer_Type"]); ?> Review</span>
                                        <span class="stars"><?php echo $stars; ?></span>
                                    </div>
                                    <div class="review-project">
                                        <?php echo htmlspecialchars($rev["Project_Title"]); ?>
                                        <small style="font-weight:normal; color:#888;">(Assignment #<?php echo (int)$rev["Assignment_ID"]; ?>)</small>
                                    </div>
                                    <p class="review-comment">"<?php echo htmlspecialchars($rev["Review_Comment"]); ?>"</p>
                                    <div class="review-meta">
                                        <div>
                                            <strong>Client:</strong> <?php echo htmlspecialchars($rev["Client_Name"]); ?> |
                                            <strong>Freelancer:</strong> <?php echo htmlspecialchars($rev["Freelancer_Name"]); ?>
                                        </div>
                                        <div style="display:flex; gap:12px; align-items:center;">
                                            <span class="avg-pill">★ <?php echo number_format((float)$rev["Freelancer_Avg_Rating"], 2); ?> Avg</span>
                                            <span>Date: <?php echo htmlspecialchars($rev["Review_Date"]); ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <footer>
            © <?php echo date("Y"); ?> AI Freelance. All Rights Reserved.
        </footer>
        <script>
            function filterReviews() {
                const query = document.getElementById("searchInput").value.toLowerCase();
                const type = document.getElementById("typeFilter").value;
                const cards = document.querySelectorAll("#reviewsList .review-card");

                cards.forEach(card => {
                    const textMatch = card.textContent.toLowerCase().includes(query);
                    const typeMatch = (type === "all") || (card.getAttribute("data-type") === type);
                    card.style.display = (textMatch && typeMatch) ? "block" : "none";
                });
            }
        </script>
    </body>
</html>
