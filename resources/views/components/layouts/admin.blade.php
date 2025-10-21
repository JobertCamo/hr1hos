<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title></title>
@livewireStyles
@vite(['resources/css/app.css', 'resources/js/app.js'])


<link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.12.0/toastify.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">


<style>
/* Scrollbar hidden for sidebar */
.sidebar::-webkit-scrollbar { display: none; }

/* Dropdown hidden by default */
/* .has-dropdown > .dropdown { display: none; } */
.has-dropdown.active > .dropdown { display: flex; flex-direction: column; }

/* Smooth transitions */
.sidebar, .main-content { transition: all 0.3s ease; }

/* Hide scrollbar for all browsers */
.nav-list::-webkit-scrollbar {
  display: none;
}
.nav-list {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
</head>

<body class="flex h-screen bg-gray-100">

<!-- Sidebar -->

  

<div x-data="{open: ''}" id="sidebar" class="sidebar fixed top-0 left-0 h-full bg-gradient-to-tr from-blue-500 to-cyan-400 w-64 md:w-72 transform -translate-x-full md:translate-x-0 transition-transform border-r border-gray-200 flex flex-col z-50">
  <div class="flex items-center justify-between p-4 border-b border-gray-200">
    <div class="flex items-center gap-2 justify-center">
      <img src="../../images/logo.svg" alt="Hospital Logo" class="h-10 w-10 object-contain">
      <span class="font-bold text-xl hidden md:inline text-white">MediPortal</span>
    </div>
    <button id="sidebarClose" class="md:hidden text-white">
      <i class='bx bx-x text-3xl'></i>
    </button>
  </div>

  
  <ul class="nav-list flex-1 mt-4 px-2 overflow-y-auto" style="max-height: 80vh;">
    <li>
      <a href="/admin-dashboard" class="flex items-center gap-4 p-3 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-colors duration-200">
        <i class='bx bx-grid-alt text-2xl'></i>
        <span class="links_name md:inline text-[16px]">Dashboard</span>
      </a>
    </li>
    <li class="has-dropdown">
      <button @click="open = (open === 'applicants' ? '' : 'applicants')" class="flex items-center gap-4 w-full p-3 rounded-lg text-lg font-medium text-white/90 hover:text-white hover:bg-white/10">
        <i class='bx bx-user text-2xl text-white'></i>
        <span class="links_name md:inline text-[16px]">Applicants</span>
        <i class='bx bx-chevron-down ml-auto text-xl transition-transform transform'></i>
      </button>
      <div x-show="open === 'applicants'" class="dropdown flex-col pl-12 space-y-2 mt-2">
        <a href="/receive" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Total Applicants</a>
        <a href="/screen" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Screen</a>
        {{-- <a href="/evaluate" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Evaluate</a> --}}
      </div>
    </li>
    <li class="has-dropdown">
      <button @click="open = (open === 'recruit' ? '' : 'recruit')" class="flex items-center gap-4 w-full p-3 rounded-lg text-lg font-medium text-white/90 hover:text-white hover:bg-white/10">
        <i class='bx bx-briefcase-alt-2 text-2xl text-white'></i>
        <span class="links_name md:inline text-[16px]">Recruitment</span>
        <i class='bx bx-chevron-down ml-auto text-xl transition-transform transform'></i>
      </button>
      <div x-show="open === 'recruit'" class="dropdown flex-col pl-12 space-y-2 mt-2">
        {{-- <a href="/post_vacancy" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Post Vacancy</a> --}}
        <a href="/job-list" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Manage Job List</a>
        <a href="/job-opening" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Job Openings</a>
        <a href="/schedule" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Schedule</a>
        <a href="/rec_evaluate" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Evaluate</a>
      </div>
    </li>
    <li class="has-dropdown">
      <button @click="open = (open === 'onboard' ? '' : 'onboard')" class="flex items-center gap-4 w-full p-3 rounded-lg text-lg font-medium text-white/90 hover:text-white hover:bg-white/10">
        <i class='bx bx-book text-2xl text-white'></i>
        <span class="links_name md:inline text-[16px]">Onboarding</span>
        <i class='bx bx-chevron-down ml-auto text-xl transition-transform transform'></i>
      </button>
      <div x-show="open === 'onboard'" class="dropdown flex-col pl-12 space-y-2 mt-2">
        <a href="/job-offer" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Issue Offer</a>
        <a href="/new-hire" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>New Hire List</a>
        {{-- <a href="submit_docs.php" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Submit Docs</a> --}}
      </div>
    </li>
    <li class="has-dropdown">
      <button @click="open = (open === 'performance' ? '' : 'performance')" class="flex items-center gap-4 w-full p-3 rounded-lg text-lg font-medium text-white/90 hover:text-white hover:bg-white/10">
        <i class='bx bx-line-chart text-2xl text-white'></i>
        <span class="links_name md:inline text-[16px]">Performance</span>
        <i class='bx bx-chevron-down ml-auto text-xl transition-transform transform'></i>
      </button>
      <div x-show="open === 'performance'" class="dropdown flex-col pl-12 space-y-2 mt-2">
        <a href="/performance" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Probation</a>
        <a href="/recognition" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Recognition</a>
      </div>
    </li>
    {{-- <li class="has-dropdown">
      <button @click="open = (open === 'recog' ? '' : 'recog')" class="flex items-center gap-4 w-full p-3 rounded-lg text-lg font-medium text-white/90 hover:text-white hover:bg-white/10">
        <i class='bx bx-gift text-2xl text-white'></i>
        <span class="links_name md:inline text-[16px]">Recognition</span>
        <i class='bx bx-chevron-down ml-auto text-xl transition-transform transform'></i>
      </button>
      <div x-show="open === 'recog'" class="dropdown flex-col pl-12 space-y-2 mt-2">
        <a href="achievements.php" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Achievements</a>
        <a href="rewards.php" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Rewards</a>
        <a href="update_records.php" class="flex items-center gap-3 p-2 rounded-lg text-white/90 hover:text-white"><i class='bx bx-right-arrow-alt text-[12px]'></i>Update Records</a>
      </div>
    </li> --}}
  </ul>
</div>


<!-- Main Content -->
<div id="mainContent" class="main-content flex-1 w-full ml-0 md:ml-72 p-4 transition-all">
  <!-- Header -->
  <header class="bg-white shadow rounded sticky top-0 z-30 w-full">
    <div class="flex justify-between items-center p-4 mb-4 w-full">
      <div class="flex items-center gap-3">
        <button id="sidebarOpen" class="md:hidden text-gray-600">
          <i class='bx bx-menu text-3xl'></i>
        </button>
        <div class="flex-1 min-w-0">
          <div class="relative w-full">
            <input type="text" placeholder="Search..." class="w-full pl-3 pr-10 py-2 border rounded focus:ring-2 focus:ring-indigo-500">
            <i class='bx bx-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i>
          </div>
        </div>
      </div>

      <div class="flex items-center gap-3 md:gap-6" x-data="{notif: false}">
        <!-- Notifications -->
        <div class="relative">
          <button @click="notif = true" id="notifBtn" class="relative text-gray-600 text-2xl">
            <i class='bx bx-bell'></i>
            {{-- <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs px-1 rounded-full">3</span> --}}
          </button>

          <div x-show="notif" x-cloak @click.away="notif = false" id="notifModal" class="max-h-[500px] absolute right-0 mt-2 w-64 overflow-auto bg-white shadow rounded border border-gray-200 z-50">
            <div class="p-3 border-b font-semibold">Notifications</div>
              <livewire:applicant.dashboard.notification/>
          </div>
        </div>

        <!-- Profile -->
        <div class="relative" x-data="{prof: false}">
          <button @click="prof = true" id="profileBtn" class="flex items-center focus:outline-none">
            @if (Auth::user()->profilePicture)
              <img src="{{ asset('storage/'. Auth::user()->profilePicture) }}" class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center text-white font-bold text-lg" alt="">
            @else
              <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center text-white font-bold text-lg">
                LS
              </div>
              @endif
          </button>

          <div x-show="prof" x-cloak @click.away="prof = false" id="profileDropdown" class=" absolute right-0 mt-2 w-48 bg-white shadow rounded border border-gray-200 z-50">
            <ul>
              <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer"><a href="/profile-setting">My Profiles</a></li>
              {{-- <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Settings</li> --}}
              <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer text-red-600"><livewire:logout/></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Content -->
  <div class="w-full overflow-y-auto">
    {{ $slot }}
  </div>
</div>

<script>
// Sidebar open/close
const sidebar = document.getElementById('sidebar');
const mainContent = document.getElementById('mainContent');
const sidebarOpenBtn = document.getElementById('sidebarOpen');
const sidebarCloseBtn = document.getElementById('sidebarClose');

sidebarOpenBtn?.addEventListener('click', () => {
    sidebar.classList.remove('-translate-x-full');
    const overlay = document.createElement('div');
    overlay.id = 'sidebar-overlay';
    overlay.className = 'fixed inset-0 bg-black opacity-50 z-40 md:hidden';
    document.body.appendChild(overlay);

    overlay.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        overlay.remove();
    });
});

sidebarCloseBtn?.addEventListener('click', () => {
    sidebar.classList.add('-translate-x-full');
    document.getElementById('sidebar-overlay')?.remove();
});
</script>


@livewireScripts
</body>
</html>
