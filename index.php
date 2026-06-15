<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <h2>EventPro</h2>
    <div>
        <a href="#home">Home</a>
        <a href="#events">Events</a>
        <a href="#booking">Booking</a>
        <a href="admin.php">Admin</a>
    </div>
</nav>

<section id="home" class="hero">
    <div>
        <h1> Event Management System</h1>
        <p>Find, book and enjoy your favorite events in one place.</p>
        <button onclick="goToEvents()">Explore Events</button>
    </div>
</section>

<section class="search-box">
    <h2>Search Events</h2>
    <form method="GET">
        <input type="text" name="search" placeholder="Search event name">
        <select name="category">
            <option value="">All Categories</option>
            <?php
            $cats = mysqli_query($conn, "SELECT * FROM categories");
            while ($cat = mysqli_fetch_assoc($cats)) {
                echo "<option value='".$cat['category_id']."'>".$cat['category_name']."</option>";
            }
            ?>
        </select>
        <button type="submit">Search</button>
    </form>
</section>

<section id="events" class="events">
    <h1>Upcoming Events</h1>

    <div class="event-container">
        <?php
        $sql = "SELECT e.*, c.category_name, v.venue_name, v.city
                FROM events e
                JOIN categories c ON e.category_id = c.category_id
                JOIN venues v ON e.venue_id = v.venue_id
                WHERE e.status='Upcoming'";

        if (isset($_GET['search']) && $_GET['search'] != "") {
            $search = $_GET['search'];
            $sql .= " AND e.event_name LIKE '%$search%'";
        }

        if (isset($_GET['category']) && $_GET['category'] != "") {
            $category = $_GET['category'];
            $sql .= " AND e.category_id = $category";
        }

        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="card">
                <img src="<?php echo $row['image_url']; ?>">
                <div class="card-body">
                    <span><?php echo $row['category_name']; ?></span>
                    <h3><?php echo $row['event_name']; ?></h3>
                    <p><?php echo $row['description']; ?></p>
                    <p><b>Date:</b> <?php echo $row['event_date']; ?></p>
                    <p><b>Time:</b> <?php echo $row['event_time']; ?></p>
                    <p><b>Venue:</b> <?php echo $row['venue_name']; ?>, <?php echo $row['city']; ?></p>
                    <p><b>Price:</b> Rs. <?php echo $row['price']; ?></p>
                    <p><b>Seats:</b> <?php echo $row['seats']; ?></p>
                    <button onclick="selectEvent('<?php echo $row['event_id']; ?>')">Book Now</button>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

<section id="booking" class="booking">
    <h1>Book Your Event</h1>

    <form action="book.php" method="POST">
        <input type="text" name="name" placeholder="Enter your name" required>
        <input type="email" name="email" placeholder="Enter your email" required>
        <input type="text" name="phone" placeholder="Enter your phone" required>

        <select name="event_id" id="event_id" required>
            <option value="">Select Event</option>
            <?php
            $events = mysqli_query($conn, "SELECT * FROM events WHERE status='Upcoming'");
            while ($event = mysqli_fetch_assoc($events)) {
                echo "<option value='".$event['event_id']."'>".$event['event_name']."</option>";
            }
            ?>
        </select>

        <input type="number" name="tickets" placeholder="Number of tickets" required>
        <select name="payment_method" required>
            <option value="">Payment Method</option>
            <option value="Cash">Cash</option>
            <option value="Card">Card</option>
            <option value="Online">Online</option>
        </select>

        <button type="submit">Confirm Booking</button>
    </form>
</section>

<footer>
    <p>EventPro Management System | PHP + MySQL Project</p>
</footer>

<script src="script.js"></script>
</body>
</html>