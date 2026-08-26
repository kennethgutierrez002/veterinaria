VETERINARIA VIDA ANIMAL - PHP + MYSQL + W3.CSS

REQUISITOS:
- XAMPP
- Apache
- MySQL
- PHP

INSTALACIÓN:
1. Copia la carpeta veterinaria_w3 dentro de:
   C:\xampp\htdocs\

2. Abre XAMPP y enciende Apache y MySQL.

3. Entra a phpMyAdmin:
   http://localhost/phpmyadmin/

4. Importa el archivo veterinaria.sql.

5. Abre:
   http://localhost/veterinaria_w3/

CARACTERÍSTICAS:
- Programación orientada a objetos con clases.
- Clase Conexion.
- Clases Cliente, Mascota y Veterinario.
- CRUD: agregar, editar y eliminar.
- Listado de registros.
- Paginación de 5 registros por página.
- Relación entre clientes y mascotas.
- W3.CSS.
- Diseño responsive.
- Consultas preparadas con mysqli.

ESTRUCTURA:
config/conexion.php
clases/Cliente.php
clases/Mascota.php
clases/Veterinario.php
clientes/
mascotas/
veterinarios/
includes/
index.php
style.css
veterinaria.sql
