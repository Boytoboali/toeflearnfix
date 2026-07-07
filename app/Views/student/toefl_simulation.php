<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&amp;family=JetBrains+Mono:wght@400;500&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          "on-primary": "#ffffff",
          "surface-tint": "#3f6653",
          "inverse-primary": "#a5d0b9",
          "tertiary-fixed-dim": "#85d7ad",
          "surface-container-highest": "#e1e3e4",
          "on-tertiary-fixed-variant": "#005236",
          "outline-variant": "#c1c8c2",
          "tertiary": "#002d1c",
          "primary-container": "#1b4332",
          "surface-container-high": "#e7e8e9",
          "surface-bright": "#f8f9fa",
          "on-secondary-fixed-variant": "#354c3b",
          "inverse-surface": "#2e3132",
          "on-primary-fixed": "#002114",
          "on-surface": "#191c1d",
          "on-error": "#ffffff",
          "tertiary-fixed": "#a0f4c8",
          "background": "#f8f9fa",
          "surface-container-low": "#f3f4f5",
          "surface-container-lowest": "#ffffff",
          "error-container": "#ffdad6",
          "on-primary-container": "#86af99",
          "on-error-container": "#93000a",
          "surface-dim": "#d9dadb",
          "primary": "#012d1d",
          "on-secondary-container": "#506856",
          "on-background": "#191c1d",
          "surface-variant": "#e1e3e4",
          "surface": "#f8f9fa",
          "error": "#ba1a1a",
          "tertiary-container": "#00452d",
          "on-tertiary-fixed": "#002113",
          "secondary-fixed-dim": "#b3cdb7",
          "secondary": "#4c6452",
          "on-secondary": "#ffffff",
          "secondary-container": "#cce6d0",
          "primary-fixed": "#c1ecd4",
          "inverse-on-surface": "#f0f1f2",
          "surface-container": "#edeeef",
          "on-primary-fixed-variant": "#274e3d",
          "on-secondary-fixed": "#092012"
        },
        borderRadius: {
          DEFAULT: "0.25rem",
          lg: "0.5rem",
          xl: "0.75rem",
          full: "9999px"
        },
        spacing: {
          gutter: "24px",
          "container-padding": "24px",
          "card-gap": "20px",
          "section-margin": "40px",
          base: "8px"
        },
        fontFamily: {
          "label-sm": ["JetBrains Mono"],
          "headline-sm": ["Hanken Grotesk"],
          "headline-lg": ["Hanken Grotesk"],
          "body-lg": ["Hanken Grotesk"],
          "label-md": ["JetBrains Mono"],
          "body-sm": ["Hanken Grotesk"],
          "headline-md": ["Hanken Grotesk"],
          "headline-lg-mobile": ["Hanken Grotesk"],
          "body-md": ["Hanken Grotesk"]
        },
        fontSize: {
          "label-sm": ["12px", { lineHeight: "16px", letterSpacing: "0.05em", fontWeight: "500" }],
          "headline-sm": ["20px", { lineHeight: "28px", fontWeight: "600" }],
          "headline-lg": ["32px", { lineHeight: "40px", letterSpacing: "-0.02em", fontWeight: "700" }],
          "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
          "label-md": ["14px", { lineHeight: "20px", letterSpacing: "0.05em", fontWeight: "500" }],
          "body-sm": ["14px", { lineHeight: "20px", fontWeight: "400" }],
          "headline-md": ["24px", { lineHeight: "32px", fontWeight: "600" }],
          "headline-lg-mobile": ["24px", { lineHeight: "32px", letterSpacing: "-0.01em", fontWeight: "700" }],
          "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }]
        }
      }
    }
  }
</script>
<style>
.material-symbols-outlined {
  font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
  vertical-align: middle;
}
body {
  background-color: #f8f9fa;
  font-family: 'Hanken Grotesk', sans-serif;
  color: #191c1d;
}
.bento-card {
  box-shadow: 0px 4px 20px rgba(27, 67, 50, 0.06);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.bento-card:hover {
  transform: translateY(-2px);
  box-shadow: 0px 8px 30px rgba(27, 67, 50, 0.12);
}
.instruction-dot::before {
  content: "•";
  margin-right: 8px;
  color: #ba1a1a;
  font-weight: bold;
}
.page-content {
  width: 100% !important;
  max-width: none !important;
  padding: 0 !important;
}
.app-content {
  padding: 16px 20px !important;
  max-width: none !important;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="pb-32 w-full max-w-full mx-0 px-2 md:px-0 pt-8">
  <div class="mb-section-margin">
    <div class="flex items-center gap-2 mb-2">
      <span class="material-symbols-outlined text-on-surface-variant text-[18px]">assessment</span>
      <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Assessment</span>
    </div>
    <h1 class="font-headline-lg text-headline-lg text-primary mb-1">TOEFL Simulation</h1>
    <p class="font-body-md text-body-md text-on-surface-variant">Full-length test · 100 questions · Two sections</p>
  </div>
  <div class="bg-surface-container-lowest rounded-[12px] p-8 bento-card" style="border-color: transparent;">
    <h2 class="font-headline-md text-headline-md text-on-surface mb-8">Exam Structure</h2>
    <div class="space-y-8">
      <div class="border border-outline-variant/30 rounded-xl overflow-hidden bg-white">
        <div class="p-6 bg-surface-container-low/50 flex items-start gap-4">
          <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center flex-shrink-0">
            <span class="font-headline-sm text-headline-sm text-on-secondary-container">1</span>
          </div>
          <div>
            <h3 class="font-headline-sm text-headline-sm text-primary">Section 1 — Structure, Written Expression &amp; Reading</h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant">50 questions · 55 minutes · Submit to unlock Section 2</p>
          </div>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="border border-outline-variant/50 rounded-lg p-4 text-center">
            <div class="text-secondary font-bold text-[24px]">15</div>
            <div class="font-label-sm text-label-sm text-on-surface-variant">Structure</div>
          </div>
          <div class="border border-outline-variant/50 rounded-lg p-4 text-center">
            <div class="text-secondary font-bold text-[24px]">10</div>
            <div class="font-label-sm text-label-sm text-on-surface-variant">Written Expression</div>
          </div>
          <div class="border border-outline-variant/50 rounded-lg p-4 text-center">
            <div class="text-secondary font-bold text-[24px]">25</div>
            <div class="font-label-sm text-label-sm text-on-surface-variant">Reading</div>
          </div>
        </div>
      </div>
      <div class="border border-outline-variant/30 rounded-xl overflow-hidden bg-white opacity-80">
        <div class="p-6 bg-surface-container-low/50 flex items-start gap-4">
          <div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center flex-shrink-0">
            <span class="font-headline-sm text-headline-sm text-outline">2</span>
          </div>
          <div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface-variant">Section 2 — Listening</h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant">50 questions · 60 minutes · Unlocked after Section 1</p>
          </div>
        </div>
        <div class="p-6 flex justify-center">
          <div class="border border-outline-variant/50 rounded-lg p-4 px-12 text-center">
            <div class="text-on-secondary-container/50 font-bold text-[24px]">50</div>
            <div class="font-label-sm text-label-sm text-on-surface-variant">Listening Questions</div>
          </div>
        </div>
      </div>
      <div class="bg-[#FFF9E6] border border-[#FFD966] rounded-xl p-6">
        <div class="flex items-center gap-2 mb-3">
          <span class="material-symbols-outlined text-[#B45309]">warning</span>
          <h4 class="font-headline-sm text-headline-sm text-[#B45309] !text-[18px]">Before you begin</h4>
        </div>
        <ul class="space-y-2">
          <li class="flex items-start gap-2 font-body-sm text-body-sm text-[#92400E]">
            <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-[#B45309] flex-shrink-0"></span>
            You cannot return to Section 1 once you submit it
          </li>
          <li class="flex items-start gap-2 font-body-sm text-body-sm text-[#92400E]">
            <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-[#B45309] flex-shrink-0"></span>
            Section 2 (Listening) is unlocked only after Section 1 is submitted
          </li>
          <li class="flex items-start gap-2 font-body-sm text-body-sm text-[#92400E]">
            <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-[#B45309] flex-shrink-0"></span>
            Reading passages and listening audio stay linked to their questions
          </li>
          <li class="flex items-start gap-2 font-body-sm text-body-sm text-[#92400E]">
            <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-[#B45309] flex-shrink-0"></span>
            Use the question navigator to jump to any question
          </li>
        </ul>
      </div>
      <div class="flex flex-col md:flex-row gap-4 pt-4">
        <button class="flex-1 border border-outline-variant rounded-xl h-14 font-headline-sm text-headline-sm text-on-surface-variant hover:bg-surface-container transition-all active:scale-95 duration-150">
          Cancel
        </button>
        <a href="<?= base_url('/student/toefl-simulation/start') ?>" id="beginSimulationBtn" class="flex-[2] bg-primary-container text-on-primary rounded-xl h-14 font-headline-sm text-headline-sm hover:opacity-90 transition-all active:scale-95 shadow-md flex items-center justify-center gap-2">
          Begin Simulation
          <span class="material-symbols-outlined">play_arrow</span>
        </a>
      </div>
    </div>
  </div>
  <nav class="md:hidden fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-4 py-3 bg-surface dark:bg-inverse-surface border-t border-outline-variant shadow-[0_-4px_20px_rgba(27,67,50,0.06)] rounded-t-xl">
    <button class="flex flex-col items-center justify-center text-on-surface-variant hover:text-primary">
      <span class="material-symbols-outlined">rate_review</span>
      <span class="font-label-sm text-label-sm">Review</span>
    </button>
    <button class="flex flex-col items-center justify-center text-on-surface-variant hover:text-primary">
      <span class="material-symbols-outlined">arrow_back</span>
      <span class="font-label-sm text-label-sm">Previous</span>
    </button>
    <button class="flex flex-col items-center justify-center bg-primary-container text-on-primary-container rounded-full px-6 py-1">
      <span class="material-symbols-outlined">arrow_forward</span>
      <span class="font-label-sm text-label-sm">Next</span>
    </button>
  </nav>
  <script>
    document.querySelectorAll('button').forEach(btn => {
      btn.addEventListener('mousedown', () => {
        btn.style.transform = 'scale(0.98)';
      });
      btn.addEventListener('mouseup', () => {
        btn.style.transform = 'scale(1)';
      });
      btn.addEventListener('mouseleave', () => {
        btn.style.transform = 'scale(1)';
      });
    });
    const cards = document.querySelectorAll('.bento-card');
    cards.forEach(card => {
      card.addEventListener('mouseenter', () => {
        card.style.borderColor = 'var(--primary)';
      });
      card.addEventListener('mouseleave', () => {
        card.style.borderColor = 'transparent';
      });
    });

    // Prevent double-click on Begin Simulation button
    const beginSimulationBtn = document.getElementById('beginSimulationBtn');
    if (beginSimulationBtn) {
      beginSimulationBtn.addEventListener('click', function(e) {
        if (this.dataset.clicked === 'true') {
          e.preventDefault();
          return false;
        }
        this.dataset.clicked = 'true';
        this.style.opacity = '0.5';
        this.style.pointerEvents = 'none';
      });
    }
  </script>
</main>
<?= $this->endSection() ?>
