
CREATE TABLE doctors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  specialization VARCHAR(100),
  hospital VARCHAR(100),
  location VARCHAR(100),
  phone VARCHAR(15)
);
INSERT INTO doctors (name, specialization, hospital, location, phone) VALUES
('Dr. Amit Sharma', 'Cardiologist', 'City Hospital', 'Pune', '9876543210'),
('Dr. Neha Patil', 'Dermatologist', 'Skin Care Clinic', 'Mumbai', '9123456780'),
('Dr. Rahul Verma', 'Orthopedic', 'Ortho Care', 'Delhi', '9988776655');