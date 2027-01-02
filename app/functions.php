<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($n): string { return 'KES '.number_format((float)$n,2); }
function redirect(string $to): never {
    // Keep the page name separate from any query-string parameters.
    // Example: redirect('receipt&id=12&print=1') becomes
    // ?page=receipt&id=12&print=1 instead of one encoded page value.
    $parts = explode('&', $to, 2);
    $page = array_shift($parts);
    $params = [];
    if (!empty($parts[0])) {
        parse_str($parts[0], $params);
    }
    $params = ['page' => $page] + $params;
    header('Location: ' . BASE_URL . '/?' . http_build_query($params));
    exit;
}
function logged_in(): bool { return isset($_SESSION['user']); }
function require_login(): void { if(!logged_in()) redirect('login'); }
function role(): string { return $_SESSION['user']['role'] ?? ''; }
function flash(string $msg, string $type='success'): void { $_SESSION['flash']=['msg'=>$msg,'type'=>$type]; }
function csrf(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(24)); return $_SESSION['csrf']; }
function verify_csrf(): void { if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')){ http_response_code(419); exit('Invalid form token. Refresh and try again.'); } }
function audit(PDO $pdo,string $action,string $detail=''): void {
  if(!empty($_SESSION['user']['id'])) { $s=$pdo->prepare("INSERT INTO audit_logs(user_id,action,details) VALUES(?,?,?)"); $s->execute([$_SESSION['user']['id'],$action,$detail]); }
}
function can(string $page): bool {
  $cashier=['dashboard','sales','save_sale','receipt','customers','save_customer','stk','void','cashup','credit','account','login','logout'];
  $pharm=['medicines','save_medicine','purchases','save_restock','suppliers','save_supplier','expiry','remove_expired','save_batch','rx','stocktake','reorder','slow'];
  return role()==='Admin' || in_array($page,$cashier,true) || (role()==='Pharmacist' && in_array($page,$pharm,true));
}
function add_column(PDO $pdo,string $t,string $c,string $def): void {
  if(!$pdo->query("SHOW COLUMNS FROM `$t` LIKE '$c'")->fetch()) $pdo->exec("ALTER TABLE `$t` ADD `$c` $def");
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
$pdo->exec("CREATE TABLE IF NOT EXISTS expired_stock_removals(id INT AUTO_INCREMENT PRIMARY KEY,medicine_id INT NOT NULL,medicine_name VARCHAR(180) NOT NULL,sku VARCHAR(60) NOT NULL,quantity_removed INT NOT NULL,buy_price DECIMAL(12,2) NOT NULL,expiry_date DATE NOT NULL,reason VARCHAR(255) NOT NULL DEFAULT 'Expired stock write-off',removed_by INT NULL,removed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(medicine_id) REFERENCES medicines(id),FOREIGN KEY(removed_by) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB");
add_column($pdo,'users','active','TINYINT NOT NULL DEFAULT 1');
add_column($pdo,'users','failed_attempts','INT NOT NULL DEFAULT 0');
add_column($pdo,'users','locked_until','DATETIME NULL');
add_column($pdo,'sales','payment_ref','VARCHAR(20) NULL');
$pdo->exec("CREATE TABLE IF NOT EXISTS settings(name VARCHAR(40) PRIMARY KEY,value VARCHAR(100)) ENGINE=InnoDB");
if($pdo->query("SELECT 1 FROM settings WHERE name='seeded'")->fetch()) return;
if((int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn()===0){
 $s=$pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)");
 $s->execute(['System Administrator','admin@medistock.test',password_hash('Admin@123',PASSWORD_DEFAULT),'Admin']);
 $s->execute(['Pharmacist','pharmacist@medistock.test',password_hash('Demo@123',PASSWORD_DEFAULT),'Pharmacist']);
$pdo->exec("INSERT IGNORE INTO categories(name) VALUES ('Pain Relief'),('Antibiotics'),('Vitamins'),('First Aid'),('Chronic Care')");
 $pdo->exec("INSERT INTO suppliers(name,phone,email) VALUES ('Kenya Medical Supplies','0712345678','orders@example.test'),('Afya Wholesale','0722334455','sales@example.test')");
 $pdo->exec("INSERT INTO medicines(sku,name,category_id,supplier_id,unit,buy_price,sell_price,quantity,reorder_level,expiry_date) VALUES
 ('MED-001','Paracetamol 500mg',1,1,'Strip',18,30,120,20,'2027-10-31'),
 ('MED-002','Amoxicillin 500mg',2,1,'Capsule',65,95,55,15,'2027-06-30'),
 ('MED-003','Vitamin C 1000mg',3,2,'Bottle',180,260,32,10,'2028-02-28'),
 ('MED-004','Antiseptic Solution 100ml',4,2,'Bottle',90,140,8,10,'2027-03-31'),
 ('MED-005','Amlodipine 5mg',5,1,'Pack',75,120,45,12,'2027-12-31')");
}
// Add a larger, clearly marked demonstration catalogue on first and subsequent launches.
// INSERT IGNORE makes this safe to run repeatedly without duplicating stock or customers.
// Clean up display names from earlier seed versions without changing stock or customer history.
$pdo->exec("UPDATE suppliers SET name=TRIM(REPLACE(REPLACE(name,'Demo Supplier - ',''),' Demo','')) WHERE name LIKE '%Demo%'");
$pdo->exec("UPDATE customers SET name=TRIM(REPLACE(name,' Demo Customer','')) WHERE name LIKE '%Demo Customer%'");
$pdo->exec("UPDATE users SET name='Pharmacist' WHERE email='pharmacist@medistock.test' AND name='Demo Pharmacist'");
$pdo->exec("INSERT IGNORE INTO categories(name) VALUES ('Pain Relief'),('Antibiotics'),('Vitamins'),('First Aid'),('Chronic Care'),('Allergy & Cold'),('Digestive Health'),('Skin Care'),('Medical Supplies'),('Eye & Ear Care')");
$pdo->exec("INSERT IGNORE INTO suppliers(name,phone,email,address) VALUES
 ('Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya'),
 ('MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya'),
 ('CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya')");
$demoMedicines = [
 ['MED-006','Ibuprofen 200mg','Pain Relief','Tablet',22,40,75,15,'2027-11-30'],['MED-007','Diclofenac 50mg','Pain Relief','Tablet',35,60,60,12,'2027-09-30'],['MED-008','ORS Sachets','Digestive Health','Sachet',12,25,100,20,'2028-01-31'],['MED-009','Cetirizine 10mg','Allergy & Cold','Tablet',20,35,80,15,'2027-08-31'],['MED-010','Loratadine 10mg','Allergy & Cold','Tablet',25,45,50,10,'2027-12-31'],['MED-011','Cough Syrup 100ml','Allergy & Cold','Bottle',95,150,35,8,'2027-07-31'],['MED-012','Zinc Tablets 20mg','Vitamins','Pack',80,130,40,10,'2028-03-31'],['MED-013','Multivitamin Tablets','Vitamins','Bottle',210,300,28,8,'2028-04-30'],['MED-014','Vitamin B Complex','Vitamins','Bottle',140,220,30,8,'2028-02-28'],['MED-015','Omeprazole 20mg','Digestive Health','Capsule',45,75,65,12,'2027-10-31'],['MED-016','Antacid Suspension 200ml','Digestive Health','Bottle',110,170,25,6,'2027-06-30'],['MED-017','Loperamide 2mg','Digestive Health','Capsule',18,35,45,10,'2027-09-30'],['MED-018','Hydrocortisone Cream 1%','Skin Care','Tube',85,140,22,6,'2027-12-31'],['MED-019','Clotrimazole Cream 1%','Skin Care','Tube',70,120,30,8,'2027-11-30'],['MED-020','Calamine Lotion 100ml','Skin Care','Bottle',90,145,18,5,'2028-01-31'],['MED-021','Povidone Iodine 100ml','First Aid','Bottle',100,160,24,6,'2027-08-31'],['MED-022','Cotton Wool 100g','Medical Supplies','Pack',55,90,50,10,'2029-01-31'],['MED-023','Gauze Swabs','Medical Supplies','Pack',45,80,70,15,'2029-01-31'],['MED-024','Adhesive Bandages','First Aid','Pack',35,60,90,20,'2029-01-31'],['MED-025','Digital Thermometer','Medical Supplies','Piece',250,380,15,4,NULL],['MED-026','Surgical Face Masks','Medical Supplies','Box',180,280,20,5,'2029-01-31'],['MED-027','Eye Lubricant Drops','Eye & Ear Care','Bottle',160,240,16,4,'2027-07-31'],['MED-028','Ear Drops','Eye & Ear Care','Bottle',130,200,14,4,'2027-09-30'],['MED-029','Salbutamol Inhaler','Chronic Care','Piece',320,450,12,3,'2027-10-31'],['MED-030','Losartan 50mg','Chronic Care','Tablet',90,140,38,8,'2027-12-31']
];
$catStmt=$pdo->prepare('SELECT id FROM categories WHERE name=?');
$supStmt=$pdo->prepare('SELECT id FROM suppliers WHERE name=?');
$insMed=$pdo->prepare('INSERT IGNORE INTO medicines(sku,name,category_id,supplier_id,unit,buy_price,sell_price,quantity,reorder_level,expiry_date) VALUES(?,?,?,?,?,?,?,?,?,?)');
foreach($demoMedicines as $i=>$m){$catStmt->execute([$m[2]]);$catId=(int)$catStmt->fetchColumn();$supName=['Afya Distributors','MedSource Kenya','CarePlus Wholesale'][$i%3];$supStmt->execute([$supName]);$supId=(int)$supStmt->fetchColumn();$insMed->execute([$m[0],$m[1],$catId,$supId,$m[3],$m[4],$m[5],$m[6],$m[7],$m[8]]);}
$demoCustomers = [
 ['Amina','0701000001','amina.demo@example.test'],['Brian','0701000002','brian.demo@example.test'],['Carol','0701000003','carol.demo@example.test'],['David','0701000004','david.demo@example.test'],['Esther','0701000005','esther.demo@example.test'],['Faith','0701000006','faith.demo@example.test'],['George','0701000007','george.demo@example.test'],['Hannah','0701000008','hannah.demo@example.test'],['Ian','0701000009','ian.demo@example.test'],['Joy','0701000010','joy.demo@example.test'],['Kevin','0701000011','kevin.demo@example.test'],['Lydia','0701000012','lydia.demo@example.test'],['Martin','0701000013','martin.demo@example.test'],['Naomi','0701000014','naomi.demo@example.test'],['Peter','0701000015','peter.demo@example.test']
];
$insCustomer=$pdo->prepare('INSERT INTO customers(name,phone,email) SELECT ?,?,? WHERE NOT EXISTS (SELECT 1 FROM customers WHERE phone=?)');
foreach($demoCustomers as $c){$insCustomer->execute([$c[0],$c[1],$c[2],$c[1]]);}
$pdo->exec("INSERT IGNORE INTO settings VALUES('seeded','1')");
}
