<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <h2>Reports</h2>
    <div>
        <a href="index.php">Home</a>
        <a href="events.php">Events</a>
        <a href="booking.php">Booking</a>
        <a href="admin.php">Admin</a>
    </div>
</nav>

<section class="events">
    <h1>Upcoming Events</h1>

    <div class="event-container">
        <?php
        $sql = "SELECT e.*, c.category_name, v.venue_name, v.city
                FROM events e
                JOIN categories c ON e.category_id = c.category_id
                JOIN venues v ON e.venue_id = v.venue_id
                WHERE e.status='Upcoming'";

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
                    <a href="booking.php?event_id=<?php echo $row['event_id']; ?>">
                        <button>Book Now</button>
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

</body>
</html>