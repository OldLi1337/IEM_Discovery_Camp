-- createproducts.sql : makes the "products" table for the shop.
-- Import createauthdb.sql first (it makes the database "auth"),
-- then import this file in phpMyAdmin.
-- You can import this file again at any time: it puts the products
-- and their stock back to how they started.
use auth;

-- Remove the old table, if there is one
drop table if exists products;

-- One row for each product
create table products ( id      int not null auto_increment,
                        name    varchar(50),
                        price   decimal(6,2),
                        stock   int,
                        image   varchar(50),
                                primary key     (id)
                      );

-- The products. The pictures are in the "images" folder.
insert into products (name, price, stock, image)
       values ( 'Wireless Earbuds', 49.90, 12, 'earbuds.png' );
insert into products (name, price, stock, image)
       values ( 'Mechanical Keyboard', 89.00, 6, 'keyboard.png' );
insert into products (name, price, stock, image)
       values ( 'Portable Speaker', 39.90, 15, 'speaker.png' );
insert into products (name, price, stock, image)
       values ( 'Power Bank', 29.90, 20, 'powerbank.png' );
