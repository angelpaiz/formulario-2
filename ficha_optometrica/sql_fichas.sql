CREATE DATABASE IF NOT EXISTS optica_db;
USE optica_db;

CREATE TABLE fichas_optometricas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATE,
    paciente VARCHAR(100),
    direccion VARCHAR(100),
    ocupacion VARCHAR(50),
    fecha_nacimiento DATE,
    telefono VARCHAR(20),
    mpc VARCHAR(50),
    refiere VARCHAR(100),
    ox VARCHAR(20),
    ant_familiares VARCHAR(5),
    med_alergias VARCHAR(150),
    baja_presion VARCHAR(5),
    rx_esfera VARCHAR(20),
    rx_cilindro VARCHAR(20),
    rx_eje VARCHAR(20),
    av VARCHAR(20),
    add_info VARCHAR(20),
    material VARCHAR(50),
    avl VARCHAR(20),
    avc VARCHAR(20),
    avl_ph VARCHAR(20),
    avc_ph VARCHAR(20)
);