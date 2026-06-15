<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <h2>EventPro</h2>
    <div>
        <a href="index.php">Home</a>
        <a href="events.php">Events</a>
        <a href="booking.php">Booking</a>
        <a href="admin.php">Admin</a>
    </div>
</nav>

<section class="booking">
    <h1>Book Your Event</h1>

    <form action="book.php" method="POST">
        <input type="text" name="name" placeholder="Enter your name" required>
        <input type="email" name="email" placeholder="Enter your email" required>
        <input type="text" name="phone" placeholder="Enter your phone" required>

        <select name="event_id" required>
            <option value="">Select Event</option>

            <?php
            $selected_id = "";

            if (isset($_GET['event_id'])) {
                $selected_id = $_GET['event_id'];
            }

            $events = mysqli_query($conn, "SELECT * FROM events WHERE status='Upcoming'");

            while ($event = mysqli_fetch_assoc($events)) {
            ?>
                <option value="<?php echo $event['event_id']; ?>"
                <?php if ($selected_id == $event['event_id']) echo "selected"; ?>>
                    <?php echo $event['event_name']; ?>
                </option>
            <?php } ?>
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

</body>
</html>