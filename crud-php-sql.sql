create database crudphp;

create table users (
id int auto_increment primary key,
nome varchar(100),
email varchar(100),
telefone varchar(20),
criado_em datetime default current_timestamp
);
