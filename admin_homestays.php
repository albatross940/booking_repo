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

// ====== FETCH HOMESTAY DATA IF EDIT ======
$edit_homestay = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $res = $conn->query("SELECT * FROM homestays WHERE id=$id LIMIT 1");
    if ($res->num_rows > 0) {
        $edit_homestay = $res->fetch_assoc();
    }
}

// ====== ADD / EDIT ACTIONS ======
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Collect input
    $name = $_POST['name'] ?? '';
    $location = $_POST['location'] ?? '';
    $features = $_POST['features'] ?? '';
    $room = $_POST['room'] ?? '';
    $rating_text = $_POST['rating_text'] ?? '';
    $rating = $_POST['rating'] ?? 0;
    $reviews_count = $_POST['reviews_count'] ?? '';
    $price_per_night_inr = $_POST['price_per_night_inr'] ?? 0;
    $amenities = $_POST['amenities'] ?? '';

    // === IMAGE UPLOAD HANDLING ===
    $image_url = '';
    $upload_dir = "uploads/";

    // Create uploads folder if not exists
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['image_file']['tmp_name'];
        $filename = time() . "_" . basename($_FILES['image_file']['name']);
        $target_path = $upload_dir . $filename;

        if (move_uploaded_file($tmp_name, $target_path)) {
            $image_url = $target_path;
        }
    } elseif (isset($_POST['existing_image'])) {
        $image_url = $_POST['existing_image'];
    }

    // === ADD RECORD ===
    if ($action === 'add') {
        $sql = "INSERT INTO homestays 
                (name, location, features, room, rating_text, rating, reviews_count, price_per_night_inr, image_url, amenities) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssdisss", $name, $location, $features, $room, $rating_text, $rating, $reviews_count, $price_per_night_inr, $image_url, $amenities);
        $stmt->execute();
        $stmt->close();
    }

    // === EDIT RECORD ===
    if ($action === 'edit' && isset($_POST['id'])) {
        $id = (int) $_POST['id'];

        // If a new image is uploaded, delete the old one
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK && !empty($_POST['existing_image']) && file_exists($_POST['existing_image'])) {
            unlink($_POST['existing_image']);
        }

        $sql = "UPDATE homestays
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

    // Delete image file too
    $res = $conn->query("SELECT image_url FROM homestays WHERE id=$id");
    if ($res && $res->num_rows > 0) {
        $img = $res->fetch_assoc()['image_url'];
        if (file_exists($img)) unlink($img);
    }

    $conn->query("DELETE FROM homestays WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ====== FETCH HOMESTAYS ======
$result = $conn->query("SELECT * FROM homestays ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Gujarat Homestays</title>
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

<h2><?= $edit_homestay ? "Edit Homestay" : "Add Homestay" ?></h2>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="<?= $edit_homestay ? "edit" : "add" ?>">
    <?php if($edit_homestay): ?>
        <input type="hidden" name="id" value="<?= $edit_homestay['id'] ?>">
        <input type="hidden" name="existing_image" value="<?= $edit_homestay['image_url'] ?>">
    <?php endif; ?>

    <label>Homestay Name:</label>
    <input type="text" name="name" required value="<?= $edit_homestay['name'] ?? '' ?>">

    <label>Location:</label>
    <input type="text" name="location" required value="<?= $edit_homestay['location'] ?? '' ?>">

    <label>Features:</label>
    <textarea name="features"><?= $edit_homestay['features'] ?? '' ?></textarea>

    <label>Room:</label>
    <input type="text" name="room" value="<?= $edit_homestay['room'] ?? '' ?>">

    <label>Rating Text:</label>
    <input type="text" name="rating_text" value="<?= $edit_homestay['rating_text'] ?? '' ?>">

    <label>Rating (e.g. 4.5):</label>
    <input type="number" step="0.1" name="rating" value="<?= $edit_homestay['rating'] ?? '' ?>">

    <label>Reviews Count:</label>
    <input type="text" name="reviews_count" value="<?= $edit_homestay['reviews_count'] ?? '' ?>">

    <label>Price Per Night (INR):</label>
    <input type="number" name="price_per_night_inr" value="<?= $edit_homestay['price_per_night_inr'] ?? '' ?>">

    <label>Homestay Image:</label>
    <input type="file" name="image_file" accept="image/*">
    <?php if(!empty($edit_homestay['image_url'])): ?>
        <p>Current Image:</p>
        <img src="<?= htmlspecialchars($edit_homestay['image_url']) ?>" alt="Homestay" width="120">
    <?php endif; ?>

    <label>Amenities:</label>
    <textarea name="amenities"><?= $edit_homestay['amenities'] ?? '' ?></textarea>

    <button type="submit"><?= $edit_homestay ? "Update Homestay" : "Add Homestay" ?></button>
</form>

<h2>Homestay List</h2>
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
    <td><img src="<?= htmlspecialchars($row['image_url']) ?>" alt="Homestay"></td>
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
