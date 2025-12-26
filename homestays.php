<?php
session_start();
// Include the database connection file
include 'db_connect.php'; // Adjust path if necessary

// Current date and time (can be dynamic based on search input)
date_default_timezone_set('Asia/Kolkata');
$checkInDate = date('l, d F Y', strtotime('today')); 
$checkOutDate = date('l, d F Y', strtotime('+3 days')); 

// Fetch unique locations from the database for the dropdown
$locations = [];
$sql_locations = "SELECT DISTINCT location FROM homestays ORDER BY location ASC";
$result_locations = $conn->query($sql_locations);
if ($result_locations->num_rows > 0) {
    while ($row = $result_locations->fetch_assoc()) {
        $locations[] = $row['location'];
    }
}
$result_locations->close();

// Determine the current location (empty string means all hotels)
$current_location = isset($_POST['destination']) ? $_POST['destination'] : '';

// Fetch hotels from the database
$hotels = [];
if ($current_location) {
    // Filter by selected location
    $sql = "SELECT * FROM homestays WHERE location = ? ORDER BY name ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $current_location);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Fetch all hotels if no location is selected
    $sql = "SELECT * FROM homestays ORDER BY name ASC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
}

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $row['amenities'] = $row['amenities'] ? explode(',', $row['amenities']) : [];
        $hotels[] = $row;
    }
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROYAL B&B</title>
    <style>
        /* General Page Styling */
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

        /* Header */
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

        /* Search Section */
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

        /* Content Layout */
        .content {
            display: flex;
        }

        /* Sidebar */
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

        .form-group input,
        .form-group select {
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

        /* Filters */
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

        /* Map */
        .map-section {
            width: 100%;
            padding: 20px 0;
        }

        .map-section a {
            display: block;
            margin-top: 10px;
            font-size: 0.9em;
            color: #1a73e8;
            text-decoration: none;
        }

        .map-section a:hover {
            text-decoration: underline;
        }

        /* Hotel List */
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
            <?php include 'navbar.php'; ?>
        </header>
        

        <main>
            <div class="search-section">
                <div class="back-arrow">←</div>
                <div class="search-results">
                    <?php echo count($hotels); ?> filtered results for 
                    <?php echo $current_location ? htmlspecialchars($current_location) : 'All Locations'; ?>, 
                    <?php echo $checkInDate; ?> - <?php echo $checkOutDate; ?>, 
                    2 guests, 1 room
                </div>
            </div>

            <div class="content">
                <!-- Sidebar -->
                <aside class="sidebar">
                    <h3>Your search</h3>
                    <form class="search-form" method="POST" action="">
                        <div class="form-group">
                            <label for="destination">Destination</label>
                            <select name="destination" id="destination">
                                <option value="" <?php echo !$current_location ? 'selected' : ''; ?>>All Locations</option>
                                <?php foreach ($locations as $location): ?>
                                    <option value="<?php echo htmlspecialchars($location); ?>" <?php echo $current_location === $location ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($location); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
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
                        <button type="submit" class="search-btn">Search</button>
                    </form>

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
                        <a href="https://www.google.com/maps/place/India/@20.593684,78.96288,5z/data=!3m1!4b1!4m5!3m4!1s0x30635ff06b97b867:0x3f3c2637e2e2d3!8m2!3d20.593684!4d78.96288" target="_blank">View India Map</a>
                    </div>
                </aside>

                <!-- Hotel List -->
                <section class="hotel-list">
                    <h2>Hotels <?php echo $current_location ? htmlspecialchars($current_location) : 'All Destinations'; ?></h2>
                    <?php if (empty($hotels)): ?>
                        <p>No hotels found for this location.</p>
                    <?php else: ?>
                        <?php foreach ($hotels as $hotel): ?>
                            <div class="hotel-card">
                                <div class="hotel-image">
                                    <img src="<?php echo htmlspecialchars($hotel['image_url']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
                                </div>
                                <div class="hotel-info">
                                    <h3><?php echo htmlspecialchars($hotel['name']); ?></h3>
                                    <div class="rating">
                                        <?php echo number_format($hotel['rating'] * 0.5, 1); ?> ★ 
                                        (<?php echo $hotel['reviews_count']; ?> reviews)
                                    </div>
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
                                                <span><?php echo htmlspecialchars($amenity); ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="hotel-price">
                                    <p>₹<?php echo number_format($hotel['price_per_night_inr']); ?></p>
                                </div>
                                <div class="hotel-book">
                                   <!-- <a href="registration.php?hotel_id=<?php echo $hotel['id']; ?>&hotel_name=<?php echo urlencode($hotel['name']); ?>">
                                        <button class="book-btn">Book Now</button>-->
                                        <a href="rgs.php?type=homestays&id=<?php echo urlencode($hotel['id']);  ?>&hotel_name=<?php echo urlencode($hotel['name']); ?>&price=<?php echo urlencode($hotel['price_per_night_inr']); ?>">

                                       <button class="book-btn" >Book Now</button>
    
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </section>
            </div>
        </main>
    </div>
</body>
</html>

<?php
// Close the database connection at the very end of the script
$conn->close();
?>
