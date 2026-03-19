<?php
// Correct header path (since file is inside staff folder)


include "staff-header.php";
include("../config/connection.php");

// Fetch bookings
$sql = "
SELECT 
    b.booking_id,
    c.full_name AS customer_name,
    r.room_number,
    r.room_type,
    r.capacity AS no_of_persons,
    b.booking_status,
    b.check_in_date,
    b.check_out_date,
    p.amount,
    p.payment_method,
    p.payment_status
FROM bookings b
JOIN customers c ON b.customer_id = c.customer_id
JOIN rooms r ON b.room_id = r.room_id
LEFT JOIN payments p ON b.booking_id = p.booking_id
ORDER BY b.booking_id DESC
";

$result = mysqli_query($conn, $sql);
?>

<link rel="stylesheet" href="staff-style.css">

<div class="container">

    <h2>📋 Booking List</h2>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Room No</th>
                    <th>Room Type</th>
                    <th>Persons</th>
                    <th>Status</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Amount</th>
                    <th>Payment</th>
                    <th>Pay Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if(mysqli_num_rows($result) > 0) { ?>
                    
                    <?php while ($b = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $b['booking_id']; ?></td>
                            <td><?= htmlspecialchars($b['customer_name']); ?></td>
                            <td><?= $b['room_number']; ?></td>
                            <td><?= $b['room_type']; ?></td>
                            <td><?= $b['no_of_persons']; ?></td>
                            <td><?= ucfirst($b['booking_status']); ?></td>
                            <td><?= $b['check_in_date']; ?></td>
                            <td><?= $b['check_out_date']; ?></td>

                            <td>
                                <?= $b['amount'] ? "₹ " . number_format($b['amount'],2) : "-"; ?>
                            </td>

                            <td>
                                <?= $b['payment_method'] ?? "-"; ?>
                            </td>

                            <td>
                                <?= ucfirst($b['payment_status'] ?? "pending"); ?>
                            </td>

                            <td>
                                <a href="edit-booking.php?id=<?= $b['booking_id']; ?>" class="btn btn-edit">Edit</a>
                                
                                <a href="delete-booking.php?id=<?= $b['booking_id']; ?>" 
                                   class="btn btn-delete"
                                   onclick="return confirm('Are you sure you want to delete this booking?');">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>
                    <tr>
                        <td colspan="12">No bookings found</td>
                    </tr>
                <?php } ?>
            </tbody>

        </table>
    </div>

</div>

<?php include("../admin/admin-footer.php"); ?>