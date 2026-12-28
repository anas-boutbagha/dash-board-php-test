USE iot_platform;

-- create tables ...

CREATE TABLE locations (
  location_id          INT NOT NULL AUTO_INCREMENT,
  location_name        VARCHAR(100) NOT NULL,
  location_adresse     VARCHAR(255) NOT NULL,
  location_description VARCHAR(500),
  PRIMARY KEY (location_id)
);

CREATE TABLE devices (
  device_id     INT NOT NULL AUTO_INCREMENT,
  location_id   INT NOT NULL,
  device_name   VARCHAR(200) NOT NULL,
  device_status VARCHAR(100) NOT NULL DEFAULT 'Hors ligne',
  device_sn     VARCHAR(100) NOT NULL UNIQUE,
  PRIMARY KEY (device_id),
  CONSTRAINT chk_device_status
    CHECK (device_status IN ('En ligne', 'Hors ligne', 'En maintenance')),
  CONSTRAINT fk_devices_location
    FOREIGN KEY (location_id) REFERENCES locations(location_id)
);

CREATE TABLE sensors (
  sensor_id   INT NOT NULL AUTO_INCREMENT,
  device_id   INT NOT NULL,
  sensor_name VARCHAR(200) NOT NULL,
  sensor_type VARCHAR(255) NOT NULL,
  sensor_unit VARCHAR(50)  NOT NULL,
  PRIMARY KEY (sensor_id),
  CONSTRAINT fk_sensors_device
    FOREIGN KEY (device_id) REFERENCES devices(device_id) ON DELETE CASCADE
);

CREATE TABLE measurements (
  measurement_id    INT NOT NULL AUTO_INCREMENT,
  sensor_id         INT NOT NULL,
  measurement_value DECIMAL(10,2) NOT NULL,
  measurement_date  DATETIME NOT NULL,
  PRIMARY KEY (measurement_id),
  CONSTRAINT fk_measurements_sensor
    FOREIGN KEY (sensor_id) REFERENCES sensors(sensor_id) ON DELETE CASCADE
);

CREATE TABLE `groups` (
  group_id          INT NOT NULL AUTO_INCREMENT,
  group_name        VARCHAR(100) NOT NULL,
  group_description VARCHAR(255) NOT NULL,
  PRIMARY KEY (group_id)
);

CREATE TABLE groups_devices (
  device_id INT NOT NULL,
  group_id  INT NOT NULL,
  PRIMARY KEY (device_id, group_id),
  CONSTRAINT fk_gd_device
    FOREIGN KEY (device_id) REFERENCES devices(device_id) ON DELETE CASCADE,
  CONSTRAINT fk_gd_group
    FOREIGN KEY (group_id) REFERENCES `groups`(group_id) ON DELETE CASCADE
);

-- inserting data the tables


INSERT INTO locations (location_id, location_name, location_adresse, location_description) VALUES
(1, 'Atelier', 'Zone industrielle, Tanger', 'Atelier de production'),
(2, 'Entrepot', 'Route de Rabat, Tanger', 'Stockage des marchandises'),
(3, 'Bureau', 'Boulevard Mohammed V, Tetouan', 'Bureaux administratifs'),
(4, 'Serre', 'Route de Larache', NULL);

INSERT INTO devices (device_id, location_id, device_name, device_status, device_sn) VALUES
(1, 1, 'Passerelle Atelier', 'En ligne', 'SN-1001'),
(2, 2, 'Moniteur Entrepot', 'En ligne', 'SN-1002'),
(3, 3, 'Station Bureau', 'Hors ligne', 'SN-1003'),
(4, 4, 'Controleur Serre', 'En maintenance', 'SN-1004'),
(5, 1, 'Compteur energie', 'En ligne', 'SN-1005');

INSERT INTO sensors (sensor_id, device_id, sensor_name, sensor_type, sensor_unit) VALUES
(1, 1, 'Temperature atelier', 'Temperature', '°C'),
(2, 1, 'Humidite atelier', 'Humidite', '%'),
(3, 2, 'Temperature entrepot', 'Temperature', '°C'),
(4, 3, 'CO2 bureau', 'CO2', 'ppm'),
(5, 4, 'Humidite sol', 'Humidite', '%'),
(6, 4, 'Luminosite serre', 'Luminosite', 'lux'),
(7, 5, 'Consommation', 'energie', 'kWh');

INSERT INTO measurements (sensor_id, measurement_value, measurement_date) VALUES
(1, 22.50, '2026-12-20 08:00:00'),
(1, 24.10, '2026-12-20 12:00:00'),
(2, 55.00, '2026-12-20 08:00:00'),
(2, 58.30, '2026-12-20 12:00:00'),
(3, 16.80, '2026-12-20 09:00:00'),
(4, 620.00, '2026-12-19 10:00:00'),
(5, 41.20, '2026-12-18 14:00:00'),
(6, 12500.00, '2026-12-18 14:00:00'),
(7, 134.75, '2026-12-20 18:00:00'),
(7, 142.40, '2026-12-21 08:00:00');

INSERT INTO `groups` (group_id, group_name, group_description) VALUES
(1, 'Production', 'Appareils de la zone de production'),
(2, 'Environnement', 'Suivi du climat et de l''air'),
(3, 'Critique', 'Appareils à surveiller en priorite');

INSERT INTO groups_devices (device_id, group_id) VALUES
(1, 1), 
(1, 2), 
(2, 2), 
(2, 3), 
(3, 2), 
(4, 2), 
(5, 1), 
(5, 3);
