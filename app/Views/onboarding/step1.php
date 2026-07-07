<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Welcome to TOEFLearn</title>
<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Google Fonts: Hanken Grotesk -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Hanken Grotesk', 'sans-serif'],
          },
          colors: {
            'toeflace-green-light': '#E4EDE5',
            'toeflace-green-dark': '#3E5941',
            'toeflace-green-primary': '#4F6F52',
            'toeflace-gold': '#C8A96B',
            'toeflace-text-main': '#1F2937',
            'toeflace-text-muted': '#6B7280',
          },
          borderRadius: {
            '2xl': '1.5rem',
          }
        }
      }
    }
  </script>
<style data-purpose="custom-shadows">
    .card-shadow {
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
    }
    .feature-item {
      background-color: #FAF9F6;
      border: 1px solid #ECE8DF;
    }
  </style>
</head>
<body class="bg-[#F5F3EE] flex items-center justify-center min-h-screen p-4 font-sans antialiased">
<div class="w-full max-w-[380px] flex flex-col items-center">
  <!-- BEGIN: PaginationDots -->
  <div class="flex justify-center gap-2 mb-4" data-purpose="step-indicator">
    <span class="w-6 h-2 rounded-full bg-[#4F6F52]"></span>
    <span class="w-2 h-2 rounded-full bg-[#D9C7A2]"></span>
    <span class="w-2 h-2 rounded-full bg-[#D9C7A2]"></span>
    <span class="w-2 h-2 rounded-full bg-[#D9C7A2]"></span>
    <span class="w-2 h-2 rounded-full bg-[#D9C7A2]"></span>
  </div>
  <!-- END: PaginationDots -->
  <!-- BEGIN: WelcomeCard -->
  <main class="w-full bg-white rounded-[24px] overflow-hidden card-shadow" data-purpose="onboarding-card">
    <!-- BEGIN: CardHeader -->
    <header class="bg-[#E4EDE5] pt-8 pb-6 flex flex-col items-center text-center px-6" data-purpose="header-section">
      <!-- Logo Container -->
      <div class="w-16 h-16 bg-[#4F6F52] rounded-xl flex items-center justify-center mb-4 shadow-sm">
        <img src="<?= base_url('/assets/images/logo.png') ?>" alt="TOEFLearn Logo" class="w-10 h-10 object-contain">
      </div>
      <span class="text-[9px] font-extrabold tracking-[0.2em] text-[#C8A96B] uppercase mb-2">Step 1 of 5</span>
      <h1 class="text-xl md:text-2xl font-extrabold text-[#1F2937] mb-1">Welcome to TOEFLearn</h1>
      <p class="text-[#4F6F52] text-xs font-medium">Your TOEFL journey starts here</p>
    </header>
    <!-- END: CardHeader -->
    <!-- BEGIN: CardBody -->
    <section class="p-6 md:p-8" data-purpose="content-section">
      <!-- Introduction Text -->
      <p class="text-center text-gray-600 text-[13px] leading-relaxed mb-6 px-2">
        TOEFLearn is a premium TOEFL preparation platform designed to feel calm, structured, and genuinely effective — combining the best of Coursera, Notion, and Duolingo English Test.
      </p>
      <!-- BEGIN: FeatureGrid -->
      <div class="grid grid-cols-2 gap-2 mb-6" data-purpose="features-grid">
        <!-- Feature 1 -->
        <div class="feature-item flex items-center gap-2 p-3 rounded-xl">
          <div class="text-[#4F6F52]">
            <svg fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24" width="16" xmlns="http://www.w3.org/2000/svg"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
          </div>
          <span class="text-[12px] font-semibold text-gray-700">7 Modules</span>
        </div>
        <!-- Feature 2 -->
        <div class="feature-item flex items-center gap-2 p-3 rounded-xl">
          <div class="text-[#4F6F52]">
            <svg fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24" width="16" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg>
          </div>
          <span class="text-[12px] font-semibold text-gray-700">100-Q Simulation</span>
        </div>
        <!-- Feature 3 -->
        <div class="feature-item flex items-center gap-2 p-3 rounded-xl">
          <div class="text-[#4F6F52]">
            <svg fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24" width="16" xmlns="http://www.w3.org/2000/svg"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"></path></svg>
          </div>
          <span class="text-[12px] font-semibold text-gray-700">Smart Practice</span>
        </div>
        <!-- Feature 4 -->
        <div class="feature-item flex items-center gap-2 p-3 rounded-xl">
          <div class="text-[#4F6F52]">
            <svg fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24" width="16" xmlns="http://www.w3.org/2000/svg"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path></svg>
          </div>
          <span class="text-[12px] font-semibold text-gray-700">Achievements</span>
        </div>
      </div>
      <!-- END: FeatureGrid -->
      <!-- BEGIN: ActionButtons -->
      <div class="flex flex-col items-center gap-4" data-purpose="navigation-actions">
        <!-- Primary Continue Button -->
        <a href="<?= base_url('/onboarding/step2') ?>" class="w-full bg-[#4F6F52] hover:bg-[#3E5941] text-white py-3 px-6 rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition-colors duration-200">
          Continue
          <svg fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" viewbox="0 0 24 24" width="14" xmlns="http://www.w3.org/2000/svg"><path d="m9 18 6-6-6-6"></path></svg>
        </a>
        <!-- Secondary Skip Button -->
        <a href="<?= base_url('/onboarding/skip') ?>" class="text-[#6B7280] hover:text-[#4F6F52] text-[12px] font-medium transition-colors duration-200">
          Skip introduction
        </a>
      </div>
      <!-- END: ActionButtons -->
    </section>
    <!-- END: CardBody -->
  </main>
  <!-- END: WelcomeCard -->
</div>
</body>
</html>
