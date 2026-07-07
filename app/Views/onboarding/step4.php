<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Achievements &amp; Streaks Onboarding</title>
<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Google Fonts: Hanken Grotesk -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              darkGreen: '#4F6F52',
              darkGreenHover: '#3E5941',
              lightGreen: '#E4EDE5',
              gold: '#C8A96B',
              goldSoft: '#D9C7A2',
              textGray: '#6B7280',
              headingDark: '#1F2937',
              itemBorder: '#ECE8DF',
              itemBg: '#FAF9F6',
            }
          },
          fontFamily: {
            sans: ['Hanken Grotesk', 'sans-serif'],
          }
        }
      }
    }
  </script>
<style data-purpose="custom-styling">
    body {
      background-color: #F5F3EE;
      font-family: 'Hanken Grotesk', sans-serif;
    }
    /* Custom shadow for the card to match UI depth */
    .onboarding-card {
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
    }
    /* Custom scrollbar for small height screens */
    ::-webkit-scrollbar {
      width: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }
    ::-webkit-scrollbar-thumb {
      background: #ccc;
      border-radius: 10px;
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
<!-- BEGIN: MainContainer -->
<main class="w-full max-w-[380px]" data-purpose="onboarding-container">
<!-- BEGIN: PaginationDots -->
<div class="flex justify-center gap-2 mb-4" data-purpose="step-indicator">
<span class="w-2 h-2 rounded-full bg-brand-goldSoft"></span>
<span class="w-2 h-2 rounded-full bg-brand-goldSoft"></span>
<span class="w-2 h-2 rounded-full bg-brand-goldSoft"></span>
<span class="w-6 h-2 rounded-full bg-brand-darkGreen"></span>
<span class="w-2 h-2 rounded-full bg-brand-goldSoft"></span>
</div>
<!-- END: PaginationDots -->
<!-- BEGIN: OnboardingCard -->
<div class="bg-white rounded-[24px] overflow-hidden onboarding-card border border-brand-itemBorder">
<!-- BEGIN: HeaderSection -->
<section class="bg-brand-lightGreen pt-6 pb-5 px-6 text-center" data-purpose="card-header">
<!-- Trophy Icon -->
<div class="inline-flex items-center justify-center w-14 h-14 bg-brand-darkGreen rounded-xl mb-3 shadow-md">
<img src="<?= base_url('/assets/images/logo.png') ?>" alt="TOEFLearn Logo" class="w-9 h-9 object-contain">
</div>
<p class="text-[9px] font-bold tracking-[0.15em] text-brand-gold uppercase mb-2">Step 4 of 5</p>
<h1 class="text-xl font-bold text-brand-headingDark mb-1">Achievements &amp; Streaks</h1>
<p class="text-brand-darkGreen text-xs font-medium">Stay motivated every day</p>
</section>
<!-- END: HeaderSection -->
<!-- BEGIN: ContentSection -->
<section class="p-5" data-purpose="card-body">
<!-- Descriptive Paragraph -->
<p class="text-center text-gray-600 text-[13px] leading-relaxed mb-5 px-2">
          Earn XP, unlock badges, and maintain learning streaks. Our achievement system is designed to reward consistent effort and keep your momentum going throughout your TOEFL journey.
        </p>
<!-- Achievement Items List -->
<div class="space-y-2 mb-5">
<!-- Item 1 -->
<div class="flex items-center p-3 bg-brand-itemBg rounded-xl border border-brand-itemBorder">
<div class="w-8 h-8 rounded-full bg-[#4F6F52] flex items-center justify-center mr-3">
<svg class="w-4 h-4 text-white fill-current" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"></path></svg>
</div>
<div>
<h3 class="font-bold text-gray-800 text-[13px]">First Steps</h3>
<p class="text-[10px] text-gray-400">Complete your first submaterial</p>
</div>
</div>
<!-- Item 2 -->
<div class="flex items-center p-3 bg-brand-itemBg rounded-xl border border-brand-itemBorder">
<div class="w-8 h-8 rounded-full bg-[#C8A96B] flex items-center justify-center mr-3">
<svg class="w-4 h-4 text-white fill-current" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"></path></svg>
</div>
<div>
<h3 class="font-bold text-gray-800 text-[13px]">7-Day Streak</h3>
<p class="text-[10px] text-gray-400">Study 7 consecutive days</p>
</div>
</div>
<!-- Item 3 -->
<div class="flex items-center p-3 bg-brand-itemBg rounded-xl border border-brand-itemBorder">
<div class="w-8 h-8 rounded-full bg-[#3E5941] flex items-center justify-center mr-3">
<svg class="w-4 h-4 text-white fill-current" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"></path></svg>
</div>
<div>
<h3 class="font-bold text-gray-800 text-[13px]">Quiz Master</h3>
<p class="text-[10px] text-gray-400">Score 90%+ on 5 quizzes</p>
</div>
</div>
<!-- Item 4 -->
<div class="flex items-center p-3 bg-brand-itemBg rounded-xl border border-brand-itemBorder">
<div class="w-8 h-8 rounded-full bg-[#D9C7A2] flex items-center justify-center mr-3">
<svg class="w-4 h-4 text-white fill-current" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"></path></svg>
</div>
<div>
<h3 class="font-bold text-gray-800 text-[13px]">Simulation Pro</h3>
<p class="text-[10px] text-gray-400">Complete a full TOEFL simulation</p>
</div>
</div>
</div>
<!-- Action Buttons -->
<div class="flex flex-col items-center space-y-3">
<a href="<?= base_url('/onboarding/step5') ?>" class="w-full bg-brand-darkGreen hover:bg-brand-darkGreenHover text-white font-bold py-3 px-6 rounded-xl transition-all flex items-center justify-center gap-2 text-sm shadow-md">
            Continue 
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<a href="<?= base_url('/onboarding/skip') ?>" class="text-brand-textGray hover:text-brand-darkGreen font-medium text-[11px] py-2 transition-colors">
            Skip introduction
          </a>
</div>
</section>
<!-- END: ContentSection -->
</div>
<!-- END: OnboardingCard -->
</main>
<!-- END: MainContainer -->
</body>
</html>
