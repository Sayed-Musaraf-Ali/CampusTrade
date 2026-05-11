<?php
session_start();

if (!isset($_SESSION['items'])) {
    $_SESSION['items'] = [
        ['id' => 1, 'name' => 'Engineering Mathematics Vol 1', 'price' => 450, 'cat' => 'Books', 'img' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400', 'type' => 'buy', 'desc' => 'Well-maintained book for first-year students. Latest edition with all solved papers and minimal highlighting.', 'seller' => 'Alex Rivers', 'phone' => '+91 98765-43210', 'address' => 'North Dorm, Room 302, Main Campus'],
        ['id' => 2, 'name' => 'Scientific Calculator FX-991EX', 'price' => 900, 'cat' => 'Electronics', 'img' => 'https://images.unsplash.com/photo-1594818821935-ee4811ee2911?w=400', 'type' => 'buy', 'desc' => 'High-speed calculator with solar power. Perfect for Engineering and Math courses. Like new condition.', 'seller' => 'Sarah Chen', 'phone' => '+91 87654-32109', 'address' => 'Science Block, Lab B, Ground Floor'],
        ['id' => 3, 'name' => 'Mountain Bike (Hero)', 'price' => 50, 'cat' => 'Bikes', 'img' => 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=400', 'type' => 'rent', 'desc' => 'Perfect for commuting within campus. Well-oiled and smooth tires. Rent per day.', 'seller' => 'Mike Wheeler', 'phone' => '+91 76543-21098', 'address' => 'East Gate Apartments, Block A'],
        ['id' => 4, 'name' => 'Drafter & Drawing Board', 'price' => 1200, 'cat' => 'Study Materials', 'img' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=400', 'type' => 'buy', 'desc' => 'Complete set for Architecture or Civil students. Includes clips, T-square, and carry bag.', 'seller' => 'Jordan Lee', 'phone' => '+91 65432-10987', 'address' => 'Design Studio, 2nd Floor, Room 204'],
        ['id' => 5, 'name' => 'Mini Fridge for Hostel', 'price' => 3500, 'cat' => 'Hostel Essentials', 'img' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?w=400', 'type' => 'buy', 'desc' => 'Compact fridge, 1 year used. Very low power consumption. Perfect for cooling drinks and snacks.', 'seller' => 'Emma Watson', 'phone' => '+91 54321-09876', 'address' => 'South Campus Hostel, Wing 4'],
        ['id' => 6, 'name' => 'Electric Kettle', 'price' => 20, 'cat' => 'Hostel Essentials', 'img' => 'https://images.unsplash.com/photo-1594050229395-775e7405bebc?w=400', 'type' => 'rent', 'desc' => 'Rent per week. Useful for winter or tea/coffee in dorm. Quick boiling and safe auto-cut.', 'seller' => 'Chris Evans', 'phone' => '+91 43210-98765', 'address' => 'International Students House, Room 12'],
        ['id' => 7, 'name' => 'Lab Coat (Medium)', 'price' => 250, 'cat' => 'Study Materials', 'img' => 'https://images.unsplash.com/photo-1581093583449-809629199342?w=400', 'type' => 'buy', 'desc' => 'Clean white lab coat, barely used for one semester. Size Medium. No chemical stains.', 'seller' => 'Dr. Banner', 'phone' => '+91 32109-87654', 'address' => 'Chemistry Dept, Room 12, Level 1'],
        ['id' => 8, 'name' => 'Graphing Tablet', 'price' => 150, 'cat' => 'Electronics', 'img' => 'https://unsplash.com/photos/a-person-using-a-laptop-computer-with-a-chart-on-the-screen-InWI1lteYfU', 'type' => 'rent', 'desc' => 'Wacom tablet for digital art or handwritten notes. Includes pen and extra nibs. Daily rent basis.', 'seller' => 'Tony Stark', 'phone' => '+91 21098-76543', 'address' => 'Stark Innovation Center, Lab 3'],
    ];
}

$items = &$_SESSION['items'];
$page = $_GET['page'] ?? 'home';
$current_cat = $_GET['cat'] ?? null;
$search_query = trim($_GET['q'] ?? '');
$message = '';

if (isset($_POST['login_submit'])) {
    $_SESSION['user'] = $_POST['email'];
    $_SESSION['username'] = explode('@', $_POST['email'])[0];
    header('Location: ?page=home');
    exit();
}

if ($page === 'logout') {
    session_destroy();
    header('Location: ?page=home');
    exit();
}

if (isset($_POST['sell_submit'])) {
    $newId = count($_SESSION['items']) + 1;
    $uploadedImg = !empty($_POST['image_data']) ? $_POST['image_data'] : 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400';

    $newItem = [
        'id' => $newId,
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'cat' => $_POST['category'],
        'img' => $uploadedImg,
        'type' => 'buy',
        'desc' => $_POST['desc'],
        'seller' => $_SESSION['username'] ?? 'Student User',
        'phone' => $_POST['phone'],
        'address' => $_POST['address'],
    ];

    $_SESSION['items'][] = $newItem;
    $items = &$_SESSION['items'];
    $message = 'Ad Posted Successfully! Your item is now live in the marketplace.';
}

if (isset($_POST['signup_submit'])) {
    if (empty($_POST['email']) || empty($_POST['password']) || empty($_POST['confirm_password']) || empty($_POST['name'])) {
        $message = 'Please complete all signup fields.';
    } elseif ($_POST['password'] !== $_POST['confirm_password']) {
        $message = 'Passwords do not match. Please try again.';
    } else {
        $message = 'Account created successfully! You can now log in.';
    }
}

if (isset($_POST['msg_submit'])) {
    $message = 'Your message has been sent to the seller!';
}

$displayItems = array_reverse($items);
$displayItems = array_values(array_filter($displayItems, function ($item) use ($current_cat, $search_query) {
    if ($current_cat && $item['cat'] !== $current_cat) {
        return false;
    }
    if ($search_query) {
        $haystack = $item['name'] . ' ' . $item['cat'] . ' ' . $item['desc'];
        return stripos($haystack, $search_query) !== false;
    }
    return true;
}));

include __DIR__ . '/templates/header.php';

switch ($page) {
    case 'home':
        include __DIR__ . '/templates/pages/home.php';
        break;
    case 'buy':
    case 'rent':
        include __DIR__ . '/templates/pages/buy-rent.php';
        break;
    case 'login':
        include __DIR__ . '/templates/pages/login.php';
        break;
    case 'signup':
        include __DIR__ . '/templates/pages/signup.php';
        break;
    case 'sell':
        include __DIR__ . '/templates/pages/sell.php';
        break;
    case 'product':
        include __DIR__ . '/templates/pages/product.php';
        break;
    case 'profile':
        include __DIR__ . '/templates/pages/profile.php';
        break;
    default:
        include __DIR__ . '/templates/pages/not-found.php';
        break;
}

include __DIR__ . '/templates/footer.php';
