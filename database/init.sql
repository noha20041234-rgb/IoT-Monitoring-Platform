USE iot_platform;
CREATE TABLE location( ID INT PRIMARY KEY AUTO_INCREMENT,NAME VARCHAR(200) NOT NULL,ADRESS VARCHAR(200) NOT NULL,DESCRIPTION TEXT);
INSERT INTO location(NAME,ADRESS,DESCRIPTION) VALUES ('kate_ng57', '980 Queen Ave', '281 High St'),
       ('liam_jones99', '455 Cedar Ln', '139 Cedar Ln'),
       ('david_woods54', '68 Elm St', '766 Maple Rd'),
       ('david_ng48', '590 Church Rd', '295 Maple Rd'),
       ('kate_kim78', '193 Church Rd', '454 Church Rd');
    
CREATE TABLE Devices (
         id INT PRIMARY KEY AUTO_INCREMENT,
         name VARCHAR(255) NOT NULL,
         number_serie VARCHAR(100) UNIQUE,
         status ENUM('Active','Inactive','Maintenance') NOT NULL,
         location_id INT NOT NULL,
         FOREIGN KEY (location_id) REFERENCES location(id) );
    INSERT INTO Devices (name, number_serie, status, location_id) VALUES
       ('kate_ng57', '980 Queen Ave', 'Active', 1),
       ('jack_nowak48', '993 Cedar Ln', 'Inactive', 1),
       ('carol_jones32', '155 Cedar Ln', 'Active', 2),
       ('grace_silva35', '191 Main St', 'Inactive', 2),
      ('jack_silva36', '206 High St', 'Inactive', 3);
 CREATE TABLE Sensors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    type VARCHAR(200) NOT NULL,
    unit VARCHAR(20) NOT NULL,
    device_id INT NOT NULL,
    FOREIGN KEY (device_id) REFERENCES Devices(id)
    ON DELETE CASCADE);
    INSERT INTO Sensors(name, type, unit, device_id)
     VALUES
     ('Temperature Sensor 1', 'Temperature', 'C', 1),
     ('Humidity Sensor 1', 'Humidity', '%', 1),
     ('Temperature Sensor 2', 'Temperature', 'C', 2),
     ('Temperature Sensor 1', 'Temperature', 'Ce', 1),
     ('Pressure Sensor 1', 'Pressure', 'Pa', 3),
     ('Humidity Sensor 2', 'Humidity', '%', 5);
    CREATE TABLE Measurements(id INT PRIMARY KEY AUTO_INCREMENT,value DECIMAL(10,1) NOT NULL,date DATETIME NOT NULL,sensor_id INT NOT NULL,
    FOREIGN KEY (sensor_id) REFERENCES Sensors(id) ON DELETE CASCADE);
INSERT INTO Measurements(value, date, sensor_id) VALUES
    (25.5, '2026-12-16 08:00:00', 1),
    (62.0, '2026-12-16 09:00:00', 2),
     (60.5, '2026-12-16 08:00:00', 2),
    (1013.2, '2026-12-16 08:00:00', 4),
     (450.0, '2026-12-16 08:00:00', 5);
CREATE TABLE Equipment_Groups(id INT PRIMARY KEY AUTO_INCREMENT,name VARCHAR(200) NOT NULL,description TEXT NOT NULL);
INSERT INTO Equipment_Groups(name, description) VALUES
     ('Temperature Group', 'Group of temperature monitoring devices'),
     ('Humidity Group', 'Group of humidity monitoring devices'),
     ('Security Group', 'Group of security monitoring devices'),
     ('Energy Group', 'Group of energy monitoring devices');
CREATE TABLE Group_Devices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    group_id INT NOT NULL,
    device_id INT NOT NULL,

    FOREIGN KEY (group_id)
     REFERENCES Equipment_Groups(id)
     ON DELETE CASCADE,
    FOREIGN KEY (device_id)
     REFERENCES Devices(id)
     ON DELETE CASCADE);
INSERT INTO Group_Devices(group_id, device_id) VALUES
     (1,1),
     (1,2),
     (2,3),
     (3,5);
