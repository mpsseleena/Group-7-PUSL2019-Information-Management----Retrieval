CREATE DATABASE AIFreelanceServicesdb;

USE AIFreelanceServicesdb;

CREATE TABLE Freelancer (
    Freelancer_ID INT PRIMARY KEY,
    Full_Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Password VARCHAR(50) NOT NULL,
    Phone VARCHAR(15),
    Location VARCHAR(100),
    Experience_Years INT DEFAULT 0,
    Portfolio_URL VARCHAR(255),
    Registration_Date DATE DEFAULT GETDATE(),
    Profile_Picture VARCHAR(255)
);

CREATE TABLE Client (
    Client_ID INT PRIMARY KEY,
    Organization_Name VARCHAR(150) NOT NULL,
    Password VARCHAR(50) NOT NULL,
    Client_Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Phone VARCHAR(15),
    Address VARCHAR(100),
    Client_Type VARCHAR(50),
    Registration_Date DATE DEFAULT GETDATE(),
    Profile_Picture VARCHAR(255)
);

CREATE TABLE Admin (
    Admin_ID INT PRIMARY KEY,
    Full_Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Password VARCHAR(50) NOT NULL,
    Role VARCHAR(50) DEFAULT 'Moderator'
);


CREATE TABLE AI_Skill (
    Skill_ID INT PRIMARY KEY,
    Skill_Name VARCHAR(100) NOT NULL,
    Skill_Description VARCHAR(100),
    Skill_Category VARCHAR(100)
);

CREATE TABLE Freelancer_Skill (
    Freelancer_Skill_ID INT PRIMARY KEY,
    Freelancer_ID INT NOT NULL,
    Skill_ID INT NOT NULL,
    Years_of_Experience INT DEFAULT 0,

    FOREIGN KEY (Freelancer_ID) REFERENCES Freelancer(Freelancer_ID),
    FOREIGN KEY (Skill_ID) REFERENCES AI_Skill(Skill_ID),
);

CREATE TABLE AI_Service (
    Service_ID INT PRIMARY KEY,
    Service_Name VARCHAR(100) NOT NULL,
    Service_Description VARCHAR(100),
    Service_Category VARCHAR(100)
);

CREATE TABLE Freelancer_Service (
    Freelancer_Service_ID INT PRIMARY KEY,
    Freelancer_ID INT NOT NULL,
    Service_ID INT NOT NULL,
    Service_Price DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (Freelancer_ID) REFERENCES Freelancer(Freelancer_ID),
    FOREIGN KEY (Service_ID) REFERENCES AI_Service(Service_ID),
);

CREATE TABLE Project (
    Project_ID INT PRIMARY KEY,
    Client_ID INT NOT NULL,
    Project_Title VARCHAR(150) NOT NULL,
    Project_Description VARCHAR(MAX),
    Project_File VARCHAR(100),
    Budget DECIMAL(10,2) NOT NULL,
    Start_Date DATE,
    Deadline DATE,
    Project_Status VARCHAR(30) DEFAULT 'Open',
    Created_Date DATE DEFAULT GETDATE(),

    FOREIGN KEY (Client_ID) REFERENCES Client(Client_ID),

    CHECK (Budget >= 0),
    CHECK (Deadline IS NULL OR Start_Date IS NULL OR Deadline >= Start_Date),
    CHECK (Project_Status IN ('Open', 'In Progress', 'Completed', 'Cancelled'))
);

CREATE TABLE Project_Requirement (
    Requirement_ID INT PRIMARY KEY,
    Project_ID INT NOT NULL,
    Skill_ID INT NOT NULL,
    Requirement_Description VARCHAR(100),
    Required_Level VARCHAR(30),

    FOREIGN KEY (Project_ID) REFERENCES Project(Project_ID),

    FOREIGN KEY (Skill_ID) REFERENCES AI_Skill(Skill_ID),

    UNIQUE (Project_ID, Skill_ID),

    CHECK (
        Required_Level IS NULL OR
        Required_Level IN ('Beginner', 'Intermediate', 'Advanced', 'Expert')
    )
);

CREATE TABLE Proposal (
    Proposal_ID INT PRIMARY KEY,
    Project_ID INT NOT NULL,
    Freelancer_ID INT NOT NULL,
    Proposed_Amount DECIMAL(10,2) NOT NULL,
    Estimated_Duration INT NOT NULL,
    Proposal_Description VARCHAR(MAX),
    Proposal_File VARCHAR(100),
    Submission_Date DATE DEFAULT GETDATE(),
    Proposal_Status VARCHAR(20) DEFAULT 'Pending',

    FOREIGN KEY (Project_ID) REFERENCES Project(Project_ID),
    FOREIGN KEY (Freelancer_ID)REFERENCES Freelancer(Freelancer_ID),

    UNIQUE (Project_ID, Freelancer_ID),

    CHECK (Proposed_Amount >= 0),
    CHECK (Estimated_Duration > 0),
    CHECK (Proposal_Status IN ('Pending', 'Accepted', 'Rejected', 'Withdrawn'))
);

CREATE TABLE Project_Assignment (
    Assignment_ID INT PRIMARY KEY,
    Project_ID INT NOT NULL,
    Freelancer_ID INT NOT NULL,
    Proposal_ID INT NOT NULL,
    Assigned_Date DATE DEFAULT GETDATE(),
    Assignment_Status VARCHAR(30) DEFAULT 'Active',

    FOREIGN KEY (Project_ID) REFERENCES Project(Project_ID),
    FOREIGN KEY (Freelancer_ID) REFERENCES Freelancer(Freelancer_ID),
    FOREIGN KEY (Proposal_ID) REFERENCES Proposal(Proposal_ID),
    UNIQUE (Project_ID),
    UNIQUE (Proposal_ID),

    CHECK (Assignment_Status IN ('Active', 'Completed', 'Cancelled'))
);

CREATE TABLE Payment (
    Payment_ID INT PRIMARY KEY,
    Assignment_ID INT NOT NULL,
    Amount DECIMAL(12,2) NOT NULL,
    Payment_Date DATE DEFAULT GETDATE(),
    Payment_Method VARCHAR(50),
    Payment_Status VARCHAR(30) DEFAULT 'Pending',
    Transaction_Reference VARCHAR(100),

    FOREIGN KEY (Assignment_ID) REFERENCES Project_Assignment(Assignment_ID),

    CHECK (Amount >= 0),
    CHECK (Payment_Status IN ('Pending', 'Completed', 'Failed', 'Refunded'))
);

CREATE TABLE Review (
    Review_ID INT PRIMARY KEY,
    Assignment_ID INT NOT NULL,
    Reviewer_Type VARCHAR(30) NOT NULL,
    Rating INT NOT NULL,
    Review_Comment VARCHAR(MAX),
    Review_Date DATE DEFAULT GETDATE(),

    FOREIGN KEY (Assignment_ID) REFERENCES Project_Assignment(Assignment_ID),

    CHECK (Rating BETWEEN 1 AND 5),

    CHECK (Reviewer_Type IN ('Client', 'Freelancer'))
);

CREATE TABLE Complaint (
    Complaint_ID INT PRIMARY KEY,
    Assignment_ID INT NOT NULL,
    Raised_By VARCHAR(30) NOT NULL,
    Complaint_Description VARCHAR(MAX) NOT NULL,
    Complaint_Date DATE DEFAULT GETDATE(),
    Complaint_Status VARCHAR(30) DEFAULT 'Pending',
    Admin_ID INT,

    FOREIGN KEY (Assignment_ID) REFERENCES Project_Assignment(Assignment_ID),
    FOREIGN KEY (Admin_ID) REFERENCES Admin(Admin_ID),

    CHECK (Raised_By IN ('Client', 'Freelancer')),
    CHECK (Complaint_Status IN ('Pending', 'Under Review', 'Resolved', 'Rejected'))
);









