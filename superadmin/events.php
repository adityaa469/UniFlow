<?php
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/../config/db.php";

$page_title = "Events";
$active = "events";

$events = $conn->query(
    "SELECT e.*,
            (SELECT COUNT(*) FROM registrations r
             WHERE r.event_id = e.id AND r.status = 'confirmed') AS reg_count,
            u.name AS creator
     FROM events e
     LEFT JOIN users u ON u.id = e.created_by
     ORDER BY e.start_date DESC, e.id DESC"
);
?>

<div class="page-header">
    <div>
        <h1>Events</h1>
        <p class="subtitle">
            Review campus events, organisers and student registration
            activity.
        </p>
    </div>
    <div class="actions">
        <a class="btn primary" href="../teacher/index.php">Teacher portal</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Date &amp; time</th>
                    <th>Venue</th>
                    <th>Registrations</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($events->num_rows > 0): ?>
                    <?php while ($ev = $events->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?= e($ev["title"]) ?></strong>
                                <div style="font-size:12px; color:var(--muted); margin-top:2px;">
                                    <?= e($ev["category"]) ?>
                                    <?= $ev["organizer"] ? " · " . e($ev["organizer"]) : "" ?>
                                </div>
                            </td>
                            <td style="white-space:nowrap;">
                                <?= e(date("M j, Y", strtotime($ev["start_date"]))) ?>
                                <?php if ($ev["start_time"]): ?>
                                    <div style="font-size:12px; color:var(--muted);"><?= e(date("g:i A", strtotime($ev["start_time"]))) ?></div>
                                <?php endif; ?>
                            </td>
                            <td style="font-size:13px;"><?= e($ev["venue"] ?? "—") ?></td>
                            <td>
                                <?= (int) $ev["reg_count"] ?>
                                <?php if ($ev["max_participants"]): ?>
                                    <span style="color:var(--muted);"> / <?= (int) $ev["max_participants"] ?></span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge <?= e($ev["status"]) ?>"><?= e(ucfirst($ev["status"])) ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="empty">No events yet. Teachers can create events from the teacher portal.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <p class="muted-note">
        Events are created and published by teachers from the teacher portal.
        Students register through the student portal.
    </p>
</div>

<?php
$events->close();
$conn->close();
require_once __DIR__ . "/includes/footer.php";
?>
