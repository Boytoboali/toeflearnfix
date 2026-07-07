<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Realistic TOEFL Simulation - Academic Clarity</title>
<!-- Tailwind CSS v3 CDN with plugins -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'academic-green': '#4F6F52', // Dark green for button
            'academic-bg': '#F5F3EE',    // Light gray background
            'card-header': '#E4EDE5',    // Light header background
            'brand-gold': '#C8A96B',     // Gold for icon and text
          }
        }
      }
    }
  </script>
<style data-purpose="layout-styles">
    /* Custom styles for precise element rendering */
    body {
      background-color: #F5F3EE;
      font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    
    .card-shadow {
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
    }

    .dot-active {
      width: 24px;
      height: 8px;
      background-color: #4F6F52;
      border-radius: 4px;
    }

    .dot-inactive {
      width: 8px;
      height: 8px;
      background-color: #D9C7A2;
      border-radius: 50%;
    }

    .dot-passed {
      width: 8px;
      height: 8px;
      background-color: #D9C7A2;
      border-radius: 50%;
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
<!-- BEGIN: MainContainer -->
<main class="w-full max-w-[360px] flex flex-col items-center">
<!-- BEGIN: PaginationDots -->
<div class="flex items-center space-x-2 mb-4" data-purpose="pagination-indicator">
<div class="dot-passed"></div>
<div class="dot-passed"></div>
<div class="dot-active"></div>
<div class="dot-inactive"></div>
<div class="dot-inactive"></div>
</div>
<!-- END: PaginationDots -->
<!-- BEGIN: SimulationCard -->
<div class="bg-white rounded-[1.5rem] overflow-hidden card-shadow w-full" data-purpose="simulation-details-card">
<!-- BEGIN: CardHeader -->
<header class="bg-[#E4EDE5] p-6 flex flex-col items-center text-center">
<!-- App Icon -->
<div class="w-16 h-16 bg-[#4F6F52] rounded-2xl flex items-center justify-center mb-3 shadow-md">
<img src="<?= base_url('/assets/images/logo.png') ?>" alt="TOEFLearn Logo" class="w-10 h-10 object-contain">
</div>
<span class="text-[#C8A96B] font-bold text-[10px] tracking-widest uppercase mb-2">Step 3 of 5</span>
<h1 class="text-[#1F2937] text-xl font-extrabold leading-tight mb-1">Realistic TOEFL Simulation</h1>
<p class="text-[#4F6F52] text-xs font-medium">100 questions · Full exam format</p>
</header>
<!-- END: CardHeader -->
<!-- BEGIN: CardBody -->
<div class="p-5">
<p class="text-gray-500 text-center text-[12px] leading-relaxed mb-5 px-2">
          Take full-length TOEFL simulations with section timers, question navigation, mark-for-review, and detailed score analytics including radar charts and personalized recommendations.
        </p>
<!-- Feature Grid -->
<div class="grid grid-cols-2 gap-2 mb-5">
<!-- Section Timers -->
<div class="flex items-center space-x-2 bg-[#FAF9F6] border border-[#ECE8DF] rounded-lg p-2">
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<circle cx="12" cy="12" r="10"></circle>
<polyline points="12 6 12 12 16 14"></polyline>
</svg>
<span class="text-[#4F6F52] text-[10px] font-semibold">Section Timers</span>
</div>
<!-- Mark for Review -->
<div class="flex items-center space-x-2 bg-[#FAF9F6] border border-[#ECE8DF] rounded-lg p-2">
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
</svg>
<span class="text-[#4F6F52] text-[10px] font-semibold">Mark for Review</span>
</div>
<!-- Score Analytics -->
<div class="flex items-center space-x-2 bg-[#FAF9F6] border border-[#ECE8DF] rounded-lg p-2">
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<line x1="18" x2="18" y1="20" y2="10"></line>
<line x1="12" x2="12" y1="20" y2="4"></line>
<line x1="6" x2="6" y1="20" y2="14"></line>
</svg>
<span class="text-[#4F6F52] text-[10px] font-semibold">Score Analytics</span>
</div>
<!-- Radar Chart -->
<div class="flex items-center space-x-2 bg-[#FAF9F6] border border-[#ECE8DF] rounded-lg p-2">
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<circle cx="12" cy="12" r="10"></circle>
<circle cx="12" cy="12" r="6"></circle>
<circle cx="12" cy="12" r="2"></circle>
</svg>
<span class="text-[#4F6F52] text-[10px] font-semibold">Radar Chart</span>
</div>
</div>
<!-- Action Button -->
<a href="<?= base_url('/onboarding/step4') ?>" class="w-full bg-[#4F6F52] hover:bg-[#3E5941] text-white font-bold py-3 rounded-xl flex items-center justify-center transition-colors shadow-md">
          Continue
          <svg class="h-3 w-3 ml-2" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
</svg>
</a>
<!-- Secondary Link -->
<div class="text-center mt-4">
<a href="<?= base_url('/onboarding/skip') ?>" class="text-[#6B7280] hover:text-[#4F6F52] text-[11px] font-medium transition-colors">Skip introduction</a>
</div>
</div>
<!-- END: CardBody -->
</div>
<!-- END: SimulationCard -->
</main>
<!-- END: MainContainer -->
</body>
</html>
