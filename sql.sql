-- CREATE TABLE `users` (
--                          registration_no char(10) NOT NULL,
--                          full_name varchar(100) NOT NULL,
--                          email varchar(30) NOT NULL,
--                          faculty enum('USCS','FOS','FOA','LAW','FOM') NOT NULL,
--                          password varchar(255) NOT NULL,
--                          role enum('student','admin') NOT NULL
-- )
CREATE TABLE `scholarship_application` (
                         registration_no char(10) NOT NULL,
                         full_name varchar(100) NOT NULL,
                         email varchar(30) NOT NULL,
                         faculty enum('USCS','FOS','FOA','LAW','FOM') NOT NULL,
                         password varchar(255) NOT NULL,
                         role enum('student','admin') NOT NULL
)