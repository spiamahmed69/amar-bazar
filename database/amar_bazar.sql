-- আমার বাজার — MySQL schema + seed data
-- Import in phpMyAdmin (database if0_43475595_amar_bazar on InfinityFree).
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  name_bn VARCHAR(100) NOT NULL DEFAULT '',
  image VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(200) NOT NULL UNIQUE,
  name VARCHAR(255) NOT NULL,
  category_id INT NOT NULL,
  price INT NOT NULL DEFAULT 0,
  old_price INT DEFAULT NULL,
  weights JSON,
  image VARCHAR(255) NOT NULL DEFAULT '',
  description TEXT,
  stock INT NOT NULL DEFAULT 20,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  is_bestseller TINYINT(1) NOT NULL DEFAULT 0,
  is_offer TINYINT(1) NOT NULL DEFAULT 0,
  is_new TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL DEFAULT '',
  password VARCHAR(255) NOT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id VARCHAR(20) NOT NULL UNIQUE,
  user_id INT DEFAULT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL DEFAULT '',
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(150) NOT NULL DEFAULT '',
  district VARCHAR(50) NOT NULL,
  address TEXT NOT NULL,
  notes TEXT,
  payment VARCHAR(20) NOT NULL DEFAULT 'cod',
  subtotal INT NOT NULL DEFAULT 0,
  delivery INT NOT NULL DEFAULT 0,
  total INT NOT NULL DEFAULT 0,
  status ENUM('pending','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  weight VARCHAR(50) NOT NULL DEFAULT '',
  price INT NOT NULL DEFAULT 0,
  qty INT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS blogs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(200) NOT NULL UNIQUE,
  title VARCHAR(255) NOT NULL,
  image VARCHAR(255) NOT NULL DEFAULT '',
  date VARCHAR(50) NOT NULL DEFAULT '',
  excerpt TEXT,
  body JSON
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS faqs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(255) NOT NULL,
  answer TEXT,
  sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  text TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(255) NOT NULL DEFAULT '',
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  blog_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  website VARCHAR(255) NOT NULL DEFAULT '',
  comment TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS subscribers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories (id, slug, name, name_bn, image) VALUES (1, 'spices-aromatics', 'Spices and Aromatics', 'মসলা ও সুগন্ধি', 'c06.jpeg');
INSERT INTO categories (id, slug, name, name_bn, image) VALUES (2, 'vegetables', 'Vegetables', 'সবজি ও ডাল', 'c10.jpeg');
INSERT INTO categories (id, slug, name, name_bn, image) VALUES (3, 'organic-dates', 'Organic Dates', 'অর্গানিক খেজুর', 'c02.jpeg');
INSERT INTO categories (id, slug, name, name_bn, image) VALUES (4, 'ghee-oil', 'Ghee and Oil', 'ঘি ও তেল', 'c03.jpeg');
INSERT INTO categories (id, slug, name, name_bn, image) VALUES (5, 'date-molasses', 'Date Molasses', 'খেজুরের গুড় ও মিষ্টি', 'c08.jpeg');
INSERT INTO categories (id, slug, name, name_bn, image) VALUES (6, 'fish-meat', 'Fish and Meat', 'মাছ ও মাংস', 'p21-fish.jpg');
INSERT INTO categories (id, slug, name, name_bn, image) VALUES (7, 'breakfast', 'Breakfast', 'নাশতা', 'c09.webp');
INSERT INTO categories (id, slug, name, name_bn, image) VALUES (8, 'honey', 'Honey', 'মধু', 's02.jpeg');
INSERT INTO categories (id, slug, name, name_bn, image) VALUES (9, 'rice', 'Rice', 'চাল', 'c07.webp');
INSERT INTO categories (id, slug, name, name_bn, image) VALUES (10, 'pickles', 'Pickles', 'আচার', 'p22-pickle.jpg');

INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (1, 'premium-kishmish', 'Premium কিশমিশ Natural Sweet Dry Fruit', 7, 190, 220, '[["২৫০ গ্রাম", 190], ["৫০০ গ্রাম", 349], ["১ কেজি", 649]]', 'p01.jpeg', 'রোদে শুকানো সোনালি কিশমিশ — মিষ্টি, নরম ও পুষ্টিগুণে ভরপুর। পায়েস, পোলাও, কেক কিংবা সরাসরি স্ন্যাকস হিসেবে প্রতিদিনের খাবারে অনন্য সংযোজন।', 20, 1, 0, 1, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (2, 'organic-kajubadam', 'অর্গানিক কাজুবাদাম Premium Crunchy Natural Nuts', 7, 350, 410, '[["২৫০ গ্রাম", 350], ["৫০০ গ্রাম", 679], ["১ কেজি", 1240]]', 'p02.jpeg', 'বাছাই করা বড় দানার কাজুবাদাম — খাঁটি, কুড়মুড়ে ও তেলমুক্ত। প্রোটিন ও স্বাস্থ্যকর ফ্যাটের চমৎকার উৎস, শিশুদের টিফিন থেকে বড়দের স্ন্যাকস — সবার জন্য।', 20, 1, 1, 1, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (3, 'organic-kalojira', 'Organic কালোজিরা Seed Premium Natural Pack', 1, 110, NULL, '[["১০০ গ্রাম", 110], ["২৫০ গ্রাম", 260], ["৫০০ গ্রাম", 460]]', 'p03.webp', 'খাঁটি কালোজিরা — রান্নার স্বাদ বাড়ানোর পাশাপাশি ঐতিহ্যগতভাবে নানা উপকারিতার জন্য পরিচিত। ভর্তা, তরকারি ও পরোটায় ব্যবহারে অতুলনীয় ঘ্রাণ।', 20, 0, 0, 0, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (4, 'organic-lal-ata', 'Organic লাল আটা Fresh Whole Wheat Pack', 7, 95, NULL, '[["১ কেজি", 95], ["২ কেজি", 185], ["৫ কেজি", 399]]', 'p04.webp', 'ভুসিসহ পেষাই করা লাল আটা — ফাইবারসমৃদ্ধ ও পুষ্টিকর। নরম রুটি ও পরোটার জন্য প্রতিদিনের সেরা পছন্দ, কোনো ভেজাল বা ব্লিচিং ছাড়াই।', 20, 0, 0, 0, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (5, 'premium-basmati-rice', 'Premium Basmati Rice Long Grain Aromatic', 9, 330, 380, '[["১ কেজি", 330], ["৫ কেজি", 1450]]', 'p05.webp', 'লম্বা দানার সুগন্ধি বাসমতি চাল — বিরিয়ানি, পোলাও ও কাচ্চির জন্য একদম পারফেক্ট। রান্নার পর ঝরঝরে, লম্বা ও সুগন্ধে ভরপুর প্রতিটি দানা।', 20, 1, 0, 1, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (6, 'premium-chia-seed', 'Premium Chia Seed Natural Superfood Pack', 7, 130, NULL, '[["১০০ গ্রাম", 130], ["২৫০ গ্রাম", 299], ["৫০০ গ্রাম", 499]]', 'p06.webp', 'ওমেগা-৩, ফাইবার ও প্রোটিনসমৃদ্ধ চিয়া সিড। পানি বা দুধে ভিজিয়ে, স্মুদি ও সালাদে মিশিয়ে প্রতিদিনের ডায়েটে সহজেই যোগ করুন।', 20, 1, 0, 0, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (7, 'premium-cumin-powder', 'Premium Cumin Powder 100% Natural Spice', 1, 190, 220, '[["১০০ গ্রাম", 190], ["২৫০ গ্রাম", 449], ["৫০০ গ্রাম", 799]]', 'p07.jpeg', 'তাজা জিরা বেছে নিখুঁতভাবে গুঁড়া করা — তীব্র ঘ্রাণ ও খাঁটি স্বাদ। তরকারি, ডাল ও কাবাবের স্বাদ বাড়াতে অল্প পরিমাণই যথেষ্ট।', 20, 0, 0, 1, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (8, 'premium-masoor-dal', 'Premium Masoor Dal Fresh Selected Quality', 2, 115, NULL, '[["৫০০ গ্রাম", 115], ["১ কেজি", 215], ["২ কেজি", 430]]', 'p08.jpeg', 'বাছাই করা ঝকঝকে মসুর ডাল — দ্রুত সেদ্ধ হয়, ঘন ও মজাদার ডাল রান্না হয়। প্রতিদিনের প্রোটিনের সহজ ও সাশ্রয়ী উৎস।', 20, 1, 0, 0, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (9, 'premium-mustard-oil', 'Premium Organic Mustard Oil 1 Liter', 4, 389, 449, '[["১ লিটার", 389]]', 'p09.jpeg', 'ঘানি ভাঙা খাঁটি সরিষার তেল — ঝাঁঝালো ঘ্রাণ ও গাঢ় সোনালি রং। ভর্তা, ভাজি, আচার ও প্রতিদিনের রান্নায় আসল বাংলাদেশি স্বাদ।', 20, 1, 1, 1, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (10, 'organic-turmeric-powder', 'Organic Turmeric Powder Premium Grade Pack', 1, 120, NULL, '[["১০০ গ্রাম", 120], ["২৫০ গ্রাম", 279], ["৫০০ গ্রাম", 470]]', 'p10.jpeg', 'খাঁটি হলুদ গুঁড়া — গাঢ় রং ও প্রাকৃতিক কারকিউমিনসমৃদ্ধ। রান্নায় সুন্দর রং ও ঘ্রাণের পাশাপাশি দুধের সাথে মিশিয়ে পানের জন্যও উপযোগী।', 20, 0, 0, 0, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (11, 'organic-chola-boot', 'Organic Chola Boot Premium Selected Grade', 2, 120, NULL, '[["৫০০ গ্রাম", 120], ["১ কেজি", 229], ["২ কেজি", 450]]', 'p11.jpeg', 'বড় দানার বাছাই করা ছোলা বুট — ইফতার, চটপটি ও ছোলা ভুনার জন্য সেরা। ভিজালে ফুলে ওঠে সমানভাবে, সেদ্ধ হয় নরম ও মজাদার।', 20, 0, 0, 0, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (12, 'natural-brown-sugar', 'Natural Brown Sugar Premium Unrefined Sweetener', 5, 190, NULL, '[["৫০০ গ্রাম", 190], ["১ কেজি", 360]]', 'p12.jpeg', 'আখের রস থেকে তৈরি অনপরিশোধিত ব্রাউন সুগার — প্রাকৃতিক মিনারেলসমৃদ্ধ ও হালকা ক্যারামেল স্বাদের। চা, কফি ও মিষ্টান্নে স্বাস্থ্যকর বিকল্প।', 20, 0, 0, 0, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (13, 'premium-gawa-ghee', 'Premium গাওয়া ঘি 100% Pure Quality', 4, 420, 490, '[["২৫০ গ্রাম", 420], ["৫০০ গ্রাম", 799], ["১ কেজি", 1390]]', 'p13.jpeg', 'ঐতিহ্যবাহী পদ্ধতিতে তৈরি খাঁটি গাওয়া ঘি — দানাদার, সুগন্ধি ও সোনালি। পোলাও, খিচুড়ি, হালুয়া ও মিষ্টান্নে রাজকীয় স্বাদের ছোঁয়া।', 20, 1, 1, 1, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (14, 'sundarban-modhu', 'খাঁটি সুন্দরবনের প্রাকৃতিক মধু ৫০০ গ্রাম', 8, 625, 720, '[["৫০০ গ্রাম", 625]]', 'p14.jpeg', 'সুন্দরবনের খাঁটি প্রাকৃতিক মধু — কোনো চিনি বা ভেজাল মেশানো নয়। ল্যাব টেস্টেড ও নিরাপদ, প্রতিদিন সকালে এক চামচ মধুতে থাকুন সুস্থ ও সতেজ।', 20, 1, 1, 1, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (15, 'deshi-morich-gura', 'দেশি খাঁটি মরিচ গুঁড়া প্রিমিয়াম কোয়ালিটি', 1, 140, 165, '[["১০০ গ্রাম", 140], ["২৫০ গ্রাম", 319], ["৫০০ গ্রাম", 550]]', 'p15.jpeg', 'দেশি শুকনো মরিচের খাঁটি গুঁড়া — টকটকে লাল রং ও আসল ঝাল। রং বা ভেজাল ছাড়াই প্রতিটি রান্নায় পাবেন সঠিক ঝাল ও রংয়ের ভারসাম্য।', 20, 0, 0, 1, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (16, 'organic-vegetable-box', 'Fresh Organic Vegetable Box Seasonal Mix', 2, 350, NULL, '[["৩ কেজি বক্স", 350], ["৫ কেজি বক্স", 549], ["১০ কেজি বক্স", 899]]', 'p16.jpeg', 'মৌসুমি তাজা সবজির মিক্স বক্স — সরাসরি কৃষকের ক্ষেত থেকে সংগ্রহ করা। ফরমালিনমুক্ত ও পুষ্টিগুণ অক্ষুণ্ণ রেখে যত্নে প্যাকেজিং করা হয়।', 20, 0, 0, 0, 1);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (17, 'premium-khejur', 'প্রিমিয়াম খেজুর মরিয়ম সেরা মানের', 3, 650, 750, '[["৫০০ গ্রাম", 650], ["১ কেজি", 1250]]', 'p17.png', 'নরম, মিষ্টি ও পুষ্টিগুণে ভরপুর বাছাই করা খেজুর। ইফতার, সকালের নাশতা কিংবা এনার্জি স্ন্যাকস হিসেবে প্রতিদিনের সেরা পছন্দ।', 20, 0, 0, 1, 1);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (18, 'chinigura-chal', 'চিনিগুঁড়া চাল সুগন্ধি প্রিমিয়াম', 9, 185, NULL, '[["১ কেজি", 185], ["৫ কেজি", 850]]', 'p18.jpg', 'সুগন্ধি চিনিগুঁড়া চাল — পোলাও, খিচুড়ি ও বিরিয়ানির জন্য পারফেক্ট। রান্নার পর ঝরঝরে ও সুগন্ধে ভরপুর।', 20, 0, 0, 0, 1);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (19, 'akher-gur-patali', 'আখের গুড় পাটালি খাঁটি', 5, 220, NULL, '[["৫০০ গ্রাম", 220], ["১ কেজি", 420]]', 'p19.jpg', 'খাঁটি আখের রস থেকে তৈরি গুড় পাটালি — গাঢ় রং ও প্রাকৃতিক মিষ্টি স্বাদ। পায়েস, পিঠা ও শরবতে ব্যবহারের জন্য সেরা।', 20, 0, 0, 0, 1);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (20, 'khati-narikel-tel', 'খাঁটি নারকেল তেল কোল্ড প্রেসড', 4, 450, NULL, '[["৫০০ মিলি", 450], ["১ লিটার", 850]]', 'p20.jpg', 'কোল্ড প্রেসড খাঁটি নারকেল তেল — রান্না ও চুলের যত্নে সমান উপযোগী। কোনো কেমিক্যাল বা মিশ্রণ ছাড়াই শুধু নারকেল থেকে তৈরি।', 20, 0, 0, 0, 0);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (21, 'vaja-rui-mach', 'ভাজা রুই মাছ — তাজা ও কুড়মুড়ে', 6, 420, NULL, '[["৫০০ গ্রাম", 420], ["১ কেজি", 799]]', 'p21-fish.jpg', 'তাজা রুই মাছ বেছে মসলা মাখিয়ে ভাজা — বাইরে কুড়মুড়ে, ভেতরে নরম। গরম ভাতের সাথে খাওয়ার জন্য একদম রেডি। অর্ডারের দিনই ভাজা হয়, তাই গরম গরম পৌঁছে যায়।', 15, 1, 0, 0, 1);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (22, 'kancha-amer-achar', 'কাঁচা আমের আচার — ঘরোয়া স্বাদ', 10, 180, 220, '[["২৫০ গ্রাম", 180], ["৫০০ গ্রাম", 320], ["১ কেজি", 599]]', 'p22-pickle.jpg', 'কাঁচা আম, সরিষার তেল ও ঘরোয়া মসলায় তৈরি টক-ঝাল আচার। ভাত, খিচুড়ি ও পরোটার সাথে খাওয়ার জন্য সেরা — কোনো প্রিজারভেটিভ ছাড়াই।', 20, 1, 0, 1, 1);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (23, 'khejur-gur-powder', 'খেজুরের গুড় পাউডার প্রাকৃতিক', 5, 240, NULL, '[["৫০০ গ্রাম", 240], ["১ কেজি", 450]]', 'c08.jpeg', 'খেজুরের গুড় শুকিয়ে গুঁড়া করা — পায়েস, পিঠা, চা ও মিষ্টান্নে সহজে মেশানো যায়। প্রাকৃতিক মিষ্টি স্বাদ, কোনো রং বা কেমিক্যাল ছাড়াই।', 20, 0, 0, 0, 1);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (24, 'atap-chal', 'আতপ চাল — প্রতিদিনের ভাতের জন্য', 9, 95, NULL, '[["১ কেজি", 95], ["৫ কেজি", 450], ["১০ কেজি", 850]]', 'p05.webp', 'বাছাই করা আতপ চাল — ভাত হয় ঝরঝরে ও সাদা। প্রতিদিনের খাবারের জন্য সাশ্রয়ী ও মানসম্মত।', 25, 0, 0, 0, 1);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (25, 'moshla-combo-pack', 'মসলা কম্বো প্যাক — হলুদ, মরিচ, জিরা ও ধনিয়া', 1, 899, 1050, '[["৪ × ২৫০ গ্রাম", 899], ["৪ × ৫০০ গ্রাম", 1699]]', 'promo01.jpeg', 'রান্নাঘরের চার অপরিহার্য মসলা এক প্যাকে — হলুদ, মরিচ, জিরা ও ধনিয়া গুঁড়া। প্রতিটি আলাদাভাবে প্যাক করা, খাঁটি ও তাজা ঘ্রাণের গ্যারান্টি।', 15, 1, 0, 1, 1);
INSERT INTO products (id, slug, name, category_id, price, old_price, weights, image, description, stock, is_featured, is_bestseller, is_offer, is_new) VALUES (26, 'modhu-chia-combo', 'মধু ও চিয়া সিড কম্বো — সকালের সেরা জুটি', 8, 899, 1024, '[["মধু ৫০০ গ্রাম + চিয়া ২৫০ গ্রাম", 899]]', 's02.jpeg', 'খাঁটি সুন্দরবনের মধু ও প্রিমিয়াম চিয়া সিডের কম্বো প্যাক। সকালের নাশতায় এক চামচ মধু আর ভেজানো চিয়া — দিন শুরু হোক পুষ্টি দিয়ে।', 15, 0, 0, 1, 1);

-- Demo users — CHANGE the admin password after first login!
-- admin@amarbazar.local / change-me  |  demo@amarbazar.local / demo123
-- (real bcrypt hashes, generated with PHP password_hash)
INSERT INTO users (id, name, email, phone, password, role) VALUES (1, 'Amar Bazar Admin', 'admin@amarbazar.local', '09612 345 678', '$2y$10$S2stWUk/iJzy0q20vlStUuTSJh.kQzYYdVd2HNypfmBFL/DUGnWby', 'admin');
INSERT INTO users (id, name, email, phone, password, role) VALUES (2, 'Demo Customer', 'demo@amarbazar.local', '01712345678', '$2y$10$RSu2w6S.CRupOcvTuEyLZu0rfaoP/PrudeSQRVkKCBpE.9XKWWEoi', 'customer');

INSERT INTO blogs (id, slug, title, image, date, excerpt, body) VALUES (1, 'khati-modhu-chenar-upay', 'খাঁটি মধু চেনার সহজ উপায় ও গুরুত্বপূর্ণ টিপস', 'b01.jpeg', 'August 28, 2026', 'মধু আমাদের দৈনন্দিন খাবারের একটি জনপ্রিয় প্রাকৃতিক উপাদান। চা, নাশতা, ডেজার্ট কিংবা বিভিন্ন রেসিপিতে মধু ব্যবহার করা হয়। তবে বাজারে ভেজাল মধুর ভিড়ে খাঁটি মধু চেনা অনেকের কাছেই কঠিন মনে হয়।', '["মধু আমাদের দৈনন্দিন খাবারের একটি জনপ্রিয় প্রাকৃতিক উপাদান। চা, নাশতা, ডেজার্ট কিংবা বিভিন্ন রেসিপিতে মধু ব্যবহার করা হয়। তবে বাজারে ভেজাল মধুর ভিড়ে খাঁটি মধু চেনা অনেকের কাছেই কঠিন মনে হয়।", "পানি পরীক্ষা: এক গ্লাস পানিতে এক চামচ মধু দিন। খাঁটি মধু পানিতে মিশে না গিয়ে তলায় জমা হয়, ভেজাল মধু দ্রুত পানিতে মিশে যায়। আঙুল পরীক্ষা: দুই আঙুলের মাঝে মধু নিয়ে ঘষুন — খাঁটি মধু আঠালো হয় কিন্তু ত্বকে পুরোপুরি শোষিত হয় না।", "খাঁটি মধু কখনো পুরোপুরি জমে শক্ত হয় না, তবে শীতকালে কিছুটা দানাদার হতে পারে — এটি স্বাভাবিক। সবচেয়ে নির্ভরযোগ্য উপায় হলো বিশ্বস্ত উৎস থেকে ল্যাব টেস্টেড মধু কেনা। আমার বাজারের প্রতিটি মধুর ব্যাচ সংগ্রহের পর যাচাই করে তবেই প্যাকেজিং করা হয়।"]');
INSERT INTO blogs (id, slug, title, image, date, excerpt, body) VALUES (2, 'sorishar-tel-rannay', 'সরিষার তেল কেন প্রতিদিনের রান্নায় জনপ্রিয়', 'b02.webp', 'August 28, 2026', 'সরিষার তেল বাংলাদেশের রান্নাঘরের অত্যন্ত পরিচিত একটি উপাদান। ভর্তা, ভাজি, মাছ, মাংস, আচার কিংবা বিভিন্ন ঐতিহ্যবাহী রেসিপিতে সরিষার তেলের ব্যবহার চলে আসছে যুগ যুগ ধরে।', '["সরিষার তেল বাংলাদেশের রান্নাঘরের অত্যন্ত পরিচিত একটি উপাদান। ভর্তা, ভাজি, মাছ, মাংস, আচার কিংবা বিভিন্ন ঐতিহ্যবাহী রেসিপিতে সরিষার তেলের ব্যবহার চলে আসছে যুগ যুগ ধরে। এর ঝাঁঝালো ঘ্রাণ ও স্বাদ খাবারকে দেয় এক অনন্য মাত্রা।", "ঘানি ভাঙা সরিষার তেলে থাকে প্রাকৃতিক ওমেগা-৩ ও ওমেগা-৬ ফ্যাটি অ্যাসিডের ভালো ভারসাম্য। উচ্চ তাপে রান্নার জন্য এটি উপযোগী, আর আচার সংরক্ষণেও সরিষার তেল অতুলনীয় — এর প্রাকৃতিক অ্যান্টিব্যাকটেরিয়াল গুণ আচারকে দীর্ঘদিন ভালো রাখে।", "তেল কেনার সময় রং ও ঘ্রাণ দেখে নিন — খাঁটি সরিষার তেল গাঢ় সোনালি ও ঝাঁঝালো ঘ্রাণযুক্ত হয়। আমার বাজারের সরিষার তেল ঐতিহ্যবাহী ঘানি পদ্ধতিতে ভাঙানো, কোনো কেমিক্যাল বা মিশ্রণ ছাড়াই।"]');
INSERT INTO blogs (id, slug, title, image, date, excerpt, body) VALUES (3, 'ghee-modhu-moshla-songrokkhon', 'ঘি, মধু ও মসলার সঠিক সংরক্ষণ পদ্ধতি', 'b03.jpeg', 'August 28, 2026', 'ঘি, মধু ও মসলা আমাদের রান্নাঘরের খুব পরিচিত ও প্রয়োজনীয় উপাদান। এগুলোর স্বাদ, ঘ্রাণ এবং গুণমান দীর্ঘদিন ভালো রাখতে হলে সঠিক সংরক্ষণ পদ্ধতি জানা জরুরি।', '["ঘি, মধু ও মসলা আমাদের রান্নাঘরের খুব পরিচিত ও প্রয়োজনীয় উপাদান। এগুলোর স্বাদ, ঘ্রাণ এবং গুণমান দীর্ঘদিন ভালো রাখতে হলে সঠিক সংরক্ষণ পদ্ধতি জানা জরুরি। ভুলভাবে রাখলে ঘি তিতকুটে হতে পারে, মধুতে পানি ঢুকতে পারে আর মসলা হারাতে পারে তার ঘ্রাণ।", "ঘি: শুকনো ও পরিষ্কার কাঁচের জারে, রোদ থেকে দূরে রাখুন। ভেজা চামচ কখনোই ঘিয়ের জারে ঢোকাবেন না। মধু: মুখবন্ধ জারে স্বাভাবিক তাপমাত্রায় রাখুন, ফ্রিজে রাখলে মধু জমে যেতে পারে। মসলা: বায়ুরোধী জারে, চুলার তাপ থেকে দূরে রাখুন — তাপ ও আর্দ্রতায় মসলার ঘ্রাণ দ্রুত নষ্ট হয়।", "সবসময় ছোট জারে ভাগ করে রাখলে বড় প্যাকেট বারবার খোলার প্রয়োজন হয় না, ফলে উপাদানগুলো দীর্ঘদিন তাজা থাকে। মেয়াদ শেষের আগেই ব্যবহার করার অভ্যাস করুন এবং পুরনো স্টকের আগে নতুন স্টক ব্যবহার থেকে বিরত থাকুন।"]');
INSERT INTO blogs (id, slug, title, image, date, excerpt, body) VALUES (4, 'valo-chal-dal-moshla-kenar-guide', 'ভালো চাল, ডাল ও মসলা কেনার গাইড', 'c07.webp', 'September 5, 2026', 'বাজারে গিয়ে ভালো চাল, ডাল আর মসলা চেনা অনেকের কাছেই কঠিন মনে হয়। কয়েকটি সহজ জিনিস দেখে নিলেই প্রতিবার ভালো পণ্য কিনতে পারবেন।', '["বাজারে গিয়ে ভালো চাল, ডাল আর মসলা চেনা অনেকের কাছেই কঠিন মনে হয়। কয়েকটি সহজ জিনিস দেখে নিলেই প্রতিবার ভালো পণ্য কিনতে পারবেন।", "চাল: দানা লম্বা ও সমান আকারের হলে ভালো। ভাঙা দানা বেশি থাকলে, কিংবা দানায় সাদা দাগ থাকলে সেটি এড়িয়ে চলুন। হাতে নিয়ে ঘষলে চালের গুঁড়া উঠলে বুঝবেন সেটি পুরনো স্টক। ডাল: রং উজ্জ্বল ও দানা সমান হলে ভালো। ফ্যাকাশে বা দাগযুক্ত ডাল নেবেন না।", "মসলা: ঘ্রাণই আসল পরীক্ষা। শুকনো মরিচ বা হলুদ গুঁড়া হাতে নিয়ে ঘষুন — তীব্র ও তাজা ঘ্রাণ না পেলে সেটি পুরনো। প্যাকেটের গায়ে উৎপাদনের তারিখ দেখে নিন। আমার বাজারের প্রতিটি পণ্য সংগ্রহের সময় মান যাচাই করে তবেই প্যাকেজিং করা হয়।"]');

INSERT INTO faqs (id, question, answer, sort_order) VALUES (1, 'অর্ডার করবো কীভাবে?', 'পছন্দের পণ্যের নিচে Buy Now অথবা Add to Cart চাপুন, তারপর কার্টে গিয়ে Checkout করুন। নাম, ফোন নম্বর, জেলা ও ঠিকানা দিয়ে অর্ডার কনফার্ম করলেই হবে। অ্যাকাউন্ট থাকলে লগইন করলে তথ্য আগে থেকে ভরা থাকবে।', 1);
INSERT INTO faqs (id, question, answer, sort_order) VALUES (2, 'ডেলিভারি চার্জ ও সময় কত?', 'ঢাকার ভিতরে ডেলিভারি চার্জ ৬০ টাকা, সময় ২৪ ঘণ্টার মধ্যে। ঢাকার বাইরে ১২০ টাকা, সময় ২–৩ দিন। ১,০০০ টাকা বা তার বেশি অর্ডারে সারাদেশে ডেলিভারি সম্পূর্ণ ফ্রি।', 2);
INSERT INTO faqs (id, question, answer, sort_order) VALUES (3, 'কোন কোন পেমেন্ট মাধ্যম আছে?', 'ক্যাশ অন ডেলিভারি, বিকাশ, নগদ এবং কার্ড (SSLCommerz) — চারটি মাধ্যমেই পেমেন্ট করা যায়। ক্যাশ অন ডেলিভারিতে পণ্য হাতে পেয়ে টাকা দেবেন।', 3);
INSERT INTO faqs (id, question, answer, sort_order) VALUES (4, 'পণ্য নষ্ট বা ভুল এলে কী করবো?', 'ডেলিভারির ৭ দিনের মধ্যে ক্ষতিগ্রস্ত, ভুল বা মেয়াদোত্তীর্ণ পণ্য জানালে আমরা বদলে দেবো অথবা টাকা ফেরত দেবো। পণ্যের ছবিসহ আমাদের জানান — ফোন 09612 345 678 অথবা support@amarbazar.com।', 4);
INSERT INTO faqs (id, question, answer, sort_order) VALUES (5, 'পণ্যের মান কীভাবে নিশ্চিত করা হয়?', 'আমাদের প্রতিটি পণ্য সংগ্রহের সময় যাচাই করা হয় — মধু ল্যাব টেস্টেড, মসলা ভেজালমুক্ত, তেল ঘানি ভাঙা। কোনো কেমিক্যাল বা ভেজাল মেশানো হয় না।', 5);
INSERT INTO faqs (id, question, answer, sort_order) VALUES (6, 'অর্ডার ট্র্যাক করবো কীভাবে?', 'Track Order পেজে গিয়ে আপনার অর্ডার আইডি (যেমন AMB-123456) ও বিলিং ইমেইল অথবা ফোন নম্বর দিন। লগইন করা থাকলে My Account থেকেও অর্ডারের অবস্থা দেখতে পারবেন।', 6);

INSERT INTO reviews (id, name, text) VALUES (1, 'নুসরাত', 'মধুর স্বাদ একদম প্রাকৃতিক, পরিবারের সবাই পছন্দ করেছে।');
INSERT INTO reviews (id, name, text) VALUES (2, 'রাকিব', 'মসলার ঘ্রাণ খুব ভালো, রান্নায় আসল পার্থক্য বোঝা যায়।');
INSERT INTO reviews (id, name, text) VALUES (3, 'ফাতেমা', 'সরিষার তেলটা একদম খাঁটি, ডেলিভারিও পেয়েছি সময়মতো।');
