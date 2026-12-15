USE np03cs4s240051;

CREATE TABLE IF NOT EXISTS Courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    level VARCHAR(50),
    duration_weeks INT
);

CREATE TABLE IF NOT EXISTS Resources (
    resource_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NULL,
    title VARCHAR(150) NOT NULL,
    resource_type VARCHAR(50),
    file_path VARCHAR(255),
    CONSTRAINT fk_resources_course
        FOREIGN KEY (course_id) REFERENCES Courses(course_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

INSERT INTO Courses (title, description, level, duration_weeks) VALUES
('Web Development Basics', 'Semantic HTML5 structure, CSS layouts, and responsive design principles.', 'Beginner', 6),
('Study Skills & Exam Prep', 'Practical techniques for organizing notes, pacing revision, and lab preparation.', 'Beginner', 4),
('Hosting & Version Control', 'Track project changes with Git and deploy web projects to a server.', 'Intermediate', 9),
('PHP & SQL Foundations', 'Server-side scripting and relational database design for web apps.', 'Intermediate', 5);

INSERT INTO Resources (course_id, title, resource_type, file_path) VALUES
(1, 'Visual Study Reference', 'Image', 'images/study1.jpg'),
(1, 'HTML & CSS Video Lesson', 'Video', 'media/video.mp4'),
(2, 'Revision Study Audio', 'Audio', 'media/audio.mp3'),
(2, 'Notebook & Desk Prep Guide', 'Image', 'images/study2.jpg'),
(3, 'Network & Server Hardware Notes', 'Image', 'images/study3.jpg');

SELECT
    c.title AS course_title,
    c.level,
    r.title AS resource_title,
    r.resource_type
FROM Courses c
INNER JOIN Resources r ON c.course_id = r.course_id;

SELECT
    c.title AS course_title,
    c.level,
    r.title AS resource_title,
    r.resource_type
FROM Courses c
LEFT JOIN Resources r ON c.course_id = r.course_id;

CREATE OR REPLACE VIEW course_resource_overview AS
SELECT
    c.course_id,
    c.title AS course_title,
    c.level,
    r.title AS resource_title,
    r.resource_type
FROM Courses c
INNER JOIN Resources r ON c.course_id = r.course_id;

SELECT * FROM course_resource_overview;

SELECT
    c.level,
    COUNT(DISTINCT c.course_id) AS total_courses,
    SUM(c.duration_weeks) AS total_weeks,
    COUNT(r.resource_id) AS total_resources
FROM Courses c
LEFT JOIN Resources r ON c.course_id = r.course_id
GROUP BY c.level;

WITH ResourceCounts AS (
    SELECT
        course_id,
        COUNT(*) AS resource_count
    FROM Resources
    WHERE course_id IS NOT NULL
    GROUP BY course_id
)
SELECT
    c.title AS course_title,
    c.level,
    COALESCE(rc.resource_count, 0) AS resource_count
FROM Courses c
LEFT JOIN ResourceCounts rc ON c.course_id = rc.course_id;