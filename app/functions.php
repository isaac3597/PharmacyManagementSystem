<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($n): string { return 'KES '.number_format((float)$n,2); }
function redirect(string $to): never { header('Location: '.BASE_URL.'/?page='.urlencode($to)); exit; }
function logged_in(): bool { return isset($_SESSION['user']); }
function require_login(): void { if(!logged_in()) redirect('login'); }
function role(): string { return $_SESSION['user']['role'] ?? ''; }
function flash(string $msg, string $type='success'): void { $_SESSION['flash']=['msg'=>$msg,'type'=>$type]; }
function csrf(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(24)); return $_SESSION['csrf']; }
function verify_csrf(): void { if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')){ http_response_code(419); exit('Invalid form token. Refresh and try again.'); } }
function audit(PDO $pdo,string $action,string $detail=''): void {
  if(!empty($_SESSION['user']['id'])) { $s=$pdo->prepare("INSERT INTO audit_logs(user_id,action,details) VALUES(?,?,?)"); $s->execute([$_SESSION['user']['id'],$action,$detail]); }
}
function init_db(PDO $pdo): void {
$pdo->exec("CREATE TABLE IF NOT EXISTS users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(160) UNIQUE NOT NULL,password VARCHAR(255) NOT NULL,role ENUM('Admin','Pharmacist','Cashier') NOT NULL DEFAULT 'Pharmacist',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE IF NOT EXISTS categories(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) UNIQUE NOT NULL) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE IF NOT EXISTS suppliers(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(150) NOT NULL,phone VARCHAR(40),email VARCHAR(150),address TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE IF NOT EXISTS medicines(id INT AUTO_INCREMENT PRIMARY KEY,sku VARCHAR(60) UNIQUE NOT NULL,name VARCHAR(180) NOT NULL,category_id INT NULL,supplier_id INT NULL,unit VARCHAR(40) DEFAULT 'Pack',buy_price DECIMAL(12,2) NOT NULL DEFAULT 0,sell_price DECIMAL(12,2) NOT NULL DEFAULT 0,quantity INT NOT NULL DEFAULT 0,reorder_level INT NOT NULL DEFAULT 10,expiry_date DATE NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL,FOREIGN KEY(supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE IF NOT EXISTS customers(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(150) NOT NULL,phone VARCHAR(40),email VARCHAR(150),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE IF NOT EXISTS sales(id INT AUTO_INCREMENT PRIMARY KEY,invoice_no VARCHAR(40) UNIQUE NOT NULL,customer_id INT NULL,user_id INT NOT NULL,subtotal DECIMAL(12,2) NOT NULL,discount DECIMAL(12,2) NOT NULL DEFAULT 0,total DECIMAL(12,2) NOT NULL,payment_method ENUM('Cash','M-Pesa','Card','Insurance') DEFAULT 'Cash',amount_paid DECIMAL(12,2) NOT NULL DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(customer_id) REFERENCES customers(id) ON DELETE SET NULL,FOREIGN KEY(user_id) REFERENCES users(id)) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE IF NOT EXISTS sale_items(id INT AUTO_INCREMENT PRIMARY KEY,sale_id INT NOT NULL,medicine_id INT NOT NULL,quantity INT NOT NULL,unit_price DECIMAL(12,2) NOT NULL,buy_price DECIMAL(12,2) NOT NULL,line_total DECIMAL(12,2) NOT NULL,FOREIGN KEY(sale_id) REFERENCES sales(id) ON DELETE CASCADE,FOREIGN KEY(medicine_id) REFERENCES medicines(id)) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE IF NOT EXISTS expenses(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(180) NOT NULL,amount DECIMAL(12,2) NOT NULL,expense_date DATE NOT NULL,notes TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE IF NOT EXISTS purchases(id INT AUTO_INCREMENT PRIMARY KEY,reference_no VARCHAR(60) NOT NULL,supplier_id INT NULL,medicine_id INT NOT NULL,quantity INT NOT NULL,buy_price DECIMAL(12,2) NOT NULL,total DECIMAL(12,2) NOT NULL,expiry_date DATE NULL,purchased_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL,FOREIGN KEY(medicine_id) REFERENCES medicines(id)) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE IF NOT EXISTS audit_logs(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NULL,action VARCHAR(100),details TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB");
if((int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn()===0){
 $s=$pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)");
 $s->execute(['System Administrator','admin@medistock.test',password_hash('Admin@123',PASSWORD_DEFAULT),'Admin']);
 $s->execute(['Demo Pharmacist','pharmacist@medistock.test',password_hash('Demo@123',PASSWORD_DEFAULT),'Pharmacist']);
 $pdo->exec("INSERT IGNORE INTO categories(name) VALUES ('Pain Relief'),('Antibiotics'),('Vitamins'),('First Aid'),('Chronic Care')");
 $pdo->exec("INSERT INTO suppliers(name,phone,email) VALUES ('Kenya Medical Supplies Demo','0712345678','orders@example.test'),('Afya Wholesale Demo','0722334455','sales@example.test')");
 $pdo->exec("INSERT INTO medicines(sku,name,category_id,supplier_id,unit,buy_price,sell_price,quantity,reorder_level,expiry_date) VALUES
 ('MED-001','Paracetamol 500mg',1,1,'Strip',18,30,120,20,'2027-10-31'),
 ('MED-002','Amoxicillin 500mg',2,1,'Capsule',65,95,55,15,'2027-06-30'),
 ('MED-003','Vitamin C 1000mg',3,2,'Bottle',180,260,32,10,'2028-02-28'),
 ('MED-004','Antiseptic Solution 100ml',4,2,'Bottle',90,140,8,10,'2027-03-31'),
 ('MED-005','Amlodipine 5mg',5,1,'Pack',75,120,45,12,'2027-12-31')");
}
}
