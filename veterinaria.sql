CREATE DATABASE IF NOT EXISTS veterinaria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE veterinaria;

CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    apellido VARCHAR(80) NOT NULL,
    telefono VARCHAR(20),
    correo VARCHAR(120),
    direccion VARCHAR(180)
);

CREATE TABLE veterinarios (
    id_veterinario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    apellido VARCHAR(80) NOT NULL,
    especialidad VARCHAR(100),
    telefono VARCHAR(20),
    correo VARCHAR(120)
);

CREATE TABLE mascotas (
    id_mascota INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    especie VARCHAR(40) NOT NULL,
    raza VARCHAR(80),
    edad INT DEFAULT 0,
    sexo VARCHAR(20),
    id_cliente INT NOT NULL,
    CONSTRAINT fk_mascota_cliente FOREIGN KEY (id_cliente)
        REFERENCES clientes(id_cliente)
        ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO clientes(nombre,apellido,telefono,correo,direccion) VALUES
('Carlos','Martínez','9999-1111','carlos@gmail.com','Barrio Centro'),
('Ana','López','9999-2222','ana@gmail.com','Colonia Las Flores'),
('Pedro','Gómez','9999-3333','pedro@gmail.com','Barrio El Carmen'),
('María','Santos','9999-4444','maria@gmail.com','Colonia Norte'),
('Luis','Hernández','9999-5555','luis@gmail.com','Barrio Abajo'),
('Sofía','Rivera','9999-6666','sofia@gmail.com','Colonia Central');

INSERT INTO veterinarios(nombre,apellido,especialidad,telefono,correo) VALUES
('Juan','Pérez','Cirugía','8888-1111','juan@vidaanimal.com'),
('Laura','Castro','Dermatología','8888-2222','laura@vidaanimal.com'),
('Miguel','Flores','Medicina general','8888-3333','miguel@vidaanimal.com');

INSERT INTO mascotas(nombre,especie,raza,edad,sexo,id_cliente) VALUES
('Max','Perro','Labrador',4,'Macho',1),
('Luna','Gato','Siamés',2,'Hembra',2),
('Rocky','Perro','Pastor Alemán',5,'Macho',3),
('Nala','Gato','Persa',3,'Hembra',4),
('Toby','Perro','Beagle',1,'Macho',5);
