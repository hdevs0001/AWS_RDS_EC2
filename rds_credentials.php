<?php
// ============================================================
//       ⚙️  AMAZON RDS - CONNECTION SETTINGS
//       Sirf is file mein apni RDS details paste karen
// ============================================================

// ✅ Step 1: Apna RDS Endpoint yahan paste karen
//    Example: mydb.abc123xyz.us-east-1.rds.amazonaws.com
define('DB_HOST', 'database-1.cr62omiwizl6.ap-southeast-2.rds.amazonaws.com');

// ✅ Step 2: RDS ka Port (MySQL ke liye default: 3306)
define('DB_PORT', '3306');

// ✅ Step 3: RDS ka Database Username
//    (AWS RDS create karte waqt jo username set kiya tha)
define('DB_USER', 'admin');

// ✅ Step 4: RDS ka Database Password
define('DB_PASS', 'admin123');

// ✅ Step 5: Database ka naam
//    (Pehli baar ke liye 'royal_rituals' rakhen, setup.php khud bana dega)
define('DB_NAME', 'royal_rituals');

// ============================================================
//   ⛔ Neeche kuch mat badlen — yeh automatic hai
// ============================================================
define('DB_CHARSET', 'utf8mb4');
?>
