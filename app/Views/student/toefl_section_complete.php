<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>TOEFL Section Complete</title>
<!-- Tailwind CSS CDN with Plugins -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Font Import: Hanken Grotesk -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Hanken Grotesk', 'sans-serif'],
          },
          colors: {
            'academic-green-dark': '#2d5a43',
            'academic-green-bg': '#f0f7f3',
            'academic-green-icon': '#e1f0e7',
            'academic-green-border': '#d1e6d9',
            'academic-text-gray': '#6b7280',
          }
        }
      }
  }
  </script>
<style data-purpose="layout-styles">
    body {
      background-color: #f9fafb;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
    }
    .completion-card {
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
      border: 1px solid #e5e7eb;
    }
  </style>
</head>
<body>
<!-- BEGIN: MainCompletionCard -->
<main class="w-full max-w-xl p-4" data-purpose="completion-screen-container">
<div class="completion-card bg-white rounded-3xl p-10 flex flex-col items-center text-center">
<!-- BEGIN: StatusIcon -->
<div class="bg-academic-green-icon w-16 h-16 rounded-2xl flex items-center justify-center mb-6" data-purpose="status-icon">
<svg class="h-8 w-8 text-green-700" fill="none" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</div>
<!-- END: StatusIcon -->
<!-- BEGIN: HeaderSection -->
<section class="mb-8" data-purpose="header-content">
<h1 class="text-3xl font-bold text-gray-900 mb-2">Section 1 Complete</h1>

</section>
<!-- END: HeaderSection -->
<!-- BEGIN: TransitionInfoBox -->
<section class="bg-academic-green-bg border border-academic-green-border rounded-2xl p-6 mb-8 w-full text-left" data-purpose="info-alert">
<h2 class="text-green-800 font-bold mb-3 text-sm uppercase tracking-wide">Proceeding to Section 2</h2>
<p class="text-gray-700 text-base leading-relaxed mb-4">
          You cannot return to Section 1. Section 2 is <span class="font-bold">Listening</span> — 50 questions in 60 minutes.
        </p>
<p class="text-gray-400 text-sm italic">
          Reading passages and listening audio remain linked to their questions throughout.
        </p>
</section>
<!-- END: TransitionInfoBox -->
<!-- BEGIN: ActionButton -->
<a href="<?= base_url('/student/toefl-simulation/section-2') ?>" class="w-full py-4 bg-academic-green-dark hover:bg-opacity-90 text-white font-bold text-xl rounded-2xl transition-all duration-200 block text-center no-underline" data-purpose="primary-action-button">
        Begin Section 2 — Listening
      </a>
<!-- END: ActionButton -->
</div>
</main>
<!-- END: MainCompletionCard -->
</body>
</html>
