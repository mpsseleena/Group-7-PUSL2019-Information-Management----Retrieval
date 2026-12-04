USE AIFreelanceServicesdb;

ALTER TABLE Review
ADD CONSTRAINT UQ_Review_Assignment_Reviewer UNIQUE (Assignment_ID, Reviewer_Type);

/*
INSERT INTO Review (Review_ID, Assignment_ID, Reviewer_Type, Rating, Review_Comment, Review_Date)
VALUES
(1,  1, 'Client',     5, 'Delivered an accurate churn prediction model ahead of schedule with clean documentation.', '2026-10-15'),
(2,  1, 'Freelancer', 5, 'Clear project requirements, prompt communication, and fast milestone approval.', '2026-10-16'),
(3,  2, 'Client',     4, 'Strong NLP chatbot implementation; minor latency tuning was needed before deployment.', '2026-10-22'),
(4,  2, 'Freelancer', 4, 'Great organization to work with and very supportive technical team.', '2026-10-23'),
(5,  3, 'Client',     5, 'Exceptional computer vision defect-detection accuracy on our manufacturing dataset.', '2026-11-01'),
(6,  3, 'Freelancer', 5, 'Provided well-labeled training images and timely payment upon completion.', '2026-11-02'),
(7,  4, 'Client',     3, 'Good generative AI prototype, though initial prompt engineering took extra iterations.', '2026-11-08'),
(8,  5, 'Client',     5, 'Outstanding deep learning forecasting pipeline; exceeded our target RMSE benchmark.', '2026-11-12'),
(9,  5, 'Freelancer', 5, 'Smooth collaboration from kickoff to final handover.', '2026-11-13'),
(10, 6, 'Client',     4, 'Very solid data analytics dashboard and SQL optimization work.', '2026-11-18'),
(11, 7, 'Client',     5, 'Built a reliable RAG knowledge assistant integrated with our internal documents.', '2026-11-24'),
(12, 8, 'Freelancer', 4, 'Responsive client contact person and fair project scope.', '2026-11-28');
*/

CREATE OR ALTER FUNCTION dbo.fn_GetFreelancerAvgRating (@Freelancer_ID INT)
RETURNS DECIMAL(3,2)
AS
BEGIN
    DECLARE @AvgRating DECIMAL(3,2);

    SELECT @AvgRating = ISNULL(AVG(CAST(r.Rating AS DECIMAL(3,2))), 0.00)
    FROM Review r
    INNER JOIN Project_Assignment pa ON r.Assignment_ID = pa.Assignment_ID
    WHERE pa.Freelancer_ID = @Freelancer_ID
      AND r.Reviewer_Type = 'Client';

    RETURN @AvgRating;
END;

CREATE OR ALTER FUNCTION dbo.fn_GetClientAvgRating (@Client_ID INT)
RETURNS DECIMAL(3,2)
AS
BEGIN
    DECLARE @AvgRating DECIMAL(3,2);

    SELECT @AvgRating = ISNULL(AVG(CAST(r.Rating AS DECIMAL(3,2))), 0.00)
    FROM Review r
    INNER JOIN Project_Assignment pa ON r.Assignment_ID = pa.Assignment_ID
    INNER JOIN Project p ON pa.Project_ID = p.Project_ID
    WHERE p.Client_ID = @Client_ID
      AND r.Reviewer_Type = 'Freelancer';

    RETURN @AvgRating;
END;

CREATE OR ALTER VIEW dbo.vw_FreelancerPerformanceSummary AS
SELECT 
    f.Freelancer_ID,
    f.Full_Name AS Freelancer_Name,
    f.Location,
    f.Experience_Years,
    COUNT(DISTINCT pa.Assignment_ID) AS Total_Assigned_Projects,
    COUNT(DISTINCT CASE WHEN pa.Assignment_Status = 'Completed' THEN pa.Assignment_ID END) AS Completed_Projects,
    dbo.fn_GetFreelancerAvgRating(f.Freelancer_ID) AS Average_Rating,
    COUNT(DISTINCT r.Review_ID) AS Total_Client_Reviews,
    ISNULL(SUM(CASE WHEN pay.Payment_Status = 'Completed' THEN pay.Amount ELSE 0 END), 0.00) AS Total_Earnings
FROM Freelancer f
LEFT JOIN Project_Assignment pa ON f.Freelancer_ID = pa.Freelancer_ID
LEFT JOIN Review r ON pa.Assignment_ID = r.Assignment_ID AND r.Reviewer_Type = 'Client'
LEFT JOIN Payment pay ON pa.Assignment_ID = pay.Assignment_ID
GROUP BY 
    f.Freelancer_ID,
    f.Full_Name,
    f.Location,
    f.Experience_Years;

CREATE OR ALTER VIEW dbo.vw_AICategoryAnalyticsReport AS
SELECT 
    s.Skill_Category,
    COUNT(DISTINCT p.Project_ID) AS Total_Projects,
    COUNT(DISTINCT pa.Assignment_ID) AS Assigned_Projects,
    ISNULL(AVG(p.Budget), 0.00) AS Average_Project_Budget,
    ISNULL(SUM(CASE WHEN pay.Payment_Status = 'Completed' THEN pay.Amount ELSE 0 END), 0.00) AS Total_Collected_Revenue
FROM AI_Skill s
LEFT JOIN Project_Requirement pr ON s.Skill_ID = pr.Skill_ID
LEFT JOIN Project p ON pr.Project_ID = p.Project_ID
LEFT JOIN Project_Assignment pa ON p.Project_ID = pa.Project_ID
LEFT JOIN Payment pay ON pa.Assignment_ID = pay.Assignment_ID
GROUP BY s.Skill_Category;

-- Query 1: Freelancer Leaderboard (Ordered by Rating & Total Earnings)
SELECT * 
FROM dbo.vw_FreelancerPerformanceSummary
ORDER BY Average_Rating DESC, Total_Earnings DESC;

-- Query 2: AI Skill Category Demand & Revenue Summary
SELECT * 
FROM dbo.vw_AICategoryAnalyticsReport
ORDER BY Total_Collected_Revenue DESC;

-- Query 3: Monthly Completed Payment Revenue Trend
SELECT 
    FORMAT(Payment_Date, 'yyyy-MM') AS Payment_Month,
    COUNT(Payment_ID) AS Transaction_Count,
    SUM(Amount) AS Monthly_Revenue
FROM Payment
WHERE Payment_Status = 'Completed'
GROUP BY FORMAT(Payment_Date, 'yyyy-MM')
ORDER BY Payment_Month ASC;

-- Query 4: Platform Rating Distribution (1 to 5 Stars)
SELECT 
    Rating,
    Reviewer_Type,
    COUNT(Review_ID) AS Review_Count
FROM Review
GROUP BY Rating, Reviewer_Type
ORDER BY Rating DESC, Reviewer_Type;