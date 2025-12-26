<?php
// ====== DB CONNECTION ======
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hotel_booking";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ====== FETCH HOTEL DATA IF EDIT ======
$edit_hotel = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $res = $conn->query("SELECT * FROM rajasthan WHERE id=$id LIMIT 1");
    if ($res->num_rows > 0) {
        $edit_hotel = $res->fetch_assoc();
    }
}

// ====== ADD / EDIT ACTIONS ======
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    $name = $_POST['name'] ?? '';
    $location = $_POST['location'] ?? '';
    $features = $_POST['features'] ?? '';
    $room = $_POST['room'] ?? '';
    $rating_text = $_POST['rating_text'] ?? '';
    $rating = $_POST['rating'] ?? 0;
    $reviews_count = $_POST['reviews_count'] ?? '';
    $price_per_night_inr = $_POST['price_per_night_inr'] ?? 0;
    $amenities = $_POST['amenities'] ?? '';

    // ====== IMAGE UPLOAD HANDLING ======
    $image_url = $edit_hotel['image_url'] ?? ''; // keep old image by default

    if (!empty($_FILES['image_file']['name'])) {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $filename = time() . "_" . basename($_FILES['image_file']['name']);
        $target_file = $upload_dir . $filename;

        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
            $image_url = $target_file; // save new file path
        }
    }

    // ====== ADD NEW HOTEL ======
    if ($action === 'add') {
        $sql = "INSERT INTO rajasthan 
                (name, location, features, room, rating_text, rating, reviews_count, price_per_night_inr, image_url, amenities)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssdisss", $name, $location, $features, $room, $rating_text, $rating, $reviews_count, $price_per_night_inr, $image_url, $amenities);
        $stmt->execute();
        $stmt->close();
    }

    // ====== EDIT EXISTING HOTEL ======
    if ($action === 'edit' && isset($_POST['id'])) {
        $id = (int) $_POST['id'];
        $sql = "UPDATE rajasthan 
                SET name=?, location=?, features=?, room=?, rating_text=?, rating=?, reviews_count=?, price_per_night_inr=?, image_url=?, amenities=? 
                WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssdisssi", $name, $location, $features, $room, $rating_text, $rating, $reviews_count, $price_per_night_inr, $image_url, $amenities, $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ====== DELETE ACTION ======
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    // delete image file also
    $res = $conn->query("SELECT image_url FROM rajasthan WHERE id=$id");
    if ($res && $row = $res->fetch_assoc()) {
        if (file_exists($row['image_url'])) {
            unlink($row['image_url']); // delete image from folder
        }
    }

    $conn->query("DELETE FROM rajasthan WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ====== FETCH HOTELS ======
$result = $conn->query("SELECT * FROM rajasthan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Rajasthan Hotels</title>
<style>
body { font-family: Arial, sans-serif; background:#f8f9fa; padding:20px; }
h2 { color:#333; }
form { background:#fff; padding:15px; margin-bottom:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
input, textarea { width:100%; padding:8px; margin:6px 0; border:1px solid #ccc; border-radius:5px; }
button { background:#007bff; color:#fff; padding:10px 15px; border:none; border-radius:5px; cursor:pointer; }
button:hover { background:#0056b3; }
table { width:100%; border-collapse:collapse; margin-top:20px; background:#fff; }
th, td { border:1px solid #ddd; padding:10px; text-align:left; }
th { background:#007bff; color:#fff; }
tr:nth-child(even){ background:#f2f2f2; }
img { max-width:120px; border-radius:6px; }
.actions a { margin-right:10px; color:#007bff; text-decoration:none; }
.actions a:hover { text-decoration:underline; }
</style>
</head>
<body>

<h2><?= $edit_hotel ? "Edit Hotel" : "Add Hotel" ?></h2>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="<?= $edit_hotel ? "edit" : "add" ?>">
    <?php if($edit_hotel): ?>
        <input type="hidden" name="id" value="<?= $edit_hotel['id'] ?>">
    <?php endif; ?>

    <label>Hotel Name:</label>
    <input type="text" name="name" required value="<?= $edit_hotel['name'] ?? '' ?>">

    <label>Location:</label>
    <input type="text" name="location" required value="<?= $edit_hotel['location'] ?? '' ?>">

    <label>Features:</label>
    <textarea name="features"><?= $edit_hotel['features'] ?? '' ?></textarea>

    <label>Room:</label>
    <input type="text" name="room" value="<?= $edit_hotel['room'] ?? '' ?>">

    <label>Rating Text:</label>
    <input type="text" name="rating_text" value="<?= $edit_hotel['rating_text'] ?? '' ?>">

    <label>Rating (e.g. 4.5):</label>
    <input type="number" step="0.1" name="rating" value="<?= $edit_hotel['rating'] ?? '' ?>">

    <label>Reviews Count:</label>
    <input type="text" name="reviews_count" value="<?= $edit_hotel['reviews_count'] ?? '' ?>">

    <label>Price Per Night (INR):</label>
    <input type="number" name="price_per_night_inr" value="<?= $edit_hotel['price_per_night_inr'] ?? '' ?>">

    <label>Image:</label>
    <input type="file" name="image_file" accept="image/*">
    <?php if (!empty($edit_hotel['image_url'])): ?>
        <p>Current Image:</p>
        <img src="<?= htmlspecialchars($edit_hotel['image_url']) ?>" alt="Hotel" width="100">
    <?php endif; ?>

    <label>Amenities:</label>
    <textarea name="amenities"><?= $edit_hotel['amenities'] ?? '' ?></textarea>

    <button type="submit"><?= $edit_hotel ? "Update Hotel" : "Add Hotel" ?></button>
</form>

<h2>Hotel List</h2>
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Location</th>
    <th>Features</th>
    <th>Room</th>
    <th>Rating</th>
    <th>Reviews</th>
    <th>Price (₹)</th>
    <th>Image</th>
    <th>Amenities</th>
    <th>Actions</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['location']) ?></td>
    <td><?= htmlspecialchars($row['features']) ?></td>
    <td><?= htmlspecialchars($row['room']) ?></td>
    <td><?= htmlspecialchars($row['rating_text']) ?> (<?= $row['rating'] ?>)</td>
    <td><?= htmlspecialchars($row['reviews_count']) ?></td>
    <td><?= $row['price_per_night_inr'] ?></td>
    <td>
        <?php if (!empty($row['image_url']) && file_exists($row['image_url'])): ?>
            <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="Hotel">
        <?php else: ?>
            No Image
        <?php endif; ?>
    </td>
    <td><?= htmlspecialchars($row['amenities']) ?></td>
    <td class="actions">
        <a href="?edit=<?= $row['id'] ?>">Edit</a>
        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
