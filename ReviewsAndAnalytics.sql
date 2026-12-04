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