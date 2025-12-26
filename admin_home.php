<?php
session_start();
include 'db_connect.php'; // Must use MySQLi

// ------------------ AUTO ICON FUNCTION ------------------ //
function getDefaultIcon($name) {
    $map = [
        "Home"       => "fa-home",
        "About Us"   => "fa-info-circle",
        "Contact Us" => "fa-envelope",
        "Services"   => "fa-cogs",
        "Blog"       => "fa-blog",
        "Gallery"    => "fa-image",
    ];
    return $map[$name] ?? "fa-circle";
}

// ------------------ Handle Form Submissions ------------------ //

// Add Menu Item
if (isset($_POST['add_menu'])) {
    $name = htmlspecialchars($_POST['menu_name']);
    $icon = htmlspecialchars($_POST['menu_icon']);
    $link = htmlspecialchars($_POST['menu_link']);

    if (empty($icon)) {
        $icon = getDefaultIcon($name);
    }

    $stmt = $conn->prepare("INSERT INTO menu_items (name, icon, link) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $icon, $link);
    $stmt->execute();
    $stmt->close();
}

// Edit Menu
if (isset($_POST['edit_menu'])) {
    $id = $_POST['id'];
    $name = htmlspecialchars($_POST['menu_name']);
    $icon = htmlspecialchars($_POST['menu_icon']);
    $link = htmlspecialchars($_POST['menu_link']);

    if (empty($icon)) {
        $icon = getDefaultIcon($name);
    }

    $stmt = $conn->prepare("UPDATE menu_items SET name=?, icon=?, link=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $icon, $link, $id);
    $stmt->execute();
    $stmt->close();
}

// Delete Menu
if (isset($_GET['delete_menu'])) {
    $id = $_GET['delete_menu'];
    $stmt = $conn->prepare("DELETE FROM menu_items WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// ---------------- Cities ----------------
if (isset($_POST['add_city'])) {
    $cityName = htmlspecialchars($_POST['city_name']);
    $stmt = $conn->prepare("INSERT INTO cities (name) VALUES (?)");
    $stmt->bind_param("s", $cityName);
    $stmt->execute();
    $stmt->close();
}

if (isset($_POST['edit_city'])) {
    $id = $_POST['id'];
    $cityName = htmlspecialchars($_POST['city_name']);
    $stmt = $conn->prepare("UPDATE cities SET name=? WHERE id=?");
    $stmt->bind_param("si", $cityName, $id);
    $stmt->execute();
    $stmt->close();
}

if (isset($_GET['delete_city'])) {
    $id = $_GET['delete_city'];
    $stmt = $conn->prepare("DELETE FROM cities WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// ---------------- Rooms/Guests ----------------
if (isset($_POST['add_room_guest'])) {
    $rgName = htmlspecialchars($_POST['rg_name']);
    $stmt = $conn->prepare("INSERT INTO rooms_guests (`option`) VALUES (?)");
    $stmt->bind_param("s", $rgName);
    $stmt->execute();
    $stmt->close();
}

if (isset($_POST['edit_room_guest'])) {
    $id = $_POST['id'];
    $rgName = htmlspecialchars($_POST['rg_name']);
    $stmt = $conn->prepare("UPDATE rooms_guests SET `option`=? WHERE id=?");
    $stmt->bind_param("si", $rgName, $id);
    $stmt->execute();
    $stmt->close();
}

if (isset($_GET['delete_room_guest'])) {
    $id = $_GET['delete_room_guest'];
    $stmt = $conn->prepare("DELETE FROM rooms_guests WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// ---------------- Price Ranges ----------------
if (isset($_POST['add_price'])) {
    $priceRange = htmlspecialchars($_POST['price_range']);
    $stmt = $conn->prepare("INSERT INTO price_ranges (`range`) VALUES (?)");
    $stmt->bind_param("s", $priceRange);
    $stmt->execute();
    $stmt->close();
}

if (isset($_POST['edit_price'])) {
    $id = $_POST['id'];
    $priceRange = htmlspecialchars($_POST['price_range']);
    $stmt = $conn->prepare("UPDATE price_ranges SET `range`=? WHERE id=?");
    $stmt->bind_param("si", $priceRange, $id);
    $stmt->execute();
    $stmt->close();
}

if (isset($_GET['delete_price'])) {
    $id = $_GET['delete_price'];
    $stmt = $conn->prepare("DELETE FROM price_ranges WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// ---------------- Destinations (updated to accept file upload from PC) ----------------

// Helper: create uploads dir if not exists
function ensureUploadDir($dir = "uploads/") {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    return rtrim($dir, '/') . '/';
}

// ADD DESTINATION
if (isset($_POST['add_destination'])) {
    $title = htmlspecialchars($_POST['title']);

    $uploadDir = ensureUploadDir("uploads");
    $targetPath = null;

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadedName = basename($_FILES['image_file']['name']);
        // basic sanitization
        $uploadedName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $uploadedName);
        $fileName = time() . "_" . $uploadedName;
        $targetPath = $uploadDir . $fileName;

        if (!move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
            $targetPath = null; // fallback to null if moving fails
        }
    }

    // If upload failed or not provided, keep image_url empty string (or you can handle differently)
    $image_db_value = $targetPath !== null ? $targetPath : "";

    $stmt = $conn->prepare("INSERT INTO destinations (title, image_url) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $image_db_value);
    $stmt->execute();
    $stmt->close();
}

// EDIT DESTINATION
if (isset($_POST['edit_destination'])) {
    $id = $_POST['id'];
    $title = htmlspecialchars($_POST['title']);

    $uploadDir = ensureUploadDir("uploads");
    $targetPath = null;

    // If a new file uploaded, handle it; otherwise use old_image from hidden input
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK && !empty($_FILES['image_file']['name'])) {
        $uploadedName = basename($_FILES['image_file']['name']);
        $uploadedName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $uploadedName);
        $fileName = time() . "_" . $uploadedName;
        $targetPath = $uploadDir . $fileName;

        if (!move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
            $targetPath = null;
        } else {
            // optional: try to delete old file if exists and is in uploads dir
            if (!empty($_POST['old_image'])) {
                $old = $_POST['old_image'];
                if (strpos($old, $uploadDir) === 0 && file_exists($old)) {
                    // unlink($old); // uncomment to delete old file when replaced
                }
            }
        }
    }

    if ($targetPath === null) {
        // keep old image path if provided
        $targetPath = isset($_POST['old_image']) ? $_POST['old_image'] : "";
    }

    $stmt = $conn->prepare("UPDATE destinations SET title=?, image_url=? WHERE id=?");
    $stmt->bind_param("ssi", $title, $targetPath, $id);
    $stmt->execute();
    $stmt->close();
}

// DELETE DESTINATION
if (isset($_GET['delete_destination'])) {
    $id = $_GET['delete_destination'];

    // optional: fetch image path to unlink file
    $stmtSel = $conn->prepare("SELECT image_url FROM destinations WHERE id=?");
    $stmtSel->bind_param("i", $id);
    $stmtSel->execute();
    $res = $stmtSel->get_result();
    if ($row = $res->fetch_assoc()) {
        $img = $row['image_url'];
        if (!empty($img) && strpos($img, 'uploads/') === 0 && file_exists($img)) {
            // unlink($img); // uncomment to delete file from server when destination removed
        }
    }
    $stmtSel->close();

    $stmt = $conn->prepare("DELETE FROM destinations WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// ------------------ Fetch Data ------------------ //
function fetchAll($conn, $table) {
    $rows = [];
    $result = $conn->query("SELECT * FROM $table");
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

$menuItems = fetchAll($conn, "menu_items");
$cities = fetchAll($conn, "cities");
$roomsGuests = fetchAll($conn, "rooms_guests");
$priceRanges = fetchAll($conn, "price_ranges");
$destinations = fetchAll($conn, "destinations");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Royal B&B</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fa; }
        .container { width: 90%; margin: auto; padding: 20px; }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 8px; }
        form { background: #fff; padding: 15px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        input[type="text"] { width: 70%; padding: 8px; margin: 5px 0; }
        button { padding: 8px 14px; background: #3498db; border: none; color: white; border-radius: 4px; cursor: pointer; }
        button:hover { background: #2980b9; }
        ul { list-style: none; padding: 0; }
        li { background: #ecf0f1; margin: 5px 0; padding: 8px; border-radius: 5px; }
        a { text-decoration: none; color: red; margin-left: 10px; }
        img.dest-thumb { max-width:150px; max-height:120px; display:block; margin:8px 0; object-fit:cover; }
    </style>
</head>
<body>
<div class="container">
    <h1>Admin Panel - Royal B&B</h1>

    <!-- Menu Items -->
    <h2>Menu Items</h2>
    <form method="post">
        <input type="text" name="menu_name" placeholder="Menu Name" required>
        <input type="text" name="menu_icon" placeholder="Icon (optional)">
        <input type="text" name="menu_link" placeholder="Link" required>
        <button type="submit" name="add_menu">Add</button>
    </form>
    <ul>
        <?php foreach ($menuItems as $item): ?>
            <li>
                <i class="fa <?= htmlspecialchars($item['icon']) ?>"></i>
                <?= htmlspecialchars($item['name']) ?> (<?= htmlspecialchars($item['link']) ?>)
                <form method="post" style="display:inline">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <input type="text" name="menu_name" value="<?= htmlspecialchars($item['name']) ?>">
                    <input type="text" name="menu_icon" value="<?= htmlspecialchars($item['icon']) ?>">
                    <input type="text" name="menu_link" value="<?= htmlspecialchars($item['link']) ?>">
                    <button type="submit" name="edit_menu">Edit</button>
                </form>
                <a href="?delete_menu=<?= $item['id'] ?>">Delete</a>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Cities -->
    <h2>Cities</h2>
    <form method="post">
        <input type="text" name="city_name" placeholder="City Name" required>
        <button type="submit" name="add_city">Add</button>
    </form>
    <ul>
        <?php foreach ($cities as $city): ?>
            <li>
                <?= htmlspecialchars($city['name']) ?>
                <form method="post" style="display:inline">
                    <input type="hidden" name="id" value="<?= $city['id'] ?>">
                    <input type="text" name="city_name" value="<?= htmlspecialchars($city['name']) ?>">
                    <button type="submit" name="edit_city">Edit</button>
                </form>
                <a href="?delete_city=<?= $city['id'] ?>">Delete</a>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Rooms/Guests -->
    <h2>Rooms / Guests</h2>
    <form method="post">
        <input type="text" name="rg_name" placeholder="Room/Guest Info" required>
        <button type="submit" name="add_room_guest">Add</button>
    </form>
    <ul>
        <?php foreach ($roomsGuests as $rg): ?>
            <li>
                <?= htmlspecialchars($rg['option']) ?>
                <form method="post" style="display:inline">
                    <input type="hidden" name="id" value="<?= $rg['id'] ?>">
                    <input type="text" name="rg_name" value="<?= htmlspecialchars($rg['option']) ?>">
                    <button type="submit" name="edit_room_guest">Edit</button>
                </form>
                <a href="?delete_room_guest=<?= $rg['id'] ?>">Delete</a>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Price Ranges -->
    <h2>Price Ranges</h2>
    <form method="post">
        <input type="text" name="price_range" placeholder="Price Range" required>
        <button type="submit" name="add_price">Add</button>
    </form>
    <ul>
        <?php foreach ($priceRanges as $price): ?>
            <li>
                <?= htmlspecialchars($price['range']) ?>
                <form method="post" style="display:inline">
                    <input type="hidden" name="id" value="<?= $price['id'] ?>">
                    <input type="text" name="price_range" value="<?= htmlspecialchars($price['range']) ?>">
                    <button type="submit" name="edit_price">Edit</button>
                </form>
                <a href="?delete_price=<?= $price['id'] ?>">Delete</a>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Destinations -->
    <h2>Destinations</h2>
    <!-- note: enctype added for file upload -->
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Destination Title" required>
        <input type="file" name="image_file" accept="image/*" required>
        <button type="submit" name="add_destination">Add</button>
    </form>
    <ul>
        <?php foreach ($destinations as $dest): ?>
            <li>
                <strong><?= htmlspecialchars($dest['title']) ?></strong><br>
                <?php if (!empty($dest['image_url'])): ?>
                    <img src="<?= htmlspecialchars($dest['image_url']) ?>" class="dest-thumb" alt="<?= htmlspecialchars($dest['title']) ?>">
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data" style="display:inline">
                    <input type="hidden" name="id" value="<?= $dest['id'] ?>">
                    <input type="hidden" name="old_image" value="<?= htmlspecialchars($dest['image_url']) ?>">
                    <input type="text" name="title" value="<?= htmlspecialchars($dest['title']) ?>">
                    <input type="file" name="image_file" accept="image/*">
                    <button type="submit" name="edit_destination">Edit</button>
                </form>
                <a href="?delete_destination=<?= $dest['id'] ?>">Delete</a>
            </li>
        <?php endforeach; ?>
    </ul>

</div>
</body>
</html>
