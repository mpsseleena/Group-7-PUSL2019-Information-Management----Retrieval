USE AIFreelanceServicesdb;

INSERT INTO Freelancer VALUES
(1, 'Kavindu Perera', 'kavindu@gmail.com', 'pass123', '0771234567', 'Colombo', 3, 'www.kavindu.com', '2026-01-10'),
(2, 'Tharushi Silva', 'tharushi@gmail.com', 'pass123', '0712345678', 'Kandy', 2, 'www.tharushi.com', '2026-01-15'),
(3, 'Nethmi Fernando', 'nethmi@gmail.com', 'pass123', '0763456789', 'Galle', 4, 'www.nethmi.com', '2026-02-01'),
(4, 'Dinuka Jayasinghe', 'dinuka@gmail.com', 'pass123', '0754567890', 'Negombo', 5, 'www.dinuka.com', '2026-02-10'),
(5, 'Ashen Wijesinghe', 'ashen@gmail.com', 'pass123', '0725678901', 'Kurunegala', 1, 'www.ashen.com', '2026-03-01');

INSERT INTO Client VALUES
(1, 'TechSolutions Pvt Ltd', 'client123', 'Ravindu Silva', 'tech@gmail.com', '0112345678', 'Colombo', 'Company', '2026-01-05'),
(2, 'Digital Innovations', 'client123', 'Amaya Perera', 'digital@gmail.com', '0113456789', 'Kandy', 'Company', '2026-01-12'),
(3, 'Smart Retail', 'client123', 'Nimali Fernando', 'smart@gmail.com', '0114567890', 'Galle', 'Company', '2026-02-05'),
(4, 'Creative Solutions', 'client123', 'Kasun Jayawardena', 'creative@gmail.com', '0115678901', 'Negombo', 'Individual', '2026-02-15'),
(5, 'FutureTech Lanka', 'client123', 'Sahan Perera', 'future@gmail.com', '0116789012', 'Colombo', 'Company', '2026-03-05');

INSERT INTO Admin VALUES
(1, 'Admin One', 'admin1@gmail.com', 'admin123', 'Moderator'),
(2, 'Admin Two', 'admin2@gmail.com', 'admin123', 'Manager'),
(3, 'Admin Three', 'admin3@gmail.com', 'admin123', 'Support');

INSERT INTO AI_Skill VALUES
(1, 'Python', 'Python programming', 'Machine Learning'),
(2, 'TensorFlow', 'Deep learning framework', 'Deep Learning'),
(3, 'Natural Language Processing', 'Text processing', 'NLP'),
(4, 'Computer Vision', 'Image recognition', 'Computer Vision'),
(5, 'Generative AI', 'AI content generation', 'Generative AI'),
(6, 'Data Analysis', 'Data analysis and visualization', 'Data Analytics'),
(7, 'Machine Learning', 'Predictive model development', 'Machine Learning'),
(8, 'SQL', 'Database management', 'Data Analytics');

INSERT INTO Freelancer_Skill VALUES
(1, 1, 1, 3),
(2, 1, 7, 2),
(3, 2, 3, 2),
(4, 2, 5, 1),
(5, 3, 2, 4),
(6, 3, 1, 3),
(7, 4, 4, 5),
(8, 4, 1, 4),
(9, 5, 6, 1),
(10, 5, 8, 1);

INSERT INTO AI_Service VALUES
(1, 'ML Model Development', 'Building machine learning models', 'Machine Learning'),
(2, 'Chatbot Development', 'Creating AI chatbots', 'NLP'),
(3, 'Image Recognition', 'Developing image recognition systems', 'Computer Vision'),
(4, 'AI Content Generation', 'Generating AI-based content', 'Generative AI'),
(5, 'Data Analytics', 'Analyzing complex datasets', 'Data Analytics'),
(6, 'Deep Learning Solutions', 'Building deep learning systems', 'Deep Learning');

INSERT INTO Freelancer_Service VALUES
(1, 1, 1, 25000.00),
(2, 1, 5, 15000.00),
(3, 2, 2, 30000.00),
(4, 2, 4, 20000.00),
(5, 3, 6, 40000.00),
(6, 3, 1, 35000.00),
(7, 4, 3, 45000.00),
(8, 4, 6, 50000.00),
(9, 5, 5, 12000.00);

INSERT INTO Project VALUES
(1, 1, 'Customer Prediction System', 'Develop a customer purchasing prediction model', 'customer.csv', 50000, '2026-04-01', '2026-05-01', 'In Progress', '2026-03-10'),
(2, 2, 'AI Customer Support Chatbot', 'Create an automated customer support chatbot', 'chatbot.pdf', 75000, '2026-04-10', '2026-05-20', 'In Progress', '2026-03-15'),
(3, 3, 'Image Recognition Application', 'Build an application to identify products', 'images.zip', 60000, '2026-05-01', '2026-06-01', 'Open', '2026-04-01'),
(4, 4, 'AI Content Generator', 'Develop a content generation platform', 'requirements.pdf', 40000, NULL, NULL, 'Open', '2026-04-05'),
(5, 5, 'Sales Data Analysis', 'Analyze sales data and generate reports', 'sales.xlsx', 25000, '2026-05-10', '2026-06-10', 'Completed', '2026-04-10'),
(6, 1, 'Deep Learning Research Tool', 'Develop a deep learning prediction tool', 'research.pdf', 90000, NULL, NULL, 'Open', '2026-04-15');

INSERT INTO Project_Requirement VALUES
(1, 1, 1, 'Python programming required', 'Advanced'),
(2, 1, 7, 'Machine learning knowledge', 'Intermediate'),
(3, 2, 3, 'NLP experience required', 'Advanced'),
(4, 2, 5, 'Generative AI knowledge', 'Intermediate'),
(5, 3, 4, 'Computer vision expertise', 'Advanced'),
(6, 4, 5, 'Generative AI experience', 'Intermediate'),
(7, 5, 6, 'Data analytics skills', 'Beginner'),
(8, 5, 8, 'SQL knowledge required', 'Intermediate'),
(9, 6, 2, 'TensorFlow experience', 'Expert');

INSERT INTO Proposal VALUES
(1, 1, 1, 45000, 20, 'I can develop an accurate prediction model.', 'proposal1.pdf', '2026-03-12', 'Accepted'),
(2, 1, 3, 48000, 25, 'I have experience in ML development.', 'proposal2.pdf', '2026-03-13', 'Rejected'),
(3, 2, 2, 70000, 30, 'I can develop an NLP-based chatbot.', 'proposal3.pdf', '2026-03-18', 'Accepted'),
(4, 3, 4, 55000, 25, 'I specialize in computer vision.', 'proposal4.pdf', '2026-04-02', 'Pending'),
(5, 4, 2, 38000, 18, 'I can build a generative AI platform.', 'proposal5.pdf', '2026-04-06', 'Pending'),
(6, 5, 5, 22000, 15, 'I can analyze and visualize sales data.', 'proposal6.pdf', '2026-04-12', 'Accepted'),
(7, 6, 3, 85000, 40, 'I have deep learning development experience.', 'proposal7.pdf', '2026-04-16', 'Pending');

INSERT INTO Project_Assignment VALUES
(1, 1, 1, 1, '2026-03-15', 'Active'),
(2, 2, 2, 3, '2026-03-20', 'Active'),
(3, 5, 5, 6, '2026-04-15', 'Completed');

INSERT INTO Payment VALUES
(1, 1, 20000, '2026-03-20', 'Bank Transfer', 'Completed', 'TXN1001'),
(2, 1, 25000, '2026-04-01', 'Card', 'Pending', 'TXN1002'),
(3, 2, 35000, '2026-03-25', 'Bank Transfer', 'Completed', 'TXN1003'),
(4, 2, 35000, '2026-04-10', 'Card', 'Pending', 'TXN1004'),
(5, 3, 22000, '2026-04-20', 'Bank Transfer', 'Completed', 'TXN1005');

INSERT INTO Review VALUES
(1, 3, 'Client', 5, 'Excellent work and timely delivery.', '2026-04-22'),
(2, 3, 'Freelancer', 4, 'Good communication throughout the project.', '2026-04-23'),
(3, 1, 'Client', 4, 'Good progress so far.', '2026-04-01');

INSERT INTO Complaint VALUES
(1, 1, 'Client', 'Project delivery is taking longer than expected.', '2026-04-05', 'Under Review', 1),
(2, 2, 'Freelancer', 'Client has not provided the required project files.', '2026-04-12', 'Pending', NULL),
(3, 3, 'Client', 'Request for clarification regarding the final deliverables.', '2026-04-25', 'Resolved', 2);

SELECT * FROM Freelancer;
SELECT * FROM Client;
SELECT * FROM Admin;
SELECT * FROM AI_Skill;
SELECT * FROM Freelancer_Skill;
SELECT * FROM AI_Service;
SELECT * FROM Freelancer_Service;
SELECT * FROM Project;
SELECT * FROM Project_Requirement;
SELECT * FROM Proposal;
SELECT * FROM Project_Assignment;
SELECT * FROM Payment;
SELECT * FROM Review;
SELECT * FROM Complaint;