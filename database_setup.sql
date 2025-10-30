-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS faculty_ranking_db;
USE faculty_ranking_db;

-- Create faculty table
CREATE TABLE IF NOT EXISTS faculty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE,
    department VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create area1_responses table for Professional Development
CREATE TABLE IF NOT EXISTS area1_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    master_degree INT NOT NULL DEFAULT 0,
    phd_degree INT NOT NULL DEFAULT 0,
    advance_training INT NOT NULL DEFAULT 0,
    research_publication INT NOT NULL DEFAULT 0,
    professional_affiliation INT NOT NULL DEFAULT 0,
    honors_recognitions INT NOT NULL DEFAULT 0,
    masteral_units INT NOT NULL DEFAULT 0,
    doctoral_units INT NOT NULL DEFAULT 0,
    total INT NOT NULL DEFAULT 0,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create area2_responses table for Teaching Competence
CREATE TABLE IF NOT EXISTS area2_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    instructional_design INT NOT NULL DEFAULT 0,
    lecture_notes INT NOT NULL DEFAULT 0,
    evaluation INT NOT NULL DEFAULT 0,
    informal_teaching_activities INT NOT NULL DEFAULT 0,
    formal_teaching_activities INT NOT NULL DEFAULT 0,
    total INT NOT NULL DEFAULT 0,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create area3_responses table for Community Service
CREATE TABLE IF NOT EXISTS area3_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teaching_experience_mother_unit_full_time DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    teaching_experience_mother_unit_part_time DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    teaching_experience_other_units_part_time DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    leadership_service_dean DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    leadership_service_asst_dean DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    leadership_service_department_chair DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    leadership_service_section_head DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    academic_committees_committee_chairman DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    academic_committees_committee_member DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    school_activities_faculty_development_participant DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    school_activities_faculty_development_organizer DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    school_activities_faculty_development_speaker DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    school_activities_faculty_meetings DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    school_activities_other_official_school_activities DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    student_advising_independent_study DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    student_advising_academic_advising DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    public_service_extension_health_related_activities DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    total DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4);