<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Onboarding - Step 5 of 5</title>
<!-- Load Tailwind CSS v3 -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Load Hanken Grotesk Font -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<script data-purpose="tailwind-config">
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'brand-green': '#4F6F52',
            'brand-green-dark': '#3E5941',
            'brand-green-light': '#E4EDE5',
            'brand-green-pale': '#FAF9F6',
            'brand-gold': '#C8A96B',
            'brand-gold-soft': '#D9C7A2',
            'surface': '#F5F3EE',
          },
          fontFamily: {
            'hanken': ['"Hanken Grotesk"', 'sans-serif'],
          },
          borderRadius: {
            'custom': '32px',
          }
        }
      }
    }
  </script>
<style data-purpose="custom-layout">
    body {
      font-family: 'Hanken Grotesk', sans-serif;
      background-color: #F5F3EE;
    }
    .shadow-card {
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
    }
    /* Dot pagination simulation */
    .pagination-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background-color: #D9C7A2;
    }
    .pagination-dot.active {
      width: 40px;
      border-radius: 20px;
      background-color: #4F6F52;
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
<!-- BEGIN: MainContainer -->
<main class="w-full max-w-[380px] flex flex-col items-center">
<!-- BEGIN: PaginationDots -->
<div class="flex gap-2 mb-4 items-center" data-purpose="pagination">
<div class="pagination-dot"></div>
<div class="pagination-dot"></div>
<div class="pagination-dot"></div>
<div class="pagination-dot"></div>
<div class="pagination-dot active"></div>
</div>
<!-- END: PaginationDots -->
<!-- BEGIN: MainCard -->
<section class="bg-white rounded-custom shadow-card w-full overflow-hidden flex flex-col" data-purpose="onboarding-card">
<!-- BEGIN: CardHeader -->
<div class="bg-brand-green-light p-6 flex flex-col items-center text-center">
<!-- Sparkle Icon -->
<div class="bg-brand-green w-14 h-14 rounded-xl flex items-center justify-center mb-3 shadow-md">
<img src="<?= base_url('/assets/images/logo.png') ?>" alt="TOEFLearn Logo" class="w-9 h-9 object-contain">
</div>
<span class="text-[10px] font-extrabold tracking-widest text-brand-gold uppercase mb-2">Step 5 of 5</span>
<h1 class="text-xl font-bold text-gray-900 leading-tight mb-1">You're Ready to Begin!</h1>
<p class="text-brand-green font-medium text-xs">Let's set your starting point</p>
</div>
<!-- END: CardHeader -->
<!-- BEGIN: CardBody -->
<div class="px-6 pt-5 pb-6">
<p class="text-center text-gray-500 leading-relaxed text-[13px] mb-5 px-2">
          Your dashboard is ready. Start with Learning Modules to build your foundation, or jump straight into the TOEFL Simulation to see where you currently stand.
        </p>
<!-- BEGIN: ActionItems -->
<div class="space-y-3 mb-5">
<!-- Item 1 -->
<a href="<?= base_url('/student/learning-modules') ?>" class="flex items-center p-3 bg-brand-green-pale border border-[#ECE8DF] rounded-xl group cursor-pointer hover:bg-brand-green-light transition-colors">
<div class="w-10 h-10 rounded-lg bg-brand-green flex items-center justify-center text-white mr-3">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<div class="flex-grow">
<h3 class="font-bold text-gray-900 text-[13px]">Start with Learning Modules</h3>
<p class="text-gray-400 text-[11px]">Build your foundation step by step</p>
</div>
<div class="text-brand-green">
<svg class="h-4 w-4" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"></path>
</svg>
</div>
</a>
<!-- Item 2 -->
<a href="<?= base_url('/student/toefl-simulation') ?>" class="flex items-center p-3 bg-brand-green-pale border border-[#ECE8DF] rounded-xl group cursor-pointer hover:bg-brand-green-light transition-colors">
<div class="w-10 h-10 rounded-lg bg-brand-green flex items-center justify-center text-white mr-3">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<div class="flex-grow">
<h3 class="font-bold text-gray-900 text-[13px]">Take a TOEFL Simulation</h3>
<p class="text-gray-400 text-[11px]">See your current baseline score</p>
</div>
<div class="text-brand-green">
<svg class="h-4 w-4" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"></path>
</svg>
</div>
</a>
<!-- Item 3 -->
<a href="<?= base_url('/student/quiz-by-type') ?>" class="flex items-center p-3 bg-brand-green-pale border border-[#ECE8DF] rounded-xl group cursor-pointer hover:bg-brand-green-light transition-colors">
<div class="w-10 h-10 rounded-lg bg-brand-green flex items-center justify-center text-white mr-3">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<div class="flex-grow">
<h3 class="font-bold text-gray-900 text-[13px]">Practice with Quizzes</h3>
<p class="text-gray-400 text-[11px]">Target specific sections</p>
</div>
<div class="text-brand-green">
<svg class="h-4 w-4" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"></path>
</svg>
</div>
</a>
</div>
<!-- END: ActionItems -->
<!-- BEGIN: PrimaryButton -->
<a href="<?= base_url('/onboarding/complete') ?>" class="w-full bg-brand-green hover:bg-brand-green-dark text-white font-bold py-3 rounded-xl flex items-center justify-center gap-2 shadow-md transition-all active:scale-[0.98]">
          Go to Dashboard
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<!-- END: PrimaryButton -->
</div>
<!-- END: CardBody -->
</section>
<!-- END: MainCard -->
<!-- BEGIN: FooterLink -->
<a href="<?= base_url('/onboarding/skip') ?>" class="mt-4 text-[#6B7280] hover:text-brand-green font-semibold text-[11px] transition-colors">Skip introduction</a>
<!-- END: FooterLink -->
</main>
<!-- END: MainContainer -->
</body>
</html>
