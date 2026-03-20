<?php
/**
 * RSS 2.0 Feed Generator
 * Niche: General Product & Service Reviews
 * Language: English
 */

// 1. Database Configuration
$host = 'localhost';
$db   = 'your_database_name';
$user = 'your_database_user';
$pass = 'your_database_password';
$charset = 'utf8mb4';

// 2. Site Information
$site_name = "Rreviews of products and services.";
$site_url  = "https://ofme.net";
$site_desc = "Rreviews of products and services.";
$site_lang = "en-us";

// 3. Database Connection (PDO)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Output valid XML even on error to avoid breaking readers
    header("Content-Type: application/rss+xml; charset=UTF-8");
    echo "<?xml version='1.0' encoding='UTF-8'?>\n<rss version='2.0'><channel><title>Error</title><description>Database connection failed</description></channel></rss>";
    exit;
}

// 4. Set Header for RSS
header("Content-Type: application/rss+xml; charset=UTF-8");

// 5. Fetch Recent Reviews (Adjust table/column names to match your DB)
// Assuming table name is 'posts' or 'reviews'
$stmt = $pdo->query("SELECT title, link, description, pub_date FROM posts ORDER BY pub_date DESC LIMIT 20");
$items = $stmt->fetchAll();

// 6. Generate RSS XML
echo "<?xml version='1.0' encoding='UTF-8'?>\n";
echo "<rss version='2.0' xmlns:atom='http://www.w3.org/2005/Atom'>\n";
echo "<channel>\n";
echo "  <title>" . htmlspecialchars($site_name) . "</title>\n";
echo "  <link>" . htmlspecialchars($site_url) . "</link>\n";
echo "  <description>" . htmlspecialchars($site_desc) . "</description>\n";
echo "  <language>" . $site_lang . "</language>\n";
echo "  <atom:link href='" . htmlspecialchars($site_url) . "/rss.php' rel='self' type='application/rss+xml' />\n";

// 7. Loop Through Items
foreach ($items as $item) {
    echo "  <item>\n";
    echo "    <title>" . htmlspecialchars($item['title']) . "</title>\n";
    echo "    <link>" . htmlspecialchars($item['link']) . "</link>\n";
    echo "    <description>" . htmlspecialchars($item['description']) . "</description>\n";
    echo "    <pubDate>" . date("r", strtotime($item['pub_date'])) . "</pubDate>\n";
    echo "    <guid isPermaLink='true'>" . htmlspecialchars($item['link']) . "</guid>\n";
    echo "  </item>\n";
}

echo "</channel>\n";
echo "</rss>";
?>
