<div class="container-fluid">

    <!-- Top Row: Filter + Earnings Summary -->
    <div class="row mb-4 align-items-end">
        <div class="col-md-6">
            <?= $this->Form->create($paymentform, ['class' => 'form-inline']) ?>
            <div class="form-group mr-2">
                <?= $this->Form->control('created', [
                    'label' => false,
                    'type' => 'month',
                    'class' => 'form-control',
                    'min' => '2022-01',
                    'value' => $selectedDate->format('Y-m')
                ]) ?>
            </div>
            <?= $this->Form->button(__('Search'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->end() ?>
        </div>

        <div class="col-md-6 text-right">
            <!-- Target Summary Card -->
            <div class="card bg-white border-left-primary shadow p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="text-muted text-uppercase mb-0">📅 <?= $selectedDate->format('F Y') ?></h6>
                    <?php if ($progress >= 100): ?>
                        <span class="badge badge-success">Target Hit!</span>
                    <?php endif; ?>
                </div>
                <h4 class="text-dark mb-0">$<?= number_format($totalEarned, 2) ?></h4>
                <small class="text-muted">
                    Target: $<?= number_format($targetIncome, 2) ?> (<?= round($progress) ?>%)
                </small>
                <div class="progress mt-2" style="height: 5px;">
                    <div class="progress-bar <?= $progress >= 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar"
                         style="width: <?= $progress ?>%" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100">
                    </div>
                </div>
                <button class="btn btn-sm btn-outline-secondary mt-2" data-toggle="modal" data-target="#setTargetModal">
                    🎯 Set Target
                </button>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">📊 Earnings Overview</h6>
        </div>
        <div class="card-body">
            <div class="chart-area">
                <canvas id="myBarChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Job Breakdown & Previous Month Comparison -->
    <div class="row">
        <div class="col-lg-8">
            <h6 class="mt-4 font-weight-bold">🔍 Job Breakdown (<?= count($payment) ?> Jobs)</h6>
            <ul class="list-group mb-3">
                <?php $totalEstimate = 0; ?>
                <?php foreach ($payment as $job): ?>
                    <?php $estimate = $job->rate * $job->duration; $totalEstimate += $estimate; ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= h($clients[$job->agency_id] ?? 'Unknown') ?></strong> – <?= h($job->title) ?>
                            <span class="badge badge-light ml-2"><?= h($job->type) ?></span>
                        </div>
                        <span class="badge badge-primary">$<?= number_format($estimate, 2) ?></span>
                    </li>
                <?php endforeach; ?>
                <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                    <strong>Total Estimated</strong>
                    <strong>$<?= number_format($totalEstimate, 2) ?></strong>
                </li>
            </ul>
        </div>

        <div class="col-lg-4">
            <div class="alert alert-<?= $totalEarned >= $prevEarned ? 'success' : 'warning' ?> shadow-sm mt-4">
                <h6 class="mb-1">📅 Last Month’s Earnings</h6>
                <p class="mb-0">
                    <strong>$<?= number_format($prevEarned, 2) ?></strong><br>
                    <?= ($totalEarned >= $prevEarned)
                        ? '📈 You’ve earned more this month!'
                        : '📉 You earned less than last month.' ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- 🎯 Target Reached Modal -->
<div class="modal fade" id="targetReachedModal" tabindex="-1" role="dialog" aria-labelledby="targetReachedLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow border-0">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="targetReachedLabel">🎉 Target Reached!</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p class="lead">Congratulations! You’ve reached your earnings goal of <strong>$<?= number_format($targetIncome, 2) ?></strong> this month. 🥳</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-success" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- 📆 Set Monthly Target Modal -->
<div class="modal fade" id="setTargetModal" tabindex="-1" role="dialog" aria-labelledby="setTargetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-sm">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Set Monthly Target</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <?= $this->Form->create(null, ['url' => ['action' => 'setTarget']]) ?>
                <div class="form-group">
                    <?= $this->Form->control('target', [
                        'label' => 'Target ($)',
                        'type' => 'number',
                        'min' => 0,
                        'step' => '0.01',
                        'class' => 'form-control'
                    ]) ?>
                    <?= $this->Form->hidden('month', ['value' => $selectedDate->format('Y-m-01')]) ?>
                    <?= $this->Form->hidden('type', ['value' => 'monthly']) ?>
                </div>
                <div class="text-right">
                    <?= $this->Form->button('Save Target', ['class' => 'btn btn-primary']) ?>
                </div>
                <?= $this->Form->end() ?>

            </div>
        </div>
    </div>
</div>

<!-- 📊 Chart Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const progress = <?= json_encode($progress) ?>;
        if (progress >= 100) {
            $('#targetReachedModal').modal('show');
        }

        const paymentData = <?= json_encode($payment) ?>;
        const dailyTotals = {};

        for (let job of paymentData) {
            const date = new Date(job.dateStartTime);
            const day = date.getDate();
            const earnings = job.rate * job.duration;
            dailyTotals[day] = (dailyTotals[day] || 0) + earnings;
        }

        const sortedDays = Object.keys(dailyTotals).sort((a, b) => a - b);
        const xAxisData = sortedDays.map(day => `Day ${day}`);
        const yAxisData = sortedDays.map(day => dailyTotals[day]);

        const ctx = document.getElementById("myBarChart");
        const myBarChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: xAxisData,
                datasets: [{
                    label: "Daily Earnings ($)",
                    backgroundColor: "#4e73df",
                    hoverBackgroundColor: "#2e59d9",
                    borderColor: "#4e73df",
                    data: yAxisData,
                }],
            },
            options: {
                maintainAspectRatio: false,
                layout: { padding: { left: 10, right: 25, top: 25, bottom: 0 }},
                scales: {
                    xAxes: [{
                        gridLines: { display: false },
                        ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 15 },
                        maxBarThickness: 20
                    }],
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            callback: function(value) {
                                return '$' + number_format(value);
                            }
                        },
                        gridLines: {
                            color: "rgb(234, 236, 244)",
                            drawBorder: false,
                            borderDash: [2],
                            zeroLineBorderDash: [2]
                        }
                    }]
                },
                tooltips: {
                    backgroundColor: "rgb(255,255,255)",
                    bodyFontColor: "#858796",
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: false,
                    callbacks: {
                        label: function(tooltipItem) {
                            return 'Total: $' + number_format(tooltipItem.yLabel);
                        }
                    }
                },
                legend: { display: false }
            }
        });

        function number_format(number, decimals = 2, dec_point = '.', thousands_sep = ',') {
            const n = Number(number).toFixed(decimals);
            const parts = n.split('.');
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousands_sep);
            return parts.join(dec_point);
        }
    });
</script>
