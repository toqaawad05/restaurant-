<div id="tableBookings" style="display: none;" class="section mb-5">
    <div class="card">
        <h4 class="section-title mb-3">Current Bookings</h4>

        <div class="table-wrapper">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer</th>
                        <th>Table Number</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Guests</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $bookings = mysqli_query($connection, "
            SELECT tb.*, CONCAT(c.first_name, ' ', c.last_name) AS customer_name 
            FROM TableBooking tb
            JOIN Customer c ON tb.customer_id = c.customer_id
        ");

                    while ($booking = mysqli_fetch_assoc($bookings)) {
                        // Map PHP status to CSS class name directly
                        $statusClass = strtolower($booking['booking_status']);
                        if (!in_array($statusClass, ['reserved', 'cancelled', 'completed'])) {
                            $statusClass = 'default';
                        }
                    ?>
                        <tr id="booking-<?= $booking['booking_id'] ?>">
                            <td>#<?= htmlspecialchars($booking['booking_id']) ?></td>
                            <td><?= htmlspecialchars($booking['customer_name']) ?></td>
                            <td><?= htmlspecialchars($booking['table_number']) ?></td>
                            <td><?= date('d/m/Y', strtotime($booking['booking_date'])) ?></td>
                            <td><?= date('h:i A', strtotime($booking['booking_time'])) ?></td>
                            <td><?= htmlspecialchars($booking['number_of_guests']) ?></td>
                            <td><span class="status-badge <?= htmlspecialchars($statusClass) ?>"><?= htmlspecialchars($booking['booking_status']) ?></span></td>
                            <td>
                                <button class="btn btn-edit btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editBookingModal<?= $booking['booking_id'] ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="?delete_booking=<?= $booking['booking_id'] ?>"
                                    onclick="return confirm('Are you sure?')"
                                    class="btn-delete">Delete</a>
                            </td>
                        </tr>

                        <!-- Modal -->
                        <!-- Edit Booking Modal -->
                        <div class="modal fade" id="editBookingModal<?= $booking['booking_id'] ?>" tabindex="-1" aria-labelledby="editBookingModalLabel<?= $booking['booking_id'] ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editBookingModalLabel<?= $booking['booking_id'] ?>">
                                            <i class="fas fa-calendar-edit"></i> Edit Booking #<?= $booking['booking_id'] ?>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <form method="POST" action="controllers/AdminControllers/edit_booking.php">
                                        <input type="hidden" name="booking_id" value="<?= $booking['booking_id'] ?>">

                                        <div class="modal-body">
                                            <!-- Booking Status -->
                                            <div class="mb-3">
                                                <label for="booking_status<?= $booking['booking_id'] ?>" class="form-label">
                                                    <i class="fas fa-flag"></i> Booking Status
                                                </label>
                                                <select name="booking_status"
                                                    id="booking_status<?= $booking['booking_id'] ?>"
                                                    class="form-select"
                                                    <?= ($booking['booking_status'] !== 'Reserved') ? 'disabled' : '' ?>
                                                    required>
                                                    <option value="Reserved" <?= $booking['booking_status'] === 'Reserved' ? 'selected' : '' ?>>
                                                        <i class="fas fa-clock"></i> Reserved
                                                    </option>
                                                    <option value="Cancelled" <?= $booking['booking_status'] === 'Cancelled' ? 'selected' : '' ?>>
                                                        <i class="fas fa-times-circle"></i> Cancelled
                                                    </option>
                                                    <option value="Completed" <?= $booking['booking_status'] === 'Completed' ? 'selected' : '' ?>>
                                                        <i class="fas fa-check-circle"></i> Completed
                                                    </option>
                                                </select>

                                                <?php if ($booking['booking_status'] !== 'Reserved') { ?>
                                                    <div class="form-text text-muted">
                                                        <i class="fas fa-info-circle"></i> Status cannot be changed once booking is <?= strtolower($booking['booking_status']) ?>.
                                                    </div>
                                                <?php } else { ?>
                                                    <div class="form-text text-success">
                                                        <i class="fas fa-edit"></i> You can update this booking status.
                                                    </div>
                                                <?php } ?>
                                            </div>

                                            <!-- Current Status Badge -->
                                            <div class="mb-3">
                                                <label class="form-label">Current Status</label>
                                                <div>
                                                    <?php
                                                    $badge_class = '';
                                                    $icon = '';
                                                    switch (strtolower($booking['booking_status'])) {
                                                        case 'reserved':
                                                            $badge_class = 'bg-warning text-dark';
                                                            $icon = 'fas fa-clock';
                                                            break;
                                                        case 'completed':
                                                            $badge_class = 'bg-success';
                                                            $icon = 'fas fa-check-circle';
                                                            break;
                                                        case 'cancelled':
                                                            $badge_class = 'bg-danger';
                                                            $icon = 'fas fa-times-circle';
                                                            break;
                                                        default:
                                                            $badge_class = 'bg-secondary';
                                                            $icon = 'fas fa-question-circle';
                                                    }
                                                    ?>
                                                    <span class="badge <?= $badge_class ?> fs-6">
                                                        <i class="<?= $icon ?>"></i> <?= $booking['booking_status'] ?>
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Booking Details Card -->
                                            <div class="card bg-light">
                                                <div class="card-body">
                                                    <h6 class="card-title text-muted mb-3">
                                                        <i class="fas fa-info-circle"></i> Booking Details
                                                    </h6>
                                                    <div class="row">
                                                        <?php if (isset($booking['customer_name'])) { ?>
                                                            <div class="col-12 mb-2">
                                                                <small class="text-muted">Customer:</small><br>
                                                                <strong><?= htmlspecialchars($booking['customer_name']) ?></strong>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if (isset($booking['booking_date'])) { ?>
                                                            <div class="col-6">
                                                                <small class="text-muted">Booking Date:</small><br>
                                                                <strong><?= date("M d, Y", strtotime($booking['booking_date'])) ?></strong>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if (isset($booking['booking_time'])) { ?>
                                                            <div class="col-6">
                                                                <small class="text-muted">Time:</small><br>
                                                                <strong><?= date("h:i A", strtotime($booking['booking_time'])) ?></strong>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if (isset($booking['total_amount'])) { ?>
                                                            <div class="col-6 mt-2">
                                                                <small class="text-muted">Amount:</small><br>
                                                                <strong class="text-success">$<?= number_format($booking['total_amount'], 2) ?></strong>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if (isset($booking['service_name'])) { ?>
                                                            <div class="col-6 mt-2">
                                                                <small class="text-muted">Service:</small><br>
                                                                <strong><?= htmlspecialchars($booking['service_name']) ?></strong>
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Status Change Warning -->
                                            <?php if ($booking['booking_status'] === 'Reserved') { ?>
                                                <div class="alert alert-warning mt-3" role="alert">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    <strong>Note:</strong> Once you change the status from "Reserved", you won't be able to modify it again.
                                                </div>
                                            <?php } ?>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                <i class="fas fa-times"></i> Cancel
                                            </button>
                                            <button type="submit"
                                                class="btn btn-primary"
                                                <?= ($booking['booking_status'] !== 'Reserved') ? 'disabled' : '' ?>>
                                                <i class="fas fa-save"></i> Save Changes
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>