<?php
session_start();

$users = [
    ['username' => 'admin', 'password' => 'admin123'],
    ['username' => 'user', 'password' => 'user123']
];

$events = [
    ['name' => 'Conference', 'date' => '2025-10-10', 'type' => 'Business'],
    ['name' => 'Workshop', 'date' => '2025-09-15', 'type' => 'Education'],
    ['name' => 'Concert', 'date' => '2025-11-01', 'type' => 'Entertainment'],
    ['name' => 'Meetup', 'date' => '2025-08-20', 'type' => 'Social']
];

if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    foreach ($users as $user) {
        if ($user['username'] === $username && $user['password'] === $password) {
            $_SESSION['username'] = $username;
            setcookie('username', $username, time() + 3600, '/');
            header('Location: index.php');
            exit;
        }
    }
    $error = "Invalid credentials!";
}

if (isset($_GET['logout'])) {
    session_destroy();
    setcookie('username', '', time() - 3600, '/');
    header('Location: index.php');
    exit;
}

$sort = $_GET['sort'] ?? 'name';
$filter = $_GET['filter'] ?? '';

$filtered_events = array_filter($events, function($event) use ($filter) {
    return !$filter || stripos($event['type'], $filter) !== false;
});

usort($filtered_events, function($a, $b) use ($sort) {
    return strcmp($a[$sort], $b[$sort]);
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Portal | Login & Browse</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
        }
        .container {
            max-width: 420px;
            margin: 60px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(44, 62, 80, 0.12);
            padding: 32px 28px 24px 28px;
        }
        h2 {
            text-align: center;
            color: #2d3e50;
            margin-bottom: 24px;
        }
        .logout {
            float: right;
            font-size: 0.95em;
            color: #fff;
            background: #e74c3c;
            border: none;
            border-radius: 6px;
            padding: 6px 14px;
            text-decoration: none;
            transition: background 0.2s;
        }
        .logout:hover {
            background: #c0392b;
        }
        label {
            font-weight: 500;
            color: #34495e;
            margin-bottom: 6px;
            display: block;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 16px;
            border: 1px solid #bfc9d2;
            border-radius: 6px;
            background: #f7fafd;
            font-size: 1em;
            transition: border 0.2s;
        }
        input[type="text"]:focus, input[type="password"]:focus {
            border-color: #5dade2;
            outline: none;
        }
        button[type="submit"] {
            width: 100%;
            background: #5dade2;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 10px 0;
            font-size: 1.1em;
            font-weight: 500;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
        }
        button[type="submit"]:hover {
            background: #3498db;
        }
        .error {
            color: #e74c3c;
            text-align: center;
            margin-bottom: 14px;
            font-size: 1em;
        }
        .welcome {
            text-align: center;
            margin-bottom: 18px;
            font-size: 1.1em;
            color: #2980b9;
        }
        .filter-sort {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }
        .filter-sort select, .filter-sort input[type="text"] {
            padding: 7px 10px;
            border-radius: 5px;
            border: 1px solid #bfc9d2;
            background: #f7fafd;
            font-size: 1em;
        }
        .filter-sort button {
            background: #27ae60;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 7px 18px;
            font-size: 1em;
            cursor: pointer;
            transition: background 0.2s;
        }
        .filter-sort button:hover {
            background: #219150;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            background: #f7fafd;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 10px 8px;
            text-align: left;
        }
        th {
            background: #eaf6fb;
            color: #2980b9;
            font-weight: 600;
            border-bottom: 2px solid #d6eaf8;
        }
        tr:nth-child(even) td {
            background: #f2f6fa;
        }
        tr:hover td {
            background: #d6eaf8;
        }
        @media (max-width: 600px) {
            .container { padding: 18px 8px; }
            .filter-sort { flex-direction: column; gap: 8px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (!isset($_SESSION['username'])): ?>
            <h2>Sign In to Event Portal</h2>
            <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
            <form method="post" autocomplete="off">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required autofocus>
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
                <button type="submit" name="login">Login</button>
            </form>
        <?php else: ?>
            <a href="?logout=1" class="logout">Logout</a>
            <h2>Browse Events</h2>
            <div class="welcome">
                Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
            </div>
            <form method="get" class="filter-sort">
                <label for="sort">Sort by:</label>
                <select name="sort" id="sort">
                    <option value="name" <?php if($sort=='name') echo 'selected'; ?>>Name</option>
                    <option value="date" <?php if($sort=='date') echo 'selected'; ?>>Date</option>
                    <option value="type" <?php if($sort=='type') echo 'selected'; ?>>Type</option>
                </select>
                <label for="filter">Filter by type:</label>
                <input type="text" name="filter" id="filter" placeholder="e.g. Business" value="<?php echo htmlspecialchars($filter); ?>">
                <button type="submit">Apply</button>
            </form>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Type</th>
                </tr>
                <?php if (count($filtered_events) === 0): ?>
                    <tr>
                        <td colspan="3" style="text-align:center; color:#e74c3c;">No events found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($filtered_events as $event): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($event['name']); ?></td>
                            <td><?php echo htmlspecialchars($event['date']); ?></td>
                            <td><?php echo htmlspecialchars($event['type']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
