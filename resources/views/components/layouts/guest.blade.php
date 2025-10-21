<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WeHealth - Register</title>
   @vite(['resources/css/app.css', 'resources/js/app.js'])
     {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
     @livewireStyles

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-cyan-400 to-blue-600 flex items-center justify-center min-h-screen p-4">

  <div class="bg-white shadow-xl rounded-lg flex flex-col md:flex-row w-full max-w-4xl h-auto md:h-[550px] overflow-hidden">

    <!-- Doctor Image Section -->
    <div class="w-full md:w-1/2 bg-gradient-to-tr from-blue-500 to-cyan-400 flex items-center justify-center relative p-4 order-1 md:order-2">
        <img src="{{ asset('images/logo-doctor.png') }}" alt="Doctor" class="h-[220px] md:h-[380px] object-contain">
        @if (Request::is('registers'))
       <div class="absolute bottom-6 left-6 bg-white shadow-md p-2 rounded-lg text-sm hidden md:block">
            <p class="font-semibold">Create Account</p>
            <p class="text-gray-500">Join WeHealth and start now...</p>
        </div>
        @endif
    </div>

    <!-- Registration Form Section -->
<div class="w-full md:w-1/2 flex justify-center items-center order-2 md:order-1 p-4">
  <div class="bg-white shadow-md rounded-lg p-6 md:p-8 w-full max-w-md">
    <div class="mb-6 text-center md:text-left">
      <img src="{{ asset('images/logo.svg') }}" alt="WeHealth Logo" class="h-10 mb-2 mx-auto md:mx-0">
      @if (Request::is('registers'))
        <h2 class="text-2xl font-bold text-gray-700">Create Your Account</h2>
      @elseif (Request::is('logins'))
        <h2 class="text-2xl font-bold text-gray-700">Welcome Back</h2>
      @endif
    </div>

    {{ $slot }}

    <p class="mt-4 text-sm text-gray-500 text-center md:text-left">
        @if (Request::is('register'))
            Already have an account? <a href="/login" class="text-blue-500 hover:underline">Login</a>
        @elseif (Request::is('login'))
            <a href="/register" class="text-blue-500 hover:underline">Register</a><br>
            <a href="{{ route('password.request') }}" class="text-blue-500 underline">Forgot your password?</a>
        @endif
    </p>
  </div>
</div>


  </div>

<script>
function togglePassword(id, icon) {
  let input = document.getElementById(id);
  if (input.type === "password") {
    input.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    input.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
}
</script>
@livewireScripts

</body>
</html>
