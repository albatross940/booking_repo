



<?php
session_start();
include 'db_connect.php';

// Check DB connection
if (!isset($conn) || $conn->connect_error) {
    die("Database connection failed. Please ensure db_connect.php is correctly configured.");
}
$conn->set_charset("utf8mb4");

// ✅ Static background image (no database query)
$backgroundImage = 'https://gstatic1.promeai.pro/gallery/publish/2024/10/28/e030206fe330400db2270629746af5e1.jpg';

// Fetch menu items
$result = $conn->query("SELECT * FROM menu_items");
$menuItems = $result->fetch_all(MYSQLI_ASSOC);

// Fetch cities
$result = $conn->query("SELECT * FROM cities");
$cities = $result->fetch_all(MYSQLI_ASSOC);

// Fetch rooms and guests
$result = $conn->query("SELECT * FROM rooms_guests");
$roomsGuests = $result->fetch_all(MYSQLI_ASSOC);

// Fetch price ranges
$result = $conn->query("SELECT * FROM price_ranges");
$priceRanges = $result->fetch_all(MYSQLI_ASSOC);

// Fetch destinations
$result = $conn->query("SELECT * FROM destinations");
$destinations = $result->fetch_all(MYSQLI_ASSOC);

// Hardcoded trending searches
$trending = ["Mumbai, India", "Singapore, Singapore", "London, United Kingdom"];

// Check login status
$isLoggedIn = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ROYAL B&B</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    .fade-up {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease-out;
    }
    .fade-up.visible {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>

<body class="bg-gray-100 font-sans">

  <!-- Hero Background (Static & Fixed) -->
  <div class="relative h-[70vh] bg-cover bg-center bg-fixed" 
       style="background-image:url('<?php echo $backgroundImage; ?>');">
    <div class="absolute inset-0 bg-black/50"></div>

    <!-- Navbar -->
    <header class="absolute top-0 w-full z-20">
      <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
        <h1 class="text-2xl md:text-3xl font-bold text-white">ROYAL <span class="text-yellow-400">B&B</span></h1>
        <nav class="flex gap-6 text-white font-semibold">
          <?php foreach ($menuItems as $item): ?>
            <?php
              $icon = '';
              if (stripos($item['name'], 'Home') !== false) $icon = '<i class="fa-solid fa-house"></i>';
              elseif (stripos($item['name'], 'Hotel') !== false) $icon = '<i class="fa-solid fa-hotel"></i>';
              elseif (stripos($item['name'], 'Homestays') !== false) $icon = '<i class="fa-solid fa-house-user"></i>';
              elseif (stripos($item['name'], 'Villas') !== false) $icon = '<i class="fa-solid fa-umbrella-beach"></i>';
              elseif (stripos($item['name'], 'Aboutus') !== false) $icon = '<i class="fa-solid fa-phone"></i>';
              else $icon = '<i class="fa-solid fa-star"></i>';
            ?>
            <a href="<?php echo $isLoggedIn ? htmlspecialchars($item['link']) : '#'; ?>" 
               class="flex items-center gap-2 hover:text-yellow-400 transition"
               <?php if(!$isLoggedIn): ?> onclick="openLoginPopup(event)" <?php endif; ?>>
              <?php echo $icon; ?>
              <?php echo htmlspecialchars($item['name']); ?>
              <?php if ($item['name'] === "Homestays" || $item['name'] === "Villas"): ?>
                <span class="ml-1 text-xs bg-red-500 text-white px-2 py-0.5 rounded">NEW</span>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
          <?php if($isLoggedIn): ?>
            <a href="logout.php" class="flex items-center gap-2 hover:text-red-500 transition">
              <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
          <?php endif; ?>
        </nav>
      </div>
    </header>

    <!-- Hero Content -->
    <div class="relative z-10 flex flex-col justify-center items-center h-full text-center text-white">
      <h2 class="text-4xl md:text-5xl font-bold">Your Regal Retreat Awaits</h2>
      <p class="mt-4 text-lg">Book Hotels, Villas & Homestays with ease</p>
    </div>
  </div>

  <!-- Search Form -->
  <div class="max-w-6xl mx-auto -mt-12 bg-white shadow-lg rounded-lg p-6 relative z-20">
    <form id="searchForm" class="grid grid-cols-1 md:grid-cols-5 gap-4">
      <div>
        <select id="city" class="border rounded px-4 py-3 w-full">
          <option value="">City, property name or location</option>
          <?php foreach ($cities as $city): ?>
            <option value="<?php echo htmlspecialchars($city['name']); ?>"><?php echo htmlspecialchars($city['name']); ?></option>
          <?php endforeach; ?>
        </select>
        <p class="text-red-500 text-sm mt-1 hidden" id="cityError">Please select a city.</p>
      </div>
      <div>
        <input type="date" id="checkin" class="border rounded px-4 py-3 w-full">
        <p class="text-red-500 text-sm mt-1 hidden" id="checkinError">Please select a check-in date.</p>
      </div>
      <div>
        <input type="date" id="checkout" class="border rounded px-4 py-3 w-full">
        <p class="text-red-500 text-sm mt-1 hidden" id="checkoutError">Please select a check-out date.</p>
      </div>
      <div>
        <select id="roomsGuests" class="border rounded px-4 py-3 w-full">
          <option value="">Rooms & Guests</option>
          <?php foreach ($roomsGuests as $room): ?>
            <option value="<?php echo htmlspecialchars($room['option']); ?>"><?php echo htmlspecialchars($room['option']); ?></option>
          <?php endforeach; ?>
        </select>
        <p class="text-red-500 text-sm mt-1 hidden" id="roomsGuestsError">Please select rooms & guests.</p>
      </div>
      <div>
        <select id="priceRange" class="border rounded px-4 py-3 w-full">
          <option value="">Price Per Night</option>
          <?php foreach ($priceRanges as $price): ?>
            <option value="<?php echo htmlspecialchars($price['range']); ?>"><?php echo htmlspecialchars($price['range']); ?></option>
          <?php endforeach; ?>
        </select>
        <p class="text-red-500 text-sm mt-1 hidden" id="priceError">Please select a price range.</p>
      </div>
      <button type="button" onclick="redirectToCity()" class="col-span-1 md:col-span-5 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition">SEARCH</button>
    </form>

    <!-- Trending -->
    <div class="text-center mt-4">
      <span class="font-semibold">Trending Searches: </span>
      <?php foreach ($trending as $trend): ?>
        <a href="#" class="inline-block bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded text-blue-600 font-medium mx-1"
           <?php if(!$isLoggedIn): ?> onclick="openLoginPopup(event)" <?php endif; ?>>
          <?php echo htmlspecialchars($trend); ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Popular Destinations -->
  <div class="max-w-7xl mx-auto mt-12 px-6">
    <h3 class="text-2xl font-bold mb-6 text-gray-800">✨Popular Destinations</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
      <?php foreach ($destinations as $destination): ?>
        <div class="fade-up bg-white rounded-2xl shadow-md hover:shadow-2xl transform hover:-translate-y-2 transition duration-500 overflow-hidden group"
             <?php if(!$isLoggedIn): ?> onclick="openLoginPopup(event)" style="cursor:pointer" <?php endif; ?>>
          <div class="relative">
            <img src="<?php echo htmlspecialchars($destination['image_url']); ?>" 
                 alt="<?php echo htmlspecialchars($destination['title']); ?>" 
                 class="w-full h-48 object-cover group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition duration-500 flex items-end p-4">
              <p class="text-white text-sm"><?php echo htmlspecialchars($destination['description'] ?? ''); ?></p>
            </div>
          </div>
          <div class="p-4 text-center">
            <h4 class="font-bold text-lg text-gray-800 group-hover:text-blue-600 transition">
              <?php echo htmlspecialchars($destination['title']); ?>
            </h4>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Footer -->
  <footer class="mt-12 bg-[#2A2A2A] text-[#FFD700] py-6">
    <div class="max-w-6xl mx-auto text-center">
      <p>&copy; <?php echo date("Y"); ?> Royal B&B. All Rights Reserved.</p>
    </div>
  </footer>

  <!-- Login Popup Modal -->
  <div id="loginModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-lg p-6 max-w-sm w-full text-center relative">
      <button onclick="closeLoginPopup()" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800">
        <i class="fa-solid fa-xmark text-xl"></i>
      </button>
      <h2 class="text-2xl font-bold text-gray-800 mb-2">Login Required</h2>
      <p class="text-gray-600 mb-4">You must be logged in to access this feature.</p>
      <a href="login.php" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg inline-block">Login</a>
    </div>
  </div>

<script>
const faders = document.querySelectorAll('.fade-up');
const appearOptions = { threshold: 0.2 };
const appearOnScroll = new IntersectionObserver(function(entries, observer) {
  entries.forEach(entry => {
    if(entry.isIntersecting){
      entry.target.classList.add('visible');
      observer.unobserve(entry.target);
    }
  });
}, appearOptions);
faders.forEach(fader => appearOnScroll.observe(fader));

function openLoginPopup(e){ if(e)e.preventDefault(); document.getElementById("loginModal").classList.remove("hidden"); }
function closeLoginPopup(){ document.getElementById("loginModal").classList.add("hidden"); }

function redirectToCity() {
  const loggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
  if(!loggedIn){ openLoginPopup(); return; }

  const fields = [
    { id: 'city', error: 'cityError' },
    { id: 'checkin', error: 'checkinError' },
    { id: 'checkout', error: 'checkoutError' },
    { id: 'roomsGuests', error: 'roomsGuestsError' },
    { id: 'priceRange', error: 'priceError' }
  ];

  let valid = true;

  fields.forEach(f=>{
    const el = document.getElementById(f.id);
    const err = document.getElementById(f.error);
    if(!el.value){
      el.classList.add('border-red-500');
      err.classList.remove('hidden');
      valid = false;
    } else {
      el.classList.remove('border-red-500');
      err.classList.add('hidden');
    }
  });

  const checkin = document.getElementById('checkin').value;
  const checkout = document.getElementById('checkout').value;
  if(checkin && checkout && new Date(checkout) <= new Date(checkin)){
    const el = document.getElementById('checkout');
    const err = document.getElementById('checkoutError');
    el.classList.add('border-red-500');
    err.innerText = "Check-out date must be after check-in date.";
    err.classList.remove('hidden');
    valid = false;
  }

  if(!valid) return;

  const city = document.getElementById('city').value;
  const normalizedCity = city.toLowerCase().replace(/\s+/g,'-');
  window.location.href = `/PROJECT/${normalizedCity}.php`;
}
</script>

<?php include('footer.php'); ?>
</body>
</html>
