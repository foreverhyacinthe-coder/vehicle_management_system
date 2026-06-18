CREATE DATABASE magerwa_vehicle_tracking;
USE magerwa_vehicle_tracking;

CREATE TABLE admins(
    id INT AUTO_INCREMENT PRIMARY KEY,
    names VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    national_id VARCHAR(30) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE clients(
    id INT AUTO_INCREMENT PRIMARY KEY,
    names VARCHAR(100) NOT NULL,
    national_id VARCHAR(30) UNIQUE NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE vehicles(
    id INT AUTO_INCREMENT PRIMARY KEY,
    chassis_number VARCHAR(100) UNIQUE NOT NULL,
    manufacturer_company VARCHAR(100) NOT NULL,
    manufacture_year YEAR NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    model_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE vehicle_client(
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    vehicle_id INT NOT NULL UNIQUE,
    plate_number VARCHAR(20) UNIQUE NOT NULL,

    FOREIGN KEY(client_id)
    REFERENCES clients(id)
    ON DELETE CASCADE,

    FOREIGN KEY(vehicle_id)
    REFERENCES vehicles(id)
    ON DELETE CASCADE
);