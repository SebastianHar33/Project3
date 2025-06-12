document.addEventListener('DOMContentLoaded', function () {
    const completedData = typeof completedJobs !== 'undefined' ? completedJobs : [];
    const pendingData = typeof pendingJobs !== 'undefined' ? pendingJobs : [];
    const cancelData = typeof cancelJobs !== 'undefined' ? cancelJobs : [];
    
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
    
    const monthName = typeof selectedMonthName !== 'undefined' ? selectedMonthName : '';
    const xAxisData = allDays.map(day => `${monthName} ${day}`);
    const completedY = allDays.map(day => completedTotals[day] || 0);
    const pendingY = allDays.map(day => pendingTotals[day] || 0);
    const cancelY = allDays.map(day => cancelTotals[day] || 0);

    const ctx = document.getElementById("myBarChart");
    if (!ctx) return;
    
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
                    label: "Cancellation Earnings",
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

    // Event listeners for toggles
    const toggleCompletedEl = document.getElementById('toggleCompleted');
    if (toggleCompletedEl) {
        toggleCompletedEl.addEventListener('change', function () {
            myBarChart.getDatasetMeta(1).hidden = !this.checked;
            myBarChart.update();
        });
    }

    const togglePendingEl = document.getElementById('togglePending');
    if (togglePendingEl) {
        togglePendingEl.addEventListener('change', function () {
            myBarChart.getDatasetMeta(0).hidden = !this.checked;
            myBarChart.update();
        });
    }
    
    const toggleCanceledEl = document.getElementById('toggleCanceled');
    if (toggleCanceledEl) {
        toggleCanceledEl.addEventListener('change', function () {
            myBarChart.getDatasetMeta(2).hidden = !this.checked;
            myBarChart.update();
        });
    }
    
    // Show target reached modal if applicable
    if (typeof showMonthlyTargetPopup !== 'undefined' && showMonthlyTargetPopup) {
        const targetModal = document.getElementById('targetReachedModal');
        if (targetModal) {
            $('#targetReachedModal').modal('show');
        }
    }
}); 