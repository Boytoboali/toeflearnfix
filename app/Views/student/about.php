<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'toeflace-green': '#2D6A4F',
            'toeflace-dark': '#1B4332',
            'toeflace-bg': '#F8FAF9',
            'toeflace-border': '#E2E8F0',
          },
          fontFamily: {
            sans: ['Hanken Grotesk', 'sans-serif'],
          },
        }
      }
    }
  </script>
<link href="https://fonts.googleapis.com" rel="preconnect" />
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
<style>
    body {
      font-family: 'Hanken Grotesk', sans-serif;
      background-color: #F8FAF9;
      color: #1B4332;
    }
    .text-muted {
      color: #64748B;
    }
    .card-shadow {
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    }
    .section-container {
      max-width: 1000px;
      margin: 0 auto;
      padding: 2rem;
    }
    .page-content {
      width: 100% !important;
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="section-container">
  <header class="mb-6">
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-1">
      <svg class="h-4 w-4" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
      </svg>
      <span>About</span>
    </div>
    <h1 class="text-3xl font-bold text-toeflace-dark">About Us</h1>
  </header>

  <section class="mb-8" data-purpose="hero-banner" id="hero">
    <div class="bg-toeflace-dark rounded-3xl p-10 text-white relative overflow-hidden card-shadow">
      <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-20 -mt-20"></div>
      <div class="absolute bottom-0 right-0 w-48 h-48 bg-white opacity-5 rounded-full mr-10 -mb-10"></div>
      <div class="relative z-10">
        <div class="flex items-center gap-3 mb-6">
          <div class="bg-white/10 p-3 rounded-xl">
              <div class="logo-icon">
                  <img
                  src="<?= base_url('assets/images/logo.png') ?>"
                  alt="TOEFLearn Logo"
              >
                </div>
              <path d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.172-1.172a4 4 0 115.656 5.656L15 13" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
            </svg>
          </div>
          <div>
            <h2 class="text-4xl font-extrabold tracking-tight">TOEFLearn</h2>
            <p class="text-sm font-medium opacity-80">TOEFLearn — TOEFL Learning, Practice, and Simulation Platform</p>
          </div>
        </div>
        <p class="max-w-2xl leading-relaxed text-gray-100">
          TOEFLearn (TOEFLearn) is a comprehensive TOEFL preparation platform designed to help students master the English proficiency test through structured learning modules, intelligent practice tools, and realistic full-length simulations — all within a calm, premium, and academically focused environment.
        </p>
      </div>
    </div>
  </section>

  <section class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8" data-purpose="feature-cards" id="features">
    <div class="bg-white p-6 rounded-2xl border border-toeflace-border card-shadow">
      <div class="text-toeflace-green mb-4">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
        </svg>
      </div>
      <h3 class="font-bold text-toeflace-dark mb-1">7 Learning Modules</h3>
      <p class="text-xs text-muted">Structure, Written Expression, Reading &amp; Listening</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-toeflace-border card-shadow">
      <div class="text-toeflace-green mb-4">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
        </svg>
      </div>
      <h3 class="font-bold text-toeflace-dark mb-1">TOEFL Simulation</h3>
      <p class="text-xs text-muted">100-question full exam with section timers</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-toeflace-border card-shadow">
      <div class="text-toeflace-green mb-4">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
        </svg>
      </div>
      <h3 class="font-bold text-toeflace-dark mb-1">Practice Tools</h3>
      <p class="text-xs text-muted">Vocabulary, Grammar, Speaking, Listening &amp; Translation</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-toeflace-border card-shadow">
      <div class="text-toeflace-green mb-4">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
        </svg>
      </div>
      <h3 class="font-bold text-toeflace-dark mb-1">Progress Tracking</h3>
      <p class="text-xs text-muted">Achievements, score history, and analytics</p>
    </div>
  </section>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <section class="bg-white p-8 rounded-3xl border border-toeflace-border card-shadow" id="academic-info">
      <div class="flex items-center gap-2 mb-8">
        <div class="bg-toeflace-bg p-2 rounded-lg">
          <svg class="h-5 w-5 text-toeflace-green" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
            <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
            <path d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
          </svg>
        </div>
        <h3 class="font-bold text-toeflace-dark">Academic Information</h3>
      </div>
      <div class="space-y-4">
        <div class="flex justify-between items-center py-2 border-b border-gray-50">
          <span class="text-sm text-muted">Platform Name</span>
          <span class="text-sm font-bold text-toeflace-dark">TOEFLearn</span>
        </div>
        <div class="flex justify-between items-center py-2 border-b border-gray-50">
          <span class="text-sm text-muted">Kelas</span>
          <span class="text-sm font-bold text-toeflace-dark">2 RPL B</span>
        </div>
        <div class="flex justify-between items-center py-2 border-b border-gray-50">
          <span class="text-sm text-muted">Mata Kuliah</span>
          <span class="text-sm font-bold text-toeflace-dark">Bahasa Inggris 2</span>
        </div>
        <div class="flex justify-between items-center py-2">
          <span class="text-sm text-muted">Kelompok</span>
          <span class="text-sm font-bold text-toeflace-dark">Kelompok 1</span>
        </div>
      </div>
    </section>
    <section class="bg-white p-8 rounded-3xl border border-toeflace-border card-shadow" id="instructor">
      <div class="flex items-center gap-2 mb-8">
        <div class="bg-toeflace-bg p-2 rounded-lg">
          <svg class="h-5 w-5 text-toeflace-green" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
          </svg>
        </div>
        <h3 class="font-bold text-toeflace-dark">Dosen Pembimbing</h3>
      </div>
      <div class="bg-toeflace-bg border border-toeflace-border rounded-2xl p-6 flex items-center gap-4">
        <div class="h-16 w-16 bg-toeflace-dark text-white rounded-xl flex items-center justify-center font-bold text-xl">
          SM
        </div>
        <div>
          <h4 class="font-bold text-lg text-toeflace-dark">Sari Mubaroh, M.Pd</h4>
          <p class="text-sm text-muted">Dosen Pembimbing</p>
          <p class="text-xs text-muted mt-1 italic">Mata Kuliah Bahasa Inggris 2</p>
        </div>
      </div>
    </section>
  </div>  <section class="bg-toeflace-green rounded-3xl p-8 mb-12 relative overflow-hidden shadow-xl" id="team">
    
    <!-- Large overlapping geometric circles (Reference match) -->
    <div class="absolute -top-[20%] -right-[10%] w-[50rem] h-[50rem] bg-white/5 rounded-full pointer-events-none"></div>
    <div class="absolute -bottom-[30%] right-[10%] w-[45rem] h-[45rem] bg-white/5 rounded-full pointer-events-none"></div>
    <div class="absolute top-[30%] -left-[10%] w-[35rem] h-[35rem] bg-white/5 rounded-full pointer-events-none"></div>
    
    <div class="text-center mb-16 relative z-10">
      <div class="inline-flex items-center justify-center gap-2 bg-white/10 px-5 py-2 rounded-full mb-4 text-white border border-white/10">
        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
          <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
        </svg>
        <span class="text-xs font-bold uppercase tracking-widest text-white">Kelompok 1</span>
      </div>
      <h3 class="text-4xl font-bold text-white mb-2">Our Development Team</h3>
    </div>    <div class="flex flex-wrap justify-center gap-x-6 gap-y-16 relative z-10 pb-12">
      
      <!-- Adel -->
      <div class="w-[calc(50%-0.75rem)] md:w-[calc(25%-1.125rem)] relative group z-10 hover:z-50 cursor-pointer">
        <div class="bg-white/80 backdrop-blur-md rounded-3xl p-4 border-2 border-white/60 shadow-lg flex flex-col h-full text-center transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-[0_20px_40px_-15px_rgba(22,163,74,0.5)] group-hover:bg-white">
          <div class="relative w-full h-44 mx-auto mb-4 overflow-hidden rounded-2xl bg-gradient-to-br from-toeflace-green/20 to-transparent">
            <div class="absolute inset-0 bg-toeflace-dark/10 group-hover:opacity-0 transition-opacity duration-500 z-10 mix-blend-overlay"></div>
            <img src="<?= base_url('assets/images/adel.png') ?>" onerror="this.onerror=null;this.src='<?= base_url('assets/images/female_avatar.png') ?>';" alt="Adelia Syawitri" class="w-full h-full object-cover object-top transition-all duration-700 group-hover:scale-110 relative z-0">
          </div>
          <div class="flex-grow flex flex-col justify-center px-1 pb-2">
            <div>
              <h4 class="font-bold text-[16px] text-toeflace-dark group-hover:text-toeflace-green transition-colors leading-tight">Adelia Syawitri</h4>
              <p class="text-xs font-medium text-slate-500 mt-1 uppercase tracking-widest">1062431</p>
            </div>
          </div>
        </div>
        <div class="absolute left-1/2 -translate-x-1/2 -bottom-16 w-max opacity-0 group-hover:opacity-100 transition-all duration-500 pointer-events-none flex flex-col items-center gap-2 translate-y-8 group-hover:translate-y-0">
          <div class="bg-toeflace-dark text-white font-bold px-5 py-2 rounded-xl shadow-2xl relative text-sm border border-white/10">
            Adelia Syawitri
            <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-toeflace-dark rotate-45 rounded-sm"></div>
          </div>
          <div class="text-white/90 font-medium italic text-[11px] drop-shadow-md px-4 text-center max-w-[200px] leading-tight">"Leadership is an action, not a position."</div>
        </div>
      </div>

      <!-- Arin -->
      <div class="w-[calc(50%-0.75rem)] md:w-[calc(25%-1.125rem)] relative group z-10 hover:z-50 cursor-pointer">
        <div class="bg-white/80 backdrop-blur-md rounded-3xl p-4 border-2 border-white/60 shadow-lg flex flex-col h-full text-center transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-[0_20px_40px_-15px_rgba(22,163,74,0.5)] group-hover:bg-white">
          <div class="relative w-full h-44 mx-auto mb-4 overflow-hidden rounded-2xl bg-gradient-to-br from-toeflace-green/20 to-transparent">
            <div class="absolute inset-0 bg-toeflace-dark/10 group-hover:opacity-0 transition-opacity duration-500 z-10 mix-blend-overlay"></div>
            <img src="<?= base_url('assets/images/arin.png') ?>" onerror="this.onerror=null;this.src='<?= base_url('assets/images/female_avatar.png') ?>';" alt="Arindiany Nur Islamiyah" class="w-full h-full object-cover object-top transition-all duration-700 group-hover:scale-110 relative z-0">
          </div>
          <div class="flex-grow flex flex-col justify-center px-1 pb-2">
            <div>
              <h4 class="font-bold text-[16px] text-toeflace-dark group-hover:text-toeflace-green transition-colors leading-tight">Arindiany Nur I.</h4>
              <p class="text-xs font-medium text-slate-500 mt-1 uppercase tracking-widest">1062436</p>
            </div>
          </div>
        </div>
        <div class="absolute left-1/2 -translate-x-1/2 -bottom-16 w-max opacity-0 group-hover:opacity-100 transition-all duration-500 pointer-events-none flex flex-col items-center gap-2 translate-y-8 group-hover:translate-y-0">
          <div class="bg-toeflace-dark text-white font-bold px-5 py-2 rounded-xl shadow-2xl relative text-sm border border-white/10">
            Arindiany Nur Islamiyah
            <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-toeflace-dark rotate-45 rounded-sm"></div>
          </div>
          <div class="text-white/90 font-medium italic text-[11px] drop-shadow-md px-4 text-center max-w-[200px] leading-tight">"I hope the final exams pass quickly."</div>
        </div>
      </div>

      <!-- Aura -->
      <div class="w-[calc(50%-0.75rem)] md:w-[calc(25%-1.125rem)] relative group z-10 hover:z-50 cursor-pointer">
        <div class="bg-white/80 backdrop-blur-md rounded-3xl p-4 border-2 border-white/60 shadow-lg flex flex-col h-full text-center transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-[0_20px_40px_-15px_rgba(22,163,74,0.5)] group-hover:bg-white">
          <div class="relative w-full h-44 mx-auto mb-4 overflow-hidden rounded-2xl bg-gradient-to-br from-toeflace-green/20 to-transparent">
            <div class="absolute inset-0 bg-toeflace-dark/10 group-hover:opacity-0 transition-opacity duration-500 z-10 mix-blend-overlay"></div>
            <img src="<?= base_url('assets/images/aura.png') ?>" onerror="this.onerror=null;this.src='<?= base_url('assets/images/female_avatar.png') ?>';" alt="Aura Aulia Putrina Ashari" class="w-full h-full object-cover object-top transition-all duration-700 group-hover:scale-110 relative z-0">
          </div>
          <div class="flex-grow flex flex-col justify-center px-1 pb-2">
            <div>
              <h4 class="font-bold text-[16px] text-toeflace-dark group-hover:text-toeflace-green transition-colors leading-tight">Aura Aulia P.A.</h4>
              <p class="text-xs font-medium text-slate-500 mt-1 uppercase tracking-widest">1062437</p>
            </div>
          </div>
        </div>
        <div class="absolute left-1/2 -translate-x-1/2 -bottom-16 w-max opacity-0 group-hover:opacity-100 transition-all duration-500 pointer-events-none flex flex-col items-center gap-2 translate-y-8 group-hover:translate-y-0">
          <div class="bg-toeflace-dark text-white font-bold px-5 py-2 rounded-xl shadow-2xl relative text-sm border border-white/10">
            Aura Aulia Putrina
            <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-toeflace-dark rotate-45 rounded-sm"></div>
          </div>
          <div class="text-white/90 font-medium italic text-[11px] drop-shadow-md px-4 text-center max-w-[200px] leading-tight">"Make it simple, but significant."</div>
        </div>
      </div>

      <!-- Bobi -->
      <div class="w-[calc(50%-0.75rem)] md:w-[calc(25%-1.125rem)] relative group z-10 hover:z-50 cursor-pointer">
        <div class="bg-white/80 backdrop-blur-md rounded-3xl p-4 border-2 border-white/60 shadow-lg flex flex-col h-full text-center transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-[0_20px_40px_-15px_rgba(22,163,74,0.5)] group-hover:bg-white">
          <div class="relative w-full h-44 mx-auto mb-4 overflow-hidden rounded-2xl bg-gradient-to-br from-toeflace-green/20 to-transparent">
            <div class="absolute inset-0 bg-toeflace-dark/10 group-hover:opacity-0 transition-opacity duration-500 z-10 mix-blend-overlay"></div>
            <img src="<?= base_url('assets/images/bobi.png') ?>" onerror="this.onerror=null;this.src='<?= base_url('assets/images/male_avatar.png') ?>';" alt="Bobi saputra" class="w-full h-full object-cover object-top transition-all duration-700 group-hover:scale-110 relative z-0">
          </div>
          <div class="flex-grow flex flex-col justify-center px-1 pb-2">
            <div>
              <h4 class="font-bold text-[16px] text-toeflace-dark group-hover:text-toeflace-green transition-colors leading-tight">Bobi Saputra</h4>
              <p class="text-xs font-medium text-slate-500 mt-1 uppercase tracking-widest">1062438</p>
            </div>
          </div>
        </div>
        <div class="absolute left-1/2 -translate-x-1/2 -bottom-16 w-max opacity-0 group-hover:opacity-100 transition-all duration-500 pointer-events-none flex flex-col items-center gap-2 translate-y-8 group-hover:translate-y-0">
          <div class="bg-toeflace-dark text-white font-bold px-5 py-2 rounded-xl shadow-2xl relative text-sm border border-white/10">
            Bobi Saputra
            <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-toeflace-dark rotate-45 rounded-sm"></div>
          </div>
          <div class="text-white/90 font-medium italic text-[11px] drop-shadow-md px-4 text-center max-w-[200px] leading-tight">"Take the risk or lose the chance."</div>
        </div>
      </div>

      <!-- Nasywa -->
      <div class="w-[calc(50%-0.75rem)] md:w-[calc(25%-1.125rem)] relative group z-10 hover:z-50 cursor-pointer">
        <div class="bg-white/80 backdrop-blur-md rounded-3xl p-4 border-2 border-white/60 shadow-lg flex flex-col h-full text-center transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-[0_20px_40px_-15px_rgba(22,163,74,0.5)] group-hover:bg-white">
          <div class="relative w-full h-44 mx-auto mb-4 overflow-hidden rounded-2xl bg-gradient-to-br from-toeflace-green/20 to-transparent">
            <div class="absolute inset-0 bg-toeflace-dark/10 group-hover:opacity-0 transition-opacity duration-500 z-10 mix-blend-overlay"></div>
            <img src="<?= base_url('assets/images/nasywa.png') ?>" onerror="this.onerror=null;this.src='<?= base_url('assets/images/female_avatar.png') ?>';" alt="Nasywatun Fadhilah" class="w-full h-full object-cover object-top transition-all duration-700 group-hover:scale-110 relative z-0">
          </div>
          <div class="flex-grow flex flex-col justify-center px-1 pb-2">
            <div>
              <h4 class="font-bold text-[16px] text-toeflace-dark group-hover:text-toeflace-green transition-colors leading-tight">Nasywatun Fadhilah</h4>
              <p class="text-xs font-medium text-slate-500 mt-1 uppercase tracking-widest">1062452</p>
            </div>
          </div>
        </div>
        <div class="absolute left-1/2 -translate-x-1/2 -bottom-16 w-max opacity-0 group-hover:opacity-100 transition-all duration-500 pointer-events-none flex flex-col items-center gap-2 translate-y-8 group-hover:translate-y-0">
          <div class="bg-toeflace-dark text-white font-bold px-5 py-2 rounded-xl shadow-2xl relative text-sm border border-white/10">
            Nasywatun Fadhilah
            <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-toeflace-dark rotate-45 rounded-sm"></div>
          </div>
          <div class="text-white/90 font-medium italic text-[11px] drop-shadow-md px-4 text-center max-w-[200px] leading-tight">"It will pass"</div>
        </div>
      </div>

      <!-- Triana -->
      <div class="w-[calc(50%-0.75rem)] md:w-[calc(25%-1.125rem)] relative group z-10 hover:z-50 cursor-pointer">
        <div class="bg-white/80 backdrop-blur-md rounded-3xl p-4 border-2 border-white/60 shadow-lg flex flex-col h-full text-center transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-[0_20px_40px_-15px_rgba(22,163,74,0.5)] group-hover:bg-white">
          <div class="relative w-full h-44 mx-auto mb-4 overflow-hidden rounded-2xl bg-gradient-to-br from-toeflace-green/20 to-transparent">
            <div class="absolute inset-0 bg-toeflace-dark/10 group-hover:opacity-0 transition-opacity duration-500 z-10 mix-blend-overlay"></div>
            <img src="<?= base_url('assets/images/ana.png') ?>" onerror="this.onerror=null;this.src='<?= base_url('assets/images/female_avatar.png') ?>';" alt="Triana Mahavira" class="w-full h-full object-cover object-top transition-all duration-700 group-hover:scale-110 relative z-0">
          </div>
          <div class="flex-grow flex flex-col justify-center px-1 pb-2">
            <div>
              <h4 class="font-bold text-[16px] text-toeflace-dark group-hover:text-toeflace-green transition-colors leading-tight">Triana Mahavira</h4>
              <p class="text-xs font-medium text-slate-500 mt-1 uppercase tracking-widest">1062458</p>
            </div>
          </div>
        </div>
        <div class="absolute left-1/2 -translate-x-1/2 -bottom-16 w-max opacity-0 group-hover:opacity-100 transition-all duration-500 pointer-events-none flex flex-col items-center gap-2 translate-y-8 group-hover:translate-y-0">
          <div class="bg-toeflace-dark text-white font-bold px-5 py-2 rounded-xl shadow-2xl relative text-sm border border-white/10">
            Triana Mahavira
            <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-toeflace-dark rotate-45 rounded-sm"></div>
          </div>
          <div class="text-white/90 font-medium italic text-[11px] drop-shadow-md px-4 text-center max-w-[200px] leading-tight">"Quality is not an act, it is a habit."</div>
        </div>
      </div>

      <!-- Zaskia -->
      <div class="w-[calc(50%-0.75rem)] md:w-[calc(25%-1.125rem)] relative group z-10 hover:z-50 cursor-pointer">
        <div class="bg-white/80 backdrop-blur-md rounded-3xl p-4 border-2 border-white/60 shadow-lg flex flex-col h-full text-center transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-[0_20px_40px_-15px_rgba(22,163,74,0.5)] group-hover:bg-white">
          <div class="relative w-full h-44 mx-auto mb-4 overflow-hidden rounded-2xl bg-gradient-to-br from-toeflace-green/20 to-transparent">
            <div class="absolute inset-0 bg-toeflace-dark/10 group-hover:opacity-0 transition-opacity duration-500 z-10 mix-blend-overlay"></div>
            <img src="<?= base_url('assets/images/zaskia.png') ?>" onerror="this.onerror=null;this.src='<?= base_url('assets/images/female_avatar.png') ?>';" alt="Zaskia Meika" class="w-full h-full object-cover object-top transition-all duration-700 group-hover:scale-110 relative z-0">
          </div>
          <div class="flex-grow flex flex-col justify-center px-1 pb-2">
            <div>
              <h4 class="font-bold text-[16px] text-toeflace-dark group-hover:text-toeflace-green transition-colors leading-tight">Zaskia Meika</h4>
              <p class="text-xs font-medium text-slate-500 mt-1 uppercase tracking-widest">1062460</p>
            </div>
          </div>
        </div>
        <div class="absolute left-1/2 -translate-x-1/2 -bottom-16 w-max opacity-0 group-hover:opacity-100 transition-all duration-500 pointer-events-none flex flex-col items-center gap-2 translate-y-8 group-hover:translate-y-0">
          <div class="bg-toeflace-dark text-white font-bold px-5 py-2 rounded-xl shadow-2xl relative text-sm border border-white/10">
            Zaskia Meika
            <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-toeflace-dark rotate-45 rounded-sm"></div>
          </div>
          <div class="text-white/90 font-medium italic text-[11px] drop-shadow-md px-4 text-center max-w-[200px] leading-tight">"Analysis is the art of creation through destruction."</div>
        </div>
      </div>

    </div></div>
  </section>

  <footer class="bg-toeflace-bg border border-toeflace-border rounded-2xl p-4 flex items-center gap-3" id="footer-note">
    <div class="text-toeflace-green">
      <svg class="h-5 w-5" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
        <path clip-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" fill-rule="evenodd"></path>
      </svg>
    </div>
    <p class="text-xs text-muted leading-relaxed">
      <span class="font-bold text-toeflace-dark">TOEFLearn</span> was developed as a course project for Bahasa Inggris 2 by Kelompok 1, Kelas 2 RPL B, under the guidance of Sari Mubaroh, M.Pd.
    </p>
  </footer>
</main>
<?= $this->endSection() ?>
