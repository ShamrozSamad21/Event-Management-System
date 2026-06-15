<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <h2>Admin Panel</h2>
    <div>
        <a href="index.php">Home</a>
    </div>
</nav>

<section class="admin">
    <h1>Admin Dashboard</h1>

    <?php
    $dash = mysqli_query($conn, "SELECT * FROM admin_dashboard");
    $data = mysqli_fetch_assoc($dash);
    ?>

    <div class="dashboard">
        <div class="box">
            <h2><?php echo $data['total_users']; ?></h2>
            <p>Total Users</p>
        </div>

        <div class="box">
            <h2><?php echo $data['total_events']; ?></h2>
            <p>Total Events</p>
        </div>

        <div class="box">
            <h2><?php echo $data['total_bookings']; ?></h2>
            <p>Total Bookings</p>
        </div>

        <div class="box">
            <h2>Rs. <?php echo $data['total_revenue']; ?></h2>
            <p>Total Revenue</p>
        </div>
    </div>

    <h2>All Bookings</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Email</th>
            <th>Event</th>
            <th>Tickets</th>
            <th>Amount</th>
            <th>Payment</th>
            <th>Date</th>
        </tr>

        <?php
        $query = "SELECT b.*, u.full_name, u.email, e.event_name, p.payment_method
                  FROM bookings b
                  JOIN users u ON b.user_id = u.user_id
                  JOIN events e ON b.event_id = e.event_id
                  JOIN payments p ON b.booking_id = p.booking_id
                  ORDER BY b.booking_id DESC";

        $bookings = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($bookings)) {
        ?>
            <tr>
                <td><?php echo $row['booking_id']; ?></td>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['event_name']; ?></td>
                <td><?php echo $row['tickets']; ?></td>
                <td>Rs. <?php echo $row['total_amount']; ?></td>
                <td><?php echo $row['payment_method']; ?></td>
                <td><?php echo $row['booking_date']; ?></td>
            </tr>
        <?php } ?>
    </table>
</section>

</body>
</html>