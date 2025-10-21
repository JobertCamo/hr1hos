<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Healthcare Landing Page</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f3f4f6;
    }
  </style>
</head>
<body class="antialiased text-gray-800">

  <!-- Main Container -->
  <div class="max-w-7xl mx-auto p-4 md:p-8 lg:p-12">

    <!-- Navigation -->
    <nav class="flex justify-between items-center py-4 mb-8">
      <div class="flex items-center space-x-2">
        <img src="{{ asset('images/logo.svg') }}" alt="Healthcare Logo" class="w-8 h-8 object-contain">
        <span class="text-2xl font-bold text-gray-800">Healthcare</span>
      </div>

      @auth
         @if (Auth::user()->role === 'applicant')
            <a href="/applicant-dashboard" class="font-medium text-gray-600 hover:text-indigo-500 transition duration-300">Dashboard</a>
            @elseif (Auth::user()->role === 'hr')
            <a href="/admin-dashboard" class="font-medium text-gray-600 hover:text-indigo-500 transition duration-300">Dashboard</a>
          @endif 
      @endauth
      
      @guest
      <div class="flex items-center space-x-4">
        <a href="/login" class="font-medium text-gray-600 hover:text-indigo-500 transition duration-300">Login</a>
        <a href="/register" class="bg-indigo-500 text-white font-medium py-2 px-6 rounded-full shadow-lg hover:bg-indigo-600 transition duration-300">Sign up</a>
      </div>
      @endguest
    </nav>

    <!-- Hero Section -->
    <header class="grid md:grid-cols-2 gap-8 items-center bg-gray-100 rounded-3xl p-6 md:p-12 mb-12">
      <div class="flex flex-col space-y-4">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight text-gray-900">
          The Best Medical<br>and Treatment<br>Center for You
        </h1>
        <p class="text-gray-500 text-lg md:text-xl leading-relaxed max-w-lg">
          We understand that injuries and acute pain can happen unexpectedly. Our emergency services are here to help.
        </p>
        <button class="bg-indigo-500 text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-indigo-600 transition duration-300 self-start">
          Make Appointment
        </button>
      </div>
      <div class="flex justify-center md:justify-end">
        <img src="./images/img1.jpg" alt="A professional doctor smiling" class="rounded-3xl shadow-xl w-full md:w-auto h-auto object-cover">
      </div>
    </header>

    <!-- Stats Section -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center py-8 mb-12">
      <div class="bg-white p-6 rounded-2xl shadow-md">
        <h3 class="text-3xl font-bold text-indigo-500 mb-1">24/7</h3>
        <p class="text-gray-500 font-medium">Emergency Service</p>
      </div>
      <div class="bg-white p-6 rounded-2xl shadow-md">
        <h3 class="text-3xl font-bold text-indigo-500 mb-1">80+</h3>
        <p class="text-gray-500 font-medium">Specialist Doctors</p>
      </div>
      <div class="bg-white p-6 rounded-2xl shadow-md">
        <h3 class="text-3xl font-bold text-indigo-500 mb-1">100K+</h3>
        <p class="text-gray-500 font-medium">Happy Patients</p>
      </div>
    </section>

    <!-- Hospital Jobs Section -->
    {{-- <section class="py-12 bg-gray-50 mb-12">
      <h2 class="text-3xl font-bold text-center mb-8">Current Job Openings</h2>
      <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-6 px-4">
        <!-- Job Cards -->
        <div class="bg-white p-6 rounded-2xl shadow-md">
          <h3 class="text-xl font-semibold mb-2">Registered Nurse</h3>
          <p class="text-gray-500 mb-2">Type: Full-Time</p>
          <p class="text-gray-500 mb-4">We are seeking compassionate registered nurses to provide high-quality patient care in various departments.</p>
          <a href="jobs.php#registered-nurse" class="text-indigo-500 font-medium hover:underline">View Details →</a>
          <a href="jobs.php#apply-registered-nurse" class="mt-2 inline-block bg-indigo-500 text-white py-2 px-4 rounded-lg hover:bg-indigo-600 transition duration-300">Apply Now</a>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-md">
          <h3 class="text-xl font-semibold mb-2">Medical Laboratory Technician</h3>
          <p class="text-gray-500 mb-2">Type: Full-Time</p>
          <p class="text-gray-500 mb-4">Looking for skilled lab technicians to perform diagnostic tests and assist doctors with accurate lab results.</p>
          <a href="jobs.php#mlt" class="text-indigo-500 font-medium hover:underline">View Details →</a>
          <a href="jobs.php#apply-mlt" class="mt-2 inline-block bg-indigo-500 text-white py-2 px-4 rounded-lg hover:bg-indigo-600 transition duration-300">Apply Now</a>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-md">
          <h3 class="text-xl font-semibold mb-2">Emergency Room Physician</h3>
          <p class="text-gray-500 mb-2">Type: Full-Time</p>
          <p class="text-gray-500 mb-4">Experienced ER physicians needed to provide immediate care and treatment for critical patients in a fast-paced environment.</p>
          <a href="jobs.php#er-physician" class="text-indigo-500 font-medium hover:underline">View Details →</a>
          <a href="jobs.php#apply-er-physician" class="mt-2 inline-block bg-indigo-500 text-white py-2 px-4 rounded-lg hover:bg-indigo-600 transition duration-300">Apply Now</a>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-md">
          <h3 class="text-xl font-semibold mb-2">Pharmacist</h3>
          <p class="text-gray-500 mb-2">Type: Full-Time</p>
          <p class="text-gray-500 mb-4">Responsible for dispensing medications, counseling patients, and ensuring safe pharmaceutical practices.</p>
          <a href="jobs.php#pharmacist" class="text-indigo-500 font-medium hover:underline">View Details →</a>
          <a href="jobs.php#apply-pharmacist" class="mt-2 inline-block bg-indigo-500 text-white py-2 px-4 rounded-lg hover:bg-indigo-600 transition duration-300">Apply Now</a>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-md">
          <h3 class="text-xl font-semibold mb-2">Physiotherapist</h3>
          <p class="text-gray-500 mb-2">Type: Part-Time</p>
          <p class="text-gray-500 mb-4">Assist patients in recovering mobility and strength post-injury or surgery using personalized therapy plans.</p>
          <a href="jobs.php#physiotherapist" class="text-indigo-500 font-medium hover:underline">View Details →</a>
          <a href="jobs.php#apply-physiotherapist" class="mt-2 inline-block bg-indigo-500 text-white py-2 px-4 rounded-lg hover:bg-indigo-600 transition duration-300">Apply Now</a>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-md">
          <h3 class="text-xl font-semibold mb-2">Medical Receptionist</h3>
          <p class="text-gray-500 mb-2">Type: Full-Time</p>
          <p class="text-gray-500 mb-4">Provide administrative support, manage patient appointments, and ensure smooth front-desk operations.</p>
          <a href="jobs.php#medical-receptionist" class="text-indigo-500 font-medium hover:underline">View Details →</a>
          <a href="jobs.php#apply-medical-receptionist" class="mt-2 inline-block bg-indigo-500 text-white py-2 px-4 rounded-lg hover:bg-indigo-600 transition duration-300">Apply Now</a>
        </div>
      </div>
    </section> --}}

    <livewire:guest.job-post/>


    <!-- Testimonials Section -->
    <section class="py-12 mb-12">
      <h2 class="text-3xl font-bold text-center mb-8">What Our Patients Say</h2>
      <div class="grid md:grid-cols-3 gap-6 max-w-7xl mx-auto px-4">
        <div class="bg-white p-6 rounded-2xl shadow-md">
          <p class="text-gray-600 mb-4">"Excellent care and very friendly staff. Highly recommend this hospital!"</p>
          <p class="font-semibold text-gray-800">- Maria S.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-md">
          <p class="text-gray-600 mb-4">"The doctors are very professional and the service was top-notch."</p>
          <p class="font-semibold text-gray-800">- John D.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-md">
          <p class="text-gray-600 mb-4">"Modern facilities and friendly staff. Made me feel safe and comfortable."</p>
          <p class="font-semibold text-gray-800">- Angela R.</p>
        </div>
      </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-12 bg-gray-50 mb-12">
      <h2 class="text-3xl font-bold text-center mb-8">Frequently Asked Questions</h2>
      <div class="max-w-4xl mx-auto space-y-4 px-4">
        <div class="bg-white p-6 rounded-2xl shadow-md">
          <h4 class="font-semibold mb-2">Do I need an appointment?</h4>
          <p class="text-gray-500">Appointments are recommended but we also accept walk-ins for emergencies.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-md">
          <h4 class="font-semibold mb-2">Are your doctors certified?</h4>
          <p class="text-gray-500">All our doctors are board-certified specialists with extensive experience.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-md">
          <h4 class="font-semibold mb-2">Do you provide emergency services 24/7?</h4>
          <p class="text-gray-500">Yes, our emergency department is operational round the clock.</p>
        </div>
      </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-12 bg-indigo-500 text-white mb-12">
      <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Subscribe to Our Newsletter</h2>
        <p class="mb-6 text-gray-100">Get the latest health tips, news, and updates directly to your inbox.</p>
        <form class="flex flex-col sm:flex-row justify-center gap-4">
          <input type="email" placeholder="Enter your email" class="w-full sm:w-auto flex-1 p-3 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-white">
          <button class="bg-white text-indigo-500 font-semibold py-3 px-6 rounded-lg shadow-lg hover:bg-gray-100 transition duration-300">Subscribe</button>
        </form>
      </div>
    </section>

  </div>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white py-10 w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-3 gap-8">
      <div>
        <h4 class="font-bold mb-4">Healthcare</h4>
        <p class="text-gray-400">Providing the best healthcare services and emergency care for all patients.</p>
      </div>
      <div>
        <h4 class="font-bold mb-4">Quick Links</h4>
        <ul class="space-y-2 text-gray-400">
          <li><a href="index.php" class="hover:text-white">Home</a></li>
          <li><a href="#" class="hover:text-white">About Us</a></li>
          <li><a href="#" class="hover:text-white">Services</a></li>
          <li><a href="#" class="hover:text-white">Blog</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-bold mb-4">Contact</h4>
        <p class="text-gray-400">123 Health St, Wellness City, Country</p>
        <p class="text-gray-400">Email: contact@healthcare.com</p>
        <p class="text-gray-400">Phone: +1 234 567 890</p>
      </div>
    </div>
    <div class="mt-8 text-center text-gray-500">© 2025 Healthcare. All rights reserved.</div>
  </footer>


</body>
</html>
