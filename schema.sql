CREATE DATABASE IF NOT EXISTS putracare
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE putracare;

CREATE TABLE IF NOT EXISTS services (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  icon VARCHAR(16) NOT NULL,
  title VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY services_title_unique (title)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tips (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY tips_title_unique (title)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS animal_guides (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  icon VARCHAR(16) NOT NULL,
  animal_type VARCHAR(120) NOT NULL,
  summary TEXT NOT NULL,
  diet TEXT NOT NULL,
  common_issues TEXT NOT NULL,
  when_to_call TEXT NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY animal_guides_type_unique (animal_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS questions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NULL,
  animal_type VARCHAR(120) NOT NULL,
  question TEXT NOT NULL,
  answer TEXT NULL,
  status ENUM('new', 'answered', 'closed') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  target_vet_id INT UNSIGNED NULL,
  INDEX questions_target_vet_idx (target_vet_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  username VARCHAR(80) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin', 'receptionist', 'veteriner', 'cashier', 'inventory_staff') NOT NULL,
  linked_vet_id INT UNSIGNED NULL,
  team_label VARCHAR(80) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY users_username_unique (username),
  INDEX users_linked_vet_idx (linked_vet_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS clients (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  phone VARCHAR(60) NOT NULL,
  email VARCHAR(150) NULL,
  address VARCHAR(255) NULL,
  assigned_vet_id INT UNSIGNED NULL,
  receptionist_id INT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX clients_assigned_vet_idx (assigned_vet_id),
  INDEX clients_receptionist_idx (receptionist_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pets (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_id INT UNSIGNED NOT NULL,
  assigned_vet_id INT UNSIGNED NULL,
  name VARCHAR(120) NOT NULL,
  species VARCHAR(120) NOT NULL,
  breed VARCHAR(120) NULL,
  birthdate DATE NULL,
  photo_url VARCHAR(255) NULL,
  notes TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pets_client_fk FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
  INDEX pets_assigned_vet_idx (assigned_vet_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS appointments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  contact VARCHAR(150) NOT NULL,
  pet_type VARCHAR(120) NOT NULL,
  pet_id INT UNSIGNED NULL,
  appointment_at DATETIME NULL,
  reason VARCHAR(255) NULL,
  message TEXT NOT NULL,
  assigned_vet_id INT UNSIGNED NULL,
  receptionist_id INT UNSIGNED NULL,
  status ENUM('new', 'scheduled', 'completed', 'cancelled') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT appointments_pet_fk FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE SET NULL,
  CONSTRAINT appointments_vet_fk FOREIGN KEY (assigned_vet_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT appointments_receptionist_fk FOREIGN KEY (receptionist_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX appointments_vet_time_idx (assigned_vet_id, appointment_at),
  INDEX appointments_receptionist_idx (receptionist_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS medical_records (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pet_id INT UNSIGNED NOT NULL,
  vet_id INT UNSIGNED NOT NULL,
  diagnosis TEXT NOT NULL,
  treatment TEXT NOT NULL,
  prescription TEXT NULL,
  notes TEXT NULL,
  visit_date DATE NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT medical_pet_fk FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE,
  CONSTRAINT medical_vet_fk FOREIGN KEY (vet_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS suppliers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(140) NOT NULL,
  contact_person VARCHAR(120) NULL,
  phone VARCHAR(60) NULL,
  email VARCHAR(150) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY suppliers_name_unique (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  supplier_id INT UNSIGNED NULL,
  name VARCHAR(140) NOT NULL,
  category VARCHAR(120) NOT NULL,
  sku VARCHAR(80) NULL,
  stock_quantity INT NOT NULL DEFAULT 0,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  purchase_date DATE NULL,
  expiry_date DATE NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY products_name_unique (name),
  CONSTRAINT products_supplier_fk FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS invoices (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_id INT UNSIGNED NULL,
  cashier_id INT UNSIGNED NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  paid_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  payment_method ENUM('cash', 'card', 'transfer') NOT NULL DEFAULT 'cash',
  status ENUM('paid', 'unpaid', 'partial') NOT NULL DEFAULT 'unpaid',
  notes TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT invoices_client_fk FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE SET NULL,
  CONSTRAINT invoices_cashier_fk FOREIGN KEY (cashier_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sales (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id INT UNSIGNED NOT NULL,
  cashier_id INT UNSIGNED NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  sold_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT sales_product_fk FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
  CONSTRAINT sales_cashier_fk FOREIGN KEY (cashier_id) REFERENCES users(id) ON DELETE RESTRICT,
  INDEX sales_cashier_idx (cashier_id),
  INDEX sales_product_idx (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS product_orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id INT UNSIGNED NOT NULL,
  customer_name VARCHAR(120) NOT NULL,
  contact VARCHAR(150) NOT NULL,
  delivery_address VARCHAR(255) NOT NULL,
  payment_method ENUM('cash_on_delivery', 'credit_card') NOT NULL DEFAULT 'cash_on_delivery',
  cardholder_name VARCHAR(120) NULL,
  card_last4 CHAR(4) NULL,
  card_expiry_month TINYINT UNSIGNED NULL,
  card_expiry_year SMALLINT UNSIGNED NULL,
  pet_type VARCHAR(120) NULL,
  quantity INT NOT NULL DEFAULT 1,
  total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  notes TEXT NULL,
  status ENUM('new', 'completed', 'cancelled') NOT NULL DEFAULT 'new',
  cashier_id INT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  completed_at DATETIME NULL,
  CONSTRAINT product_orders_product_fk FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
  CONSTRAINT product_orders_cashier_fk FOREIGN KEY (cashier_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX product_orders_status_idx (status),
  INDEX product_orders_product_idx (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reviews (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  rating TINYINT UNSIGNED NOT NULL,
  review_text TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX reviews_created_idx (created_at),
  UNIQUE KEY reviews_seed_unique (customer_name, created_at),
  CONSTRAINT reviews_rating_check CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE users ADD COLUMN IF NOT EXISTS linked_vet_id INT UNSIGNED NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS team_label VARCHAR(80) NULL;
ALTER TABLE clients ADD COLUMN IF NOT EXISTS assigned_vet_id INT UNSIGNED NULL;
ALTER TABLE clients ADD COLUMN IF NOT EXISTS receptionist_id INT UNSIGNED NULL;
ALTER TABLE pets ADD COLUMN IF NOT EXISTS assigned_vet_id INT UNSIGNED NULL;
ALTER TABLE pets ADD COLUMN photo_url VARCHAR(255) DEFAULT NULL AFTER notes;
ALTER TABLE pets ADD COLUMN gender ENUM('Mashkull', 'Femër') NULL AFTER breed;
ALTER TABLE appointments ADD COLUMN IF NOT EXISTS receptionist_id INT UNSIGNED NULL;
ALTER TABLE medical_records ADD COLUMN IF NOT EXISTS visit_date DATE NULL;
ALTER TABLE medical_records ADD COLUMN next_vaccine_date DATE DEFAULT NULL AFTER prescription;
ALTER TABLE products ADD COLUMN IF NOT EXISTS purchase_date DATE NULL;
ALTER TABLE questions ADD COLUMN IF NOT EXISTS target_vet_id INT UNSIGNED NULL;
ALTER TABLE product_orders ADD COLUMN IF NOT EXISTS delivery_address VARCHAR(255) NULL AFTER contact;
ALTER TABLE product_orders ADD COLUMN IF NOT EXISTS payment_method ENUM('cash_on_delivery', 'credit_card') NOT NULL DEFAULT 'cash_on_delivery' AFTER delivery_address;
ALTER TABLE product_orders ADD COLUMN IF NOT EXISTS cardholder_name VARCHAR(120) NULL AFTER payment_method;
ALTER TABLE product_orders ADD COLUMN IF NOT EXISTS card_last4 CHAR(4) NULL AFTER cardholder_name;
ALTER TABLE product_orders ADD COLUMN IF NOT EXISTS card_expiry_month TINYINT UNSIGNED NULL AFTER card_last4;
ALTER TABLE product_orders ADD COLUMN IF NOT EXISTS card_expiry_year SMALLINT UNSIGNED NULL AFTER card_expiry_month;

INSERT INTO services (icon, title, description, sort_order) VALUES
  ('💉', 'Vaksinime dhe antiparazitarë', 'Kalendare vaksinimi për qen, mace, lepuj, zogj dhe kafshë ekzotike.', 10),
  ('🩺', 'Vizita dhe diagnoza', 'Kontrolle rutinë, analiza, ekografi bazë dhe këshilla për çdo moshë.', 20),
  ('🦷', 'Kujdes dentar', 'Pastrime dentare, trajtim i aromës së keqe dhe kontroll i mishrave të dhëmbëve.', 30),
  ('🏥', 'Kirurgji dhe sterilizime', 'Ndërhyrje të planifikuara me monitorim dhe udhëzime rikuperimi.', 40),
  ('🛒', 'Pet shop dhe farmaci', 'Ushqime, vitamina, produkte higjiene dhe barna të rekomanduara nga veterineri.', 50),
  ('🚑', 'Urgjenca', 'Ndihmë për helmime, plagë, temperaturë, vështirësi në frymëmarrje dhe dhimbje akute.', 60)
ON DUPLICATE KEY UPDATE icon = VALUES(icon), description = VALUES(description), sort_order = VALUES(sort_order);

INSERT INTO tips (title, message, sort_order) VALUES
  ('Hidratimi', 'Uji i freskët duhet ndërruar çdo ditë, sidomos gjatë verës.', 10),
  ('Ushqimi', 'Përdor ushqim sipas llojit, moshës dhe peshës; shmang ushqimet e kripura ose të ëmbla.', 20),
  ('Parandalimi', 'Vaksinat, antiparazitarët dhe kontrollet vjetore ulin rrezikun e sëmundjeve.', 30),
  ('Emergjenca', 'Në helmim, gjakderdhje, frymëmarrje të vështirë ose konvulsione telefono menjëherë klinikën.', 40)
ON DUPLICATE KEY UPDATE message = VALUES(message), sort_order = VALUES(sort_order);

INSERT INTO animal_guides (icon, animal_type, summary, diet, common_issues, when_to_call, sort_order) VALUES
  ('🐶', 'Qen', 'Kanë nevojë për vaksinim, shëtitje, socializim dhe kontroll dentar.', 'Ushqim i balancuar për qen; mos jep çokollatë, rrush, qepë ose kocka të rrezikshme.', 'Parazitë, alergji, otit, probleme dentare, obezitet.', 'Telefononi kur ka të vjella të shpeshta, gjak, kollë të rëndë, apo lodhje të papritur.', 10),
  ('🐱', 'Mace', 'Kanë nevojë për vaksina, kuti rëre të pastër dhe kontroll të traktit urinar.', 'Ushqim për mace me proteinë cilësore dhe ujë të freskët.', 'Gurë urinarë, parazitë, probleme dentare, stres.', 'Nëse macja nuk urinon, nuk ha, fshihet gjatë ose ka vështirësi në frymëmarrje.', 20),
  ('🐰', 'Lepuj', 'Dhëmbët rriten vazhdimisht, prandaj kanë nevojë për sanë dhe kontroll dentar.', 'Sanë cilësore, perime të sigurta dhe pak pellet.', 'Probleme dentare, fryrje barku, parazitë.', 'Nëse nuk ha për disa orë, ka bark të fryrë ose është shumë i plogësht.', 30),
  ('🐦', 'Zogj', 'Kërkojnë kafaz të pastër, dietë të larmishme dhe temperaturë të qëndrueshme.', 'Fara të kontrolluara, fruta/perime të sigurta dhe suplemente sipas këshillës.', 'Probleme frymëmarrjeje, pupla të dëmtuara, mungesë vitaminash.', 'Nëse rri në fund të kafazit, fryhet, nuk këndon ose merr frymë me vështirësi.', 40),
  ('🐹', 'Hamsterë dhe brejtës', 'Janë të vegjël, por kërkojnë higjienë, ushqim të saktë dhe lodra për dhëmbët.', 'Përzierje për brejtës, perime të sigurta dhe ujë në shishe.', 'Diarre, probleme dentare, plagë nga kafazi.', 'Kur nuk lëviz, nuk ha, ka diarre ose frymëmarrje të shpejtë.', 50),
  ('🐢', 'Breshka dhe reptilë', 'Kanë nevojë për temperaturë, dritë UVB dhe dietë sipas species.', 'Ushqim specifik për breshka/reptilë; kalcium sipas rekomandimit.', 'Mungesë kalciumi, probleme me guaskën, infeksione.', 'Nëse nuk ha, ka sy të mbyllur, guaskë të butë ose plagë.', 60),
  ('🐠', 'Peshq', 'Cilësia e ujit është faktori kryesor për shëndetin e peshqve.', 'Ushqim sipas llojit dhe sasi e vogël që konsumohet shpejt.', 'Ujë i ndotur, parazitë, stres, njolla në trup.', 'Kur peshqit dalin në sipërfaqe shpesh, kanë njolla ose notojnë çuditshëm.', 70),
  ('🐴', 'Kuaj dhe kafshë ferme', 'Kërkojnë kontroll të rregullt, vaksina, kujdes për thundrat dhe dietë të kontrolluar.', 'Sanë, drithëra sipas peshës dhe ujë i bollshëm.', 'Kolikë, probleme thundrash, parazitë, plagë.', 'Në dhimbje barku, çalim, temperaturë ose mungesë oreksi.', 80)
ON DUPLICATE KEY UPDATE summary = VALUES(summary), diet = VALUES(diet), common_issues = VALUES(common_issues), when_to_call = VALUES(when_to_call), sort_order = VALUES(sort_order);

INSERT INTO users (id, full_name, username, password_hash, role, linked_vet_id, team_label) VALUES
  (1, 'Arta Hoxha', 'admin', '$2y$12$3AZKX2BOMMG4jg6FCJozoOfIjGuhzPvR9ZKsd5dQ75PF2g8MEdZPu', 'admin', NULL, 'Administrim'),
  (2, 'Dr. Arben Kola', 'vet1', '$2y$12$IY6WpmJ0yJQ7uKnzYftTkelB0fnT0oyrH4LZdqh8.3kJ7j23nwZkO', 'veteriner', NULL, 'Turni 1'),
  (3, 'Dr. Elira Dervishi', 'vet2', '$2y$12$SziSbzSbcCo03HeY3MrYGetnMLecU7UQV.EKU4DchWD7TA.MIAAhq', 'veteriner', NULL, 'Turni 2'),
  (4, 'Recepsion T1', 'reception1', '$2y$12$J0bHwNS6loq.6/NHmLXIvO7hOP9u0/LyUhh5y8iRumBGp0JS58nxm', 'receptionist', 2, 'Turni 1'),
  (5, 'Recepsion T2', 'reception2', '$2y$12$B7sQTz1ITbnmoJLwwbDYcub6oKDqG5jZZnXdFyPKg9f5Exhmpwiqy', 'receptionist', 3, 'Turni 2'),
  (6, 'Bledi Leka', 'cashier1', '$2y$12$yoarJFXHSMKAhUb9ww0w5empHpWb80tQLuLsSppviZ9C7gR2tda5C', 'cashier', NULL, 'Arka/Pet shop - Turni 1'),
  (7, 'Ina Marku', 'cashier2', '$2y$12$bV3CGIA6lOlKDFI.WAp/5.anxsdy.wCfdyngEWxVTXTEEbg7YBKTS', 'cashier', NULL, 'Arka/Pet shop - Turni 2')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), username = VALUES(username), password_hash = VALUES(password_hash), role = VALUES(role), linked_vet_id = VALUES(linked_vet_id), team_label = VALUES(team_label), is_active = 1;

INSERT INTO suppliers (name, contact_person, phone, email) VALUES
  ('VetPharma Albania', 'Arben Hoxha', '+355 69 456 7890', 'info@vetpharma.al'),
  ('PetFood Market', 'Armina Musta', '+355 68 223 3445', 'orders@petfood.al'),
  ('Animal Care Supplies', 'Klodi Meta', '+355 68 889 9001', 'sales@animalcare.al'),
  ('Happy Pets Distribution', 'Ana Leka', '+355 68 556 6778', 'info@happypets.al')
ON DUPLICATE KEY UPDATE contact_person = VALUES(contact_person), phone = VALUES(phone), email = VALUES(email);

INSERT INTO products (name, category, sku, stock_quantity, price, purchase_date, expiry_date, supplier_id) VALUES
  ('Antiparazitar për qen', 'Farmaci', 'ANTI-QEN-01', 20, 1200.00, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 20 DAY), NULL),
  ('Ushqim premium mace 2kg', 'Ushqim', 'FOOD-MACE-02', 15, 1800.00, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 180 DAY), NULL),
  ('Shampo delikate për kafshë', 'Higjienë', 'HIGJ-SHAMPO-03', 18, 900.00, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 365 DAY), NULL),
  ('Lodër për qen me litar', 'Aksesorë', 'AKS-QEN-04', 30, 650.00, CURDATE(), NULL, NULL),
  ('Rërë higjienike për mace 5L', 'Higjienë', 'HIGJ-MACE-05', 25, 750.00, CURDATE(), NULL, NULL)
ON DUPLICATE KEY UPDATE category = VALUES(category), stock_quantity = VALUES(stock_quantity), price = VALUES(price), purchase_date = VALUES(purchase_date), expiry_date = VALUES(expiry_date);

INSERT INTO reviews (customer_name, rating, review_text, created_at) VALUES
  ('Elona H.', 5, 'Staf shumë i kujdesshëm dhe komunikim i qartë për vizitën e qenushit tim.', '2026-05-01 10:30:00'),
  ('Ardit K.', 5, 'Rezervimi ishte i thjeshtë dhe porosia nga pet shop-i u konfirmua shpejt.', '2026-05-04 15:20:00'),
  ('Megi D.', 4, 'Mora përgjigje të dobishme për macen dhe stafi ishte shumë korrekt.', '2026-05-09 09:10:00')
ON DUPLICATE KEY UPDATE rating = VALUES(rating), review_text = VALUES(review_text);

INSERT INTO clients (full_name, phone, email, address, assigned_vet_id, receptionist_id) VALUES
('Arta Bega', '+355 69 111 1111', 'arta@email.com', 'Durrës, Rruga 1', 2, 4),
('Blerim Hoxha', '+355 69 222 2222', 'blerim@email.com', 'Durrës, Rruga 2', 2, 4),
('Genta Marku', '+355 69 333 3333', 'genta@email.com', 'Durrës, Rruga 3', 3, 5),
('Drita Kola', '+355 69 444 4444', 'drita@email.com', 'Durrës, Rruga 4', 3, 5);

INSERT INTO pets (client_id, assigned_vet_id, name, species, breed, gender, birthdate) VALUES
(2, 2, 'Rex', 'Qen', 'Labrador', 'Mashkull', '2021-03-15'),
(2, 2, 'Luna', 'Mace', 'Persian', 'Femër', '2022-06-10'),
(3, 2, 'Max', 'Qen', 'German Shepherd', 'Mashkull', '2020-08-20'),
(4, 3, 'Bella', 'Mace', 'Siamese', 'Femër', '2023-01-05'),
(4, 3, 'Buddy', 'Qen', 'Golden Retriever', 'Mashkull', '2021-11-30'),
(5, 3, 'Mimi', 'Mace', 'Maine Coon', 'Femër', '2022-04-18');

INSERT INTO appointments (name, contact, pet_type, pet_id, appointment_at, reason, message, assigned_vet_id, receptionist_id, status) VALUES
('Arta Bega', '+355 69 111 1111', 'Qen', 1, '2026-05-23 09:00:00', 'Kontroll rutinë', 'Kontroll vjetor', 2, 4, 'scheduled'),
('Arta Bega', '+355 69 111 1111', 'Mace', 2, '2026-05-23 10:00:00', 'Vaksinë', 'Vaksinë vjetore', 2, 4, 'scheduled'),
('Blerim Hoxha', '+355 69 222 2222', 'Qen', 3, '2026-05-24 11:00:00', 'Kontroll dentar', 'Problem me dhëmbët', 2, 4, 'scheduled'),
('Genta Marku', '+355 69 333 3333', 'Mace', 4, '2026-05-23 09:30:00', 'Kontroll rutinë', 'Kontroll i përgjithshëm', 3, 5, 'scheduled'),
('Genta Marku', '+355 69 333 3333', 'Qen', 5, '2026-05-24 14:00:00', 'Vaksinë', 'Vaksinë vjetore', 3, 5, 'scheduled'),
('Drita Kola', '+355 69 444 4444', 'Mace', 6, '2026-05-25 10:30:00', 'Sterilizim', 'Operacion sterilizimi', 3, 5, 'scheduled');

INSERT INTO medical_records (pet_id, vet_id, diagnosis, treatment, prescription, next_vaccine_date, notes, visit_date) VALUES
(1, 2, 'Shëndet i mirë', 'Asnjë trajtim', 'Antiparazitar', '2027-05-01', 'Kontroll rutinë i kryer', '2026-05-01'),
(2, 2, 'Infeksion i lehtë', 'Antibiotik 5 ditë', 'Amoxicilinë 250mg', '2027-03-01', 'Të kthehet pas 1 javë', '2026-05-05'),
(4, 3, 'Shëndet i mirë', 'Asnjë trajtim', 'Antiparazitar', '2026-06-07', 'Vaksinë e ardhshme brenda 7 ditëve', '2026-05-10'),
(5, 3, 'Problem dentar', 'Pastrim dentar', 'Gel dentar', '2027-05-01', 'Kontroll pas 6 muajsh', '2026-05-12');

INSERT INTO users 
(full_name, username, password_hash, role, linked_vet_id, team_label, is_active)
VALUES
('Mira Prifti', 'inventory', '$2y$12$XU.fXjcqqb0WxJWOVgubz.Y1z53DKcIQRDrd1sjj.o/1wt3BcNqDG', 'inventory_staff', NULL, 'Magazina', 1);