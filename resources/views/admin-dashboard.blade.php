<x-layouts.admin>
    <div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bxs-dashboard text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Admin Dashboard</h1>
  </div>

  <!-- Quick Stats Section -->
  <livewire:admin.dashboard.stat-boxes/>

  <!-- Recent Activity -->
  <livewire:admin.dashboard.graphs/>

</div>
</x-layouts.admin>