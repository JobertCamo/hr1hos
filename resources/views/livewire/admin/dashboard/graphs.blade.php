<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div class="mt-10">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <h2 class="text-xl font-bold text-gray-800 mb-4">Graphical Reports</h2>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="bg-white shadow rounded-xl p-4">
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Statistics Overview</h3>
        <div class="h-64">
          <canvas id="quickStatsChart"></canvas>
        </div>
      </div>
      <div class="bg-white shadow rounded-xl p-4">
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Job Openings Status</h3>
        <div class="h-64">
          <canvas id="jobStatusChart"></canvas>
        </div>
      </div>
    </div>
    <script>
  // Bar Chart for Quick Stats
  const barCtx = document.getElementById("quickStatsChart").getContext("2d");
  new Chart(barCtx, {
    type: "bar",
    data: {
      labels: ["Total Applicants", "Job Openings", "Interviews", "Approvals"],
      datasets: [{
        label: "Current Stats",
        data: [1245, 37, 12, 8],
        backgroundColor: [
          "rgba(59, 130, 246, 0.6)",
          "rgba(16, 185, 129, 0.6)",
          "rgba(245, 158, 11, 0.6)",
          "rgba(239, 68, 68, 0.6)"
        ],
        borderColor: [
          "rgba(59, 130, 246, 1)",
          "rgba(16, 185, 129, 1)",
          "rgba(245, 158, 11, 1)",
          "rgba(239, 68, 68, 1)"
        ],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: { y: { beginAtZero: true } },
      plugins: { legend: { display: false } }
    }
  });

  // Pie Chart for Job Status
  const pieCtx = document.getElementById("jobStatusChart").getContext("2d");
  new Chart(pieCtx, {
    type: "pie",
    data: {
      labels: ["Open", "On Hold", "Closed"],
      datasets: [{
        label: "Job Status",
        data: [25, 5, 7],
        backgroundColor: [
          "rgba(16, 185, 129, 0.7)",
          "rgba(245, 158, 11, 0.7)",
          "rgba(107, 114, 128, 0.7)"
        ],
        borderColor: [
          "rgba(16, 185, 129, 1)",
          "rgba(245, 158, 11, 1)",
          "rgba(107, 114, 128, 1)"
        ],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { position: "top" } }
    }
  });
</script>
</div>
