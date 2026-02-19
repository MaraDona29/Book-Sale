<?php
$host    = 'localhost';
$user    = 'root';
$pass    = '090522';
$dbname  = 'storematserdb';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "
    CREATE DATABASE IF NOT EXISTS $dbname;
    USE $dbname;

    -- RULE: Staff must exist before being assigned to Customers or Sales
    CREATE TABLE IF NOT EXISTS tbstaff (
        StaffID INT(11) AUTO_INCREMENT PRIMARY KEY,
        StaffName VARCHAR(100),
        Sex VARCHAR(10),
        Phone VARCHAR(20),
        StaffAddress VARCHAR(255),
        StaffPosition VARCHAR(100),
        Salary DECIMAL(10,2),
        HiredDate DATE,
        StopWork DATE,
        Photo VARCHAR(255)
    ) ENGINE=InnoDB;

    -- RULE: Customers are linked to the Staff member who registered them
    CREATE TABLE IF NOT EXISTS tbcustomer (
        CustomerID INT(11) AUTO_INCREMENT PRIMARY KEY,
        CustomerName VARCHAR(100),
        Sex VARCHAR(10),
        Phone VARCHAR(20),
        CustomerAddress VARCHAR(255),
        PassportNo VARCHAR(50),
        CardNo VARCHAR(50),
        StaffID INT(11),
        FOREIGN KEY (StaffID) REFERENCES tbstaff(StaffID) ON DELETE SET NULL
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS books (
        book_id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255),
        isbn VARCHAR(25),
        category VARCHAR(50),
        page_number SMALLINT(6),
        price DECIMAL(10,2),
        stock INT(11)
    ) ENGINE=InnoDB;

    -- RULE: Sales must track which Customer bought and which Staff sold
    CREATE TABLE IF NOT EXISTS sales (
        sale_id BIGINT(20) AUTO_INCREMENT PRIMARY KEY,
        sale_date DATETIME,
        CustomerID INT(11),
        StaffID INT(11),
        total_amount DECIMAL(10,2),
        FOREIGN KEY (CustomerID) REFERENCES tbcustomer(CustomerID),
        FOREIGN KEY (StaffID) REFERENCES tbstaff(StaffID)
    ) ENGINE=InnoDB;

    -- RULE: Saledetails links multiple Books to one Sale (Many-to-Many)
    CREATE TABLE IF NOT EXISTS saledetails (
        sale_id BIGINT(20),
        book_id INT(11),
        qty INT(11),
        unit_price DECIMAL(10,2),
        amount DECIMAL(10,2),
        PRIMARY KEY (sale_id, book_id),
        FOREIGN KEY (sale_id) REFERENCES sales(sale_id) ON DELETE CASCADE,
        FOREIGN KEY (book_id) REFERENCES books(book_id)
    ) ENGINE=InnoDB;
    ";

    $pdo->exec($sql);
    echo "Successfully imported database and applied Business Rules.";

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>