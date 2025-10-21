create database Tienda_Ropa;

use tienda_ropa;

ALTER TABLE clientes MODIFY nit INT PRIMARY KEY;



create table empleados (
codigo int auto_increment primary key,
nombre varchar (50),
apellido varchar (50),
direccion varchar (50),
sueldo decimal (10,2),
fecha_ing date
);

create table productos (
codigo int auto_increment primary key,
nombre varchar (50),
descripcion text,
fecha_ing date,
cantidad int,
precio decimal (10,2),
imagen varchar (255)
);


create table clientes (
nit int primary key auto_increment,
nombre varchar (50),
direccion varchar (50)
);

create table ventas (
idventa int primary key auto_increment,
fecha date,
codigo_e int,
codigo_p int,
nit_c int,
cantidad int,
total decimal (10,2),

foreign key (codigo_e) references empleados(codigo),
foreign key (codigo_p) references productos (codigo),
foreign key (nit_c) references clientes(nit)

);


show tables;
select * from empleados;

insert into empleados (nombre, apellido, direccion, sueldo, fecha_ing)
values ('carlos', 'Castañeda', 'Zona 7', 3200.00,'2024-05-10'),
('ana', 'gomez ', 'Zona 10', 4200.00,'2025-06-15'),
('luis', 'ramos', 'Zona 10', 12000.00,'2021-03-08');

select * from productos;

INSERT INTO productos (nombre, descripcion, fecha_ing, cantidad, precio, imagen) VALUES
('Camisa Casual', 'Camisa de algodón manga corta', '2024-06-10', 30, 120.00, 'img/camisa.jpeg'),
('Pantalón Jeans', 'Pantalón azul clásico', '2024-06-12', 25, 200.00, 'img/jeans.jpg'),
('Zapatos Deportivos', 'Zapatos cómodos para correr', '2024-07-05', 15, 350.00, 'img/zapatos.jpeg'),
('Bolso de Cuero', 'Bolso para dama', '2024-07-15', 10, 280.00, 'img/bolso.jpeg'),
('Reloj Elegante', 'Reloj de pulsera moderno', '2024-08-01', 20, 500.00, 'img/reloj.png'),
('Cinturón', 'Cinturón de cuero marrón', '2024-08-10', 18, 150.00, 'img/cinturon.jpeg'),
('Gorra', 'Gorra de algodón ajustable', '2024-09-02', 25, 80.00, 'img/gorra.jpeg');

select * from clientes;
INSERT INTO clientes (nit, nombre, direccion) VALUES
('111', 'María López', 'Zona 3'),
('112', 'Pedro Castillo', 'Zona 4'),
('113', 'Lucía Hernández', 'Zona 2'),
('114', 'Jorge Morales', 'Zona 8'),
('115', 'Carmen Pérez', 'Zona 7'),
('116', 'Hugo Méndez', 'Zona 11'),
('117', 'Diana Torres', 'Zona 6'),
('118', 'Ricardo Soto', 'Zona 9'),
('119', 'Sofía Herrera', 'Zona 1'),
('120', 'Fernando Díaz', 'Zona 5');


alter table clientes
modify nit int;

select * from empleados;
select * from productos;
select * from clientes;
describe clientes;
select * from ventas;

INSERT INTO ventas (fecha, codigo_e, codigo_p, nit_c, cantidad, total)
VALUES 
('2024-09-10', 1, 1, 111, 2, 240.00),
('2024-09-11', 2, 2, 112, 1, 200.00),
('2024-09-12', 3, 3, 113, 1, 350.00),
('2024-09-13', 1, 4, 114, 1, 280.00),
('2024-09-14', 2, 5, 115, 1, 500.00),
('2024-09-15', 3, 6, 116, 1, 150.00),
('2024-09-16', 1, 7, 117, 3, 240.00),
('2024-09-17', 2, 2, 118, 2, 400.00),
('2024-09-18', 3, 3, 119, 1, 350.00),
('2024-09-19', 1, 1, 120, 1, 120.00),
('2024-09-20', 2, 1, 121, 1, 280.00),
('2024-09-21', 3, 2, 122, 1, 500.00);



