-- createshop.sql : makes the four tables the shop needs.
--   products     the things you can buy
--   cart         what each user has put in their cart
--   orders       one row for each payment
--   order_items  the products inside each order
-- Import createauthdb.sql first (it makes the database "auth"),
-- then import this file in phpMyAdmin.
-- You can import this file again at any time: it empties all carts and
-- orders, and puts the products and their stock back to how they started.
use auth;

-- Remove the old tables, if there are any
drop table if exists order_items;
drop table if exists orders;
drop table if exists cart;
drop table if exists products;

-- ===== Products Table: products =====
-- One row for each product. The pictures are in the "images" folder.
create table products ( product_id  int not null auto_increment,
                        name        varchar(50),
                        stock       int,
                        price       decimal(6,2),
                        image       varchar(50),
                                    primary key (product_id)
                      );

insert into products values ( 1, 'Wireless Earbuds',    12, 49.90, 'earbuds.png' );
insert into products values ( 2, 'Mechanical Keyboard',  6, 89.00, 'keyboard.png' );
insert into products values ( 3, 'Portable Speaker',    15, 39.90, 'speaker.png' );
insert into products values ( 4, 'Power Bank',          20, 29.90, 'powerbank.png' );

-- ===== Cart Table: cart =====
-- One row for each product in a user's cart.
-- quantity : how many of that product the user wants.
-- The cart stays in the database, so it is still there after the user logs out.
create table cart ( username    varchar(20),
                    product_id  int,
                    quantity    int,
                                primary key (username, product_id)
                  );

-- ===== Orders Table 1: orders =====
-- One row for each payment.
-- order_id is given automatically by the database: 1, 2, 3 ...
create table orders ( order_id  int not null auto_increment,
                      username  varchar(20),
                      total     decimal(8,2),
                                primary key (order_id)
                    );

-- ===== Orders Table 2: order_items =====
-- One row for each product inside an order.
-- price : the price when it was bought, so old orders stay correct
--         even if the price in the products table changes later.
create table order_items ( order_id    int,
                           product_id  int,
                           quantity    int,
                           price       decimal(6,2),
                                       primary key (order_id, product_id)
                         );
