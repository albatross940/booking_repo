<?php
// admin_front.php
session_start();

// --- DB CONFIG ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "hotel_booking"; // <-- make sure this matches your DB name

// --- CONNECT ---
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
  $conn = new mysqli($host, $user, $pass, $db);
  $conn->set_charset('utf8mb4');
} catch (Exception $e) {
  die("DB connection failed: " . $e->getMessage());
}

// --- ENSURE A ROW IN site_info (optional convenience) ---
$site = $conn->query("SELECT * FROM site_info ORDER BY id LIMIT 1")->fetch_assoc();
if (!$site) {
  $conn->query("INSERT INTO site_info (site_name, tagline, description, cta_text, cta_link)
                VALUES ('Royal B&B','Where Elegance Meets Comfort',
                        'Indulge in timeless luxury, exquisite comfort, and an unforgettable stay.',
                        'Begin Your Royal Experience','login.php')");
  $site = $conn->query("SELECT * FROM site_info ORDER BY id LIMIT 1")->fetch_assoc();
}

// --- HANDLE: Update Site Info ---
if (isset($_POST['update_site'])) {
  $sql = "UPDATE site_info SET site_name=?, tagline=?, description=?, cta_text=?, cta_link=? WHERE id=?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param(
    "sssssi",
    $_POST['site_name'],
    $_POST['tagline'],
    $_POST['description'],
    $_POST['cta_text'],
    $_POST['cta_link'],
    $site['id']
  );
  $stmt->execute();
  header("Location: ".$_SERVER['PHP_SELF']); exit;
}

// --- HANDLE: Add Slide ---
if (isset($_POST['add_slide'])) {
  $image_url  = trim($_POST['image_url']);
  $caption    = trim($_POST['caption']);
  $status     = $_POST['status'];
  $sort_order = $_POST['sort_order'] !== '' ? (int)$_POST['sort_order'] : null;

  if ($sort_order === null) {
    $max = $conn->query("SELECT COALESCE(MAX(sort_order),0) AS m FROM slideshow_images")->fetch_assoc();
    $sort_order = (int)$max['m'] + 1;
  }

  $sql = "INSERT INTO site_content (type, image, content, sort_order, status) 
        VALUES ('slideshow', ?, ?, ?, ?)";
  $stmt = $conn->prepare($sql);
  if (!$stmt) {
    die("Prepare failed: " . $conn->error);
  }

  $stmt->bind_param("ssis", $image_url, $caption, $sort_order, $status);
  if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
  }

  header("Location: ".$_SERVER['PHP_SELF']); exit;
}

// --- HANDLE: Update Slide ---
if (isset($_POST['edit_slide'])) {
  $image_id   = (int)$_POST['image_id'];
  $image_url  = trim($_POST['image_url']);
  $caption    = trim($_POST['caption']);
  $sort_order = (int)$_POST['sort_order'];
  $status     = $_POST['status'];

  $sql = "UPDATE slideshow_images SET image_url=?, caption=?, sort_order=?, status=? WHERE image_id=?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ssisi", $image_url, $caption, $sort_order, $status, $image_id);
  if (!$stmt->execute()) {
    die("Update failed: " . $stmt->error);
  }

  header("Location: ".$_SERVER['PHP_SELF']); exit;
}

// --- HANDLE: Delete Slide ---
if (isset($_GET['delete'])) {
  $image_id = (int)$_GET['delete'];
  $stmt = $conn->prepare("DELETE FROM slideshow_images WHERE image_id=?");
  $stmt->bind_param("i", $image_id);
  if (!$stmt->execute()) {
    die("Delete failed: " . $stmt->error);
  }
  header("Location: ".$_SERVER['PHP_SELF']); exit;
}

// --- FETCH for view ---
$site = $conn->query("SELECT * FROM site_info ORDER BY id LIMIT 1")->fetch_assoc();
$slides = $conn->query("SELECT image_id, image_url, caption, sort_order, status
                        FROM slideshow_images
                        ORDER BY sort_order ASC, image_id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Panel - Royal B&B</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
  <div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold text-center mb-6 text-yellow-700">Admin Panel - Royal B&B</h1>

    <!-- Site Info -->
    <div class="bg-white shadow-md rounded-lg p-6 mb-8">
      <h2 class="text-xl font-semibold mb-4 text-gray-700">Update Site Info</h2>
      <form method="POST">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <input type="text" name="site_name" value="<?= htmlspecialchars($site['site_name']) ?>" placeholder="Site Name" class="p-2 border rounded">
          <input type="text" name="tagline" value="<?= htmlspecialchars($site['tagline']) ?>" placeholder="Tagline" class="p-2 border rounded">
          <textarea name="description" class="p-2 border rounded md:col-span-2" rows="4" placeholder="Description"><?= htmlspecialchars($site['description']) ?></textarea>
          <input type="text" name="cta_text" value="<?= htmlspecialchars($site['cta_text']) ?>" placeholder="CTA Text" class="p-2 border rounded">
          <input type="text" name="cta_link" value="<?= htmlspecialchars($site['cta_link']) ?>" placeholder="CTA Link" class="p-2 border rounded">
        </div>
        <button type="submit" name="update_site" class="mt-4 bg-yellow-600 text-white px-6 py-2 rounded hover:bg-yellow-700">Update</button>
      </form>
    </div>

    <!-- Slideshow Manager -->
    <div class="bg-white shadow-md rounded-lg p-6">
      <h2 class="text-xl font-semibold mb-4 text-gray-700">Manage Slideshow Images</h2>

      <!-- Add Slide -->
      <form method="POST" class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <input type="text" name="image_url" placeholder="Image URL" class="p-2 border rounded md:col-span-2" required>
        <input type="text" name="caption" placeholder="Caption" class="p-2 border rounded">
        <input type="number" name="sort_order" placeholder="Sort Order (optional)" class="p-2 border rounded">
        <select name="status" class="p-2 border rounded">
          <option value="Active">Active</option>
          <option value="Inactive">Inactive</option>
        </select>
        <button type="submit" name="add_slide" class="md:col-span-2 bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Add Slide</button>
      </form>

      <!-- Slide List -->
      <table class="w-full border">
        <thead>
          <tr class="bg-gray-200">
            <th class="p-2 border">ID</th>
            <th class="p-2 border">Image</th>
            <th class="p-2 border">Caption</th>
            <th class="p-2 border">Order</th>
            <th class="p-2 border">Status</th>
            <th class="p-2 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $slides->fetch_assoc()): ?>
            <tr>
              <td class="border p-2"><?= (int)$row['image_id'] ?></td>
              <td class="border p-2">
                <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="Slide" class="h-16 w-28 object-cover">
              </td>
              <td class="border p-2"><?= htmlspecialchars($row['caption']) ?></td>
              <td class="border p-2"><?= (int)$row['sort_order'] ?></td>
              <td class="border p-2"><?= htmlspecialchars($row['status']) ?></td>
              <td class="border p-2 space-x-2">
                <!-- Edit Form Inline -->
                <form method="POST" class="inline-block">
                  <input type="hidden" name="image_id" value="<?= (int)$row['image_id'] ?>">
                  <input type="text" name="image_url" value="<?= htmlspecialchars($row['image_url']) ?>" class="p-1 border rounded w-40">
                  <input type="text" name="caption" value="<?= htmlspecialchars($row['caption']) ?>" class="p-1 border rounded w-32">
                  <input type="number" name="sort_order" value="<?= (int)$row['sort_order'] ?>" class="p-1 border rounded w-20">
                  <select name="status" class="p-1 border rounded">
                    <option value="Active" <?= $row['status']=='Active'?'selected':'' ?>>Active</option>
                    <option value="Inactive" <?= $row['status']=='Inactive'?'selected':'' ?>>Inactive</option>
                  </select>
                  <button type="submit" name="edit_slide" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Update</button>
                </form>
                <a href="?delete=<?= (int)$row['image_id'] ?>" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700" onclick="return confirm('Delete this slide?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
