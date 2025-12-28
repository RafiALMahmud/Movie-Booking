<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireLogin(); // Must be logged in to book
require_once '../includes/header.php';

if (!isset($_GET['show_id'])) {
    header("Location: ../index.php");
    exit();
}

$show_id = $_GET['show_id'];

// Fetch Show Info
$stmt = $pdo->prepare("
    SELECT s.*, m.title, t.name as theatre_name, t.id as theatre_id
    FROM shows s
    JOIN movies m ON s.movie_id = m.id
    JOIN theatres t ON s.theatre_id = t.id
    WHERE s.id = ?
");
$stmt->execute([$show_id]);
$show = $stmt->fetch();

if (!$show) {
    die("Show not found.");
}

// Fetch Seats
$stmt = $pdo->prepare("SELECT * FROM seats WHERE theatre_id = ? ORDER BY seat_row, seat_number");
$stmt->execute([$show['theatre_id']]);
$allSeats = $stmt->fetchAll();

// Fetch Occupied Seats (Confirmed bookings)
// Also consider Pending bookings? For now, if 'confirmed' or 'pending'.
$stmt = $pdo->prepare("
    SELECT bs.seat_id 
    FROM booking_seats bs 
    JOIN bookings b ON bs.booking_id = b.id 
    WHERE b.show_id = ? AND b.status IN ('confirmed', 'pending')
");
$stmt->execute([$show_id]);
$occupiedSeats = $stmt->fetchAll(PDO::FETCH_COLUMN);

?>

<div class="container mt-3">
    <h1>Select Seats</h1>
    <h3 class="text-muted"><?php echo htmlspecialchars($show['title']); ?> at <?php echo htmlspecialchars($show['theatre_name']); ?></h3>
    <p><?php echo date('D, M d h:i A', strtotime($show['show_time'])); ?></p>

    <!-- Screen -->
    <div style="background: #999; height: 10px; width: 80%; margin: 20px auto 50px auto; border-radius: 50%; box-shadow: 0 5px 15px rgba(255,255,255,0.5);"></div>
    <p class="text-center" style="margin-top: -40px; margin-bottom: 40px; color: #888;">SCREEN</p>

    <form action="payment.php" method="POST" id="bookingForm">
        <input type="hidden" name="show_id" value="<?php echo $show_id; ?>">
        
        <div class="seat-grid" style="display: flex; flex-direction: column; align-items: center; gap: 10px;">
            <?php
            $currentRow = '';
            foreach ($allSeats as $seat):
                if ($currentRow !== $seat['seat_row']):
                    if ($currentRow !== '') echo "</div>"; // Close previous row
                    $currentRow = $seat['seat_row'];
                    echo "<div class='seat-row' style='display: flex; gap: 10px;'>";
                endif;

                $isOccupied = in_array($seat['id'], $occupiedSeats);
                $seatClass = $isOccupied ? 'seat occupied' : 'seat available';
            ?>
                <label class="<?php echo $seatClass; ?>" title="<?php echo $seat['seat_row'] . $seat['seat_number'] . ' - $' . $seat['price']; ?>">
                    <?php if (!$isOccupied): ?>
                        <input type="checkbox" name="seats[]" value="<?php echo $seat['id']; ?>" data-price="<?php echo $seat['price']; ?>" style="display: none;">
                    <?php endif; ?>
                    <span style="font-size: 0.8rem;"><?php echo $seat['seat_row'] . $seat['seat_number']; ?></span>
                </label>
            <?php endforeach; ?>
            </div> <!-- Close last row -->
        </div>

        <div class="summary-bar" style="margin-top: 50px; background: #222; padding: 20px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3>Total: $<span id="totalPrice">0.00</span></h3>
                <p><span id="selectedCount">0</span> seats selected</p>
            </div>
            <button type="submit" class="btn" id="checkoutBtn" disabled>Proceed to Payment</button>
        </div>
    </form>
</div>

<style>
.seat {
    width: 40px;
    height: 40px;
    border-radius: 4px;
    background: #444;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    user-select: none;
    transition: 0.2s;
}
.seat.occupied {
    background: #666;
    cursor: not-allowed;
    opacity: 0.5;
}
.seat.selected {
    background: var(--success-color);
    color: black;
}
.seat:not(.occupied):hover {
    background: var(--primary-color);
}
</style>

<script>
const seats = document.querySelectorAll('input[name="seats[]"]');
const totalEl = document.getElementById('totalPrice');
const countEl = document.getElementById('selectedCount');
const btn = document.getElementById('checkoutBtn');

seats.forEach(seat => {
    seat.addEventListener('change', () => {
        const label = seat.parentElement;
        if (seat.checked) {
            label.classList.add('selected');
        } else {
            label.classList.remove('selected');
        }
        updateTotal();
    });
});

function updateTotal() {
    let total = 0;
    let count = 0;
    seats.forEach(seat => {
        if (seat.checked) {
            total += parseFloat(seat.dataset.price);
            count++;
        }
    });
    totalEl.textContent = total.toFixed(2);
    countEl.textContent = count;
    btn.disabled = count === 0;
}
</script>

<?php require_once '../includes/footer.php'; ?>
