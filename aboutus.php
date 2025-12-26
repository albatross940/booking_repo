<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = ""; // Replace with your DB password
$dbname = "hotel_booking"; // Replace with your DB name

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch only the team leader
    $stmt = $conn->prepare("SELECT * FROM aboutus WHERE role='Founder & CEO' LIMIT 1");
    $stmt->execute();
    $teamMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    $teamMembers = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Royal B&B</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@300;400&display=swap" rel="stylesheet">
    <style>
        /* (Your existing CSS remains unchanged) */
        * {margin:0; padding:0; box-sizing:border-box;}
        body {font-family:'Roboto',sans-serif; background-color:#f9ece6; color:#2b1c0f; line-height:1.7; overflow-x:hidden;}
        .hero {position:relative; height:80vh; background:linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('https://via.placeholder.com/1920x800?text=Luxury+BnB+Suite'); background-size:cover; background-position:center; background-attachment:fixed; display:flex; align-items:center; justify-content:center; text-align:center; color:#fff; animation:fadeIn 2s ease-in-out;}
        .hero-content {transform:translateY(20px); animation:slideUpHero 1s ease-out forwards;}
        .hero h1 {font-family:'Playfair Display', serif; font-size:4.5rem; font-weight:700; letter-spacing:2px; text-shadow:3px 3px 6px rgba(0,0,0,0.4); margin-bottom:1rem;}
        .hero p {font-size:1.5rem; font-weight:300; max-width:700px; margin:0 auto; font-style:italic;}
        .container {max-width:1300px; margin:auto; padding:4rem 1rem;}
        .about-section {background:#fff; padding:4rem; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,0.15); margin-bottom:4rem; text-align:center; position:relative; overflow:hidden; border:2px solid #b89778; animation:slideUp 1.2s ease-in-out;}
        .about-section::before {content:''; position:absolute; top:0; left:0; width:100%; height:5px; background:linear-gradient(to right, #b89778, #8b5e34);}
        .about-section h2 {font-family:'Playfair Display', serif; font-size:3rem; color:#2b1c0f; margin-bottom:1.5rem;}
        .about-section p {font-size:1.2rem; color:#4a3728; max-width:900px; margin:0 auto 1.5rem;}
        .team-section {text-align:center; margin-bottom:4rem;}
        .team-section h2 {font-family:'Playfair Display', serif; font-size:3rem; color:#2b1c0f; margin-bottom:2.5rem;}
        .team-grid {display:grid; grid-template-columns:repeat(auto-fit, minmax(280px,1fr)); gap:2.5rem; justify-items:center;}
        .team-member {background:#fff; padding:2rem; border-radius:15px; box-shadow:0 6px 20px rgba(0,0,0,0.1); transition:transform 0.4s ease, box-shadow 0.4s ease; text-align:center; position:relative; overflow:hidden;}
        .team-member:hover {transform:translateY(-12px); box-shadow:0 12px 30px rgba(0,0,0,0.2);}
        .team-member::before {content:''; position:absolute; top:0; left:-100%; width:100%; height:100%; background:linear-gradient(90deg, transparent, rgba(184,151,120,0.2), transparent); transition:0.5s;}
        .team-member:hover::before {left:100%;}
        .team-member img {border-radius:50%; width:180px; height:180px; object-fit:cover; margin-bottom:1.5rem; border:5px solid #b89778; transition:transform 0.3s ease;}
        .team-member:hover img {transform:scale(1.1);}
        .team-member h3 {font-family:'Playfair Display', serif; font-size:1.9rem; color:#2b1c0f; margin-bottom:0.5rem;}
        .team-member .role {font-size:1.3rem; font-weight:400; color:#8b5e34; margin-bottom:0.5rem;}
        .team-member p {font-size:1.1rem; color:#4a3728;}
        footer {background:#2b1c0f; color:#fff; text-align:center; padding:3rem 1rem; position:relative;}
        footer::before {content:''; position:absolute; top:0; left:0; width:100%; height:4px; background:linear-gradient(to right, #b89778, #8b5e34);}
        footer p {font-size:1rem; margin-bottom:0.5rem;}
        footer a {color:#b89778; text-decoration:none; margin:0 0.7rem; font-family:'Roboto',sans-serif; transition:color 0.3s ease;}
        footer a:hover {color:#fff;}
        @keyframes fadeIn {from{opacity:0;}to{opacity:1;}}
        @keyframes slideUp {from{transform:translateY(60px);opacity:0;}to{transform:translateY(0);opacity:1;}}
        @keyframes slideUpHero {from{transform:translateY(20px);opacity:0;}to{transform:translateY(0);opacity:1;}}
        @media (max-width:768px){.hero h1{font-size:3rem;}.hero p{font-size:1.2rem;}.container{padding:2rem 1rem;}.about-section{padding:2rem;}.team-grid{grid-template-columns:1fr;}.team-member img{width:150px;height:150px;}}
    </style>
</head>
<body>
    <section class="hero">
        <div class="hero-content">
            <h1>Royal B&B</h1>
            <p>Indulge in the Art of Luxurious Hospitality</p>
        </div>
    </section>

    <div class="container">
        <div class="about-section">
            <h2>Our Royal Legacy</h2>
            <p>Royal B&B is a celebration of opulence and comfort. Inspired by the grandeur of royal palaces, we curate exclusive bed and breakfasts and boutique hotels that offer unparalleled elegance and personalized service.</p>
            <p>Our mission is to transform every stay into a majestic experience. With a global network of handpicked properties and a dedication to excellence, Royal B&B invites you to discover hospitality fit for royalty.</p>
        </div>

        <div class="team-section">
            <h2>Our Noble Team</h2>
            <div class="team-grid">
                <?php if (!empty($teamMembers)): ?>
                    <?php foreach ($teamMembers as $member): ?>
                        <div class="team-member">
                            <img src="<?php echo htmlspecialchars($member['image']); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>">
                            <h3><?php echo htmlspecialchars($member['name']); ?></h3>
                            <p class="role"><?php echo htmlspecialchars($member['role']); ?></p>
                            <p><?php echo htmlspecialchars($member['bio']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No team members found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
