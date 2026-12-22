-- ICTWEB513 Capstone - SQLite schema and seed data
-- Run once with: php init_db.php   (creates menu.db outside the web root)

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS support_tickets;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS menu_items;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS staff;

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL
);

CREATE TABLE menu_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT,
    price REAL NOT NULL,
    image TEXT,
    quantity_remaining INTEGER NOT NULL DEFAULT 20,
    rating REAL DEFAULT 4.5,
    category_id INTEGER REFERENCES categories(id)
);

CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    phone TEXT,
    password_hash TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE staff (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    role TEXT DEFAULT 'staff'
);

CREATE TABLE orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_name TEXT NOT NULL,
    customer_phone TEXT NOT NULL,
    customer_email TEXT,
    order_type TEXT NOT NULL DEFAULT 'pickup',
    address TEXT,
    notes TEXT,
    total_price REAL NOT NULL,
    payment_method TEXT,
    status TEXT NOT NULL DEFAULT 'new',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL REFERENCES orders(id),
    menu_item_id INTEGER NOT NULL REFERENCES menu_items(id),
    quantity INTEGER NOT NULL,
    price REAL NOT NULL
);

CREATE TABLE support_tickets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    subject TEXT NOT NULL,
    message TEXT NOT NULL,
    status TEXT DEFAULT 'open',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reviews (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    menu_item_id INTEGER NOT NULL REFERENCES menu_items(id),
    rating INTEGER NOT NULL,
    comment TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT,
    phone TEXT,
    booking_date TEXT,
    time_slot TEXT,
    guests INTEGER,
    note TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 5 categories
INSERT INTO categories (id, name) VALUES
(1, 'Steaks'), (2, 'Seafood'), (3, 'Pasta'), (4, 'Sides'), (5, 'Desserts');

-- 15 dishes, Chocolate Fondant seeded at 0 to prove the SOLD OUT path
INSERT INTO menu_items (id, name, description, price, image, quantity_remaining, rating, category_id) VALUES
(1,  'Dry Aged Ribeye Steak',  'Dry aged 300 g ribeye, charred over open flame, served with red wine jus.', 46.00, 'ribeye.jpg', 15, 4.8, 1),
(2,  'Grilled Lamb Cutlets',   'Four herb crusted cutlets with rosemary potatoes and minted pea puree.',   38.50, 'grilled_lamb_cutlets.jpg', 20, 4.6, 1),
(3,  'Seared Barramundi',      'Crisp skin barramundi fillet with fennel salad and lemon butter.',        34.00, 'barramundi.jpg', 20, 4.4, 2),
(4,  'Wine Braised Short Rib', 'Twelve hour braised short rib, parsnip mash and gremolata.',              42.00, 'shortrib.jpg', 20, 4.7, 1),
(5,  'King Prawn Linguine',    'Linguine tossed with king prawns, chilli, garlic and bisque butter.',     29.90, 'prawn_linguine.jpg', 20, 4.3, 3),
(6,  'Truffle Mac and Cheese', 'Three cheese macaroni finished with black truffle oil and crumbs.',       18.00, 'truffle_mac.jpg', 20, 4.2, 4),
(7,  'Chocolate Fondant',      'Warm chocolate fondant with vanilla bean ice cream and berries.',         14.50, 'fondant.jpg', 0,  4.9, 5),
(8,  'Creme Brulee',           'Vanilla custard under a crisp caramel lid.',                              12.90, 'creme_brulee.jpg', 20, 4.5, 5),
(9,  'Seafood Risotto',        'Carnaroli rice with prawns, mussels and saffron broth.',                  32.50, 'seafood_risotto.jpg', 20, 4.4, 2),
(10, 'Beef Short Ribs',        'Slow cooked beef short ribs glazed with smoky barbecue sauce.',           42.00, 'beef_short_ribs.jpg', 20, 4.6, 1),
(11, 'Garlic Prawns',          'Tiger prawns pan seared in garlic and parsley butter.',                   26.90, 'garlic_prawns.jpg', 20, 4.3, 2),
(12, 'Caesar Salad',           'Cos lettuce, bacon, parmesan and house Caesar dressing.',                 18.50, 'caesar_salad.jpg', 20, 4.0, 4),
(13, 'Mushroom Ravioli',       'Hand made ravioli filled with forest mushrooms and sage butter.',         24.90, 'mushroom_ravioli.jpg', 20, 4.2, 3),
(14, 'BBQ Pork Belly',         'Twice cooked pork belly with apple slaw and sticky glaze.',               30.90, 'bbq_pork_belly.jpg', 20, 4.4, 1),
(15, 'Grilled Salmon',         'Atlantic salmon fillet with asparagus and hollandaise.',                  34.90, 'grilled_salmon.jpg', 20, 4.5, 2);

-- Customer demo account (seed bcrypt hash; the plaintext password is issued privately to the assessor)
INSERT INTO users (name, email, phone, password_hash) VALUES
('Icy Customer', 'customer@test.com', '0412345678', '$2y$10$PyMZ/12OYnk3aXN8srrs9ex92oAXRdMEHoytVNrOcD9UN58B0NgsK');

-- Staff demo account (seed bcrypt hash; the plaintext password is issued privately to the assessor)
INSERT INTO staff (username, password_hash, role) VALUES
('staff', '$2y$10$PyMZ/12OYnk3aXN8srrs9ex92oAXRdMEHoytVNrOcD9UN58B0NgsK', 'manager');

-- 9 seeded orders: three LATE new orders, plus confirmed, preparing, ready, paid, completed and cancelled
INSERT INTO orders (id, customer_name, customer_phone, customer_email, order_type, address, notes, total_price, payment_method, status, created_at) VALUES
(1, 'Icy Lu',     '0412345678', 'customer@meatwine.com', 'pickup',   NULL, 'No onion on the salad.', 84.50, 'Card ending 4242 (simulated)', 'new',       DATETIME('now', '-12 minutes')),
(2, 'Daniel Wu',  '0400111222', 'daniel@example.com',    'delivery', '12/88 Castlereagh St, Sydney', 'Ring the bell twice.', 79.40, 'Card ending 1111 (simulated)', 'new',       DATETIME('now', '-19 minutes')),
(3, 'Grace Chen', '0422333444', 'grace@example.com',     'pickup',   NULL, NULL, 60.00, 'Card ending 2222 (simulated)', 'new',       DATETIME('now', '-27 minutes')),
(4, 'Tom Nguyen', '0433555666', 'tom@example.com',       'pickup',   NULL, 'Medium rare.', 47.80, 'Card ending 3333 (simulated)', 'confirmed', DATETIME('now', '-35 minutes')),
(5, 'Mia Zhang',  '0444777888', 'mia@example.com',       'pickup',   NULL, NULL, 92.00, 'Card ending 4444 (simulated)', 'preparing', DATETIME('now', '-48 minutes')),
(6, 'Leo Park',   '0455999000', 'leo@example.com',       'pickup',   NULL, NULL, 59.40, 'Card ending 5555 (simulated)', 'ready',     DATETIME('now', '-65 minutes')),
(7, 'Anna Lee',   '0466111333', 'anna@example.com',      'dine-in',  NULL, NULL, 46.00, 'Card ending 6666 (simulated)', 'paid',      DATETIME('now', '-1 day')),
(8, 'Sam Ito',    '0477222444', 'sam@example.com',       'pickup',   NULL, NULL, 51.40, 'Card ending 7777 (simulated)', 'completed', DATETIME('now', '-2 day')),
(9, 'Noah Kim',   '0488333555', 'noah@example.com',      'delivery', '5/20 Pitt St, Sydney', NULL, 18.50, 'Card ending 8888 (simulated)', 'cancelled', DATETIME('now', '-3 day'));

INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES
(1, 1, 1, 46.00), (1, 2, 1, 38.50),
(2, 3, 1, 34.00), (2, 11, 1, 26.90), (2, 12, 1, 18.50),
(3, 4, 1, 42.00), (3, 6, 1, 18.00),
(4, 15, 1, 34.90), (4, 8, 1, 12.90),
(5, 1, 2, 46.00),
(6, 9, 1, 32.50), (6, 11, 1, 26.90),
(7, 1, 1, 46.00),
(8, 2, 1, 38.50), (8, 8, 1, 12.90),
(9, 12, 1, 18.50);

-- Sample reviews for the feedback area
INSERT INTO reviews (menu_item_id, rating, comment, created_at) VALUES
(1, 5, 'Best ribeye in the CBD, cooked exactly medium rare.', DATETIME('now', '-2 day')),
(1, 4, 'Great flavour, the jus was a little rich for me.', DATETIME('now', '-1 day')),
(3, 5, 'Crisp skin and the fennel salad balanced it well.', DATETIME('now', '-3 day')),
(15, 4, 'Salmon was fresh and the hollandaise was light.', DATETIME('now', '-4 day'));
