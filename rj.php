<?php
// Include the database connection file
include 'db_connect.php'; // Adjust path if necessary

// Current date and time (can be dynamic based on search input)
date_default_timezone_set('Asia/Kolkata');
$checkInDate = date('l, d F Y', strtotime('today')); // e.g., Saturday, 02 August 2025
$checkOutDate = date('l, d F Y', strtotime('+3 days')); // e.g., Tuesday, 05 August 2025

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
    $sql = "SELECT * FROM rajasthan WHERE location = ? ORDER BY name ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $current_location);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Fetch all hotels if no location is selected
    $sql = "SELECT * FROM rajasthan ORDER BY name ASC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
}

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Convert comma-separated strings back to arrays for display
        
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
    <title>Royal B&B - Hotels</title>
    <style>
        /* Reset & basic styles */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Arial', sans-serif; }
        body { background: #f7f7f7; color: #333; }
        a { text-decoration: none; color: inherit; }

        /* Layout */
        .container { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background: #fff; padding: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .main { flex: 1; padding: 20px; }

        /* Sidebar elements */
        .sidebar h2 { margin-bottom: 20px; color: #b45f04; }
        .filter-group { margin-bottom: 20px; }
        .filter-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .filter-group input[type="checkbox"] { margin-right: 10px; }
        .filter-group input[type="range"] { width: 100%; }

        /* Property cards */
        .property-card { background: #fff; border-radius: 10px; overflow: hidden; margin-bottom: 20px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .property-card:hover { transform: translateY(-5px); }
        .property-image { width: 100%; height: 180px; object-fit: cover; }
        .property-details { padding: 15px; }
        .property-details h3 { color: #b45f04; margin-bottom: 10px; }
        .property-details p { font-size: 14px; margin-bottom: 10px; }
        .property-details .price { font-weight: bold; color: #27ae60; margin-bottom: 10px; }
        .book-btn { display: inline-block; background: #b45f04; color: #fff; padding: 8px 15px; border-radius: 5px; transition: background 0.3s; }
        .book-btn:hover { background: #e67e22; }

        /* Map */
        .map-container { width: 100%; height: 400px; margin-top: 20px; border-radius: 10px; overflow: hidden; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Filter Hotels</h2>

            <!-- Price Filter -->
            <div class="filter-group">
                <label>Price Range</label>
                <input type="range" min="500" max="10000" value="5000" step="100" id="priceRange">
                <p>Max Price: ₹<span id="priceValue">5000</span></p>
            </div>

            <!-- Amenities Filter -->
            <div class="filter-group">
                <label>Amenities</label>
                <label><input type="checkbox" name="amenities[]" value="wifi"> WiFi</label>
                <label><input type="checkbox" name="amenities[]" value="pool"> Pool</label>
                <label><input type="checkbox" name="amenities[]" value="parking"> Parking</label>
                <label><input type="checkbox" name="amenities[]" value="restaurant"> Restaurant</label>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main">
            <h1>Available Hotels</h1>

            <?php
            // Fetch hotels from database
            $query = "SELECT * FROM hotels1";
            $result = $conn->query($query);

            if ($result->num_rows > 0) {
                while($hotel = $result->fetch_assoc()) {
                    echo '
                    <div class="property-card">
                        <img class="property-image" src="uploads/'.$hotel['image'].'" alt="'.$hotel['name'].'">
                        <div class="property-details">
                            <h3>'.$hotel['name'].'</h3>
                            <p>'.$hotel['city'].'</p>
                            <p class="price">₹'.$hotel['price'].' per night</p>
                            <a class="book-btn" href="rgs.php?type=hotels1&id='.$hotel['id'].'&hotel_name='.urlencode($hotel['name']).'">Book Now</a>
                        </div>
                    </div>
                    ';
                }
            } else {
                echo "<p>No hotels available.</p>";
            }
            ?>

            <!-- Map Placeholder -->
            <div class="map-container" id="map">
                <!-- You can integrate Google Maps or Leaflet here -->
            </div>
        </div>
    </div>

    <script>
        // Price Range display
        const priceRange = document.getElementById('priceRange');
        const priceValue = document.getElementById('priceValue');
        priceRange.addEventListener('input', () => {
            priceValue.textContent = priceRange.value;
        });
    </script>
</body>
</html>
