<?php
$menuItems = [
    ["name" => "Hotels", "icon" => "🏨"],
    ["name" => "Homestays & Villas", "icon" => "🏠"],
    ["name" => "Holiday Packages", "icon" => "☂️"],
    ["name" => "Cabs", "icon" => "🚕"],
    ["name" => "Visa", "icon" => "📝"],
    ["name" => "Giftcards", "icon" => "🎁"],
    ["name" => "Login", "icon" => "🔐"],
    ["name" => "Sign In", "icon" => "🔑"]
];
$trending = ["Mumbai, India", "Singapore, Singapore", "London, United Kingdom"];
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
            background: url('https://gstatic1.promeai.pro/gallery/publish/2024/10/28/e030206fe330400db2270629746af5e1.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }
        .nav-container {
            max-width: 1200px;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.9);
            padding: 10px 20px;
            border-radius: 10px 10px 0 0;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .content-container {
            max-width: 1200px;
            margin: 0 auto 20px;
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .nav-menu {
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }
        .nav-item {
            text-align: center;
            font-size: 16px;
        }
        .nav-item a {
            text-decoration: none;
            color: #000000;
            display: block;
            padding: 5px;
        }
        .nav-item a:hover {
            text-decoration: underline;
        }
        .nav-item.active a {
            color: #000000;
            font-weight: bold;
        }
        .new-tag {
            background: #ff4444;
            color: white;
            font-size: 10px;
            padding: 2px 5px;
            border-radius: 3px;
            margin-left: 5px;
        }
        .search-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
            gap: 15px;
            margin-top: 25px;
        }
        .search-form input, .search-form select {
            padding: 20px;
            font-size: 16px;
            font-weight: bold;
            border: 1px solid #ddd;
            border-radius: 5px;
            min-width: 200px;
        }
        .search-form button {
            padding: 20px;
            font-size: 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            min-width: 200px;
        }
        .search-form button:hover {
            background: #0056b3;
        }
        .date-container {
            position: relative;
        }
        .date-container input[type="date"] {
            width: 100%;
            box-sizing: border-box;
        }
        .date-container.check-in::before,
        .date-container.check-out::before {
            content: attr(data-label);
            position: absolute;
            left: 20px;
            top: 20%;
            transform: translateY(-50%);
            font-size: 14px;
            font-weight: bold;
            color: #000000;
            pointer-events: none;
            transition: opacity 0.2s;
        }
        .date-container input[type="date"]:focus::before,
        .date-container input[type="date"]:valid::before {
            opacity: 0;
        }
        .trending-section {
            text-align: center;
            margin-top: 30px;
        }
        .trending-section .trending {
            display: inline-block;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .trending-section .trending a {
            color: #007bff;
            margin-right: 10px;
            font-weight: bold;
            text-decoration: none;
            padding: 10px 15px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 5px;
            display: inline-block;
        }
        .trending-section .trending a:hover {
            text-decoration: underline;
            background: #e9ecef;
        }
        .search-button {
            text-align: center;
            margin-top: 10px;
        }
        .search-button button {
            padding: 15px 30px;
            font-size: 18px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            min-width: 150px;
        }
        .search-button button:hover {
            background: #0056b3;
        }
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            position: relative;
        }
        .modal-content h2 {
            margin-top: 0;
            font-size: 24px;
            color: #333;
        }
        .modal-content form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .modal-content input, .modal-content select {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .modal-content button {
            padding: 10px;
            font-size: 16px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .modal-content button:hover {
            background: #0056b3;
        }
        .close-button {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 20px;
            cursor: pointer;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="nav-container">
        <nav class="nav-menu">
            <?php foreach ($menuItems as $index => $item): ?>
                <div class="nav-item <?php echo $index === 0 ? 'active' : ''; ?>">
                    <span><?php echo htmlspecialchars($item['icon']); ?></span>
                    <a><?php echo htmlspecialchars($item['name']); ?></a>
                    <?php if ($item['name'] === "Homestays & Villas") echo '<span class="new-tag">new</span>'; ?>
                </div>
            <?php endforeach; ?>
        </nav>
    </div>
    <div class="content-container">
        <div class="search-form">
            <select>
                <option>City, property name or location</option>
                <option>Gujarat</option>
                <option>Rajasthan</option>
            </select>
            <div class="date-container check-in" data-label="Check In">
                <input type="date" value="2025-07-03">
            </div>
            <div class="date-container check-out" data-label="Check Out">
                <input type="date" value="2025-07-04">
            </div>
            <select>
                <option>1 Rooms 2 Adults</option>
            </select>
            <select>
                <option>Price Per Night ₹0-₹1500...</option>
                <option>₹1500-₹3000</option>
                <option>₹3000+</option>
            </select>
        </div>
        <div class="trending-section">
            <div class="trending">
                Trending Searches:
                <?php foreach ($trending as $trend): ?>
                    <a href="#"><?php echo htmlspecialchars($trend); ?></a>
                <?php endforeach; ?>
            </div>
            <div class="search-button">
                <button onclick="openModal()">SEARCH</button>
            </div>
        </div>
    </div>
</body>
</html>