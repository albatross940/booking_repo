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

// ====== FETCH VILLA DATA IF EDIT ======
$edit_villa = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $res = $conn->query("SELECT * FROM villas WHERE id=$id LIMIT 1");
    if ($res->num_rows > 0) {
        $edit_villa = $res->fetch_assoc();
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

    // ====== IMAGE UPLOAD HANDLING ======
    $image_url = '';
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES["image_file"]["name"]);
        $target_file = $target_dir . $filename;

        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $file_ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed)) {
            move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file);
            $image_url = $target_file;
        }
    } else {
        $image_url = $_POST['existing_image'] ?? ''; // keep old image if not replaced
    }

    // ====== ADD ======
    if ($action === 'add') {
        $sql = "INSERT INTO villas 
                (name, location, features, room, rating_text, rating, reviews_count, price_per_night_inr, image_url, amenities) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssdisss", $name, $location, $features, $room, $rating_text, $rating, $reviews_count, $price_per_night_inr, $image_url, $amenities);
        $stmt->execute();
        $stmt->close();
    }

    // ====== EDIT ======
    if ($action === 'edit' && isset($_POST['id'])) {
        $id = (int) $_POST['id'];
        $sql = "UPDATE villas
                SET name=?, location=?, features=?, room=?, rating_text=?, rating=?, reviews_count=?, price_per_night_inr=?, image_url=?, amenities=? 
                WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssdisssi", $name, $location, $features, $room, $rating_text, $rating, $reviews_count, $price_per_night_inr, $image_url, $amenities, $id);
        $stmt->execute();
        $stmt->close();
    }

    // Redirect to avoid resubmission
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// ====== DELETE ACTION ======
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    // delete image file too
    $res = $conn->query("SELECT image_url FROM villas WHERE id=$id");
    if ($res->num_rows > 0) {
        $img = $res->fetch_assoc()['image_url'];
        if (file_exists($img)) unlink($img);
    }
    $conn->query("DELETE FROM villas WHERE id=$id");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// ====== FETCH VILLAS ======
$result = $conn->query("SELECT * FROM villas ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Gujarat Villas</title>
<style>
body { font-family: Arial, sans-serif; background:#f8f9fa; padding:20px; }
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

<h2><?= $edit_villa ? "Edit Villa" : "Add Villa" ?></h2>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="<?= $edit_villa ? "edit" : "add" ?>">
    <?php if($edit_villa): ?>
        <input type="hidden" name="id" value="<?= $edit_villa['id'] ?>">
        <input type="hidden" name="existing_image" value="<?= $edit_villa['image_url'] ?>">
    <?php endif; ?>

    <label>Villa Name:</label>
    <input type="text" name="name" required value="<?= $edit_villa['name'] ?? '' ?>">

    <label>Location:</label>
    <input type="text" name="location" required value="<?= $edit_villa['location'] ?? '' ?>">

    <label>Features:</label>
    <textarea name="features"><?= $edit_villa['features'] ?? '' ?></textarea>

    <label>Room:</label>
    <input type="text" name="room" value="<?= $edit_villa['room'] ?? '' ?>">

    <label>Rating Text:</label>
    <input type="text" name="rating_text" value="<?= $edit_villa['rating_text'] ?? '' ?>">

    <label>Rating (e.g. 4.5):</label>
    <input type="number" step="0.1" name="rating" value="<?= $edit_villa['rating'] ?? '' ?>">

    <label>Reviews Count:</label>
    <input type="text" name="reviews_count" value="<?= $edit_villa['reviews_count'] ?? '' ?>">

    <label>Price Per Night (INR):</label>
    <input type="number" name="price_per_night_inr" value="<?= $edit_villa['price_per_night_inr'] ?? '' ?>">

    <label>Upload Image:</label>
    <input type="file" name="image_file" accept="image/*">
    <?php if($edit_villa && $edit_villa['image_url']): ?>
        <p>Current Image:</p>
        <img src="<?= htmlspecialchars($edit_villa['image_url']) ?>" alt="Villa" style="max-width:150px;">
    <?php endif; ?>

    <label>Amenities:</label>
    <textarea name="amenities"><?= $edit_villa['amenities'] ?? '' ?></textarea>

    <button type="submit"><?= $edit_villa ? "Update Villa" : "Add Villa" ?></button>
</form>

<h2>Villa List</h2>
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
    <td><img src="<?= htmlspecialchars($row['image_url']) ?>" alt="Villa"></td>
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
