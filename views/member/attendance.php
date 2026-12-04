<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="page-header">
    <h2>Attendance Log</h2>
</div>

<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr><th>#</th><th>Check-in</th><th>Check-out</th><th>Duration</th></tr>
            </thead>
            <tbody>
            <?php if (empty($attendance)): ?>
                <tr><td colspan="4" class="text-center text-muted">No attendance records found.</td></tr>
            <?php else: ?>
                <?php foreach ($attendance as $i => $att): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= formatDateTime($att['checkin_time']) ?></td>
                    <td><?= $att['checkout_time'] ? formatDateTime($att['checkout_time']) : '<span class="badge badge-success">Still in gym</span>' ?></td>
                    <td>
                        <?php if ($att['checkout_time']): ?>
                            <?php
                                $ci = new DateTime($att['checkin_time']);
                                $co = new DateTime($att['checkout_time']);
                                $dur = $ci->diff($co);
                                echo $dur->h . 'h ' . $dur->i . 'm';
                            ?>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($flash)): ?>
<script>
Swal.fire({
    icon: '<?= $flash['type'] ?>', // success, error, warning, info
    title: 'Notification',
    text: '<?= e($flash['message']) ?>',
    confirmButtonText: 'OK'
});
</script>
<?php endif; ?>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>