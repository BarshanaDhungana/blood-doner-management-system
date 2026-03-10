<?php
// Legacy file kept for backwards compatibility: redirect to canonical dashboard
header('Location: patientdashboard.php', true, 302);
exit();
?>
        <div class="col-md-3 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <div class="card-icon bg-success text-white mb-2"><i class="fas fa-check-circle fa-2x"></i></div>
                    <h5 class="mb-1">Approved</h5>
                    <p class="h3 mb-0"><?= (int)$row['approved'] ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <div class="card-icon bg-danger text-white mb-2"><i class="fas fa-times-circle fa-2x"></i></div>
                    <h5 class="mb-1">Rejected</h5>
                    <p class="h3 mb-0"><?= (int)$row['rejected'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5>Recent activity</h5>
            <p class="text-muted">To view details of your requests, go to "My Requests".</p>
        </div>
    </div>

</div>

<?php include __DIR__ . '/footer.php'; ?>

</body>
</html>
