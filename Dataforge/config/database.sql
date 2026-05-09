-- Database Schema for Dataforge
-- Data Cleaning and Analytics System

CREATE DATABASE IF NOT EXISTS dataforge_db;
USE dataforge_db;

-- Table to store uploaded files metadata
CREATE TABLE IF NOT EXISTS uploaded_files (
    id INT PRIMARY KEY AUTO_INCREMENT,
    filename VARCHAR(255) NOT NULL,
    original_filename VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    file_size BIGINT,
    rows_count INT DEFAULT 0,
    columns_count INT DEFAULT 0,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'uploaded',
    data_hash VARCHAR(255),
    INDEX(upload_date),
    INDEX(status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table to store raw dataset records
CREATE TABLE IF NOT EXISTS raw_data (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    file_id INT NOT NULL,
    row_number INT,
    data JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (file_id) REFERENCES uploaded_files(id) ON DELETE CASCADE,
    INDEX(file_id),
    INDEX(row_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table to store cleaned dataset records
CREATE TABLE IF NOT EXISTS cleaned_data (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    file_id INT NOT NULL,
    row_number INT,
    original_data JSON,
    cleaned_data JSON,
    changes_made JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (file_id) REFERENCES uploaded_files(id) ON DELETE CASCADE,
    INDEX(file_id),
    INDEX(row_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table to store data profile information
CREATE TABLE IF NOT EXISTS data_profiles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    file_id INT NOT NULL,
    column_name VARCHAR(255),
    data_type VARCHAR(50),
    null_count INT DEFAULT 0,
    unique_count INT DEFAULT 0,
    min_value VARCHAR(255),
    max_value VARCHAR(255),
    average_value VARCHAR(255),
    missing_percentage DECIMAL(5,2) DEFAULT 0,
    top_values JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (file_id) REFERENCES uploaded_files(id) ON DELETE CASCADE,
    INDEX(file_id),
    INDEX(column_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table to store cleaning operations performed
CREATE TABLE IF NOT EXISTS cleaning_operations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    file_id INT NOT NULL,
    operation_type VARCHAR(100),
    operation_details JSON,
    rows_affected INT DEFAULT 0,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (file_id) REFERENCES uploaded_files(id) ON DELETE CASCADE,
    INDEX(file_id),
    INDEX(operation_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table to store insights and analysis results
CREATE TABLE IF NOT EXISTS insights (
    id INT PRIMARY KEY AUTO_INCREMENT,
    file_id INT NOT NULL,
    insight_type VARCHAR(100),
    column_name VARCHAR(255),
    insight_data JSON,
    summary TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (file_id) REFERENCES uploaded_files(id) ON DELETE CASCADE,
    INDEX(file_id),
    INDEX(insight_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table to store visualization configurations
CREATE TABLE IF NOT EXISTS visualizations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    file_id INT NOT NULL,
    visualization_type VARCHAR(50),
    x_column VARCHAR(255),
    y_column VARCHAR(255),
    title VARCHAR(255),
    config JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (file_id) REFERENCES uploaded_files(id) ON DELETE CASCADE,
    INDEX(file_id),
    INDEX(visualization_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table to track data quality metrics
CREATE TABLE IF NOT EXISTS quality_metrics (
    id INT PRIMARY KEY AUTO_INCREMENT,
    file_id INT NOT NULL,
    total_rows INT,
    total_columns INT,
    total_null_values INT,
    duplicate_rows INT,
    data_quality_score DECIMAL(5,2),
    metrics_data JSON,
    analyzed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (file_id) REFERENCES uploaded_files(id) ON DELETE CASCADE,
    INDEX(file_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
