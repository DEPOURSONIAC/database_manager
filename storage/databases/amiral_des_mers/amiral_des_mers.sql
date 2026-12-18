PRAGMA foreign_keys = ON;

-- ==========================
-- USERS
-- ==========================

CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT,
    address TEXT,
    role TEXT NOT NULL DEFAULT 'client'
        CHECK(role IN ('admin','client')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    avatar TEXT NOT NULL DEFAULT 'invite.jpg'
);

-- ==========================
-- CATEGORIES
-- ==========================

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- ==========================
-- PRODUCTS
-- ==========================

CREATE TABLE products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT NOT NULL,
    price REAL DEFAULT 0,
    stock INTEGER DEFAULT 1,
    image TEXT NOT NULL,
    category_id INTEGER NOT NULL,

    FOREIGN KEY (category_id)
        REFERENCES categories(id)
);

-- ==========================
-- CARTS
-- ==========================

CREATE TABLE carts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
);

-- ==========================
-- CART ITEMS
-- ==========================

CREATE TABLE cart_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    carts_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL DEFAULT 1,

    FOREIGN KEY (carts_id)
        REFERENCES carts(id),

    FOREIGN KEY (product_id )
        REFERENCES products(id)
);

-- ==========================
-- ORDERS
-- ==========================

CREATE TABLE orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    total_price REAL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status TEXT DEFAULT 'pending',

    FOREIGN KEY (user_id)
        REFERENCES users(id)
);

-- ==========================
-- ORDER ITEMS
-- ==========================

CREATE TABLE order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL DEFAULT 1,
    price_at_purchase REAL DEFAULT 0,

    FOREIGN KEY (order_id)
        REFERENCES orders(id),

    FOREIGN KEY (product_id)
        REFERENCES products(id)
);

-- ==========================
-- REVIEWS
-- ==========================

CREATE TABLE reviews (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    comment TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    product_id INTEGER,

    FOREIGN KEY (user_id)
        REFERENCES users(id),

    FOREIGN KEY (product_id)
        REFERENCES products(id)
);

-- ==========================
-- NOTIFICATIONS
-- ==========================

CREATE TABLE notifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,

    type TEXT NOT NULL
        CHECK(type IN ('info','order','promo')),

    message TEXT NOT NULL,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
);

-- ==========================
-- PRODUCT RECOMMENDATIONS
-- ==========================

CREATE TABLE product_recommendations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    reason TEXT,
    message TEXT,

    FOREIGN KEY (user_id)
        REFERENCES users(id),

    FOREIGN KEY (product_id)
        REFERENCES products(id)
);

-- ==========================
-- PRODUCT VIEWS
-- ==========================

CREATE TABLE product_views (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    viewed_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id),

    FOREIGN KEY (product_id)
        REFERENCES products(id)
);

-- ==========================
-- TICKETS
-- ==========================

CREATE TABLE tickets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    subject TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'open',
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
);

-- ==========================
-- TICKET MESSAGES
-- ==========================

CREATE TABLE ticket_messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ticket_id INTEGER NOT NULL,
    sender_id INTEGER NOT NULL,
    message TEXT NOT NULL,

    FOREIGN KEY (ticket_id)
        REFERENCES tickets(id),

    FOREIGN KEY (sender_id)
        REFERENCES users(id)
);

-- ==========================
-- USER STATS
-- ==========================

CREATE TABLE user_stats (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    total_orders INTEGER DEFAULT 0,
    total_spent REAL DEFAULT 0,
    total_products INTEGER DEFAULT 0,
    total_products_bought INTEGER DEFAULT 0,
    last_order_date TEXT DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
);

-- ----------
-- Ajout des datas par défaut
-- ----------

-- ===========================================
-- USERS
-- ===========================================

INSERT INTO users (id, name, email, password, address, role, created_at, updated_at, avatar) VALUES
(1, 'Toto Grimal', 'toto.grimal@iut.fr', '$2y$10$TUIdC/3cUB1.dCGNE9c40.V4NAxoae/E8m5Qt3V57XsB2jAdg4lm.', '1600 Pennsylvania Avenue NW, Washington, D.C., États-Unis', 'admin', '2026-05-21 18:52:33', '2026-06-22 20:21:35', 'invite.jpg'),
(2, 'Michel Polnareff', 'michel.polnareff@la-defense.com', '$2y$10$TUIdC/3cUB1.dCGNE9c40.V4NAxoae/E8m5Qt3V57XsB2jAdg4lm.', 'Puteaux La Défense 92800 Paris', 'admin', '2026-05-21 18:52:33', '2026-06-22 20:41:17', 'invite.jpg'),
(3, 'Alice Liddell', 'alice.liddell@test.com', '$2y$10$TUIdC/3cUB1.dCGNE9c40.V4NAxoae/E8m5Qt3V57XsB2jAdg4lm.', 'Piazza del Colosseo, 1, Rome, Italie', 'admin', '2026-05-21 18:52:33', '2026-06-22 20:40:22', 'invite.jpg'),
(4, 'Bob Marley', 'bob.marley@gmail.com', '$2y$10$TUIdC/3cUB1.dCGNE9c40.V4NAxoae/E8m5Qt3V57XsB2jAdg4lm.', '221B Baker Street, Londres, Royaume-Uni', 'admin', '2026-05-21 18:52:33', '2026-06-22 20:40:51', 'invite.jpg'),
(5, 'Michael Olise', 'michael.olise@gmail.com', '$2y$10$TUIdC/3cUB1.dCGNE9c40.V4NAxoae/E8m5Qt3V57XsB2jAdg4lm.', '44 Rue Nationale, Lille', 'client', '2026-05-21 18:52:33', '2026-06-22 19:33:19', 'invite.jpg'),
(6, 'Emmanuel Macron', 'emmanuel.macron@gmail.com', '$2y$10$TUIdC/3cUB1.dCGNE9c40.V4NAxoae/E8m5Qt3V57XsB2jAdg4lm.', '9 Rue des Lilas, Bordeaux', 'client', '2026-05-21 18:52:33', '2026-06-22 19:33:27', 'invite.jpg'),
(7, 'Brad Pitt', 'brad.pittd@gmail.com', '$2y$10$TUIdC/3cUB1.dCGNE9c40.V4NAxoae/E8m5Qt3V57XsB2jAdg4lm.', '21 Avenue Jean Jaurès, Toulouse', 'client', '2026-05-21 18:52:33', '2026-06-22 19:33:35', 'invite.jpg'),
(8, 'Marine Le Pen', 'marine.lepen@gmail.com', '$2y$10$TUIdC/3cUB1.dCGNE9c40.V4NAxoae/E8m5Qt3V57XsB2jAdg4lm.', '7 Rue de Strasbourg, Nantes', 'client', '2026-05-21 18:52:33', '2026-06-22 19:33:43', 'invite.jpg'),
(9, 'Emma Watson', 'emma.watson@gmail.com', '$2y$10$TUIdC/3cUB1.dCGNE9c40.V4NAxoae/E8m5Qt3V57XsB2jAdg4lm.', '30 Rue Saint-Michel, Rennes', 'client', '2026-05-21 18:52:33', '2026-06-22 19:33:51', 'invite.jpg'),
(10, 'Elon Musk', 'elon.musk@gmail.com', '$2y$10$TUIdC/3cUB1.dCGNE9c40.V4NAxoae/E8m5Qt3V57XsB2jAdg4lm.', '15 Rue du Commerce, Nice', 'client', '2026-05-21 18:52:33', '2026-06-22 19:34:03', 'invite.jpg');

-- ===========================================
-- CATEGORIES
-- ===========================================

INSERT INTO categories (id, name, created_at) VALUES
(1, 'Rivière du Mat', CURRENT_TIMESTAMP),
(2, 'Trois Rivières', CURRENT_TIMESTAMP),
(3, 'Rhum Charette', CURRENT_TIMESTAMP),
(4, 'Isautier', CURRENT_TIMESTAMP),
(5, 'Bumbu', CURRENT_TIMESTAMP),
(6, 'Rhum Prestige', CURRENT_TIMESTAMP);

-- ===========================================
-- PRODUCTS
-- ===========================================

INSERT INTO products (id, name, description, price, stock, image, category_id) VALUES
(1, 'Arrangé Goyave Litchi',
'Élaborée à partir de rhum blanc Rivière du Mât, aux notes naturelles de goyave rose, de litchi et d’épices sélectionnées. Dégustation à température ambiante ou sur glace.',
29.00, 10, 'goyave-litchi.jpg', 1),

(2, 'Arrangé Citron Vert Gingembre',
'Élaboré à partir de rhum blanc Rivière du Mât, aux extraits naturels de citron vert et de gingembre, agrémenté d’épices sélectionnées. À déguster à température ambiante ou sur glace.',
29.00, 10, 'citron-vert-gingembre.jpg', 1),

(3, 'Arrangé Vanille des Tropiques',
'Élaborée à partir de rhum Rivière du Mât, d’infusion de gousses de vanille et d’épices sélectionnées. Une recette douce et gourmande.',
29.00, 10, 'vanille.jpg', 1),

(4, 'Arrangé Ananas Caramélisé',
'Élaborée à partir de rhum Rivière du Mât, d’ananas macérés et d’épices sélectionnées. Une recette parfumée aux notes exotiques.',
29.00, 10, 'ananas.jpg', 1),

(5, 'Arrangé Mangue Passion',
'Élaborée à partir de rhum Rivière du Mât, aux notes naturelles de mangue, de fruit de la passion et d’épices sélectionnées.',
29.00, 10, 'mangue.jpg', 1),

(6, 'Arrangé Noix de Coco Torréfiée',
'Élaborée à partir de rhum Rivière du Mât, de noix de coco macérées et d’épices sélectionnées. Une recette gourmande et légèrement torréfiée.',
29.00, 10, 'noix-de-coco.jpg', 1),

(7, 'Arrangé Banane Vanillée',
'Élaborée à partir de rhum Rivière du Mât, de bananes macérées et d’une touche de vanille. Une recette ronde et délicate.',
29.00, 10, 'banane.jpg', 1),

(8, 'Rhum Bumbu XO',
'Rhum hors d’âge du Panama vieilli jusqu’à 18 ans en fûts de bourbon puis affiné en fûts de sherry espagnol. Notes de caramel, vanille, café et épices.',
59.90, 10, 'bambu-noir.jpg', 5),

(9, 'Crème de rhum Bumbu - Cream',
'Crème de rhum élaborée à partir du rhum Bumbu Original, d’épices des Caraïbes et d’une crème onctueuse. Idéale en dégustation ou en cocktail.',
47.00, 1, 'bambu-blanc.jpg', 5),

(10, 'Rhum Bumbu - The Original',
'Assemblage de rhums provenant de plusieurs îles des Caraïbes, vieilli jusqu’à 15 ans en fûts de bourbon. Notes de banane, vanille, cannelle et caramel.',
49.90, 0, 'bambu-marron.jpg', 5),

(11, 'Chamarel XO Sauternes Cask Finish',
'Rhum agricole d’exception de l’Île Maurice, vieilli puis affiné en fûts de Sauternes. Un rhum gourmand aux notes fruitées et vanillées.',
158.50, 0, 'chamarel-sauterne.jpg', 6),

(12, 'La Favorite Millésime 2015',
'Rhum agricole AOC Martinique millésimé 2015, vieilli plusieurs années en fût de chêne. Arômes boisés, vanillés et épicés.',
156.90, 0, 'millesime-2015.jpg', 6),

(13, 'Mhoba Select Reserve French Cask',
'Rhum agricole premium d’Afrique du Sud, élevé en fûts français. Une bouteille intense aux notes boisées, fruitées et épicées.',
110.50, 1, 'mhoba.jpg', 6),

(14, 'Opthimus Solera 25',
'Rhum traditionnel dominicain vieilli selon la méthode Solera pendant 25 ans. Saveurs de caramel, vanille et bois précieux.',
102.90, 1, 'opthimus-solera-25.jpg', 6),

(15, 'Simon''s Rhums',
'Création artisanale imaginée par Simon. Un rhum original réalisé avec passion pour compléter la collection de la boutique.',
79.99, 59, 'simon_rhum.jpg', 6);

-- ==========================
-- CARTS
-- ==========================

INSERT INTO carts (id, user_id, created_at) VALUES
(1,5,'2026-06-01 14:15:00'),
(2,6,'2026-06-02 10:22:00'),
(3,7,'2026-06-03 18:45:00'),
(4,8,'2026-06-04 09:30:00'),
(5,9,'2026-06-05 20:10:00');

-- ==========================
-- CART ITEMS
-- ==========================

-- ==========================
-- CART ITEMS
-- ==========================

INSERT INTO cart_items (id,carts_id,product_id,quantity) VALUES
(1,1,2,1),
(2,1,8,1),
(3,2,5,2),
(4,3,11,1),
(5,4,14,1),
(6,5,10,2);

-- ==========================
-- ORDERS
-- ==========================

INSERT INTO orders (id,user_id,total_price,created_at,status) VALUES
(1,5,88.90,'2026-05-20 16:00:00','delivered'),
(2,6,158.50,'2026-05-28 11:45:00','paid'),
(3,7,238.40,'2026-06-03 13:15:00','shipped'),
(4,8,29.00,'2026-06-08 18:20:00','pending'),
(5,9,109.80,'2026-06-12 09:40:00','delivered');

-- ==========================
-- ORDER ITEMS
-- ==========================

INSERT INTO order_items (id,order_id,product_id,quantity,price_at_purchase) VALUES
(1,1,1,1,29.00),
(2,1,10,1,49.90),
(3,2,11,1,158.50),
(4,3,8,2,59.90),
(5,3,2,4,29.00),
(6,4,4,1,29.00),
(7,5,3,2,29.00),
(8,5,9,1,47.00);

-- ==========================
-- REVIEWS
-- ==========================

INSERT INTO reviews (id,user_id,comment,created_at,product_id) VALUES
(1,5,'Excellent rhum, je recommande !','2026-06-01 20:00:00',10),
(2,6,'Très bon rapport qualité prix.','2026-06-02 12:00:00',1),
(3,7,'Livraison rapide et produit conforme.','2026-06-03 14:00:00',11),
(4,8,'Très satisfait de mon achat.','2026-06-05 19:00:00',5),
(5,9,'Goût exceptionnel.','2026-06-07 21:00:00',8);

-- ==========================
-- PRODUCT VIEWS
-- ==========================

INSERT INTO product_views (id,user_id,product_id,viewed_at) VALUES
(1,5,10,'2026-06-01 14:00:00'),
(2,5,11,'2026-06-01 14:02:00'),
(3,6,1,'2026-06-02 09:50:00'),
(4,6,5,'2026-06-02 09:52:00'),
(5,7,14,'2026-06-03 18:10:00'),
(6,8,8,'2026-06-04 11:20:00'),
(7,9,3,'2026-06-05 17:45:00'),
(8,10,13,'2026-06-06 21:10:00');

-- ==========================
-- PRODUCT RECOMMENDATIONS
-- ==========================

INSERT INTO product_recommendations (id,user_id,product_id,reason,message) VALUES
(1,5,11,'premium','Vous aimez les rhums vieux.'),
(2,6,5,'fruit','Essayez cette nouvelle saveur.'),
(3,7,8,'popular','Produit très apprécié cette semaine.'),
(4,8,10,'history','Basé sur vos précédents achats.'),
(5,9,14,'premium','Une excellente bouteille à découvrir.');

-- ==========================
-- NOTIFICATIONS
-- ==========================

INSERT INTO notifications (id,user_id,type,message) VALUES
(1,5,'order','Votre commande a été expédiée.'),
(2,6,'promo','-20% sur les rhums premium.'),
(3,7,'info','Nouvelle collection disponible.'),
(4,8,'order','Votre commande est en préparation.'),
(5,9,'promo','Livraison offerte ce week-end.');

-- ==========================
-- TICKETS
-- ==========================

INSERT INTO tickets (id,user_id,subject,status,created_at) VALUES
(1,5,'Question sur une commande','closed','2026-06-02 09:00:00'),
(2,7,'Produit reçu cassé','open','2026-06-06 15:30:00'),
(3,9,'Demande de remboursement','open','2026-06-08 10:20:00');

-- ==========================
-- TICKET MESSAGES
-- ==========================

INSERT INTO ticket_messages (id,ticket_id,sender_id,message) VALUES
(1,1,5,'Bonjour, où en est ma commande ?'),
(2,1,1,'Votre commande est en cours de livraison.'),
(3,2,7,'La bouteille est arrivée cassée.'),
(4,3,9,'Je souhaite être remboursé.');

-- ==========================
-- USER STATS
-- ==========================

INSERT INTO user_stats (id,user_id,total_orders,total_spent,total_products,total_products_bought,last_order_date) VALUES
(1,5,2,138.90,15,3,'2026-06-12'),
(2,6,1,158.50,15,1,'2026-05-28'),
(3,7,3,238.40,15,6,'2026-06-03'),
(4,8,1,29.00,15,1,'2026-06-08'),
(5,9,2,109.80,15,3,'2026-06-12'),
(6,10,0,0.00,15,0,'2026-05-01');