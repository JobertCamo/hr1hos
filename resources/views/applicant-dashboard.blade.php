<x-layouts.app>
    <div class="">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
  </nav>

  <div class="min-h-screen bg-gray-50 flex items-center justify-center p-6">
      <div class="max-w-5xl w-full bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200">

        <!-- Header -->
        <div class="bg-blue-600 text-white p-6 flex flex-col md:flex-row items-center md:items-start md:justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold">Healthcare</h1>
            <p class="text-blue-100">123 Health St, Wellness City, Country</p>
          </div>
          <img src="{{ asset('images/logo.svg') }}" alt="Company Logo" class="w-24 h-24 rounded-full border-4 border-white shadow-md">
        </div>

        <!-- Content -->
        <div class="p-6 grid md:grid-cols-3 gap-6">
          
          <!-- Company Details -->
          <div class="md:col-span-2 space-y-4">
            <h2 class="text-xl font-semibold text-gray-800 border-b pb-2">Company Overview</h2>
            <p class="text-gray-600 leading-relaxed">
              Healthcare is a technology-driven company that specializes in building scalable web solutions, 
              AI-powered business tools, and cloud infrastructure systems. We aim to simplify technology for organizations 
              while delivering innovation, security, and performance.
            </p>

            <h2 class="text-xl font-semibold text-gray-800 border-b pb-2">Company Background</h2>
            <p class="text-gray-600 leading-relaxed">
              Founded in 2015, Healthcare started as a small software consultancy in Manila and has since evolved into a 
              global digital solutions provider. Our diverse team of developers, analysts, and creative thinkers are 
              passionate about solving real-world problems through technology. We’ve successfully partnered with clients 
              across industries—from finance to healthcare—to deliver cutting-edge software and data solutions.
            </p>
          </div>

          <!-- Contact Info -->
          <div class="bg-gray-100 p-5 rounded-xl flex flex-col gap-4">
            <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Contact Information</h2>
            <div class="flex items-start gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-9 12V10" />
              </svg>
              <div>
                <p class="font-medium text-gray-700">Address</p>
                <p class="text-gray-600">123 Health St, Wellness City, Country</p>
              </div>
            </div>

            <div class="flex items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h2l3.6 7.59L5.25 18h13.5l-3.35-5.41L19 5h2" />
              </svg>
              <div>
                <p class="font-medium text-gray-700">Phone</p>
                <p class="text-gray-600">+1 234 567 890</p>
              </div>
            </div>

            <div class="flex items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M16 12H8m8 0l-4-4m4 4l-4 4M3 12a9 9 0 1118 0A9 9 0 013 12z" />
              </svg>
              <div>
                <p class="font-medium text-gray-700">Email</p>
                <p class="text-gray-600">contact@healthcare.com</p>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>


  <!-- Quick Stats Section -->
  <livewire:applicant.dashboard.stat-boxes/>

  <!-- Recent Activity -->
  {{-- <livewire:applicant.dashboard.recent-activities/> --}}

  
  

</div>
</x-layouts.app>