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
    <span>FAQs</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-question-mark text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Frequently Asked Questions</h1>
  </div>

  <!-- FAQ Section -->
  <div class="space-y-4">

    <!-- Question 1 -->
    <div class="p-4 bg-white rounded-lg shadow">
      <h2 class="font-semibold text-slate-700">1. How do I apply for a job?</h2>
      <p class="text-gray-600 mt-2">
        Go to the <a href="available_jobs.php" class="text-blue-600 hover:underline">Available Jobs</a> section, select a job, and click "Apply Now". Follow the instructions to submit your application.
      </p>
    </div>

    <!-- Question 2 -->
    <div class="p-4 bg-white rounded-lg shadow">
      <h2 class="font-semibold text-slate-700">2. Can I edit my application after submission?</h2>
      <p class="text-gray-600 mt-2">
        Once submitted, applications can only be edited if the job posting is still open. Go to your <a href="applications_review.php" class="text-blue-600 hover:underline">Applications</a> section to check.
      </p>
    </div>

    <!-- Question 3 -->
    <div class="p-4 bg-white rounded-lg shadow">
      <h2 class="font-semibold text-slate-700">3. How will I know if I am shortlisted?</h2>
      <p class="text-gray-600 mt-2">
        You will receive an email notification and the status will be updated under your <a href="applications_interview.php" class="text-blue-600 hover:underline">Interview</a> section.
      </p>
    </div>

    <!-- Question 4 -->
    <div class="p-4 bg-white rounded-lg shadow">
      <h2 class="font-semibold text-slate-700">4. What should I prepare for interviews?</h2>
      <p class="text-gray-600 mt-2">
        Visit our <a href="interview_tips.php" class="text-blue-600 hover:underline">Interview Tips</a> page for guidance on how to prepare effectively.
      </p>
    </div>

  </div>
</div>
