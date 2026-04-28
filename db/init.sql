SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lastname VARCHAR(255),
    firstname VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(255),
    picture VARCHAR(255)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255),
    description VARCHAR(512),
    startdate DATE,
    enddate DATE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS educations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255),
    description VARCHAR(512),
    startdate DATE,
    enddate DATE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255),
    level VARCHAR(255),
    category VARCHAR(32) NOT NULL DEFAULT 'technical',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS experience_skills (
    experience_id INT NOT NULL,
    skill_id INT NOT NULL,
    PRIMARY KEY (experience_id, skill_id),
    FOREIGN KEY (experience_id) REFERENCES experiences(id) ON DELETE CASCADE,
    FOREIGN KEY (skill_id)      REFERENCES skills(id)      ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (lastname, firstname, email, phone, picture) VALUES
('Durães Valadares', 'David', 'davidvaladares2003@gmail.com', '', 'https://github.com/panda-eating-banana.png'),
('Doe', 'Jane', 'jane.doe@example.com', '+33 6 11 11 11 11', 'https://i.pravatar.cc/300?img=5');

INSERT INTO experiences (user_id, name, description, startdate, enddate) VALUES
(1, 'IT Intern',
    'BorgWarner, Bascharage (LU). Reimaged servers, improved stock management workflows in Excel, and disassembled and recycled unused hardware to reduce waste.',
    '2023-09-01', '2023-10-13'),
(1, 'Electronics Repair Technician',
    'MMS, Esch-sur-Alzette (LU). Vacation job: managed store inventory, repaired laptops and smartphones, and personalized client devices.',
    '2023-08-01', '2023-09-15');

INSERT INTO educations (user_id, name, description, startdate, enddate) VALUES
(1, 'BTS Cloud Computing',
    'Lycée Guillaume Kroll, Esch-sur-Alzette (LU). Cloud infrastructure, virtualization, AWS / Azure, automation, containerization, DevOps, and cybersecurity.',
    '2024-09-01', NULL),
(1, 'IT Technician''s Diploma',
    'Lycée Guillaume Kroll, Esch-sur-Alzette (LU). IT infrastructure, system administration, hardware and software installation, network setup, scripting, and database management.',
    '2020-09-01', '2024-06-30'),
(1, 'General Secondary Education',
    'Lycée Guillaume Kroll, Esch-sur-Alzette (LU). Foundation in general education with focus on critical thinking, problem-solving, and communication.',
    '2017-09-01', '2020-06-30');

INSERT INTO skills (user_id, name, level, category) VALUES
(1, 'Microsoft Azure', 'proficient', 'technical'),
(1, 'AWS',             'proficient', 'technical'),
(1, 'Docker',          'proficient', 'technical'),
(1, 'VirtualBox',      'proficient', 'technical'),
(1, 'Windows Server',  'proficient', 'technical'),
(1, 'Active Directory','proficient', 'technical'),
(1, 'Linux CLI',       'proficient', 'technical'),
(1, 'Bash',            'proficient', 'technical'),
(1, 'PowerShell',      'proficient', 'technical'),
(1, 'Python',          'proficient', 'technical'),
(1, 'PHP',             'proficient', 'technical'),
(1, 'JavaScript',      'proficient', 'technical'),
(1, 'HTML',            'expert',     'technical'),
(1, 'CSS',             'expert',     'technical'),
(1, 'SQL',             'proficient', 'technical'),
(1, 'Power Automate',  'proficient', 'technical'),
(1, 'Power BI',        'proficient', 'technical'),
(1, 'Ansible',         'beginner',   'technical'),
(1, 'Kubernetes',      'beginner',   'technical'),
(1, 'Teamwork',        'expert',     'non-technical'),
(1, 'Communication',   'proficient', 'non-technical'),
(1, 'Problem solving', 'expert',     'non-technical'),
(1, 'Portuguese',      'expert',     'language'),
(1, 'French',          'expert',     'language'),
(1, 'English',         'expert',     'language'),
(1, 'Luxembourgish',   'expert',     'language'),
(1, 'German',          'proficient', 'language');

INSERT INTO experience_skills (experience_id, skill_id) VALUES
(1, 5),  -- IT Intern: Windows Server
(1, 6),  -- IT Intern: Active Directory
(1, 7),  -- IT Intern: Linux CLI
(1, 8),  -- IT Intern: Bash
(1, 9),  -- IT Intern: PowerShell
(1, 20), -- IT Intern: Teamwork
(1, 22), -- IT Intern: Problem solving
(2, 21), -- Electronics Repair: Communication
(2, 22), -- Electronics Repair: Problem solving
(2, 20); -- Electronics Repair: Teamwork
