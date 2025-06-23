-- Create database
CREATE DATABASE IF NOT EXISTS RestaurantDB2;

USE RestaurantDB2;


CREATE TABLE Roles (
    role_id INT PRIMARY KEY AUTO_INCREMENT,
    Rname VARCHAR(50) NOT NULL
);

-- EmployeeRoles table (replaces original "Roles" table)
CREATE TABLE Employee_Roles (
    role_id INT PRIMARY KEY AUTO_INCREMENT,
    Rname VARCHAR(50) NOT NULL
);

-- Create Customer table
CREATE TABLE Customer (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    address_apt_suite VARCHAR(50) ,        -- Optional (Apartment/Suite)
    address_street varchar(255) DEFAULT 'UNKNOWN',
    address_city VARCHAR(100),
    address_country VARCHAR(100) ,
    address_state_province VARCHAR(100),
    address_postal_code VARCHAR(20) ,
    Cpassword VARCHAR(255) NOT NULL,           -- مشفر
    profile_picture VARCHAR(255) NULL DEFAULT 'assets/imgs/profile/default.jpg',
    role_id INT NOT NULL DEFAULT 2,
    FOREIGN KEY (role_id) REFERENCES Roles(role_id),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reset_token_hash VARCHAR(255),
    reset_token_expires_at DATETIME
);


-- Employee table
CREATE TABLE Employee (
    employee_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    Epassword VARCHAR(255) NOT NULL, -- Hashed password
    role_id INT NOT NULL,
    FOREIGN KEY (role_id) REFERENCES Employee_Roles(role_id)
);


-- Create Category table
CREATE TABLE Category (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    Cicon VARCHAR(100) NOT NULL,
    Caname VARCHAR(100) NOT NULL
);

-- Create Product table
CREATE TABLE Product (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    Pname VARCHAR(100) NOT NULL,
    Pdescription TEXT,
    price DECIMAL(10, 2) NOT NULL,
    Last_price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    category_id INT Not NULL,
    FOREIGN KEY (category_id) REFERENCES Category (category_id)
);

-- Create TableBooking table
CREATE TABLE TableBooking (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    table_number INT NOT NULL,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    number_of_guests INT NOT NULL,
    booking_status VARCHAR(50) NOT NULL DEFAULT 'Reserved', -- حجز نشط
    FOREIGN KEY (customer_id) REFERENCES Customer(customer_id),
    UNIQUE KEY unique_booking (table_number, booking_date, booking_time)
);

-- Create Cart table
CREATE TABLE CartItem (
    customer_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    added_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES Customer(customer_id),
    FOREIGN KEY (product_id) REFERENCES Product(product_id),
    PRIMARY KEY (customer_id, product_id)
);



-- Create Discount table with Roles support
CREATE TABLE Discount (
    discount_id INT AUTO_INCREMENT PRIMARY KEY,
    discount_code VARCHAR(50) NOT NULL UNIQUE,
    discount_type ENUM('percentage', 'fixed') NOT NULL,
    discount_value DECIMAL(10, 2) DEFAULT NULL,
    discount_percentage DECIMAL(5, 2) DEFAULT NULL CHECK (discount_percentage BETWEEN 0 AND 100),
    Dstart_date DATETIME NOT NULL,
    Dend_date DATETIME NOT NULL, 
    minimum_order_amount DECIMAL(10, 2) DEFAULT 0.00,
    maximum_discount DECIMAL(10, 2) DEFAULT NULL, 
    Ddescription TEXT, 
    usage_limit INT DEFAULT 1, 
    usage_per_user INT DEFAULT 1,
    Dstatus ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    role_id INT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES Roles(role_id) ON UPDATE CASCADE
);


-- Create orders Table
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    subtotal DECIMAL(10, 2) DEFAULT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    Ostatus VARCHAR(50) NOT NULL,
    discount_id INT DEFAULT NULL,
    discount_amount DECIMAL(10,2) DEFAULT 0.00,
    delivery_fee DECIMAL(10, 2) DEFAULT 0.00,
    tax_amount DECIMAL(10, 2) DEFAULT 0.00,
    payment_method VARCHAR(50) DEFAULT NULL,
    FOREIGN KEY (customer_id) REFERENCES Customer (customer_id),
    FOREIGN KEY (discount_id) REFERENCES Discount (discount_id)
);

-- Create OrderItems Table
CREATE TABLE OrderItems (
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders (order_id),
    FOREIGN KEY (product_id) REFERENCES Product (product_id),
    PRIMARY key (order_id,product_id)
);

-- Create Invoice Table
CREATE TABLE Invoice (
    invoice_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    customer_id INT NOT NULL,
    customer_name VARCHAR(200) NOT NULL,
    customer_address TEXT NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    product_name VARCHAR(100) NOT NULL,
    product_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    total_product_price DECIMAL(10, 2) NOT NULL,
    total_amount_before_discount DECIMAL(10, 2) NOT NULL,
    discount_code VARCHAR(50),
    discount_value DECIMAL(10, 2),
    total_after_discount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (customer_id) REFERENCES Customer(customer_id)
);



CREATE TABLE DiscountUsage (
    customer_id INT NOT NULL,
    discount_id INT NOT NULL,
    usage_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    order_id INT NULL DEFAULT NULL,
    FOREIGN KEY (customer_id) REFERENCES Customer(customer_id),
    FOREIGN KEY (discount_id) REFERENCES Discount(discount_id),
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    PRIMARY KEY (customer_id, discount_id, order_id) -- Optional: Enforce uniqueness
);



-- Create reviews table
CREATE TABLE IF NOT EXISTS reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NOT NULL,
    date DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES Customer(customer_id),
    FOREIGN KEY (product_id) REFERENCES Product(product_id)
);


-- Create Favorite table
CREATE TABLE Favorite (
    customer_id INT NOT NULL,
    product_id INT NOT NULL,
    added_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES Customer(customer_id),
    FOREIGN KEY (product_id) REFERENCES Product(product_id),
    PRIMARY KEY unique_favorite (customer_id, product_id) 
);



-- Create OrderStatusLog table
CREATE TABLE OrderStatusLog (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    old_status VARCHAR(50) NULL,  -- Allow NULL for initial status
    new_status VARCHAR(50) NOT NULL,
    change_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
);

CREATE TABLE AuditLog (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_type ENUM('Customer', 'Employee') NOT NULL,
    user_id INT NOT NULL,
    action VARCHAR(50) NOT NULL,
    action_time DATETIME DEFAULT CURRENT_TIMESTAMP
);


-- بيانات التدابير (Role) EmployeeRoles
INSERT into Roles (Rname) VALUES
('Creators'),('Normal'),('Developer'),('Doctor'),('Engineer');


INSERT into Employee_Roles (Rname) VALUES
('Admin');


-- بيانات المستخدمين
INSERT INTO Customer (first_name, last_name, email, phone, profile_picture , Cpassword,role_id)
VALUES
('Ahmed', 'Ali', 'ahmed.ali@example.com', '0100000001', 'assets/imgs/profile/default.jpg' ,'$2b$12$MRz0JWCAWhm2nP5jzLJNcefQtkceGOOYRVlyoPk8k3QUCXdw1OgMW',5), -- password: user123
('Sara', 'Hassan', 'sara.hassan@example.com', '0100000002', 'assets/imgs/profile/default.jpg' , '$2b$12$YMFUNWys.72pa1V31BjyAO1csbx8fD/MR0afcbrFunoTDz1N3ZaK2',3), -- password: sara456
('Khaled', 'Mahmoud', 'khaled.mahmoud@example.com', '0100000003',  'assets/imgs/profile/default.jpg' , '$2b$12$Ek/BYTOEiHxg/88DAtd90emt7Z2YYMmMTvptxiR0cecV54sLYeXOW',4), -- password: khaled789
('Mona', 'Youssef', 'mona.youssef@example.com', '0100000004',  'assets/imgs/profile/default.jpg' , '$2b$12$5ow3dPiWHOY3C92sDCBZVe1JrhPHI1uNCwLNkI8by2DDq3uObBBzW',2), -- password: mona321
('Mostafa', 'Nasser', 'musta@example.com', '0100000010', 'assets/imgs/profile/default.jpg' ,'$2b$12$uWUQEPDLYbnkoV064khC6Ov8n8jk7lweSnRUD.GHsZeJ6tg5GkbaG', 3); -- password: Mostafa1325.^_l

-- بيانات الأدمن
INSERT INTO Employee (first_name, last_name, email, phone, Epassword, role_id)
VALUES ('Mostafa', 'Nasser', 'musta@admin.com', '0100000010', '$2b$12$uWUQEPDLYbnkoV064khC6Ov8n8jk7lweSnRUD.GHsZeJ6tg5GkbaG', 1); 
-- password: Mostafa1325.^_l


-- بيانات الأدمن
INSERT INTO Employee (first_name, last_name, email, phone, Epassword, role_id)
VALUES ('Admin', 'test', 'test@admin.com', '0100000010', '$2b$12$EyUaOmuReRw4dZHR6n4byuhatUHbzQx6ZGoa14YfPQhUK5uEI.WaW', 1); 
-- password: Admintest12$



-- بيانات التصنيفات (Category)
INSERT INTO Category (Cicon,Caname) VALUES
('fas fa-drumstick-bite','Meats'),-- 1
('fas fa-fish','SeaFood'), -- 2
('fas fa-carrot','vegetarian'), -- 3
('fas fa-bread-slice','Bakery'), -- 4
('fas fa-cookie-bite','Sweets'), -- 5
('fas fa-mug-hot','Drinks'); -- 6


-- بيانات المنتجات (Product)

INSERT INTO Product (Pname, Pdescription, price, Last_price, image_url, category_id) VALUES
-- meats
('High quality Angus beef steak grilled with sautéed vegetables', 'A delicious blend of Mexican taco flavors in the form of a pizza, suitable for all family members with a delicious taste', 85, 15, 'assets/imgs/Category/meats/pizza.jpg', 1),
('Grilled steak', 'High quality Angus beef steak grilled with sautéed vegetables', 180, 350, 'assets/imgs/Category/meats/grilled_steak.jpg', 1),
('Grilled chicken and rice tray', 'Some rice topped with chicken pieces, lemon slices and pepper', 1000, 2000, 'assets/imgs/Category/meats/grilled_chicken.jpg', 1),
('Macaroni with bechamel and minced meat', 'Pasta with bechamel sauce and some mozzarella, and inside it are pieces of minced meat', 260, 400, 'assets/imgs/Category/meats/macaroni_with_bechamel.jpg', 1),
('Beef burger', 'Beef burger with some slices of onion, tomato, capsicum, and some cheddar and mozzarella sauces', 250, 350, 'assets/imgs/Category/meats/beef_burger.jpg', 1),
('Pasta Alfredo', 'Pasta with Alfredo sauce, fresh mushroom cream, and Parmesan cheese', 95, 180, 'assets/imgs/Category/meats/grilled_steak.jpg', 1),

-- sweets
('Blueberry Cheesecake', 'Classic cheesecake with fresh berry sauce', 65, 120, 'assets/imgs/Category/sweets/blueberry_cheesecake.jpg', 5),
('Vanilla ice cream', 'Belgian vanilla ice cream with caramel sauce', 50, 80, 'assets/imgs/Category/sweets/vanilla_ice_cream.jpg', 5),
('Biscuit and berry gateau', 'Biscuits with Chantilly cream and berry sauce', 150, 250, 'assets/imgs/Category/sweets/biscuit_and_berry_gateau.jpg', 5),
('Raspberry and chocolate gateau', 'Raspberry cake, Chantilly cream and chocolate sauce', 100, 150, 'assets/imgs/Category/sweets/raspberry_and_chocolate_gateau.jpg', 5),
('Strawberry donuts', 'Donuts with strawberry and white chocolate sauce', 60, 100, 'assets/imgs/Category/sweets/donuts.jpg', 5),
('Coconut cake', 'Vanilla and coconut cake', 55, 90, 'assets/imgs/Category/sweets/coconut_cake.jpg', 5),

-- vegetarian
('Greek authority', 'It contains cucumber, tomatoes, red onions, olives, feta cheese, and olive oil', 55, 70, 'assets/imgs/Category/vegetarian_food/greek_authority.jpg', 3),
('Caesar Salad', 'Romaine lettuce, croutons, Parmesan cheese, special Caesar dressing', 45, 80, 'assets/imgs/Category/vegetarian_food/caesar_salad.jpg', 3),

-- drinks
('Orange juice', 'Freshly squeezed orange juice rich in vitamin C', 35, 55, 'assets/imgs/Category/drinks/orange_juice.jpg', 6),
('Lemon juice', 'Lemon juice with mint', 30, 50, 'assets/imgs/Category/drinks/lemon_juice.jpg', 6),
('Strawberry juice', 'Fresh strawberry juice with milk', 45, 60, 'assets/imgs/Category/drinks/strawberry_juice.jpg', 6),
('Mango juice', 'Natural mango juice with no added sugar', 40, 70, 'assets/imgs/Category/drinks/mango_juice.jpg', 6),
('Peach juice', 'Peach juice served cold', 35, 55, 'assets/imgs/Category/drinks/peach_juice.jpg', 6),
('Guava juice', 'Guava juice with some ice and sugar', 30, 50, 'assets/imgs/Category/drinks/guava_juice.jpg', 6),


-- SeaFood
('Grilled Fish', 'Grilled Fish with a hint of salt and pepper', 100, 150, 'assets/imgs/Category/seafood/grilled_fish.png', 2),

-- Bakery
('Crowson', 'Crowson with choocholate and vanilla', 100, 150, 'assets/imgs/Category/Bakery/crowson.png', 4);


-- بيانات الحجز (TableBooking) 
INSERT INTO TableBooking (customer_id, table_number, booking_date, booking_time, number_of_guests, booking_status) VALUES
(1, 5, '2025-04-22', '18:00:00', 2, 'Completed'),
(2, 3, '2025-04-22', '20:00:00', 4, 'Cancelled'),
(3, 6, '2025-04-23', '17:30:00', 3, 'Completed'),
(4, 2, '2025-04-24', '19:00:00', 5, 'Reserved'),
(1, 1, '2025-04-25', '21:00:00', 2, 'Cancelled');



-- عناصر العربة (CartItem)
INSERT INTO CartItem (customer_id, product_id, quantity) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 3, 1),
(4, 4, 3);


INSERT INTO Discount 
(discount_code, discount_type, discount_value, discount_percentage, Dstart_date, Dend_date, minimum_order_amount, maximum_discount, Ddescription, usage_limit, usage_per_user, Dstatus, role_id)
VALUES
('SPRING20'  , 'percentage', NULL , 20.00, '2025-04-20 00:00:00', '2025-07-20 23:59:59', 100.00, 130, '20% Discount on orders over 100 EGP', 500, 1, 'active', 2),
('NEWYEAR50' , 'fixed'    , 40.00, NULL , '2025-04-09 00:00:00', '2025-12-31 23:59:59', 100.00, 120, 'Fixed Discount of 50EGP valid until 31 December', 100, 1, 'inactive', 2),
('DOC20'     , 'percentage', NULL , 30.00, '2025-04-20 00:00:00', '2025-08-20 23:59:59', 100.00, 120, '30% Discount for doctors on orders over 100 EGP', 500, 1, 'active', 4),
('ENG50'     , 'fixed'    , 50.00, NULL , '2025-05-01 00:00:00', '2025-08-01 23:59:59', 200.00, 250, '50 EGP fixed Discount for engineers', 150, 1, 'active', 5),
('DEV70'     , 'fixed'    , 30.00, NULL , '2025-05-01 00:00:00', '2025-09-01 23:59:59', 150.00, 200, '30 EGP fixed Discount for developers', 150, 1, 'active', 3),
('DEV80'     , 'percentage', NULL , 80.00, '2025-05-01 00:00:00', '2025-10-01 23:59:59', 300.00, 500.00, '80% Discount for developers', 1, 1, 'active', 3);



INSERT INTO Favorite (customer_id, product_id, added_at) VALUES
(1, 1, '2025-04-22 18:00:00'),
(2, 2, '2025-04-23 20:00:00'),
(3, 3, '2025-04-24 17:30:00'),
(4, 4, '2025-04-25 19:00:00'),
(5, 4, '2025-04-27 19:00:00');


CREATE TABLE IF NOT EXISTS TeamCreators (
    creator_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    role VARCHAR(100) DEFAULT 'IT Programmer',
    university VARCHAR(255) DEFAULT 'Fayoum International Technology University (FITU)',
    birth_date DATE NOT NULL,
    image_path VARCHAR(255) DEFAULT 'assets/imgs/aboutUs/default.jpg',
    linkedin_url VARCHAR(255),
    github_url VARCHAR(255),
    instagram_url VARCHAR(255)
);


INSERT INTO TeamCreators (creator_id, first_name, last_name, role, university, birth_date, image_path, linkedin_url, github_url, instagram_url) VALUES 
(1, 'Mohammed', 'Hosam', 'IT Programmer', 'Fayoum International Technology University (FITU)', '2003-05-16', 'assets/imgs/aboutUs/mo_hossam.jpg', NULL, NULL, NULL),
(2, 'Mostafa', 'Nasser', 'IT Programmer', 'Fayoum International Technology University (FITU)', '2005-05-16', 'assets/imgs/aboutUs/mostafa.jpg', NULL, NULL, NULL),
(3, 'Mohammed', 'Kamel', 'IT Programmer', 'Fayoum International Technology University (FITU)', '2003-05-16', 'assets/imgs/aboutUs/M.K.jpg', NULL, NULL, NULL),
(4, 'Yasmein', 'Elsayed','IT Programmer', 'Fayoum International Technology University (FITU)', '2005-05-16', 'assets/imgs/aboutUs/yasmein.jpg', NULL, NULL, NULL),
(5, 'Yara', 'Mohammed',  'IT Programmer', 'Fayoum International Technology University (FITU)', '2006-05-16', 'assets/imgs/aboutUs/yara.jpg', NULL, NULL, NULL),
(6, 'Nermeen', 'Shaaban','IT Programmer', 'Fayoum International Technology University (FITU)', '2004-05-16', 'assets/imgs/aboutUs/nermein.jpg', NULL, NULL, NULL),
(7, 'Maria', 'Emad',     'IT Programmer', 'Fayoum International Technology University (FITU)', '2004-05-16', 'assets/imgs/aboutUs/maria.jpg', NULL, NULL, NULL),
(8, 'Nada', 'AbdElazeem','IT Programmer', 'Fayoum International Technology University (FITU)', '2005-05-16', 'assets/imgs/aboutUs/nada.jpg', NULL, NULL, NULL),
(9, 'Esraa', 'Amer',     'IT Programmer', 'Fayoum International Technology University (FITU)', '2003-05-16', 'assets/imgs/aboutUs/esraa.jpg', NULL, NULL, NULL),
(10,'Mariam', 'Mohammed','IT Programmer', 'Fayoum International Technology University (FITU)', '2005-05-16', 'assets/imgs/aboutUs/mariam.jpg', NULL, NULL, NULL);



CREATE VIEW view_customers AS
SELECT 
    c.customer_id,
    c.first_name,
    c.last_name,
    c.email,
    c.phone,
    c.address_street,
    c.address_apt_suite,
    c.address_city,
    c.address_country,
    c.address_state_province,
    c.address_postal_code,
    
    CONCAT_WS(', ',
        c.address_street,
        c.address_apt_suite,
        CONCAT(c.address_city, ', ', c.address_state_province, ' ', c.address_postal_code),
        c.address_country
    ) AS full_address,
    
    c.Cpassword AS password,
    c.profile_picture,
    c.created_at,
    
    r.role_id,
    r.Rname
FROM 
    Customer c
JOIN 
    Roles r ON c.role_id = r.role_id;



-- -- View 2: Employees with role name (no password)
CREATE OR REPLACE VIEW view_employees AS
SELECT 
    e.employee_id,
    CONCAT(e.first_name, ' ', e.last_name) AS fullname,
    e.email,
    e.phone,
    r.Rname
FROM Employee AS e
JOIN Roles    AS r ON e.role_id = r.role_id;


create view view_roles AS 
SELECT 
    r.role_id,
    r.Rname
FROM Roles r;

CREATE OR REPLACE VIEW discount_management_view AS
SELECT 
    d.discount_id,
    d.discount_code,
    d.discount_type,
    d.discount_value,
    d.discount_percentage,
    d.Dstart_date,
    d.Dend_date,
    d.minimum_order_amount,
    d.maximum_discount,
    d.Ddescription,
    d.usage_limit,
    d.usage_per_user,
    d.Dstatus,
    d.role_id,
    d.created_at,
    r.Rname AS role_name,
    COALESCE(usage_stats.usage_count, 0) AS usage_count,
    CASE 
        WHEN d.Dend_date < NOW() THEN 'Expired'
        WHEN d.Dstart_date > NOW() THEN 'Scheduled'
        WHEN d.Dstatus = 'active' THEN 'Active'
        ELSE 'Inactive'
    END AS calculated_status
FROM Discount d
LEFT JOIN Roles r ON d.role_id = r.role_id
LEFT JOIN (
    SELECT 
        discount_id, 
        COUNT(*) AS usage_count
    FROM DiscountUsage 
    GROUP BY discount_id
) usage_stats ON d.discount_id = usage_stats.discount_id
ORDER BY d.created_at DESC;


-- Updated View 5: orders with Customer info and Discount details
CREATE OR REPLACE VIEW view_orders AS
SELECT 
    o.order_id,
    o.customer_id,
    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
    c.email,
    c.phone,
    o.total_amount,
    o.Ostatus,
    o.order_date,
    o.delivery_fee,
    o.tax_amount,
    -- Discount information
    o.discount_id,
    d.discount_code,
    d.discount_type,
    d.discount_value,
    d.discount_percentage,
    d.Ddescription AS discount_description,
    -- Calculate discount amount based on type
    CASE 
        WHEN d.discount_type = 'percentage' THEN 
            LEAST(
                (o.total_amount + COALESCE(o.delivery_fee, 0) + COALESCE(o.tax_amount, 0)) * (d.discount_percentage / 100),
                COALESCE(d.maximum_discount, 999999)
            )
        WHEN d.discount_type = 'fixed' THEN d.discount_value
        ELSE 0
    END AS discount_amount,
    -- Calculate subtotal before discount
    (o.total_amount + COALESCE(o.delivery_fee, 0) + COALESCE(o.tax_amount, 0)) AS subtotal_before_discount
FROM orders o
JOIN Customer c ON o.customer_id = c.customer_id
LEFT JOIN Discount d ON o.discount_id = d.discount_id;

-- Updated View 6: Order details with product info (unchanged but included for completeness)
CREATE OR REPLACE VIEW view_order_details AS
SELECT 
    od.order_id,
    od.product_id,
    p.Pname,
    p.image_url,
    od.quantity,
    od.price,
    (od.quantity * od.price) AS item_total
FROM OrderItems od
JOIN Product p ON od.product_id = p.product_id;

-- Additional helpful view: Complete order summary with all details
CREATE OR REPLACE VIEW view_complete_order_summary AS
SELECT 
    vo.order_id,
    vo.customer_id,
    vo.customer_name,
    vo.email,
    vo.phone,
    vo.order_date,
    vo.Ostatus,
    vo.subtotal_before_discount,
    vo.discount_code,
    vo.discount_type,
    vo.discount_amount,
    vo.delivery_fee,
    vo.tax_amount,
    vo.total_amount,
    -- Calculate items subtotal
    (SELECT SUM(vod.item_total) FROM view_order_details vod WHERE vod.order_id = vo.order_id) AS items_subtotal
FROM view_orders vo;


-- View 9: reviews with Customer and product name
-- Create view_reviews view
CREATE OR REPLACE VIEW view_reviews AS
SELECT 
    r.review_id,
    r.user_id,
    r.product_id,
    r.rating,
    r.comment,
    r.date,
    CONCAT(c.first_name, ' ', c.last_name) AS user_name,
    c.profile_picture AS user_image,
    p.Pname AS product_name,
    p.image_url AS product_image,
    p.category_id
FROM 
    reviews r
JOIN 
    Customer c ON r.user_id = c.customer_id
JOIN 
    Product p ON r.product_id = p.product_id
ORDER BY 
    r.date DESC;


-- Create view for product ratings summary
CREATE OR REPLACE VIEW view_product_ratings AS
SELECT 
    product_id,
    AVG(rating) AS average_rating,
    COUNT(*) AS review_count
FROM 
    reviews
GROUP BY 
    product_id;



-- عرض المنتجات مع التصنيف
CREATE VIEW view_products AS
SELECT 
    p.product_id,
    p.Pname,
    p.Pdescription,
    p.price,
    p.Last_price,
    p.image_url,
    c.Caname AS category_name
FROM Product p
LEFT JOIN Category c ON p.category_id = c.category_id;


CREATE view view_category as 
SELECT 
    c.category_id ,
    c.Cicon ,
    c.Caname 
from Category c;



CREATE VIEW view_bookings AS
SELECT 
    tb.booking_id,
    tb.customer_id,
    tb.table_number,
    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
    tb.booking_date,
    tb.booking_time,
    tb.number_of_guests,
    tb.booking_status
FROM 
    TableBooking tb
JOIN 
    Customer c ON tb.customer_id = c.customer_id;



CREATE OR REPLACE VIEW view_cart_items AS
SELECT 
    ci.product_id,
    ci.customer_id,
    p.Pname AS product_name,
    p.price,
    p.image_url,
    p.Pdescription,
    ci.quantity,
    (ci.quantity * p.price) AS total_price,
    ci.added_at
FROM CartItem ci
JOIN Product p ON ci.product_id = p.product_id;


CREATE VIEW view_discount AS
SELECT 
    d.discount_id AS ID,
    d.discount_code AS discount_name,  
    d.Ddescription AS discount_description,
    d.discount_percentage,
    d.Dstart_date AS start_date,
    d.Dend_date AS end_date
FROM Discount d;


CREATE VIEW view_favorites AS
SELECT 
    c.customer_id,
    c.first_name,
    c.last_name,
    p.product_id,
    p.Pname AS product_name,
    p.image_url,
    p.price,
    p.Last_price,
    p.Pdescription,
    cat.category_id,
    cat.Caname AS category_name,
    f.added_at
FROM Favorite f
JOIN Customer c ON f.customer_id = c.customer_id
JOIN product p ON f.product_id = p.product_id
JOIN Category cat ON p.category_id = cat.category_id;


-- إجمالي عدد الطلبات لكل عميل
CREATE VIEW view_customer_orders_summary AS
SELECT 
    c.customer_id,
    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
    COUNT(o.order_id) AS total_orders,
    SUM(o.total_amount) AS total_spent
FROM Customer c
LEFT JOIN orders o ON c.customer_id = o.customer_id
GROUP BY c.customer_id;

-- المنتجات الأعلى مبيعًا (Top Selling Products)
CREATE VIEW view_top_selling_products AS
SELECT 
    p.product_id,
    p.Pname,
    SUM(od.quantity) AS total_sold,
    SUM(od.price * od.quantity) AS total_revenue
FROM OrderItems od
JOIN Product p ON od.product_id = p.product_id
GROUP BY p.product_id
ORDER BY total_sold DESC;

-- الخصومات السارية الآن
CREATE VIEW view_active_discounts AS
SELECT 
    discount_id,
    discount_code,
    discount_type,
    discount_value,
    Dstart_date,
    Dend_date,
    Ddescription
FROM Discount
WHERE Dstatus = 'active'
  AND NOW() BETWEEN Dstart_date AND Dend_date;

-- أكثر العملاء إنفاقًا (Top Customers)
CREATE VIEW view_top_customers AS
SELECT 
    c.customer_id,
    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
    SUM(o.total_amount) AS total_spent
FROM Customer c
JOIN orders o ON c.customer_id = o.customer_id
GROUP BY c.customer_id
ORDER BY total_spent DESC;

-- أعلى تقييمات المنتجات (Products with Best Ratings)
CREATE VIEW view_best_rated_products AS
SELECT 
    p.product_id,
    p.Pname,
    AVG(r.rating) AS average_rating,
    COUNT(r.review_id) AS total_reviews
FROM Product p
JOIN reviews r ON p.product_id = r.product_id
GROUP BY p.product_id
HAVING total_reviews >= 3 -- فقط المنتجات اللي عندها 3 تقييمات أو أكثر
ORDER BY average_rating DESC;

-- ملخص المبيعات اليومية
CREATE VIEW view_daily_sales_summary AS
SELECT 
    DATE(order_date) AS sale_date,
    COUNT(order_id) AS total_orders,
    SUM(total_amount) AS total_sales
FROM orders
GROUP BY DATE(order_date)
ORDER BY sale_date DESC;

-- ملخص المبيعات الشهرية
CREATE VIEW view_monthly_sales_summary AS
SELECT 
    DATE_FORMAT(order_date, '%Y-%m') AS sale_month,
    COUNT(order_id) AS total_orders,
    SUM(total_amount) AS total_sales
FROM orders
GROUP BY sale_month
ORDER BY sale_month DESC;

-- Corrected View to match your DiscountUsage table structure
CREATE OR REPLACE VIEW View_DiscountUsageSummary AS
SELECT
    d.discount_id,
    d.discount_code,
    d.discount_type,
    d.discount_value,
    d.discount_percentage,
    d.Dstart_date,
    d.Dend_date,
    d.minimum_order_amount,
    d.maximum_discount,
    d.Ddescription,
    d.usage_limit,
    d.usage_per_user,
    d.Dstatus AS original_status,
    CASE
        WHEN NOW() BETWEEN d.Dstart_date AND d.Dend_date AND d.Dstatus = 'active' THEN 'active'
        ELSE 'inactive'
    END AS dynamic_status,
    d.role_id,
    d.created_at,
    COUNT(du.customer_id) AS total_usage_count,
    COUNT(DISTINCT du.customer_id) AS unique_users_count,
    CASE 
        WHEN d.usage_limit > 0 AND COUNT(du.customer_id) >= d.usage_limit THEN 'limit_reached'
        WHEN NOW() > d.Dend_date THEN 'expired'
        WHEN NOW() < d.Dstart_date THEN 'not_started'
        WHEN d.Dstatus = 'inactive' THEN 'disabled'
        ELSE 'available'
    END AS availability_status
FROM Discount d
LEFT JOIN DiscountUsage du ON d.discount_id = du.discount_id
GROUP BY 
    d.discount_id, d.discount_code, d.discount_type, d.discount_value, 
    d.discount_percentage, d.Dstart_date, d.Dend_date, d.minimum_order_amount,
    d.maximum_discount, d.Ddescription, d.usage_limit, d.usage_per_user,
    d.Dstatus, d.role_id, d.created_at;

-- Additional view for customer-specific discount usage
CREATE OR REPLACE VIEW View_CustomerDiscountUsage AS
SELECT
    du.customer_id,
    du.discount_id,
    d.discount_code,
    COUNT(*) AS customer_usage_count,
    d.usage_per_user,
    CASE 
        WHEN COUNT(*) >= d.usage_per_user THEN 'limit_reached'
        ELSE 'available'
    END AS customer_availability,
    MAX(du.usage_date) AS last_used_date,
    MIN(du.usage_date) AS first_used_date
FROM DiscountUsage du
JOIN Discount d ON du.discount_id = d.discount_id
GROUP BY du.customer_id, du.discount_id, d.discount_code, d.usage_per_user;

-- -- View for available discounts for a specific customer role
-- CREATE OR REPLACE VIEW View_AvailableDiscounts AS
-- SELECT
--     d.discount_id,
--     d.discount_code,
--     d.discount_type,
--     d.discount_value,
--     d.discount_percentage,
--     d.Dstart_date,
--     d.Dend_date,
--     d.minimum_order_amount,
--     d.maximum_discount,
--     d.Ddescription,
--     d.role_id,
--     COUNT(du.customer_id) AS current_usage_count,
--     d.usage_limit,
--     CASE 
--         WHEN d.usage_limit > 0 THEN (d.usage_limit - COUNT(du.customer_id))
--         ELSE NULL 
--     END AS remaining_uses
-- FROM Discount d
-- LEFT JOIN DiscountUsage du ON d.discount_id = du.discount_id
-- WHERE 
--     d.Dstatus = 'active'
--     AND NOW() BETWEEN d.Dstart_date AND d.Dend_date
--     AND (d.usage_limit = 0 OR COUNT(du.customer_id) < d.usage_limit)
-- GROUP BY 
--     d.discount_id, d.discount_code, d.discount_type, d.discount_value,
--     d.discount_percentage, d.Dstart_date, d.Dend_date, d.minimum_order_amount,
--     d.maximum_discount, d.Ddescription, d.role_id, d.usage_limit;


-- Cart Summary View for Checkout (without Cart table)
CREATE OR REPLACE VIEW view_cart_summary AS
SELECT 
    ci.customer_id,
    p.product_id,
    p.Pname AS product_name,
    p.price,
    p.image_url,
    p.Pdescription,
    ci.quantity,
    (p.price * ci.quantity) AS item_total,
    SUM(p.price * ci.quantity) OVER (PARTITION BY ci.customer_id) AS cart_total,
    COUNT(*) OVER (PARTITION BY ci.customer_id) AS total_items_count,
    SUM(ci.quantity) OVER (PARTITION BY ci.customer_id) AS total_quantity,
    ci.added_at
FROM CartItem ci
JOIN Product p ON ci.product_id = p.product_id
JOIN Customer c ON ci.customer_id = c.customer_id;

-- Alternative: Simplified version without customer join if not needed
CREATE OR REPLACE VIEW view_cart_summary_simple AS
SELECT 
    ci.customer_id,
    p.product_id,
    p.Pname AS product_name,
    p.price,
    p.image_url,
    ci.quantity,
    (p.price * ci.quantity) AS item_total,
    SUM(p.price * ci.quantity) OVER (PARTITION BY ci.customer_id) AS cart_total,
    COUNT(*) OVER (PARTITION BY ci.customer_id) AS total_items_count,
    SUM(ci.quantity) OVER (PARTITION BY ci.customer_id) AS total_quantity
FROM CartItem ci
JOIN Product p ON ci.product_id = p.product_id;


-- Create view for team creators with age calculation
CREATE OR REPLACE VIEW creators AS
SELECT
    creator_id,
    first_name,
    last_name,
    role,
    university,
    TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) AS age,
    image_path,
    linkedin_url,
    github_url,
    instagram_url
FROM TeamCreators;



-- ✅ Procedure 1: RegisterCustomer
DELIMITER $$
CREATE PROCEDURE RegisterCustomer (
    IN p_first_name VARCHAR(100),
    IN p_last_name VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_phone VARCHAR(20),
    IN p_Cpassword VARCHAR(255)
)
BEGIN
    INSERT INTO Customer (first_name, last_name, email, phone, Cpassword)
    VALUES (p_first_name, p_last_name, p_email, p_phone, p_Cpassword);

    -- ✅ Return the new customer_id
    SELECT LAST_INSERT_ID() AS customer_id;
END$$
DELIMITER ;




DELIMITER $$
CREATE PROCEDURE sign_in_employee (
    IN p_email VARCHAR(100),
    OUT p_user_type ENUM('Employee'),
    OUT p_user_id INT,
    OUT p_first_name VARCHAR(100),
    OUT p_last_name VARCHAR(100),
    OUT p_role_id INT,
    OUT p_role_name VARCHAR(50),
    OUT p_message VARCHAR(255),
    OUT p_stored_password VARCHAR(255)
)
BEGIN
    DECLARE v_found INT DEFAULT 0;
    
    -- التحقق من وجود المستخدم بالبريد الإلكتروني فقط
    SELECT 1 INTO v_found
    FROM Employee
    WHERE email = p_email
    LIMIT 1;
    
    IF v_found = 1 THEN
        -- إرجاع بيانات المستخدم وكلمة المرور المخزنة
        SELECT 
            'Employee' AS user_type,
            e.employee_id AS user_id,
            e.first_name,
            e.last_name,
            e.role_id,
            r.Rname AS role_name,
            e.Epassword AS stored_password
        INTO 
            p_user_type, p_user_id, p_first_name, p_last_name, p_role_id, p_role_name, p_stored_password
        FROM 
            Employee e
        JOIN 
            Employee_Roles r ON e.role_id = r.role_id
        WHERE 
            e.email = p_email
        LIMIT 1;
        
        SET p_message = 'Sign-in successful as Employee.';
    ELSE
        SET p_message = 'Invalid email or password';
    END IF;
END$$
DELIMITER ;


DELIMITER //

-- Procedure to increment cart item quantity
CREATE PROCEDURE sp_increment_cart_item(
    IN p_product_id INT,
    IN p_customer_id INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    UPDATE CartItem 
    SET quantity = quantity + 1 
    WHERE product_id = p_product_id AND customer_id = p_customer_id;
    
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cart item not found';
    END IF;
    
    COMMIT;
END //

-- Procedure to decrement cart item quantity
CREATE PROCEDURE sp_decrement_cart_item(
    IN p_product_id INT,
    IN p_customer_id INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    UPDATE CartItem 
    SET quantity = GREATEST(quantity - 1, 1) 
    WHERE product_id = p_product_id AND customer_id = p_customer_id;
    
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cart item not found';
    END IF;
    
    COMMIT;
END //

-- Procedure to delete cart item
CREATE PROCEDURE sp_delete_cart_item(
    IN p_product_id INT,
    IN p_customer_id INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    DELETE FROM CartItem 
    WHERE product_id = p_product_id AND customer_id = p_customer_id;
    
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cart item not found';
    END IF;
    
    COMMIT;
END //

-- Procedure to update cart item quantity
CREATE PROCEDURE sp_update_cart_item(
    IN p_quantity INT,
    IN p_product_id INT,
    IN p_customer_id INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    IF p_quantity <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Quantity must be greater than 0';
    END IF;
    
    UPDATE CartItem 
    SET quantity = p_quantity 
    WHERE product_id = p_product_id AND customer_id = p_customer_id;
    
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cart item not found';
    END IF;
    
    COMMIT;
END //

-- Procedure to get cart items for a customer
CREATE PROCEDURE sp_get_cart_items(
    IN p_customer_id INT
)
BEGIN
    SELECT product_id, image_url, product_name, quantity, price, total_price 
    FROM view_cart_items 
    WHERE customer_id = p_customer_id;
END //

DELIMITER ;



DELIMITER $$

CREATE PROCEDURE GetCustomerDetails (
    IN p_customer_id INT
)
BEGIN
    SELECT * FROM view_customers
    WHERE customer_id = p_customer_id;
END$$

DELIMITER ;


-- AddToFavorites 
DELIMITER $$
CREATE PROCEDURE AddFavorites (
    IN p_customer_id INT, 
    IN p_product_id INT
)
BEGIN
    -- استخدام ألياس 'f' للجدول 'Favorite' لتفادي التداخل مع المتغيرات
    IF EXISTS (
        SELECT 1 
        FROM Favorite f 
        WHERE f.customer_id = p_customer_id 
        AND f.product_id = p_product_id
    ) THEN
        -- إذا كان المنتج موجودًا، قم بإزالته
        DELETE FROM Favorite 
        WHERE customer_id = p_customer_id 
        AND product_id = p_product_id;
        SELECT 'Removed successfully' AS status;
    ELSE
        -- إذا لم يكن موجودًا، أضفه
        INSERT INTO Favorite (customer_id, product_id) 
        VALUES (p_customer_id, p_product_id);
        SELECT 'Added successfully' AS status;
    END IF;
END$$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetCustomerFavorites(
    IN p_customer_id INT
)
BEGIN
    -- استخدام الـ View لعرض البيانات المرتبطة بالعميل
    SELECT * 
    FROM view_favorites 
    WHERE customer_id = p_customer_id;
END $$
DELIMITER ;




-- ==================================================
-- 2. STORED PROCEDURE TO ADD DISCOUNT
-- ==================================================
DELIMITER $$

CREATE PROCEDURE AddDiscount(
    IN p_discount_code VARCHAR(50),
    IN p_discount_type ENUM('percentage', 'fixed'),
    IN p_discount_value DECIMAL(10, 2),
    IN p_discount_percentage DECIMAL(5, 2),
    IN p_start_date DATETIME,
    IN p_end_date DATETIME,
    IN p_minimum_order_amount DECIMAL(10, 2),
    IN p_maximum_discount DECIMAL(10, 2),
    IN p_description TEXT,
    IN p_usage_limit INT,
    IN p_usage_per_user INT,
    IN p_status ENUM('active', 'inactive'),
    IN p_role_id INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    -- Validate input parameters
    IF p_discount_code IS NULL OR p_discount_code = '' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Discount code cannot be empty';
    END IF;
    
    IF p_start_date >= p_end_date THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Start date must be before end date';
    END IF;
    
    IF p_discount_type = 'percentage' AND (p_discount_percentage IS NULL OR p_discount_percentage < 0 OR p_discount_percentage > 100) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid percentage value. Must be between 0 and 100';
    END IF;
    
    IF p_discount_type = 'fixed' AND (p_discount_value IS NULL OR p_discount_value < 0) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid fixed discount value. Must be greater than 0';
    END IF;
    
    -- Check if discount code already exists
    IF EXISTS (SELECT 1 FROM Discount WHERE discount_code = p_discount_code) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Discount code already exists';
    END IF;
    
    -- Set default values
    SET p_minimum_order_amount = COALESCE(p_minimum_order_amount, 0.00);
    SET p_usage_limit = COALESCE(p_usage_limit, 1);
    SET p_usage_per_user = COALESCE(p_usage_per_user, 1);
    
    -- Insert the discount
    INSERT INTO Discount (
        discount_code,
        discount_type,
        discount_value,
        discount_percentage,
        Dstart_date,
        Dend_date,
        minimum_order_amount,
        maximum_discount,
        Ddescription,
        usage_limit,
        usage_per_user,
        Dstatus,
        role_id
    ) VALUES (
        p_discount_code,
        p_discount_type,
        CASE WHEN p_discount_type = 'fixed' THEN p_discount_value ELSE NULL END,
        CASE WHEN p_discount_type = 'percentage' THEN p_discount_percentage ELSE NULL END,
        p_start_date,
        p_end_date,
        p_minimum_order_amount,
        p_maximum_discount,
        p_description,
        p_usage_limit,
        p_usage_per_user,
        p_status,
        CASE WHEN p_role_id = 0 OR p_role_id = '' THEN NULL ELSE p_role_id END
    );
    
    COMMIT;
    
    -- Return the new discount ID
    SELECT LAST_INSERT_ID() as discount_id, 'Discount added successfully' as message;
    
END$$

-- ==================================================
-- 3. STORED PROCEDURE TO EDIT DISCOUNT
-- ==================================================

CREATE PROCEDURE EditDiscount(
    IN p_discount_id INT,
    IN p_discount_code VARCHAR(50),
    IN p_discount_type ENUM('percentage', 'fixed'),
    IN p_discount_value DECIMAL(10, 2),
    IN p_discount_percentage DECIMAL(5, 2),
    IN p_start_date DATETIME,
    IN p_end_date DATETIME,
    IN p_minimum_order_amount DECIMAL(10, 2),
    IN p_maximum_discount DECIMAL(10, 2),
    IN p_description TEXT,
    IN p_usage_limit INT,
    IN p_usage_per_user INT,
    IN p_status ENUM('active', 'inactive'),
    IN p_role_id INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    -- Check if discount exists
    IF NOT EXISTS (SELECT 1 FROM Discount WHERE discount_id = p_discount_id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Discount not found';
    END IF;
    
    -- Validate input parameters
    IF p_discount_code IS NULL OR p_discount_code = '' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Discount code cannot be empty';
    END IF;
    
    IF p_start_date >= p_end_date THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Start date must be before end date';
    END IF;
    
    IF p_discount_type = 'percentage' AND (p_discount_percentage IS NULL OR p_discount_percentage < 0 OR p_discount_percentage > 100) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid percentage value. Must be between 0 and 100';
    END IF;
    
    IF p_discount_type = 'fixed' AND (p_discount_value IS NULL OR p_discount_value < 0) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid fixed discount value. Must be greater than 0';
    END IF;
    
    -- Check if discount code already exists (excluding current discount)
    IF EXISTS (SELECT 1 FROM Discount WHERE discount_code = p_discount_code AND discount_id != p_discount_id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Discount code already exists';
    END IF;
    
    -- Set default values
    SET p_minimum_order_amount = COALESCE(p_minimum_order_amount, 0.00);
    SET p_usage_limit = COALESCE(p_usage_limit, 1);
    SET p_usage_per_user = COALESCE(p_usage_per_user, 1);
    
    -- Update the discount
    UPDATE Discount SET
        discount_code = p_discount_code,
        discount_type = p_discount_type,
        discount_value = CASE WHEN p_discount_type = 'fixed' THEN p_discount_value ELSE NULL END,
        discount_percentage = CASE WHEN p_discount_type = 'percentage' THEN p_discount_percentage ELSE NULL END,
        Dstart_date = p_start_date,
        Dend_date = p_end_date,
        minimum_order_amount = p_minimum_order_amount,
        maximum_discount = p_maximum_discount,
        Ddescription = p_description,
        usage_limit = p_usage_limit,
        usage_per_user = p_usage_per_user,
        Dstatus = p_status,
        role_id = CASE WHEN p_role_id = 0 OR p_role_id = '' THEN NULL ELSE p_role_id END
    WHERE discount_id = p_discount_id;
    
    COMMIT;
    
    SELECT 'Discount updated successfully' as message, ROW_COUNT() as affected_rows;
    
END$$

-- ==================================================
-- 4. STORED PROCEDURE TO DELETE DISCOUNT
-- ==================================================

CREATE PROCEDURE DeleteDiscount(
    IN p_discount_id INT
)
BEGIN
    DECLARE v_usage_count INT DEFAULT 0;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    -- Check if discount exists
    IF NOT EXISTS (SELECT 1 FROM Discount WHERE discount_id = p_discount_id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Discount not found';
    END IF;
    
    -- Check if discount has been used
    SELECT COUNT(*) INTO v_usage_count 
    FROM DiscountUsage 
    WHERE discount_id = p_discount_id;
    
    -- If discount has been used, we might want to keep it for historical purposes
    -- You can modify this logic based on your business requirements
    IF v_usage_count > 0 THEN
        -- Option 1: Soft delete by setting status to inactive
        UPDATE Discount 
        SET Dstatus = 'inactive', 
            Ddescription = CONCAT(COALESCE(Ddescription, ''), ' [DELETED - Had ', v_usage_count, ' usage(s)]')
        WHERE discount_id = p_discount_id;
        
        SELECT 'Discount deactivated (had usage history)' as message, v_usage_count as usage_count;
    ELSE
        -- Option 2: Hard delete if no usage history
        DELETE FROM Discount WHERE discount_id = p_discount_id;
        
        SELECT 'Discount deleted successfully' as message, 0 as usage_count;
    END IF;
    
    COMMIT;
    
END$$

DELIMITER ;


DELIMITER $$

CREATE PROCEDURE GetCustomerPassword (
    IN p_customer_id INT
)
BEGIN
    -- إرجاع كلمة المرور بناءً على معرف العميل
    SELECT Cpassword 
    FROM Customer
    WHERE customer_id = p_customer_id;
END$$

DELIMITER ;


DELIMITER $$
CREATE PROCEDURE LoginCustomer (
    IN p_email VARCHAR(100)
)
BEGIN
    SELECT customer_id, first_name, Cpassword
    FROM Customer
    WHERE email = p_email;
END$$
DELIMITER ;


DELIMITER $$

CREATE PROCEDURE ChangePassword(
    IN p_customer_id INT,
    IN p_hashed_password VARCHAR(255) -- This should be already BCrypt-hashed from PHP
)
BEGIN
    -- Update the password with the already-hashed value
    UPDATE Customer
    SET Cpassword = p_hashed_password
    WHERE customer_id = p_customer_id;
    
    -- Return success message
    SELECT 'Password changed successfully' AS message;
END$$

DELIMITER ;



DELIMITER $$
CREATE PROCEDURE UpdateProfilePicture (
    IN p_customer_id INT,
    IN p_image_path VARCHAR(255)
)
BEGIN
    -- تحديث مسار الصورة
    UPDATE Customer
    SET profile_picture = p_image_path
    WHERE customer_id = p_customer_id;
    
    -- إرجاع رسالة نجاح
    SELECT 'Profile picture updated successfully' AS message;
END$$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE `UpdatePersonalInfo`(IN `p_customer_id` INT, IN `p_first_name` VARCHAR(100), IN `p_last_name` VARCHAR(100), IN `p_email` VARCHAR(100), IN `p_phone` VARCHAR(20))
BEGIN
    -- التحقق من وجود المستخدم
    DECLARE user_exists INT;
    
    SELECT COUNT(*) INTO user_exists
    FROM Customer 
    WHERE customer_id = p_customer_id;
    
    IF user_exists = 0 THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'User not found';
    ELSE
        -- تحديث معلومات المستخدم
        UPDATE Customer
        SET 
            first_name = p_first_name,
            last_name = p_last_name,
            email = p_email,
            phone = p_phone
        WHERE customer_id = p_customer_id;
        
        -- إرجاع رسالة نجاح
        SELECT 'Personal information updated successfully' AS message;
    END IF;
END$$
DELIMITER ;


-- ✅ Procedure 2: PlaceOrder
DELIMITER $$
CREATE PROCEDURE PlaceOrder (
    IN p_customer_id INT,
    IN p_total_amount DECIMAL(10,2),
    IN p_Ostatus VARCHAR(50)
)
BEGIN
    INSERT INTO orders (customer_id, total_amount, Ostatus)
    VALUES (p_customer_id, p_total_amount, p_Ostatus);
END$$
DELIMITER ;

-- ✅ Procedure 3: BookTable (Simple Version)
DELIMITER $$
CREATE PROCEDURE BookTable (
    IN p_customer_id INT,
    IN p_table_number INT,
    IN p_date DATE,
    IN p_time TIME,
    IN p_guest_count INT
)
BEGIN
    INSERT INTO TableBooking (customer_id, table_number, booking_date, booking_time, number_of_guests)
    VALUES (p_customer_id, p_table_number, p_date, p_time, p_guest_count);
END$$
DELIMITER ;



DELIMITER $$

-- Add product to cart (simplified without Cart table)
CREATE PROCEDURE AddProductToCart (
    IN p_customer_id INT,
    IN p_product_id INT,
    IN p_quantity INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    -- Validate inputs
    IF p_quantity <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Quantity must be greater than 0';
    END IF;
    
    -- Add product or update quantity if already exists
    INSERT INTO CartItem (customer_id, product_id, quantity, added_at)
    VALUES (p_customer_id, p_product_id, p_quantity, NOW())
    ON DUPLICATE KEY UPDATE 
        quantity = quantity + p_quantity,
        added_at = NOW();
    
    COMMIT;
END$$

DELIMITER ;

DELIMITER //

-- Update cart item quantity (simplified)
CREATE PROCEDURE UpdateCartItemQuantity(
    IN p_customer_id INT,
    IN p_product_id INT,
    IN p_quantity INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    -- Validate inputs
    IF p_quantity <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Quantity must be greater than 0';
    END IF;
    
    UPDATE CartItem
    SET quantity = p_quantity
    WHERE customer_id = p_customer_id AND product_id = p_product_id;
    
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cart item not found';
    END IF;
    
    COMMIT;
END //

DELIMITER ;

DELIMITER //

-- Remove cart item (simplified)
CREATE PROCEDURE RemoveCartItem(
    IN p_customer_id INT,
    IN p_product_id INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    DELETE FROM CartItem
    WHERE customer_id = p_customer_id AND product_id = p_product_id;
    
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cart item not found';
    END IF;
    
    COMMIT;
END //

DELIMITER ;

DELIMITER //

-- Clear entire cart for customer
CREATE PROCEDURE ClearCart(
    IN p_customer_id INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    DELETE FROM CartItem WHERE customer_id = p_customer_id;
    
    COMMIT;
END //

DELIMITER ;

DELIMITER //

-- Get cart summary (total items and total price)
CREATE PROCEDURE GetCartSummary(
    IN p_customer_id INT,
    OUT p_total_items INT,
    OUT p_total_price DECIMAL(10,2)
)
BEGIN
    SELECT 
        COALESCE(SUM(quantity), 0),
        COALESCE(SUM(quantity * price), 0.00)
    INTO p_total_items, p_total_price
    FROM view_cart_items 
    WHERE customer_id = p_customer_id;
END //

DELIMITER ;


-- ✅ Procedure 5: CreateInvoice
DELIMITER $$
CREATE PROCEDURE CreateInvoice (
    IN p_order_id INT,
    IN p_total_amount DECIMAL(10,2),
    IN p_payment_method VARCHAR(50)
)
BEGIN
    INSERT INTO Invoice (order_id, total_amount, payment_method, invoice_date)
    VALUES (p_order_id, p_total_amount, p_payment_method, NOW());
END$$
DELIMITER ;

-- ✅ Procedure 8: UpdateOrderStatus
DELIMITER $$
CREATE PROCEDURE UpdateOrderStatus(
    IN p_order_id INT,
    IN p_new_status VARCHAR(50)
)
BEGIN
    UPDATE orders
    SET Ostatus = p_new_status
    WHERE order_id = p_order_id;
END$$
DELIMITER ;


-- ✅ Procedure 10: SearchProducts
DELIMITER $$
CREATE PROCEDURE SearchProducts (IN p_keyword VARCHAR(100))
BEGIN
    SELECT p.product_id,p.Pname,p.price,p.Last_price,p.image_url,p.category_id,c.Caname  as category_name
    FROM Product p
    JOIN Category c ON p.category_id = c.category_id
    WHERE p.Pname LIKE CONCAT('%', p_keyword, '%')
    OR c.Caname LIKE CONCAT('%', p_keyword, '%');
END$$
DELIMITER ;

-- ✅ Procedure 11: GetCustomerOrders
DELIMITER $$
CREATE PROCEDURE GetCustomerOrders(
    IN p_customer_id INT
)
BEGIN
    SELECT o.order_id, o.order_date, o.Ostatus, i.total_amount
    FROM orders o
    LEFT JOIN Invoice i ON o.order_id = i.order_id
    WHERE o.customer_id = p_customer_id
    ORDER BY o.order_date DESC;
END$$
DELIMITER ;

-- ✅ Procedure 12: GetOrderDetails
DELIMITER $$
CREATE PROCEDURE GetOrderDetails(
    IN p_order_id INT
)
BEGIN
    SELECT d.product_id, p.Pname, d.quantity, d.price, (d.quantity * d.price) AS total
    FROM OrderItems d
    JOIN Product p ON d.product_id = p.product_id
    WHERE d.order_id = p_order_id;
END$$
DELIMITER ;

-- ✅ Procedure 13: GetCartItems
DELIMITER $$
CREATE PROCEDURE GetCartItems(
    IN p_customer_id INT
)
BEGIN
    SELECT ci.cart_item_id, p.Pname, ci.quantity, p.price, (ci.quantity * p.price) AS total
    FROM CartItem ci
    JOIN Cart c ON ci.cart_id = c.cart_id
    JOIN Product p ON ci.product_id = p.product_id
    WHERE c.customer_id = p_customer_id;
END$$
DELIMITER ;

--  insert Discount code

DELIMITER $$

CREATE PROCEDURE InsertDiscountCode(
    IN p_discount_code VARCHAR(50),
    IN p_discount_type ENUM('percentage', 'fixed'),
    IN p_discount_value DECIMAL(10, 2),
    IN p_discount_percentage DECIMAL(5, 2),
    IN p_Dstart_date DATETIME,
    IN p_Dend_date DATETIME,
    IN p_minimum_order_amount DECIMAL(10, 2),
    IN p_Ddescription TEXT,
    IN p_usage_limit INT,
    IN p_Dstatus ENUM('active', 'inactive'),
    IN p_eligible_roles VARCHAR(255)
)
BEGIN
    INSERT INTO Discount (
        discount_code, discount_type, discount_value, discount_percentage, 
        Dstart_date, Dend_date, minimum_order_amount, Ddescription, 
        usage_limit, Dstatus, eligible_roles
    ) VALUES (
        p_discount_code, p_discount_type, p_discount_value, p_discount_percentage, 
        p_Dstart_date, p_Dend_date, p_minimum_order_amount, p_Ddescription, 
        p_usage_limit, p_Dstatus, p_eligible_roles
    );
END $$

DELIMITER ;


DELIMITER $$

CREATE PROCEDURE InsertDiscountUsage(
    IN p_discount_id INT,
    IN p_customer_id INT
)
BEGIN
    INSERT INTO DiscountUsage (discount_id, customer_id) 
    VALUES (p_discount_id, p_customer_id);
END $$

DELIMITER ;


DELIMITER $$
CREATE PROCEDURE `ApplyDiscount`(IN `p_customer_id` INT, IN `p_discount_code` VARCHAR(50), IN `p_cart_total` DECIMAL(10,2), IN `p_validate_only` BOOLEAN)
BEGIN
    -- Discount variables
    DECLARE v_discount_id INT DEFAULT NULL;
    DECLARE v_discount_type VARCHAR(20);
    DECLARE v_discount_percentage DECIMAL(5,2);
    DECLARE v_discount_value DECIMAL(10,2);
    DECLARE v_minimum_order DECIMAL(10,2);
    DECLARE v_max_discount DECIMAL(10,2);
    DECLARE v_usage_limit INT;
    DECLARE v_usage_per_user INT;
    DECLARE v_role_id INT;

    -- Usage tracking
    DECLARE v_usage_count INT DEFAULT 0;
    DECLARE v_user_usage_count INT DEFAULT 0;

    -- Customer info
    DECLARE v_customer_role_id INT;

    -- Validation flag
    DECLARE v_valid BOOLEAN DEFAULT FALSE;

    -- Output variables
    DECLARE p_discount_id INT;
    DECLARE p_discount_amount DECIMAL(10,2) DEFAULT 0.00;
    DECLARE p_discount_type VARCHAR(20);
    DECLARE p_discount_percentage DECIMAL(5,2);
    DECLARE p_discount_value DECIMAL(10,2);
    DECLARE p_minimum_order DECIMAL(10,2);
    DECLARE p_maximum_discount DECIMAL(10,2);
    DECLARE p_message VARCHAR(255);

    -- Initialize outputs
    SET p_discount_id = NULL;
    SET p_discount_amount = 0.00;
    SET p_discount_type = NULL;
    SET p_discount_percentage = NULL;
    SET p_discount_value = NULL;
    SET p_minimum_order = NULL;
    SET p_maximum_discount = NULL;
    SET p_message = 'Invalid discount code';

    IF p_cart_total IS NULL OR p_cart_total <= 0 THEN
        SET p_message = 'Cart total is invalid';
    ELSE
        -- Get discount details
        SELECT 
            discount_id, discount_type, discount_percentage, discount_value,
            minimum_order_amount, maximum_discount, usage_limit, usage_per_user, role_id
        INTO 
            v_discount_id, v_discount_type, v_discount_percentage, v_discount_value,
            v_minimum_order, v_max_discount, v_usage_limit, v_usage_per_user, v_role_id
        FROM Discount
        WHERE discount_code = p_discount_code
          AND Dstatus = 'active'
          AND NOW() BETWEEN Dstart_date AND Dend_date;

        IF v_discount_id IS NOT NULL THEN
            IF p_cart_total >= v_minimum_order THEN
                -- Role eligibility check
                IF v_role_id IS NULL THEN
                    SET v_valid = TRUE; -- Unrestricted
                ELSEIF v_role_id = 2 THEN
                    SET v_valid = TRUE; -- All roles can use role 2 discounts
                ELSE
                    -- Get customer role
                    SELECT role_id INTO v_customer_role_id
                    FROM Customer
                    WHERE customer_id = p_customer_id;

                    IF v_customer_role_id = v_role_id THEN
                        SET v_valid = TRUE; -- Matched role
                    ELSE
                        SET p_message = 'Discount not applicable for your account type';
                    END IF;
                END IF;

                -- Usage limits
                IF v_valid THEN
                    SELECT COUNT(*) INTO v_usage_count
                    FROM DiscountUsage
                    WHERE discount_id = v_discount_id;

                    SELECT COUNT(*) INTO v_user_usage_count
                    FROM DiscountUsage
                    WHERE discount_id = v_discount_id AND customer_id = p_customer_id;

                    IF v_usage_limit > 0 AND v_usage_count >= v_usage_limit THEN
                        SET v_valid = FALSE;
                        SET p_message = 'Discount usage limit exceeded';
                    ELSEIF v_usage_per_user > 0 AND v_user_usage_count >= v_usage_per_user THEN
                        SET v_valid = FALSE;
                        SET p_message = 'You have reached the usage limit for this discount';
                    END IF;
                END IF;
            ELSE
                SET p_message = CONCAT('Minimum order amount required: $', v_minimum_order);
            END IF;
        ELSE
            SET p_message = 'Invalid or expired discount code';
        END IF;

        -- Calculate discount if valid
        IF v_valid THEN
            IF v_discount_type = 'percentage' THEN
                SET p_discount_amount = p_cart_total * (v_discount_percentage / 100);
                IF v_max_discount IS NOT NULL AND p_discount_amount > v_max_discount THEN
                    SET p_discount_amount = v_max_discount;
                END IF;
            ELSE
                SET p_discount_amount = v_discount_value;
                IF p_discount_amount > p_cart_total THEN
                    SET p_discount_amount = p_cart_total;
                END IF;
            END IF;

            -- Record usage if p_validate_only is TRUE
            IF p_validate_only THEN
                INSERT INTO DiscountUsage (customer_id, discount_id, usage_date)
                VALUES (p_customer_id, v_discount_id, NOW());
            END IF;

            -- Set all output variables
            SET p_discount_id = v_discount_id;
            SET p_discount_type = v_discount_type;
            SET p_discount_percentage = v_discount_percentage;
            SET p_discount_value = v_discount_value;
            SET p_minimum_order = v_minimum_order;
            SET p_maximum_discount = v_max_discount;
            SET p_message = 'Discount applied successfully';
        END IF;
    END IF;

    -- Set session variables for CreateOrder to read
    SET @_ApplyDiscount_discount_id = p_discount_id;
    SET @_ApplyDiscount_discount_amount = p_discount_amount;
    SET @_ApplyDiscount_discount_type = p_discount_type;
    SET @_ApplyDiscount_discount_percentage = p_discount_percentage;
    SET @_ApplyDiscount_discount_value = p_discount_value;
    SET @_ApplyDiscount_minimum_order = p_minimum_order;
    SET @_ApplyDiscount_maximum_discount = p_maximum_discount;
    SET @_ApplyDiscount_message = p_message;

    -- Return full result set with all discount details
    SELECT 
        p_discount_id AS discount_id,
        p_discount_amount AS discount_amount,
        p_discount_type AS discount_type,
        p_discount_percentage AS discount_percentage,
        p_discount_value AS discount_value,
        p_minimum_order AS minimum_order_value,
        p_maximum_discount AS maximum_discount,
        p_message AS message;
END$$
DELIMITER ;



DELIMITER $$

-- Existing AddProduct procedure
CREATE PROCEDURE AddProduct (
    IN p_Pname VARCHAR(100),
    IN p_Pdescription TEXT,
    IN p_price DECIMAL(10, 2),
    IN p_image_url VARCHAR(255),
    IN p_category_id INT
)
BEGIN
    -- التحقق من وجود التصنيف
    IF NOT EXISTS (SELECT 1 FROM Category WHERE category_id = p_category_id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid Category ID';
    END IF;

    -- إدخال المنتج
    INSERT INTO Product (Pname, Pdescription, price, image_url, category_id)
    VALUES (p_Pname, p_Pdescription, p_price, p_image_url, p_category_id);
END$$
DELIMITER $$

CREATE PROCEDURE EditProduct(
    IN p_product_id INT,
    IN p_Pname VARCHAR(100),
    IN p_Pdescription TEXT,
    IN p_price DECIMAL(10, 2),
    IN p_image_url VARCHAR(255),
    IN p_category_id INT
)
BEGIN
    -- Check if the product exists
    IF NOT EXISTS (SELECT 1 FROM Product WHERE product_id = p_product_id) THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Invalid product ID';
    END IF;

    -- Update the product details
    UPDATE Product
    SET 
        Pname = p_Pname,
        Pdescription = p_Pdescription,
        price = p_price,
        image_url = p_image_url,
        category_id = p_category_id
    WHERE product_id = p_product_id;
END$$

DELIMITER ;



DELIMITER $$
CREATE PROCEDURE GetAvailableTables(
    IN p_date DATE,
    IN p_time TIME
)
BEGIN
    WITH RECURSIVE TableNumbers AS (
        SELECT 1 AS table_number
        UNION ALL
        SELECT table_number + 1
        FROM TableNumbers
        WHERE table_number < 20 -- Change this number for more/less tables
    )
    SELECT t.table_number
    FROM TableNumbers t
    LEFT JOIN TableBooking tb
        ON t.table_number = tb.table_number
        AND tb.booking_date = p_date
        AND tb.booking_time = p_time
    WHERE tb.booking_id IS NULL;
END$$

DELIMITER ;


-- Get User Reservations Procedure
DELIMITER $$
CREATE PROCEDURE GetUserReservations(
    IN p_customer_id INT
)
BEGIN
    SELECT 
        booking_id,
        table_number,
        booking_date,
        booking_time,
        number_of_guests,
        booking_status
    FROM TableBooking
    WHERE customer_id = p_customer_id
    ORDER BY booking_date DESC, booking_time DESC;
END$$
DELIMITER ;

-- Cancel Reservation Procedure
DELIMITER $$
CREATE PROCEDURE CancelReservation(
    IN p_booking_id INT,
    IN p_customer_id INT,
    OUT p_success BOOLEAN,
    OUT p_message VARCHAR(255)
)
BEGIN
    DECLARE v_status VARCHAR(50);
    DECLARE v_count INT;
    
    -- Check if reservation exists and belongs to the Customer
    SELECT COUNT(*), booking_status INTO v_count, v_status
    FROM TableBooking
    WHERE booking_id = p_booking_id AND customer_id = p_customer_id
    LIMIT 1;
    
    IF v_count = 0 THEN
        SET p_success = FALSE;
        SET p_message = 'Reservation not found';
    ELSEIF v_status = 'Completed' THEN
        SET p_success = FALSE;
        SET p_message = 'Cannot cancel a completed reservation';
    ELSEIF v_status = 'Cancelled' THEN
        SET p_success = FALSE;
        SET p_message = 'Reservation is already cancelled';
    ELSE
        -- Update reservation status to Cancelled
        UPDATE TableBooking
        SET booking_status = 'Cancelled'
        WHERE booking_id = p_booking_id AND customer_id = p_customer_id;
        
        SET p_success = TRUE;
        SET p_message = 'Reservation cancelled successfully';
    END IF;
END$$
DELIMITER ;


-- الحل الأول: تعديل CreateOrder procedure لتجنب الإدراج المزدوج
DROP PROCEDURE IF EXISTS CreateOrder;
DELIMITER $$
CREATE PROCEDURE `CreateOrder`(IN `p_customer_id` INT, IN `p_payment_method` VARCHAR(50), IN `p_discount_code` VARCHAR(50), OUT `p_order_id` INT)
BEGIN
    -- Variable declarations
    DECLARE v_cart_total DECIMAL(10,2) DEFAULT 0.00;
    DECLARE v_discount_amount DECIMAL(10,2) DEFAULT 0.00;
    DECLARE v_amount_after_discount DECIMAL(10,2) DEFAULT 0.00;
    DECLARE v_final_total DECIMAL(10,2) DEFAULT 0.00;
    DECLARE v_discount_id INT DEFAULT NULL;
    DECLARE v_tax DECIMAL(10,2) DEFAULT 0.00;
    DECLARE v_delivery_fee DECIMAL(10,2) DEFAULT 0.00;
    DECLARE v_customer_name VARCHAR(200);
    DECLARE v_customer_address TEXT;
    DECLARE v_customer_phone VARCHAR(20);
    DECLARE v_product_count INT DEFAULT 0;
    DECLARE v_discount_message VARCHAR(255);
    DECLARE v_existing_usage_count INT DEFAULT 0;
    DECLARE v_usage_per_user INT DEFAULT 1;
    DECLARE v_discount_valid BOOLEAN DEFAULT FALSE;

    -- Error handler
    DECLARE CONTINUE HANDLER FOR 1062
    BEGIN
        -- Handle duplicate key error specifically
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Discount code has already been used maximum times by this customer';
    END;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    -- حساب إجمالي السلة
    SELECT 
        COUNT(*), 
        COALESCE(SUM(ci.quantity * p.price), 0.00)
    INTO 
        v_product_count,
        v_cart_total
    FROM CartItem ci
    JOIN Product p ON ci.product_id = p.product_id
    WHERE ci.customer_id = p_customer_id;

    IF v_product_count = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cart is empty.';
    END IF;

    -- الحصول على تفاصيل العميل
    SELECT 
        CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, '')), 
        CONCAT(
            COALESCE(address_apt_suite, ''), 
            CASE WHEN address_apt_suite IS NOT NULL THEN ', ' ELSE '' END,
            COALESCE(address_city, ''), ', ', 
            COALESCE(address_state_province, ''), ', ', 
            COALESCE(address_country, ''), ', ', 
            COALESCE(address_postal_code, '')
        ),
        COALESCE(phone, '')
    INTO 
        v_customer_name, 
        v_customer_address, 
        v_customer_phone
    FROM Customer
    WHERE customer_id = p_customer_id;

    -- تطبيق الخصم إذا تم توفيره
    IF p_discount_code IS NOT NULL AND p_discount_code <> '' THEN
        -- الحصول على معلومات الخصم أولاً
        SELECT 
            d.discount_id,
            d.usage_per_user
        INTO 
            v_discount_id,
            v_usage_per_user
        FROM Discount d
        WHERE d.discount_code = p_discount_code
        AND d.Dstatus = 'active'
        AND NOW() BETWEEN d.Dstart_date AND d.Dend_date
        LIMIT 1;
        
        -- إذا وُجد الكوبون، احسب عدد مرات الاستخدام
        IF v_discount_id IS NOT NULL THEN
            SELECT COUNT(*) INTO v_existing_usage_count
            FROM DiscountUsage du
            WHERE du.discount_id = v_discount_id 
            AND du.customer_id = p_customer_id;
        ELSE
            SET v_existing_usage_count = 0;
        END IF;

        -- التحقق من وجود الكوبون وصلاحيته
        IF v_discount_id IS NULL THEN
            SET v_discount_amount = 0.00;
            SET v_discount_message = 'Invalid or expired discount code';
            SET v_discount_valid = FALSE;
        ELSEIF v_existing_usage_count >= v_usage_per_user THEN
            -- المستخدم استنفد عدد مرات الاستخدام المسموح
            SET v_discount_amount = 0.00;
            SET v_discount_message = CONCAT('Discount code usage limit exceeded (', v_existing_usage_count, '/', v_usage_per_user, ')');
            SET v_discount_valid = FALSE;
        ELSE
            -- يمكن للمستخدم استخدام الكوبون
            SET v_discount_valid = TRUE;
            
            -- محاولة تطبيق الخصم
            CALL ApplyDiscount(p_customer_id, p_discount_code, v_cart_total, false);
            
            -- الحصول على نتائج ApplyDiscount
            SET v_discount_amount = COALESCE(@_ApplyDiscount_discount_amount, 0.00);
            SET v_discount_message = @_ApplyDiscount_message;
            SET v_discount_id = @_ApplyDiscount_discount_id;
            
            -- التحقق من نجاح تطبيق الخصم
            IF v_discount_message NOT LIKE '%applied successfully%' OR v_discount_amount <= 0 OR v_discount_id IS NULL THEN
                -- فشل في تطبيق الخصم
                SET v_discount_id = NULL;
                SET v_discount_amount = 0.00;
                SET v_discount_valid = FALSE;
            END IF;
        END IF;
    END IF;

    -- حساب المبلغ بعد الخصم
    SET v_amount_after_discount = v_cart_total - v_discount_amount;
    
    IF v_amount_after_discount < 0 THEN
        SET v_amount_after_discount = 0.00;
    END IF;

    -- حساب رسوم التوصيل والضريبة
    SET v_delivery_fee = IF(v_amount_after_discount >= 100.00, 0.00, 15.00);
    SET v_tax = ROUND(v_amount_after_discount * 0.14, 2);
    SET v_final_total = v_amount_after_discount + v_tax + v_delivery_fee;

    -- إنشاء الطلب
    INSERT INTO orders (
        customer_id, 
        order_date,
        subtotal,
        total_amount,
        Ostatus,
        discount_id,
        discount_amount,
        delivery_fee,
        tax_amount,
        payment_method
    ) VALUES (
        p_customer_id, 
        NOW(),
        v_cart_total,
        v_final_total,
        'Pending',
        v_discount_id,
        v_discount_amount,
        v_delivery_fee,
        v_tax,
        p_payment_method
    );
    
    SET p_order_id = LAST_INSERT_ID();

    -- إدراج تفاصيل الطلب
    INSERT INTO OrderItems (order_id, product_id, quantity, price)
    SELECT 
        p_order_id, 
        ci.product_id, 
        ci.quantity, 
        p.price
    FROM CartItem ci
    JOIN Product p ON ci.product_id = p.product_id
    WHERE ci.customer_id = p_customer_id;

    -- مسح السلة بعد إنشاء الطلب بنجاح
    DELETE FROM CartItem WHERE customer_id = p_customer_id;

    COMMIT;
END$$
DELIMITER ;

-- الحل الثالث: procedure للتحقق من وجود الخصم قبل الاستخدام
DELIMITER $$
CREATE PROCEDURE CheckDiscountUsage(
    IN p_customer_id INT,
    IN p_discount_code VARCHAR(50),
    OUT p_already_used BOOLEAN
)
BEGIN
    DECLARE v_usage_count INT DEFAULT 0;
    
    SELECT COUNT(*)
    INTO v_usage_count
    FROM DiscountUsage du
    JOIN Discount d ON du.discount_id = d.discount_id
    WHERE du.customer_id = p_customer_id 
    AND d.discount_code = p_discount_code
    AND du.usage_date >= DATE_SUB(NOW(), INTERVAL 5 MINUTE);
    
    SET p_already_used = (v_usage_count > 0);
END$$
DELIMITER ;


-- Procedure to add a new review
DELIMITER //
CREATE PROCEDURE AddReview(
    IN p_user_id INT,
    IN p_product_id INT,
    IN p_rating INT,
    IN p_comment TEXT
)
BEGIN
    INSERT INTO reviews (user_id, product_id, rating, comment, date)
    VALUES (p_user_id, p_product_id, p_rating, p_comment, NOW());
    
    SELECT LAST_INSERT_ID() AS review_id;
END //
DELIMITER ;

-- Procedure to update an existing review
DELIMITER //
CREATE PROCEDURE UpdateReview(
    IN p_review_id INT,
    IN p_rating INT,
    IN p_comment TEXT
)
BEGIN
    UPDATE reviews
    SET rating = p_rating,
        comment = p_comment,
        date = NOW()
    WHERE review_id = p_review_id;
    
    SELECT ROW_COUNT() AS rows_affected;
END //
DELIMITER ;

-- Procedure to delete a review
DELIMITER //
CREATE PROCEDURE DeleteReview(
    IN p_review_id INT
)
BEGIN
    DELETE FROM reviews
    WHERE review_id = p_review_id;
    
    SELECT ROW_COUNT() AS rows_deleted;
END //
DELIMITER ;

-- =============================================
-- إجراءات البحث
-- =============================================

-- إجراء للبحث عن المنتجات حسب الاسم أو الوصف
DELIMITER //
CREATE PROCEDURE SearchProductsByNameOrDesc(IN search_term VARCHAR(255))
BEGIN
    SELECT * FROM Product
    WHERE Pname LIKE CONCAT('%', search_term, '%')
    OR Pdescription LIKE CONCAT('%', search_term, '%');
END //
DELIMITER ;

-- إجراء للبحث عن المنتجات حسب الفئة
DELIMITER //
CREATE PROCEDURE SearchProductsByCategory(IN p_category_id INT)
BEGIN
    SELECT * FROM Product
    WHERE category_id = p_category_id;
END //
DELIMITER ;

-- إجراء للبحث عن المنتجات حسب نطاق السعر
DELIMITER //
CREATE PROCEDURE SearchProductsByPriceRange(IN min_price DECIMAL(10,2), IN max_price DECIMAL(10,2))
BEGIN
    SELECT * FROM Product
    WHERE price BETWEEN min_price AND max_price;
END //
DELIMITER ;

-- إجراء للبحث عن الطلبات حسب حالة الطلب
DELIMITER //
CREATE PROCEDURE SearchOrdersByStatus(IN p_customer_id INT, IN status_term VARCHAR(50))
BEGIN
    SELECT * FROM orders
    WHERE customer_id = p_customer_id
    AND Ostatus LIKE CONCAT('%', status_term, '%');
END //
DELIMITER ;

-- إجراء للبحث عن الطلبات حسب التاريخ
DELIMITER //
CREATE PROCEDURE SearchOrdersByDate(IN p_customer_id INT, IN start_date DATE, IN end_date DATE)
BEGIN
    SELECT * FROM orders
    WHERE customer_id = p_customer_id
    AND order_date BETWEEN start_date AND end_date;
END //
DELIMITER ;

-- إجراء للبحث عن العملاء حسب الاسم أو البريد الإلكتروني (للمسؤول)
DELIMITER //
CREATE PROCEDURE SearchCustomers(IN search_term VARCHAR(255))
BEGIN
    SELECT * FROM Customer
    WHERE first_name LIKE CONCAT('%', search_term, '%')
    OR last_name LIKE CONCAT('%', search_term, '%')
    OR email LIKE CONCAT('%', search_term, '%');
END //
DELIMITER ;

-- إجراء للبحث عن الحجوزات حسب التاريخ
DELIMITER //
CREATE PROCEDURE SearchReservationsByDate(IN search_date DATE)
BEGIN
    SELECT * FROM TableBooking
    WHERE DATE(booking_date) = search_date;
END //
DELIMITER ;

-- إجراء للبحث عن الحجوزات حسب العميل
DELIMITER //
CREATE PROCEDURE SearchReservationsByCustomer(IN p_customer_id INT)
BEGIN
    SELECT * FROM TableBooking
    WHERE customer_id = p_customer_id;
END //
DELIMITER ;

-- إجراء للبحث الشامل في المنتجات (يشمل الفئة والسعر والتقييم)
DELIMITER //
CREATE PROCEDURE AdvancedProductSearch(
    IN search_term VARCHAR(255),
    IN p_category_id INT,
    IN min_price DECIMAL(10,2),
    IN max_price DECIMAL(10,2),
    IN min_rating DECIMAL(3,2)
)
BEGIN
    SELECT p.*, 
        (SELECT AVG(rating) FROM reviews WHERE product_id = p.product_id) AS avg_rating,
        (SELECT COUNT(*) FROM reviews WHERE product_id = p.product_id) AS review_count
    FROM Product p
    WHERE (search_term IS NULL OR p.Pname LIKE CONCAT('%', search_term, '%') OR p.Pdescription LIKE CONCAT('%', search_term, '%'))
    AND (p_category_id IS NULL OR p.category_id = p_category_id)
    AND (min_price IS NULL OR p.price >= min_price)
    AND (max_price IS NULL OR p.price <= max_price)
    AND (min_rating IS NULL OR (SELECT COALESCE(AVG(rating), 0) FROM reviews WHERE product_id = p.product_id) >= min_rating);
END //
DELIMITER ;



-- -- 4. تحديث إجمالي الفاتورة تلقائيًا بعد إضافة تفاصيل الطلب
-- CREATE TRIGGER update_invoice_total_after_detail_insert
-- AFTER INSERT ON OrderItems
-- FOR EACH ROW
-- BEGIN
--     DECLARE order_total DECIMAL(10,2);
--     SELECT SUM(quantity * price) INTO order_total FROM OrderItems WHERE order_id = NEW.order_id;

--     UPDATE Invoice
--     SET total_amount = order_total
--     WHERE order_id = NEW.order_id;
-- END;

-- -- 5. تحديث إجمالي الفاتورة تلقائيًا عند حذف منتج من الطلب
-- CREATE TRIGGER update_invoice_total_after_detail_delete
-- AFTER DELETE ON OrderItems
-- FOR EACH ROW
-- BEGIN
--     DECLARE order_total DECIMAL(10,2);
--     SELECT SUM(quantity * price) INTO order_total FROM OrderItems WHERE order_id = OLD.order_id;

--     UPDATE Invoice
--     SET total_amount = IFNULL(order_total, 0)
--     WHERE order_id = OLD.order_id;
-- END;

-- -- 6. لا يمكن تقييم منتج لم يتم طلبه من قبل
-- CREATE TRIGGER prevent_review_without_order
-- BEFORE INSERT ON Review
-- FOR EACH ROW
-- BEGIN
--     DECLARE product_ordered INT;
--     SELECT COUNT(*) INTO product_ordered
--     FROM orders O
--     JOIN OrderItems OD ON O.order_id = OD.order_id
--     WHERE O.customer_id = NEW.customer_id AND OD.product_id = NEW.product_id;

--     IF product_ordered = 0 THEN
--         SIGNAL SQLSTATE '45000'
--         SET MESSAGE_TEXT = 'Cannot review a product that has not been ordered.';
--     END IF;
-- END;

-- ✅ 1. Prevent Double Booking (Before Insert)
DELIMITER //
CREATE TRIGGER prevent_double_booking
BEFORE INSERT ON TableBooking
FOR EACH ROW
BEGIN
    DECLARE conflict_count INT;
    
    -- Check for conflicting bookings on the same table, date, and time
    SELECT COUNT(*) INTO conflict_count
    FROM TableBooking
    WHERE table_number = NEW.table_number 
      AND booking_date = NEW.booking_date 
      AND booking_time = NEW.booking_time;

    IF conflict_count > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'This table is already booked at the selected date and time.';
    END IF;
END;//
DELIMITER ;

-- ✅ 2. Prevent Negative Product Price (Before Insert)
DELIMITER //
CREATE TRIGGER prevent_negative_price
BEFORE INSERT ON Product
FOR EACH ROW
BEGIN
    IF NEW.price < 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Product price cannot be negative.';
    END IF;
END;//
DELIMITER ;

-- ✅ 3. Prevent Negative Product Price Update (Before Update)
DELIMITER //
CREATE TRIGGER prevent_price_update_to_negative
BEFORE UPDATE ON Product
FOR EACH ROW
BEGIN
    IF NEW.price < 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Product price cannot be updated to a negative value.';
    END IF;
END;//
DELIMITER ;




DELIMITER $$

-- After Insert on OrderItems
CREATE TRIGGER after_order_detail_insert
AFTER INSERT ON OrderItems
FOR EACH ROW
BEGIN
    UPDATE orders
    SET total_amount = (
        SELECT SUM(quantity * price) 
        FROM OrderItems 
        WHERE order_id = NEW.order_id
    )
    WHERE order_id = NEW.order_id;
END $$

-- After Update on OrderItems
CREATE TRIGGER after_order_detail_update
AFTER UPDATE ON OrderItems
FOR EACH ROW
BEGIN
    UPDATE orders
    SET total_amount = (
        SELECT SUM(quantity * price) 
        FROM OrderItems 
        WHERE order_id = NEW.order_id
    )
    WHERE order_id = NEW.order_id;
END $$

-- After Delete on OrderItems
CREATE TRIGGER after_order_detail_delete
AFTER DELETE ON OrderItems
FOR EACH ROW
BEGIN
    UPDATE orders
    SET total_amount = (
        SELECT SUM(quantity * price) 
        FROM OrderItems 
        WHERE order_id = OLD.order_id
    )
    WHERE order_id = OLD.order_id;
END $$

DELIMITER ;



DELIMITER $$

CREATE TRIGGER before_invoice_insert_check_discount
BEFORE INSERT ON Invoice
FOR EACH ROW
BEGIN
    DECLARE discount_status VARCHAR(10);
    DECLARE start_date DATETIME;
    DECLARE end_date DATETIME;

    IF NEW.discount_code IS NOT NULL THEN
        -- التحقق من وجود الكود
        IF NOT EXISTS (SELECT 1 FROM Discount WHERE discount_code = NEW.discount_code) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid Discount code!';
        END IF;

        -- التحقق من حالة الكود (نشط/غير نشط)
        SELECT Dstatus, Dstart_date, Dend_date INTO discount_status, start_date, end_date
        FROM Discount
        WHERE discount_code = NEW.discount_code;

        IF discount_status != 'active' THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Discount is not active!';
        END IF;

        IF NOW() < start_date OR NOW() > end_date THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Discount code has expired!';
        END IF;
    END IF;
END $$

DELIMITER ;




DELIMITER $$

CREATE TRIGGER after_invoice_insert_log_discount
AFTER INSERT ON Invoice
FOR EACH ROW
BEGIN
    IF NEW.discount_code IS NOT NULL THEN
        INSERT INTO DiscountUsage (customer_id, discount_id, usage_date)
        VALUES (
            NEW.customer_id,
            (SELECT discount_id FROM Discount WHERE discount_code = NEW.discount_code),
            NOW()
        );
    END IF;
END $$

DELIMITER ;




DELIMITER $$

CREATE TRIGGER before_discount_insert_validate_type
BEFORE INSERT ON Discount
FOR EACH ROW
BEGIN
    IF NEW.discount_type = 'fixed' THEN
        IF NEW.discount_percentage IS NOT NULL THEN
            SET NEW.discount_percentage = NULL;
        END IF;
        IF NEW.discount_value IS NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Fixed Discount must have a discount_value!';
        END IF;
    ELSEIF NEW.discount_type = 'percentage' THEN
        IF NEW.discount_value IS NOT NULL THEN
            SET NEW.discount_value = NULL;
        END IF;
        IF NEW.discount_percentage IS NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Percentage Discount must have a discount_percentage!';
        END IF;
    END IF;
END $$

-- Trigger مشابه لتعديل السجلات (UPDATE)
CREATE TRIGGER before_discount_update_validate_type
BEFORE UPDATE ON Discount
FOR EACH ROW
BEGIN
    IF NEW.discount_type = 'fixed' THEN
        IF NEW.discount_percentage IS NOT NULL THEN
            SET NEW.discount_percentage = NULL;
        END IF;
        IF NEW.discount_value IS NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Fixed Discount must have a discount_value!';
        END IF;
    ELSEIF NEW.discount_type = 'percentage' THEN
        IF NEW.discount_value IS NOT NULL THEN
            SET NEW.discount_value = NULL;
        END IF;
        IF NEW.discount_percentage IS NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Percentage Discount must have a discount_percentage!';
        END IF;
    END IF;
END $$

DELIMITER ;



-- DELIMITER $$

-- CREATE TRIGGER before_review_insert_check_duplicate
-- BEFORE INSERT ON reviews
-- FOR EACH ROW
-- BEGIN
--     IF EXISTS (
--         SELECT 1 
--         FROM reviews 
--         WHERE customer_id = NEW.customer_id AND product_id = NEW.product_id
--     ) THEN
--         SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Customer already reviewed this product!';
--     END IF;
-- END $$

-- DELIMITER ;



DELIMITER $$

CREATE EVENT update_expired_bookings
ON SCHEDULE EVERY 1 HOUR
DO
BEGIN
    UPDATE TableBooking
    SET booking_status = 'Expired'
    WHERE booking_date < CURDATE() AND booking_status = 'Reserved';
END $$

DELIMITER ;



DELIMITER $$

CREATE TRIGGER before_order_insert
BEFORE INSERT ON orders
FOR EACH ROW
BEGIN
    IF NEW.total_amount <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Order total amount must be greater than 0';
    END IF;
END $$

-- Trigger to validate order details before insert
CREATE TRIGGER before_order_detail_insert
BEFORE INSERT ON OrderItems
FOR EACH ROW
BEGIN
    DECLARE v_product_price DECIMAL(10,2);
    
    -- Get current product price
    SELECT price INTO v_product_price
    FROM Product
    WHERE product_id = NEW.product_id;
    
    -- Validate price matches current product price
    IF NEW.price != v_product_price THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Product price has changed. Please refresh your Cart.';
    END IF;
    
    -- Validate quantity
    IF NEW.quantity <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Order quantity must be greater than 0';
    END IF;
END $$

-- Trigger to update order status after payment
CREATE TRIGGER after_payment_update
AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    IF NEW.Ostatus != OLD.Ostatus THEN
        -- Log status change
        INSERT INTO OrderStatusLog (order_id, old_status, new_status, change_date)
        VALUES (NEW.order_id, OLD.Ostatus, NEW.Ostatus, NOW());
    END IF;
END $$

DELIMITER ;



DELIMITER //
CREATE TRIGGER trg_after_customer_insert
AFTER INSERT ON Customer
FOR EACH ROW
BEGIN
    INSERT INTO AuditLog (user_type, user_id, action)
    VALUES ('Customer', NEW.customer_id, 'Account Created');
END;
//
DELIMITER ;



-- -- إصلاح total_amount في الطلبات الموجودة
-- -- هذا الكود سيحدث جميع الطلبات التي تحتوي على خصومات وضرائب

-- UPDATE orders 
-- SET total_amount = (
--     subtotal 
--     - COALESCE(discount_amount, 0) 
--     + COALESCE(tax_amount, 0) 
--     + COALESCE(delivery_fee, 0)
-- )
-- WHERE 
--     total_amount != (
--         subtotal 
--         - COALESCE(discount_amount, 0) 
--         + COALESCE(tax_amount, 0) 
--         + COALESCE(delivery_fee, 0)
--     );

-- أو إذا كنت تريد إصلاح طلب محدد فقط (مثل order_id = 18)
-- UPDATE orders 
-- SET total_amount = (
--     subtotal 
--     - COALESCE(discount_amount, 0) 
--     + COALESCE(tax_amount, 0) 
--     + COALESCE(delivery_fee, 0)
-- )
-- WHERE order_id = 18;

-- للتحقق من النتائج بعد التحديث
SELECT 
    order_id,
    customer_id,
    subtotal,
    discount_amount,
    tax_amount,
    delivery_fee,
    total_amount as current_total,
    (subtotal - COALESCE(discount_amount, 0) + COALESCE(tax_amount, 0) + COALESCE(delivery_fee, 0)) as calculated_total,
    CASE 
        WHEN total_amount = (subtotal - COALESCE(discount_amount, 0) + COALESCE(tax_amount, 0) + COALESCE(delivery_fee, 0))
        THEN 'صحيح' 
        ELSE 'خطأ' 
    END as status
FROM orders 
WHERE order_id >= 9  -- الطلبات التي تحتوي على خصومات
ORDER BY order_id;

-- إضافة trigger لضمان حساب total_amount صحيحاً في المستقبل
DELIMITER $$
CREATE TRIGGER orders_before_insert
BEFORE INSERT ON orders
FOR EACH ROW
BEGIN
    SET NEW.total_amount = NEW.subtotal 
                          - COALESCE(NEW.discount_amount, 0) 
                          + COALESCE(NEW.tax_amount, 0) 
                          + COALESCE(NEW.delivery_fee, 0);
END$$

CREATE TRIGGER orders_before_update
BEFORE UPDATE ON orders
FOR EACH ROW
BEGIN
    SET NEW.total_amount = NEW.subtotal 
                          - COALESCE(NEW.discount_amount, 0) 
                          + COALESCE(NEW.tax_amount, 0) 
                          + COALESCE(NEW.delivery_fee, 0);
END$$
DELIMITER ;


DELIMITER $$

CREATE TRIGGER `track_discount_usage_after_order_insert` 
AFTER INSERT ON `orders`
FOR EACH ROW 
BEGIN
    -- Only track if discount was applied
    IF NEW.discount_id IS NOT NULL THEN
        -- Insert discount usage record (ignore duplicates)
        INSERT IGNORE INTO DiscountUsage 
            (customer_id, discount_id, usage_date, order_id)
        VALUES 
            (NEW.customer_id, NEW.discount_id, NEW.order_date, NEW.order_id);
    END IF;
END$$

DELIMITER ;


DELIMITER $$

CREATE EVENT cleanup_discount_usage_nulls
ON SCHEDULE EVERY 1 DAY
DO
BEGIN
    DELETE FROM DiscountUsage WHERE order_id IS NULL;
END$$

DELIMITER ;

-- Enable the event scheduler (if not already enabled)
SET GLOBAL event_scheduler = ON;