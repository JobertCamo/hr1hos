<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')]
 class extends Component {
    //
}; ?>

<div class="p-6">

  <!-- Breadcrumb -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span>Skill Development</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-brain text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Skill Development</h1>
  </div>

  <!-- Skills Section -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Soft Skills -->
    <div class="p-6 bg-white rounded-lg shadow">
      <h2 class="text-lg font-semibold text-slate-700 mb-3">Soft Skills</h2>
      <ul class="list-disc list-inside text-gray-600 space-y-2">
        <li>Communication & Active Listening</li>
        <li>Problem-Solving & Critical Thinking</li>
        <li>Time Management & Adaptability</li>
        <li>Team Collaboration & Leadership</li>
      </ul>
    </div>

    <!-- Technical Skills -->
    <div class="p-6 bg-white rounded-lg shadow">
      <h2 class="text-lg font-semibold text-slate-700 mb-3">Technical Skills</h2>
      <ul class="list-disc list-inside text-gray-600 space-y-2">
        <li>Data Analysis & Microsoft Excel</li>
        <li>Project Management Tools (Trello, Asana)</li>
        <li>Programming & Web Development Basics</li>
        <li>Industry-Specific Certifications</li>
      </ul>
    </div>

  </div>

  <!-- Learning Resources -->
  <div class="mt-8 p-6 bg-blue-50 border border-blue-200 rounded-lg shadow">
    <h2 class="text-lg font-semibold text-slate-700 mb-3">Recommended Learning Platforms</h2>
    <ul class="list-disc list-inside text-gray-600 space-y-2">
      <li><a href="https://www.coursera.org" target="_blank" class="text-blue-600 hover:underline">Coursera</a> – Online courses from top universities.</li>
      <li><a href="https://www.udemy.com" target="_blank" class="text-blue-600 hover:underline">Udemy</a> – Affordable courses on various skills.</li>
      <li><a href="https://www.linkedin.com/learning/" target="_blank" class="text-blue-600 hover:underline">LinkedIn Learning</a> – Professional skill enhancement.</li>
      <li><a href="https://www.khanacademy.org" target="_blank" class="text-blue-600 hover:underline">Khan Academy</a> – Free learning resources.</li>
    </ul>
  </div>

</div>
