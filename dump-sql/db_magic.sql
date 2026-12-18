create database magic
character set utf8mb4
collate utf8mb4_general_ci;


use magic;

create table card (
    id char(36) primary key,
    name varchar(200) not null,
    cost varchar(30) not null,
    types varchar(200) not null,
    textbox text,
    flavortext text,
    extension varchar(200) not null,
    illustrator varchar(200),
    rarity varchar(50) not null,
    url_img varchar(200) not null,
    power int,
    toughness int
)
engine=InnoDB
default charset=utf8mb4
collate=utf8mb4_general_ci;

