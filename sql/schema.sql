-- Schema for Schonell Reader
drop table if exists attempt_items;
drop table if exists attempts;
drop table if exists words;
drop table if exists tests;
drop table if exists users;
drop table if exists login_attempts;
drop table if exists audit_logs;

create table users (
  id int auto_increment primary key,
  username varchar(64) unique not null,
  email varchar(255) null,
  password_hash varchar(255) not null,
  role enum('ADMIN','USER') default 'USER',
  force_password_change tinyint default 0,
  created_at datetime,
  updated_at datetime
);

create table tests (
  id int auto_increment primary key,
  name varchar(100) not null,
  description text,
  stop_rule_consecutive_errors int default 10,
  base decimal(4,2) default 5.0,
  multiplier decimal(4,2) default 0.10,
  is_active tinyint default 1,
  created_at datetime,
  updated_at datetime
);

create table words (
  id int auto_increment primary key,
  test_id int not null,
  grade_level int,
  order_index int,
  word varchar(64),
  unique(test_id, order_index)
);

create table attempts (
  id int auto_increment primary key,
  user_id int not null,
  test_id int not null,
  started_at datetime,
  completed_at datetime null,
  total_correct int default 0,
  total_incorrect int default 0,
  stopped_on_word_id int null,
  reading_age_years decimal(4,2) null,
  notes text null
);

create table attempt_items (
  id int auto_increment primary key,
  attempt_id int not null,
  word_id int not null,
  response enum('correct','incorrect','skipped'),
  created_at datetime
);

create table login_attempts (
  id int auto_increment primary key,
  ip varchar(45),
  username varchar(64),
  attempted_at datetime,
  success tinyint
);

create table audit_logs (
  id int auto_increment primary key,
  user_id int null,
  event varchar(64),
  details text,
  ip varchar(45),
  created_at datetime
);

insert into users(username, password_hash, role, force_password_change, created_at, updated_at)
values('admin', '$2y$12$Mz0J04ENbIWhekLgvntKBOQwsjSDfb2lNuYOv.R8V43Bi9ZvziW2q', 'ADMIN', 1, now(), now());

insert into tests(name, description, created_at, updated_at)
values('Default Schonell Test','Sample test', now(), now());
