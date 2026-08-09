create table `users` (
    `id` int primary key auto_increment,
    `name` varchar(255)  ,
    `email` varchar(255) unique ,
    `password` varchar(255)  

);

create table `categories` (
    `id` int primary key auto_increment,
    `category` varchar(255) unique 

)