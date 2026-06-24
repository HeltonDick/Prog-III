create database volunteerdb;
use volunteerdb;

create table if not exists users (
	id int not null auto_increment primary key,
    username varchar(150) not null,
    email varchar(150) not null,
    password varchar(250) not null,
    avatar varchar(100) default null,
    confirmation_key varchar(150) not null,
    confirmation_expires datetime not null,
    created_at timestamp null default current_timestamp,
    updated_at timestamp null default current_timestamp
);

create table if not exists posts (
	id int not null auto_increment primary key,
    tittle varchar(150) not null,
    description text not null,
    user_id int,
    foreign key (user_id) references users (id),
    created_at timestamp null default current_timestamp,
    updated_at timestamp null default current_timestamp
);

create table if not exists addresses (
	id int not null auto_increment primary key,
    city varchar(150),
    district varchar(150),
    street varchar(150),
    number int default 0,
	created_at timestamp null default current_timestamp,
    updated_at timestamp null default current_timestamp
);

create table if not exists activities (
	id int not null auto_increment primary key,
	name varchar(150) not null,
    description text not null,
	created_at timestamp null default current_timestamp,
    updated_at timestamp null default current_timestamp
);

create table if not exists institutions (
	id int not null auto_increment primary key,
    name varchar(150) not null,
    cnpj varchar(14) not null,
    description text,
    addressid int,
    foreign key (addressid) references addresses (id),
	created_at timestamp null default current_timestamp,
    updated_at timestamp null default current_timestamp
);

create table if not exists volunteers (
	id int not null auto_increment primary key,
    startday date not null,
    starthour time not null,
    endhour time not null,
    vacancies int not null,
    institutionid int,
	addressid int,
    activityid int,
    foreign key (institutionid) references institutions (id),
    foreign key (addressid) references addresses (id),
	foreign key (activityid) references activities (id),
	created_at timestamp null default current_timestamp,
    updated_at timestamp null default current_timestamp
);

create table if not exists volunteer_subscriptions (
    id int not null auto_increment primary key,
    volunteer_id int not null,
    user_id int not null,
    created_at timestamp null default current_timestamp,
    updated_at timestamp null default current_timestamp,
    foreign key (volunteer_id) references volunteers(id) on delete cascade,
    foreign key (user_id) references users(id) on delete cascade,
    unique (volunteer_id, user_id)
);