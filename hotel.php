
<?php
// Current date and time
date_default_timezone_set('Asia/Kolkata');
$checkInDate = date('l, d F Y', strtotime('today')); // Monday, 28 July 2025
$checkOutDate = date('l, d F Y', strtotime('+3 days')); // Thursday, 31 July 2025

// Simulated hotel data
$hotels = [
    [
        'name' => 'TAJ Exotica Resort&spa,Andamans',
        'distance' => '0.4 km from city centre',
        'features' => 'Free cancellation · Breakfast included',
        'room' => 'Comfort room',
        'bed' => '1x king size bed',
        'bathroom' => '1x bathroom',
        'rating_text' => 'Excellent',
        'rating' => 9.6,
        'reviews' => '1592 reviews',
        'price' => 180 * 83, // Converted to INR (~₹14,940)
        'nights' => '3 nights',
        'guests' => '2 guests',
        'image' => 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/474910842.jpg?k=c6d298c434ae1f531cf41571ebcc76cc73549d9f06ff46648b7c8a745ef474b8&o=&hp=1',
        'tags' => ['#Hot deal', '#Popular'],
        'amenities' => ['3-star hotel', 'Wi-Fi', 'Air conditioning', 'Free breakfast', 'Free parking', 'Restaurant']
    ],
    [
        'name' => 'Radisson Blu Hotels,Guwahati,Assam',
        'distance' => '0.6 km from city centre',
        'features' => 'Free airport shuttle · Breakfast included',
        'room' => 'Standard room',
        'bed' => '1x queen size bed',
        'bathroom' => '1x bathroom',
        'rating_text' => 'Good',
        'rating' => 8.3,
        'reviews' => '792 reviews',
        'price' => 260 * 83, // Converted to INR (~₹21,580)
        'nights' => '3 nights',
        'guests' => '2 guests',
        'image' => 'https://radissonhotels.iceportal.com/image/radisson-blu-hotel-guwahati/exterior/16256-114051-f66057981_3XL.jpg',
        'tags' => ['#Hot deal'],
        'amenities' => ['4-star hotel', 'Wi-Fi', 'Air conditioning', 'Free breakfast', 'Free parking', 'Restaurant']
    ],
    [
        'name' => 'Silver Send Beach Resort Neil,Andaman',
        'distance' => '2.0 km from city centre',
        'features' => 'Breakfast included',
        'room' => 'Premium room',
        'bed' => '1x king size bed',
        'bathroom' => '1x bathroom',
        'rating_text' => 'Excellent',
        'rating' => 9.5,
        'reviews' => '2000 reviews',
        'price' => 420 * 83, // Converted to INR (~₹34,860)
        'nights' => '3 nights',
        'guests' => '2 guests',
        'image' => 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/384490247.jpg?k=ca0c94bdfc9e6397c7bf7842d523c4c730648a9dc7cb120991b8abc3d9c7e3cb&o=&hp=1',
        'tags' => [],
        'amenities' => ['5-star hotel', 'Wi-Fi', 'Air conditioning', 'Free breakfast', 'Restaurant']
    ],
    [
        'name' => 'White Coral Beach Resort',
        'distance' => '2.0 km from city centre',
        'features' => 'Breakfast included',
        'room' => 'Premium room',
        'bed' => '1x king size bed',
        'bathroom' => '1x bathroom',
        'rating_text' => 'Excellent',
        'rating' => 9.5,
        'reviews' => '2000 reviews',
        'price' => 420 * 83, // Converted to INR (~₹34,860)
        'nights' => '3 nights',
        'guests' => '2 guests',
        'image' => 'https://media2.thrillophilia.com/images/photos/000/287/490/original/1590667906_3.jpg?',
        'tags' => [],
        'amenities' => ['4-star hotel', 'Wi-Fi', 'Air conditioning', 'Free breakfast', 'Free parking']
    ],
    [
        'name' => 'The Leela Palace,New Delhi',
        'distance' => '2.0 km from city centre',
        'features' => 'Breakfast included',
        'room' => 'Premium room',
        'bed' => '1x king size bed',
        'bathroom' => '1x bathroom',
        'rating_text' => 'Excellent',
        'rating' => 9.5,
        'reviews' => '2000 reviews',
        'price' => 420 * 83, // Converted to INR (~₹34,860)
        'nights' => '3 nights',
        'guests' => '2 guests',
        'image' => 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/2e/1f/25/b1/exterior-day.jpg?w=900&h=500&s=1',
        'tags' => [],
        'amenities' => ['5-star hotel', 'Wi-Fi', 'Air conditioning', 'Free breakfast', 'Restaurant']
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROYAL B&B</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #e3f2fd;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: relative;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
        }
        .logo {
            font-size: 1.5em;
            font-weight: bold;
            color: #333;
        }
        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #333;
            font-size: 0.9em;
        }
        .auth-buttons button {
            padding: 5px 15px;
            margin-left: 10px;
            border: none;
            border-radius: 5px;
            background-color: #1a73e8;
            color: #fff;
            cursor: pointer;
        }
        .auth-buttons .login-btn {
            background-color: #fff;
            color: #1a73e8;
            border: 1px solid #1a73e8;
        }
        .search-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
        }
        .back-arrow {
            font-size: 1.2em;
            cursor: pointer;
        }
        .search-results {
            font-size: 0.9em;
            color: #666;
        }
        .sort-by select {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .content {
            display: flex;
        }
        .sidebar {
            width: 30%;
            padding: 20px;
            border-right: 1px solid #ddd;
        }
        .sidebar h3 {
            font-size: 1.1em;
            margin-bottom: 10px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-size: 0.9em;
            color: #666;
        }
        .form-group input {
            width: 100%;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 0.9em;
        }
        .search-btn {
            width: 100%;
            padding: 10px;
            background-color: #1a73e8;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .filters label {
            display: block;
            margin-bottom: 10px;
            font-size: 0.9em;
        }
        .filters .reset-btn {
            padding: 5px 10px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
        }
        .map-section {
            width: 100%;
            padding: 20px 0;
        }
        .hotel-list {
            width: 70%;
            padding: 20px;
        }
        .hotel-list h2 {
            font-size: 1.2em;
            margin-bottom: 20px;
            color: #333;
        }
        .hotel-card {
            display: flex;
            align-items: center;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 20px;
            background-color: #fff;
            position: relative;
        }
        .hotel-image img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px 0 0 10px;
        }
        .hotel-info {
            flex: 1;
            padding: 10px;
            display: flex;
            flex-direction: column;
        }
        .hotel-info h3 {
            margin: 0;
            font-size: 1.1em;
            color: #333;
        }
        .hotel-info .rating {
            color: #666;
            font-size: 0.9em;
            margin: 5px 0;
        }
        .hotel-info .amenities {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin: 5px 0;
        }
        .amenity {
            display: flex;
            align-items: center;
            font-size: 0.8em;
            color: #666;
        }
        .amenity span {
            margin-left: 5px;
        }
        .hotel-price {
            flex: 0 0 80px;
            text-align: right;
            padding: 10px;
            font-size: 1.1em;
            font-weight: bold;
            color: #000;
        }
        .hotel-book button {
            flex: 0 0 auto;
            padding: 8px 15px;
            background-color: #1a73e8;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9em;
            position: absolute;
            bottom: 10px;
            right: 10px;
        }
        .stars {
            color: #ff9800;
            margin-left: 5px;
        }
        .amenity .icon {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">ROYAL B&B</div>
            <nav>
                
            </nav>
            <div class="auth-buttons">
                
            </div>
        </header>
        <main>
            <div class="search-section">
                <div class="back-arrow">←</div>
                <div class="search-results">20 filtered results for Gujarat, <?php echo $checkInDate; ?> - <?php echo $checkOutDate; ?>, 2 guests, 1 room</div>
            </div>
            <div class="content">
                <aside class="sidebar">
                    <h3>Your search</h3>
                    <div class="search-form">
                        <div class="form-group">
                            <label>Destination</label>
                            <input type="text" value="Gujarat, India" readonly>
                        </div>
                        <div class="form-group">
                            <label>Check-in date</label>
                            <input type="text" value="<?php echo $checkInDate; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Check-out date</label>
                            <input type="text" value="<?php echo $checkOutDate; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Guests</label>
                            <input type="text" value="2 adults, 1 room" readonly>
                        </div>
                        <button class="search-btn">Search</button>
                    </div>
                    <h3>Popular filters</h3>
                    <div class="filters">
                        <label><input type="checkbox" checked> Breakfast included</label>
                        <label><input type="checkbox"> Budget hotel</label>
                        <label><input type="checkbox"> Free airport shuttle</label>
                        <label><input type="checkbox"> Hostel/Backpacker</label>
                        <button class="reset-btn">Reset</button>
                    </div>
                    <h3>Price per night</h3>
                    <div class="map-section">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d119648.69765096385!2d72.56134000000001!3d22.258652!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395fc8e5d4e7e0e9%3A0x5e086c614f0e9d7e!2sGujarat%2C%20India!5e0!3m2!1sen!2sin!4v1722176570!5m2!1sen!2sin" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </aside>
                <section class="hotel-list">
                    <h2>Hotels</h2>
                    <?php foreach ($hotels as $hotel): ?>
                        <div class="hotel-card">
                            <div class="hotel-image">
                                <img src="<?php echo htmlspecialchars($hotel['image']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
                            </div>
                            <div class="hotel-info">
                                <h3><?php echo htmlspecialchars($hotel['name']); ?></h3>
                                <div class="rating"><?php echo number_format($hotel['rating'] * 0.5, 1); ?> ★ (<?php echo $hotel['reviews']; ?>)</div>
                                <div class="amenities">
                                    <?php foreach ($hotel['amenities'] as $amenity): ?>
                                        <div class="amenity">
                                            <span class="icon">
                                                <?php
                                                if (strpos($amenity, 'star hotel') !== false) echo '🏨';
                                                elseif ($amenity === 'Wi-Fi') echo '📶';
                                                elseif ($amenity === 'Air conditioning') echo '❄️';
                                                elseif ($amenity === 'Free breakfast') echo '🥐';
                        elseif ($amenity === 'Free parking') echo '🅿️';
                        elseif ($amenity === 'Restaurant') echo '🍽️';
                                                ?>
                                            </span>
                                            <span><?php echo $amenity; ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="hotel-price">
                                <p>₹<?php echo number_format($hotel['price']); ?></p>
                            </div>
                            <div class="hotel-book">
                                <a href="registration.php?hotel=<?php echo urlencode($hotel['name']); ?>"><button class="book-btn">Book Now</button></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
