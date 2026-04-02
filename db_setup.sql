
CREATE DATABASE IF NOT EXISTS period_tracker_db;


USE period_tracker_db;


CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,   
    name VARCHAR(100) NOT NULL,         
    email VARCHAR(150) NOT NULL UNIQUE,  
    password VARCHAR(255) NOT NULL,      
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
);


CREATE TABLE IF NOT EXISTS periods (
    id INT AUTO_INCREMENT PRIMARY KEY,      
    user_id INT NOT NULL,                  
    period_duration INT NOT NULL,           
    start_date DATE NOT NULL,            
    end_date DATE NOT NULL,               
    next_period_date DATE NOT NULL,        
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,  
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
  
);
