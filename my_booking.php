<?php
session_start();
include 'db_connect.php';

$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

// Fetch bookings with property details
$sql = "SELECT b.*,
        CASE 
          WHEN b.property_type='hotels1' THEN (SELECT name FROM hotels1 WHERE id=b.property_id)
          WHEN b.property_type='villas' THEN (SELECT name FROM villas WHERE id=b.property_id)
          WHEN b.property_type='homestays' THEN (SELECT name FROM homestays WHERE id=b.property_id)
        END AS property_name,
        CASE 
          WHEN b.property_type='hotels1' THEN (SELECT price_per_night_inr FROM hotels1 WHERE id=b.property_id)
          WHEN b.property_type='villas' THEN (SELECT price_per_night_inr FROM villas WHERE id=b.property_id)
          WHEN b.property_type='homestays' THEN (SELECT price_per_night_inr FROM homestays WHERE id=b.property_id)
        END AS property_price,
        CASE 
          WHEN b.property_type='hotels1' THEN (SELECT image_url FROM hotels1 WHERE id=b.property_id)
          WHEN b.property_type='villas' THEN (SELECT image_url FROM villas WHERE id=b.property_id)
          WHEN b.property_type='homestays' THEN (SELECT image_url FROM homestays WHERE id=b.property_id)
        END AS property_image,
        CASE 
          WHEN b.property_type='hotels1' THEN (SELECT location FROM hotels1 WHERE id=b.property_id)
          WHEN b.property_type='villas' THEN (SELECT location FROM villas WHERE id=b.property_id)
          WHEN b.property_type='homestays' THEN (SELECT location FROM homestays WHERE id=b.property_id)
        END AS property_location,
        CASE 
          WHEN b.property_type='hotels1' THEN (SELECT rating FROM hotels1 WHERE id=b.property_id)
          WHEN b.property_type='villas' THEN (SELECT rating FROM villas WHERE id=b.property_id)
          WHEN b.property_type='homestays' THEN (SELECT rating FROM homestays WHERE id=b.property_id)
        END AS property_rating,
        CASE 
          WHEN b.property_type='hotels1' THEN (SELECT reviews_count FROM hotels1 WHERE id=b.property_id)
          WHEN b.property_type='villas' THEN (SELECT reviews_count FROM villas WHERE id=b.property_id)
          WHEN b.property_type='homestays' THEN (SELECT reviews_count FROM homestays WHERE id=b.property_id)
        END AS property_reviews
        FROM my_bookings b
        WHERE " . ($user_id ? "b.user_id=?" : "b.session_id=?") . "
        ORDER BY b.booked_at DESC";

$stmt = $conn->prepare($sql);
if ($user_id) {
    $stmt->bind_param("i", $user_id);
} else {
    $stmt->bind_param("s", $session_id);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <style>
        body { font-family: Arial; background:#f9f9f9; margin:0; padding:0; }
        h1 { text-align:center; padding:20px 0; }
        .card { display:flex; align-items:center; justify-content:space-between;
            background:#fff; border:1px solid #ddd; border-radius:10px;
            padding:15px; margin:15px auto; width:80%; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        .card img { width:200px; height:140px; object-fit:cover; border-radius:8px; }
        .details { flex:1; padding:0 20px; }
        .details h2 { margin:0; font-size:20px; }
        .details p { margin:5px 0; color:#555; }
        .price { font-size:22px; font-weight:bold; color:black; }
        .book-btn { background:#28a745; color:white; border:none; padding:10px 18px; border-radius:6px; cursor:not-allowed; }
    </style>
</head>
<body>

<h1>My Bookings</h1>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>

        <?php
        // Handle both online URLs and local images
        $image = $row['property_image'];
        if (!preg_match('/^https?:\/\//', $image)) {
            $image = "uploads/" . $image;
        }
        ?>

        <div class="card">
            <img src="<?php echo htmlspecialchars($image); ?>" alt="Property Image">
            <div class="details">
                <h2><?php echo htmlspecialchars($row['property_name'] . ", " . $row['property_location']); ?></h2>
                <p>⭐ <?php echo htmlspecialchars($row['property_rating']); ?> (<?php echo htmlspecialchars($row['property_reviews']); ?> reviews)</p>
                <p>Type: <?php echo ucfirst($row['property_type']); ?> · WiFi · AC · Free breakfast · Parking · Restaurant</p>
            </div>
            <div>
                <p class="price">₹<?php echo htmlspecialchars($row['property_price']); ?></p>
                <button class="book-btn" disabled>Booked</button>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
<p style="text-align:center; padding:20px;">No bookings yet!</p>
<?php endif; ?>

</body>
</html>
