<?php
require 'db.php';

$hero_desc = "A Double Degree student in Accounting and Information Systems with a strong track record in adaptive leadership and digital innovation. As the Pioneer and Junior President of JCI SCU, and a Top 100 Google Student Ambassador, I am experienced in leading teams, designing work programs, and communicating tech initiatives to a broad audience. Backed by hands on experience in digital PR and system development, I am passionate about bringing data-driven perspectives and creative execution to deliver impactful campaigns.";

$about1 = "Most people choose between logic and creativity. I prefer to use both. Balancing a dual degree in Accounting and Information Systems taught me how to decode complex data and build efficient systems. But my real drive comes from bringing those numbers to life.";

$about2 = "Whether I'm analyzing engagement metrics to craft digital campaigns, driving tech awareness as a Google Student Ambassador, or leading youth initiatives at JCI SCU, I don’t just follow trends, I execute strategies that connect with people. I thrive in fast paced environments where I can turn analytical insights into authentic, impactful actions.";

$settings = [
    'hero_desc' => $hero_desc,
    'about_desc1' => $about1,
    'about_desc2' => $about2
];

foreach ($settings as $key => $val) {
    // Upsert logic
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM portfolio_settings WHERE key_name = ?");
    $stmt->execute([$key]);
    if ($stmt->fetchColumn() > 0) {
        $up = $pdo->prepare("UPDATE portfolio_settings SET value_text = ? WHERE key_name = ?");
        $up->execute([$val, $key]);
    } else {
        $ins = $pdo->prepare("INSERT INTO portfolio_settings (key_name, value_text) VALUES (?, ?)");
        $ins->execute([$key, $val]);
    }
}

echo "Database texts updated successfully.";
?>
