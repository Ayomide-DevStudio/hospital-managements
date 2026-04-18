CREATE TABLE patient (
    id int NOT NULL AUTO_INCREMENT,
    firstname varchar(255),
    lastname varchar(255),
    email varchar(255),
    password varchar(255)
);

CREATE TABLE secret_qs(
    id int NOT NULL AUTO_INCREMENT,
    hospital_id varchar(255),
    email varchar(255),
    password varchar(255),
    secret_q varchar(255)
);

CREATE TABLE user_notifications(
    notification_id int NOT NULL AUTO_INCREMENT,
    message text(1000),
    notification_date date(255),
    is_read int(25),
    timestamp timestamp(255)
);
CREATE TABLE schedules (
    id int NOT NULL AUTO_INCREMENT,
    schedule_id varchar(255),
    doctor_name varchar(255),
    patient_name varchar(255),
    patient_email varchar(255),
    date_chosen_by_patient varchar(255),
    event varchar(255)
);

CREATE TABLE bookings_history (
    id int NOT NULL AUTO_INCREMENT,
    schedule_id varchar(255),
    doctor_name varchar(255),
    patient_name varchar(255),
    patient_email varchar(255),
    schedule_date varchar(255),
    event varchar(255),
    timestamp timestamp
);

CREATE TABLE generated_ids (
    id int NOT NULL AUTO_INCREMENT,
    patient_id varchar(255),
    firstname varchar(255),
    middlename varchar(255),
    email varchar(255),
    dob varchar(255)
);
CREATE TABLE payment_records(
    id int NOT NULL AUTO_INCREMENT,
    payment_id varchar(255),
     name varchar(255),
    email varchar(255),
    payment_method varchar(255),
    amount_paid varchar(255),
    payment_purpose varchar(255),
    payment_date date,
    is_paid int(5)
);


CREATE TABLE profiles_upload (
    id int NOT NULL AUTO_INCREMENT,
    email varchar(255),
    title varchar(255),
    firstname varchar(255),
    middlename varchar(255),
    lastname varchar(255),
    address varchar(255),
    telephone varchar(255),
    sex varchar(255),
    age int(100),
    patient_type varchar(255),
    bloodgroup varchar(255),
    genotype varchar(255),
    ailment varchar(255),
    timestamp timestamp
);
  

-- Admin
CREATE TABLE staff_ids (
    id int NOT NULL AUTO_INCREMENT,
    staff_id varchar(255),
    name varchar(255),
    email varchar(255),
    designation varchar(255)
);

CREATE TABLE admin (
    id int NOT NULL AUTO_INCREMENT,
    staff_id varchar(255),
    password varchar(255),
);
CREATE TABLE doctorss (
    id int NOT NULL AUTO_INCREMENT,
    title varchar(25),
    doctor_id varchar(255),
    doctor_name varchar(255),
    doctor_email varchar(255),
    specialitites varchar(255),
    phone varchar(255)
);

CREATE TABLE staffs_db (
    id int NOT NULL AUTO_INCREMENT,
    staff_id varchar(25),
    name varchar(255),
    email varchar(255),
    first_login int(25),
    password varchar(255),
    status varchar(255), active 
    logged_in varchar(255)
);
CREATE TABLE admitted (
    id int NOT NULL AUTO_INCREMENT,
    hospital_id varchar(50) NOT NULL,
    fullname varchar(255) NOT NULL,
    email varchar(255) NOT NULL,
    sex varchar(25) NOT NULL,
    age int(3) NOT NULL,
    date_admitted timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    discharge_date timestamp DEFAULT NULL,
    PRIMARY KEY (id)
);
CREATE TABLE drugs (
    id int NOT NULL AUTO_INCREMENT,
    drug_name varchar(255) NOT NULL,
    drug_dosage varchar(255) NOT NULL,
    drug_frequency varchar(25) NOT NULL,
    drug_duration int(3) NOT NULL,
    notes varchar(255) NOT NULL,
    patient_id varchar(250) NOT NULL,
    dates timestamp DEFAULT NULL,
    PRIMARY KEY (id)
);
CREATE TABLE fav_doctor (
    id int NOT NULL AUTO_INCREMENT,
    Patient_name varchar(255) NOT NULL,
    patient_email varchar(255) NOT NULL,
    doctor_name varchar(255) NOT NULL,
    doctor_email varchar(255) NOT NULL,
    fav varchar(255) NOT NULL,
    dates timestamp DEFAULT NULL,
    PRIMARY KEY (id)
);
CREATE DATABASE drug_inventory;

-- Use the created database
USE drug_inventory;

-- Create drugs table
CREATE TABLE drug_inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    supplier VARCHAR(100) NOT NULL,
    packing VARCHAR(100) NOT NULL,
    expiry date,
    batch VARCHAR(100) NOT NULL,
    avail VARCHAR(100) NOT NULL
);
CREATE TABLE supplier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL ,
    address TEXT,
   contact VARCHAR(100) NOT NULL,
);
CREATE TABLE receipts (
    id int NOT NULL AUTO_INCREMENT,
    Patient_name varchar(255) NOT NULL,
    patient_id varchar(255) NOT NULL,
    payment_id varchar(255) NOT NULL,
    payment_purpose varchar(255) NOT NULL,
    payment_method varchar(255) NOT NULL,
    amount_paid DECIMAL(10, 2) NOT NULL,
    date date,
    time time,
    PRIMARY KEY (id)
);
ALTER TABLE patient ADD COLUMN login_count INT DEFAULT 0;
ALTER TABLE patient ADD COLUMN session_token VARCHAR(255) NULL;
ALTER TABLE patient ADD is_online TINYINT(1) DEFAULT 0;
ALTER TABLE schedules ADD status ENUM('pending', 'approved', 'completed') DEFAULT 'pending';



CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT,
    doctor_id INT,
    appointment_date DATETIME,
    status ENUM('pending', 'approved', 'completed') DEFAULT 'pending',
    -- other fields as needed
);

CREATE TABLE saved_cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    card_number VARCHAR(16),
    card_expiry VARCHAR(5),
    card_cvv VARCHAR(4),
    -- other fields as needed
);