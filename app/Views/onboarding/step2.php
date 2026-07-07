<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>TOEFLearn Onboarding - Structured Learning</title>
<!-- Google Fonts: Hanken Grotesk -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'academic-green': '#4F6F52',
            'light-mint': '#E4EDE5',
            'soft-gray': '#FAF9F6',
            'deep-blue': '#1F2937',
            'muted-green': '#6B7280',
            'academic-gold': '#C8A96B',
          },
          fontFamily: {
            sans: ['Hanken Grotesk', 'sans-serif'],
          },
        }
      }
    }
  </script>
<style data-purpose="custom-styling">
    body {
      background-color: #F5F3EE;
      font-family: 'Hanken Grotesk', sans-serif;
    }
    /* Custom shadow for the main card */
    .onboarding-card {
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
    }
    /* Custom scrollbar-hide if needed */
    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
<!-- BEGIN: MainContainer -->
<main class="w-full max-w-[380px] flex flex-col items-center">
<!-- BEGIN: PaginationDots -->
<div class="flex space-x-2 mb-4" data-purpose="step-pagination">
<div class="w-2 h-2 rounded-full bg-[#D9C7A2]"></div>
<div class="w-6 h-2 rounded-full bg-[#4F6F52]"></div>
<div class="w-2 h-2 rounded-full bg-[#D9C7A2]"></div>
<div class="w-2 h-2 rounded-full bg-[#D9C7A2]"></div>
<div class="w-2 h-2 rounded-full bg-[#D9C7A2]"></div>
</div>
<!-- END: PaginationDots -->
<!-- BEGIN: OnboardingCard -->
<div class="onboarding-card bg-white rounded-[24px] overflow-hidden w-full flex flex-col border border-[#ECE8DF]" data-purpose="onboarding-card">
<!-- BEGIN: CardHeaderSection -->
<section class="bg-light-mint pt-6 pb-5 px-6 flex flex-col items-center text-center" data-purpose="card-header">
<!-- Logo Icon -->
<div class="w-14 h-14 bg-academic-green rounded-xl flex items-center justify-center mb-3 shadow-md">
<img src="<?= base_url('/assets/images/logo.png') ?>" alt="TOEFLearn Logo" class="w-9 h-9 object-contain">
</div>
<span class="text-[9px] font-bold tracking-[0.15em] text-academic-gold uppercase mb-2">Step 2 of 5</span>
<h1 class="text-xl font-extrabold text-deep-blue mb-1">Structured Learning</h1>
<p class="text-xs font-semibold text-academic-green">Video → Material → Mini Quiz</p>
</section>
<!-- END: CardHeaderSection -->
<!-- BEGIN: CardBodySection -->
<section class="p-5 flex flex-col items-center" data-purpose="card-body">
<!-- Description Text -->
<p class="text-gray-500 text-center text-[13px] leading-relaxed mb-5 px-2">
          Work through 7 carefully crafted modules — Structure, Written Expression, Reading, and Listening. Every submaterial follows a clear three-step learning flow that builds real understanding.
        </p>
<!-- BEGIN: ProcessSteps -->
<div class="w-full space-y-3 mb-5" data-purpose="process-list">
<!-- Step 1 -->
<div class="flex items-center p-3 bg-soft-gray border border-[#ECE8DF] rounded-xl w-full">
<div class="w-6 h-6 rounded-full bg-academic-green flex items-center justify-center text-white font-bold text-[10px] shrink-0">1</div>
<div class="ml-3">
<h4 class="text-[13px] font-bold text-deep-blue leading-tight">Watch Video Lesson</h4>
<p class="text-[10px] text-gray-400">Expert-led intro to the topic</p>
</div>
</div>
<!-- Step 2 -->
<div class="flex items-center p-3 bg-soft-gray border border-[#ECE8DF] rounded-xl w-full">
<div class="w-6 h-6 rounded-full bg-academic-green flex items-center justify-center text-white font-bold text-[10px] shrink-0">2</div>
<div class="ml-3">
<h4 class="text-[13px] font-bold text-deep-blue leading-tight">Study the Material</h4>
<p class="text-[10px] text-gray-400">In-depth explanations &amp; examples</p>
</div>
</div>
<!-- Step 3 -->
<div class="flex items-center p-3 bg-soft-gray border border-[#ECE8DF] rounded-xl w-full">
<div class="w-6 h-6 rounded-full bg-academic-green flex items-center justify-center text-white font-bold text-[10px] shrink-0">3</div>
<div class="ml-3">
<h4 class="text-[13px] font-bold text-deep-blue leading-tight">Take Mini Quiz</h4>
<p class="text-[10px] text-gray-400">Test understanding immediately</p>
</div>
</div>
</div>
<!-- END: ProcessSteps -->
<!-- BEGIN: FooterActions -->
<div class="w-full flex flex-col items-center space-y-4" data-purpose="onboarding-actions">
<a href="<?= base_url('/onboarding/step3') ?>" class="w-full bg-academic-green hover:bg-[#3E5941] transition-colors text-white font-bold py-3 rounded-xl flex items-center justify-center space-x-2 text-sm shadow-md">
<span>Continue</span>
<svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</a>
<a href="<?= base_url('/onboarding/skip') ?>" class="text-muted-green hover:text-academic-green font-medium text-[11px] transition-colors">
            Skip introduction
          </a>
</div>
<!-- END: FooterActions -->
</section>
<!-- END: CardBodySection -->
</div>
<!-- END: OnboardingCard -->
</main>
<!-- END: MainContainer -->
</body>
</html>
