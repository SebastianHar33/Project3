<style>
/* 基础设置，去除默认列表样式，并使用 flex 布局实现居中显示 */
ul.pagination {
    display: flex;
    justify-content: center;
    padding: 0;
    margin: 20px 0;  /* 根据需要调整上下间距 */
    list-style: none;
}

/* 每个分页项的间距 */
ul.pagination li.page-item {
    margin: 0 3px;
}

/* 分页链接和当前页显示样式 */
ul.pagination li.page-item a,
ul.pagination li.page-item span {
    display: inline-block;
    padding: 8px 12px;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    text-decoration: none;
    color: #007bff;
    transition: background-color 0.3s ease, color 0.3s ease;
}

/* 鼠标悬停效果 */
ul.pagination li.page-item a:hover {
    background-color: #e9ecef;
    color: #0056b3;
}

/* 当前页样式：禁用链接，并以背景色标识 */
ul.pagination li.page-item.active span {
    background-color: #007bff;
    color: #fff;
    border-color: #007bff;
    cursor: default;
}

/* 不可用状态（如第一页的“前一页”或最后一页的“下一页”） */
ul.pagination li.page-item.disabled span {
    color: #6c757d;
    background-color: #fff;
    border-color: #dee2e6;
    cursor: not-allowed;
}


</style>
<div class="container-fluid">

    <div class="page-header mb-4">
        <div class="row align-items-end">
            <div class="col-sm">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-no-gutter">
                        <li class="breadcrumb-item">
                            <?= $this->Html->link(__('Dashboard'), ['controller' => 'Dashboard', 'action' => 'index'], ['class' => 'breadcrumb-link']) ?>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?= __('Payments') ?></li>
                    </ol>
                </nav>
                <h1 class="page-header-title"><?= __('Payments') ?></h1>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">

    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted mb-2 font-weight-bold">🔎 Filter by Month</h6>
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
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="text-muted font-weight-bold mb-0">🎯 Monthly Earning — <?= $selectedDate->format('F Y') ?></h6>
                        <?php if ($progress >= 100): ?>
                            <span class="badge badge-success">Target Hit!</span>
                        <?php endif; ?>
                    </div>
                    <h4 class="text-dark mb-0">$<?= number_format($totalEarned, 2) ?></h4>
                    <small class="text-muted">Target: $<?= number_format($targetIncome, 2) ?> (<?= round($progress) ?>%)</small>
                    <div class="progress mt-2" style="height: 6px;">
                        <div class="progress-bar <?= $progress >= 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar"
                             style="width: <?= $progress ?>%" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                    <button class="btn btn-sm btn-outline-primary mt-3" data-toggle="modal" data-target="#setTargetModal">
                        Set Monthly Target
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end align-items-center mb-2 flex-wrap">
        <label class="mr-3 mb-0 font-weight-bold">Show:</label>

        <div class="custom-control custom-switch mr-3">
            <input type="checkbox" class="custom-control-input" id="toggleCompleted" checked>
            <label class="custom-control-label" for="toggleCompleted">Completed</label>
        </div>

        <div class="custom-control custom-switch mr-3">
            <input type="checkbox" class="custom-control-input" id="togglePending" checked>
            <label class="custom-control-label" for="togglePending">Upcoming</label>
        </div>

        <div class="custom-control custom-switch mr-3">
            <input type="checkbox" class="custom-control-input" id="toggleCanceled" checked>
            <label class="custom-control-label" for="toggleCanceled">Cancelled</label>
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
            <h6 class="mt-4 font-weight-bold">🔍 Job Breakdown for Month </h6>

            <ul class="list-group mb-3">
                <?php foreach ($payment as $job): ?>
                    <?php
                        if ($job->title === 'Translation') {
                            $estimate = $job->estimate;
                        } else {
                            $estimate = $job->rate * $job->duration;
                        }
                    ?>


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
            <div class="paginator d-flex justify-content-center">

    <nav aria-label="Pagination">
    <ul class="pagination mb-0">
        <?= $this->Paginator->first(
            '<span class="page-link"><< First</span>',
            ['escape' => false, 'tag' => 'li', 'class' => 'page-item']
        ) ?>
        <?= $this->Paginator->prev(
            '<span class="page-link">< Previous</span>',
            ['escape' => false, 'tag' => 'li', 'class' => 'page-item']
        ) ?>

        <?= $this->Paginator->numbers([
            'modulus' => 2,
            'separator' => '',
            'templates' => [
                'number' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
                'current' => '<li class="page-item active"><a class="page-link" href="#">{{text}}</a></li>'
            ]
        ]) ?>

        <?= $this->Paginator->next(
            '<span class="page-link">Next ></span>',
            ['escape' => false, 'tag' => 'li', 'class' => 'page-item']
        ) ?>
        <?= $this->Paginator->last(
            '<span class="page-link">Last >></span>',
            ['escape' => false, 'tag' => 'li', 'class' => 'page-item']
        ) ?>
    </ul>
</nav>

</div>
        </div>

        <!--<div class="col-lg-4">
            <div class="alert alert-<?= $totalEarned >= $prevEarned ? 'success' : 'warning' ?> shadow-sm mt-4">
                <h6 class="mb-1">📅 Last Month’s Earnings</h6>
                <p class="mb-0">
                    <strong>$<?= number_format($prevEarned, 2) ?></strong><br>
                    <?= ($totalEarned >= $prevEarned)
                        ? '📈 You’ve earned more this month!'
                        : '📉 You earned less than last month.' ?>
                </p>
            </div>
        </div>-->
    </div>
</div>

<!-- 🎯 Target Reached Modal -->
<div class="modal fade" id="monthlyTargetReachedModal" tabindex="-1" role="dialog" aria-labelledby="monthlyTargetReachedLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-sm border-0">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="monthlyTargetReachedLabel">🎉 Great Work!</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">😊</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p class="lead mb-1">
                    You’ve reached your monthly target of
                    <strong>$<?= number_format($targetIncome, 2) ?></strong> 🎯
                </p>
                <p class="text-muted mb-0">Awesome effort this month — take a well-deserved rest! 😌</p>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <button type="button" class="btn btn-outline-success px-4 py-2 font-weight-bold" data-dismiss="modal">
                    Thanks!
                </button>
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
                        'label' => 'New Monthly Target ($)',
                        'type' => 'number',
                        'class' => 'form-control',
                        'step' => '0.01',
                        'min' => 0,
                        'max' => 10000,
                        'placeholder' => 'e.g. 1500.00',
                        'required' => true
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

<?php if ($showMonthlyTargetPopup): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            $('#targetReachedModal').modal('show');
        });
    </script>
<?php endif; ?>


<!-- 📊 Chart Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const completedData = <?= json_encode($completedJobs) ?>;
        const pendingData = <?= json_encode($pendingJobs) ?>;
        const cancelData = <?= json_encode($cancelJobs) ?>;
        function summarizeJobs(jobs) {
            const summary = {};
            for (let job of jobs) {
                const date = new Date(job.dateStartTime);
                const day = date.getDate();

                let earnings = 0;
                if (job.title === "Translation") {
                    earnings = Number(job.estimate ?? 0);
                } else {
                    earnings = Number(job.rate ?? 0) * Number(job.duration ?? 0);
                }

                summary[day] = (summary[day] || 0) + earnings;
            }
            return summary;
        }


        const completedTotals = summarizeJobs(completedData);
        const pendingTotals = summarizeJobs(pendingData);
        const cancelTotals = summarizeJobs(cancelData);

        const allDays = [...new Set([
            ...Object.keys(pendingTotals),
            ...Object.keys(completedTotals),
            ...Object.keys(cancelTotals)
        ].map(Number))].sort((a, b) => a - b);
        const monthname = '<?= $selectedDate->format('F') ?>';
        const xAxisData = allDays.map(day => `${monthname} ${day}`);
        const completedY = allDays.map(day => completedTotals[day] || 0);
        const pendingY = allDays.map(day => pendingTotals[day] || 0);
        const cancelY = allDays.map(day => cancelTotals[day] || 0);

        const ctx = document.getElementById("myBarChart");
        const myBarChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: xAxisData,
                datasets: [
                    {
                        label: "Upcoming Earnings",
                        backgroundColor: "#f6c23e",
                        data: pendingY,
                    },
                    {
                        label: "Completed Earnings",
                        backgroundColor: "#1cc88a",
                        data: completedY,

                    },
                    {
                        label: "Cancelled Earnings",
                        backgroundColor: "#f33838",
                        data: cancelY,
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            callback: value => '$' + value.toLocaleString()
                        }
                    }]
                },
                tooltips: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: (tooltipItem, data) => {
                            return `${data.datasets[tooltipItem.datasetIndex].label}: $${tooltipItem.yLabel.toFixed(2)}`;
                        }
                    }
                }
            }
        });

        document.getElementById('toggleCompleted').addEventListener('change', function () {
            myBarChart.getDatasetMeta(1).hidden = !this.checked;
            myBarChart.update();
        });

        document.getElementById('togglePending').addEventListener('change', function () {
            myBarChart.getDatasetMeta(0).hidden = !this.checked;
            myBarChart.update();
        });
        document.getElementById('toggleCanceled').addEventListener('change', function () {
            myBarChart.getDatasetMeta(2).hidden = !this.checked;
            myBarChart.update();
        });
    });
</script>
