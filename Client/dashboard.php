<?php

session_start();
require_once __DIR__ . "/../db.php";

// Check client login
if (!isset($_SESSION["client_id"]) || $_SESSION["role"] != "Client") {
    header("Location: ../login.php");
    exit();
}

$client_id = $_SESSION["client_id"];

// Get client organization name
$sql = "SELECT Organization_Name FROM Client WHERE Client_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$client_id]);
$organization = $stmt->fetch(PDO::FETCH_ASSOC);

// Get Client name
$sql = "SELECT Client_Name FROM Client WHERE Client_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$client_id]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

// Get total projects
$sql = "SELECT COUNT(*) FROM Project WHERE Client_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$client_id]);
$total_projects = $stmt->fetchColumn();

// Get open projects
$sql = "SELECT COUNT(*) FROM Project WHERE Client_ID = ? AND Project_Status = 'Open'";
$stmt = $conn->prepare($sql);
$stmt->execute([$client_id]);
$open_projects = $stmt->fetchColumn();

// Get ongoing projects
$sql = "SELECT COUNT(*) FROM Project WHERE Client_ID = ? AND Project_Status = 'In Progress'";
$stmt = $conn->prepare($sql);
$stmt->execute([$client_id]);
$ongoing_projects = $stmt->fetchColumn();

// Get completed projects
$sql = "SELECT COUNT(*) FROM Project WHERE Client_ID = ? AND Project_Status = 'Completed'";
$stmt = $conn->prepare($sql);
$stmt->execute([$client_id]);
$completed_projects = $stmt->fetchColumn();

// Get latest 5 projects
$sql = "SELECT TOP 5 Project_Title, Budget, Deadline, Project_Status
        FROM Project
        WHERE Client_ID = ?
        ORDER BY Created_Date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$client_id]);
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Client Dashboard | AI Freelance</title>

    <style>

        * {
            box-sizing: border-box;
            font-family: Arial;
        }

        body {
            margin: 0;
            background: #f4f7f5;
            color: #26352d;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            background: #17251f;
            position: fixed;
            padding: 25px 18px;
        }

        .logo {
            color: white;
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .logo span {
            color: #2eb872;
        }

        .sidebar a {
            display: block;
            color: #ddd;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar .active {
            background: #2eb872;
            color: white;
        }

        .main {
            margin-left: 230px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar p {
            color: #777;
        }

        .profile {
            background: white;
            padding: 15px;
            border-radius: 8px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .card, .section {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #0000000a;
        }

        .card {
            border-left: 4px solid #2eb872;
        }

        .card p {
            color: #777;
        }

        .card h2 {
            font-size: 28px;
        }

        .content {
            display: grid;
            gap: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 10px;
            text-align: left;
            border-bottom: 1px solid #fff;
        }

        th {
            color: #777;
        }

        .status {
            background: #e5f7ed;
            color: #218653;
            padding: 6px 10px;
            border-radius: 15px;
            font-size: 12px;
        }

    </style>

</head>

<body>

    <div class="sidebar">

        <div class="logo">AI <span>Freelance</span></div>

        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="profile.php">My Profile</a>
        <a href="post-project.php">Post a Project</a>
        <a href="my-projects.php">My Projects</a>
        <a href="proposals.php">Proposals</a>
        <a href="payments.php">Payments</a>
        <a href="reviews.php">Reviews</a>
        <a href="../logout.php">Logout</a>

    </div>

    <div class="main">

        <div class="topbar">

            <div>
                <h1>Client Dashboard</h1>
                <p>Manage your projects and find AI professionals.</p>
            </div>

            <div class="profile">
                Welcome, <strong>
                    <?php echo htmlspecialchars($client["Client_Name"]); ?><br>

                    <?php if (!empty($organization["Organization_Name"])) { ?>
                        <?php echo htmlspecialchars($organization["Organization_Name"]); ?>
                    <?php } ?>
                </strong>
            </div>

        </div>

        <div class="cards">

            <div class="card">
                <p>Total Projects</p>
                <h2><?php echo $total_projects; ?></h2>
            </div>

            <div class="card">
                <p>Open Projects</p>
                <h2><?php echo $open_projects; ?></h2>
            </div>

            <div class="card">
                <p>Ongoing Projects</p>
                <h2><?php echo $ongoing_projects; ?></h2>
            </div>

            <div class="card">
                <p>Completed Projects</p>
                <h2><?php echo $completed_projects; ?></h2>
            </div>

        </div>

        <div class="content">

            <div class="section">

                <h3>Recent Projects</h3>

                <table>

                    <tr>
                        <th>Project</th>
                        <th>Budget</th>
                        <th>Deadline</th>
                        <th>Status</th>
                    </tr>

                    <?php if (count($projects) > 0) { ?>

                        <?php foreach ($projects as $project) { ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($project["Project_Title"]); ?>
                                </td>

                                <td>
                                    Rs. <?php echo number_format($project["Budget"], 2); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($project["Deadline"]); ?>
                                </td>

                                <td>
                                    <span class="status">
                                        <?php echo htmlspecialchars($project["Project_Status"]); ?>
                                    </span>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="4">You have not posted any projects yet.</td>
                        </tr> 

                    <?php } ?>

                </table>

            </div>

            

        </div>

    </div>

</body>
</html>
