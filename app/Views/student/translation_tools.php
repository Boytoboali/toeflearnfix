<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect" />
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: { sans: ['Hanken Grotesk', 'sans-serif'] },
        colors: {
          academic: {
            dark: '#1B4332', light: '#f8f9fa', border: '#e5e7eb',
            text: '#374151', muted: '#6b7280', accent: '#1B4332'
          }
        },
        borderRadius: { custom: '16px' }
      }
    }
  }
</script>
<style>
  body { background-color: #f3f4f6; color: #1a1a1a; }
  .content-container { max-width: 1100px; margin: 0 auto; }

  /* Language bar */
  .lang-select-wrap { position: relative; flex: 1; }
  .lang-select {
    width: 100%; appearance: none;
    border: 1px solid #e5e7eb; border-radius: 12px;
    padding: 0.65rem 2.2rem 0.65rem 1rem;
    font-family: 'Hanken Grotesk', sans-serif;
    font-size: 0.9rem; font-weight: 600; color: #1B4332;
    background: #F0FAF4; cursor: pointer; outline: none;
    transition: border-color 0.18s, box-shadow 0.18s;
  }
  .lang-select:focus { border-color: #1B4332; box-shadow: 0 0 0 3px rgba(27,67,50,0.12); }
  .lang-select-wrap::after {
    content: ''; position: absolute; right: 0.85rem; top: 50%;
    transform: translateY(-50%); border: 5px solid transparent;
    border-top-color: #1B4332; pointer-events: none;
  }

  .swap-btn {
    width: 44px; height: 44px; border-radius: 50%;
    background: #E9F3ED; border: 1px solid #A8D5B5;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; flex-shrink: 0; transition: all 0.18s; color: #1B4332;
  }
  .swap-btn:hover { background: #1B4332; color: #fff; border-color: #1B4332; transform: rotate(180deg); }

  /* Textareas */
  .trans-textarea {
    width: 100%; border: 1px solid #e5e7eb; border-radius: 14px;
    padding: 1rem; font-family: 'Hanken Grotesk', sans-serif;
    font-size: 0.9rem; color: #374151; background: #fafafa;
    resize: none; min-height: 240px; outline: none; line-height: 1.65;
    transition: border-color 0.18s, box-shadow 0.18s;
  }
  .trans-textarea:focus { border-color: #1B4332; background: #fff; box-shadow: 0 0 0 3px rgba(27,67,50,0.1); }
  .trans-textarea.result-area { background: #F7FBF8; border-style: dashed; color: #374151; }
  .trans-textarea.result-area.has-result { background: #fff; border-style: solid; color: #1a1a1a; }
  .trans-textarea::placeholder { color: #CBD5E1; }

  .speaker-btn {
    width: 34px; height: 34px; border-radius: 50%;
    background: #F0FAF4; border: 1px solid #A8D5B5;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: all 0.15s; color: #1B4332;
  }
  .speaker-btn:hover { background: #1B4332; color: #fff; border-color: #1B4332; }
  .speaker-btn.speaking { background: #1B4332; color: #fff; animation: pulse 1s infinite; }
  @keyframes pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(27,67,50,.3); }
    50% { box-shadow: 0 0 0 6px rgba(27,67,50,0); }
  }

  /* Copy button */
  .copy-btn {
    width: 34px; height: 34px; border-radius: 50%;
    background: #F0FAF4; border: 1px solid #A8D5B5;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: all 0.15s; color: #1B4332;
  }
  .copy-btn:hover { background: #1B4332; color: #fff; border-color: #1B4332; }

  /* Clear button */
  .clear-btn {
    padding: 0.3rem 0.7rem; border-radius: 8px; font-size: 0.78rem;
    font-weight: 600; background: transparent; border: 1px solid #e5e7eb;
    color: #9CA3AF; cursor: pointer; transition: all 0.15s;
  }
  .clear-btn:hover { background: #FEF2F2; border-color: #FCA5A5; color: #DC2626; }

  /* Char count */
  .char-count { font-size: 0.72rem; color: #9CA3AF; text-align: right; }

  /* Translate btn */
  .translate-btn {
    width: 100%; border: none;
    background: #1B4332; color: #fff; border-radius: 12px;
    padding: 1rem; font-family: 'Hanken Grotesk', sans-serif;
    font-size: 0.95rem; font-weight: 700; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 0.6rem;
    transition: opacity 0.2s, transform 0.15s;
  }
  .translate-btn:hover:not(:disabled) { opacity: 0.88; transform: translateY(-1px); }
  .translate-btn:disabled { opacity: 0.45; cursor: not-allowed; }

  /* History card */
  .history-item {
    padding: 10px 14px; border-radius: 10px;
    border: 1px solid #e5e7eb; background: white;
    cursor: pointer; transition: all 0.15s;
    display: flex; align-items: flex-start; gap: 8px;
  }
  .history-item:hover { border-color: #A8D5B5; background: #F7FBF8; }
  .history-item .h-langs {
    font-size: 11px; font-weight: 700; color: #1B4332;
    background: #E9F3ED; border-radius: 6px;
    padding: 2px 7px; white-space: nowrap; flex-shrink: 0; margin-top: 1px;
  }
  .history-item .h-text { font-size: 12px; color: #6B7280; line-height: 1.4; }
  .history-item .h-result { font-size: 12px; color: #374151; font-weight: 600; line-height: 1.4; }

  /* Toast */
  .status-toast {
    position: fixed; bottom: 1.5rem; right: 1.5rem;
    background: #1B4332; color: #fff; border-radius: 12px;
    padding: 0.65rem 1.1rem; font-size: 0.82rem; font-weight: 500;
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    opacity: 0; transform: translateY(10px);
    transition: opacity 0.25s, transform 0.25s; z-index: 999; pointer-events: none;
  }
  .status-toast.show { opacity: 1; transform: translateY(0); }

  /* Language pill chips */
  .lang-pill {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 600;
    cursor: pointer; border: 1px solid #A8D5B5;
    background: #E9F3ED; color: #1B4332; transition: all 0.15s;
  }
  .lang-pill:hover { background: #1B4332; color: white; border-color: #1B4332; }
  .lang-pill.active { background: #1B4332; color: white; border-color: #1B4332; }

  textarea::-webkit-scrollbar { width: 6px; }
  textarea::-webkit-scrollbar-track { background: transparent; }
  textarea::-webkit-scrollbar-thumb { background: #D1FAE5; border-radius: 4px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="min-h-screen font-sans antialiased p-8 bg-[#f3f4f6]">

  <!-- Header -->
  <header class="content-container mb-8">
    <div class="flex items-center gap-2 text-academic-muted text-sm mb-2">
      <a href="<?= base_url('/api-belajar') ?>" class="flex items-center gap-1 hover:text-academic-dark transition-colors">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M19 12H5M12 5l-7 7 7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        </svg>
        Kembali ke pilihan belajar
      </a>
    </div>
    <h1 class="text-3xl font-bold text-academic-dark mb-1">Translation Tool</h1>
    <p class="text-sm text-academic-muted">Terjemahkan teks dan pelajari kosakata dengan dukungan pengucapan.</p>
  </header>

  <main class="content-container grid grid-cols-12 gap-6">

    <!-- LEFT COLUMN -->
    <div class="col-span-12 lg:col-span-8 flex flex-col gap-6">

      <!-- Quick Language Pairs -->
      <section class="bg-white rounded-custom border border-academic-border p-5 shadow-sm">
        <h3 class="text-xs font-bold text-academic-muted uppercase tracking-wider mb-4">Quick Language Pairs</h3>
        <div class="flex gap-2 flex-wrap">
          <button class="lang-pill active" onclick="setLangPair('id','en',this)">🇮🇩 → 🇬🇧 ID–EN</button>
          <button class="lang-pill" onclick="setLangPair('en','id',this)">🇬🇧 → 🇮🇩 EN–ID</button>
          <button class="lang-pill" onclick="setLangPair('id','ja',this)">🇮🇩 → 🇯🇵 ID–JA</button>
          <button class="lang-pill" onclick="setLangPair('en','ja',this)">🇬🇧 → 🇯🇵 EN–JA</button>
          <button class="lang-pill" onclick="setLangPair('en','fr',this)">🇬🇧 → 🇫🇷 EN–FR</button>
          <button class="lang-pill" onclick="setLangPair('en','es',this)">🇬🇧 → 🇪🇸 EN–ES</button>
          <button class="lang-pill" onclick="setLangPair('en','zh',this)">🇬🇧 → 🇨🇳 EN–ZH</button>
          <button class="lang-pill" onclick="setLangPair('en','ar',this)">🇬🇧 → 🇸🇦 EN–AR</button>
        </div>
      </section>

      <!-- Main Translation Panel -->
      <section class="bg-white rounded-custom border border-academic-border overflow-hidden shadow-sm">

        <!-- Language bar inside panel header -->
        <div class="flex items-center gap-3 px-6 py-4 border-b border-academic-border bg-gray-50/50">
          <div class="lang-select-wrap">
            <select class="lang-select" id="sourceLang" onchange="onLangChange()">
              <option value="id">🇮🇩 Indonesian</option>
              <option value="en">🇬🇧 English</option>
              <option value="ja">🇯🇵 Japanese</option>
              <option value="ko">🇰🇷 Korean</option>
              <option value="fr">🇫🇷 French</option>
              <option value="de">🇩🇪 German</option>
              <option value="es">🇪🇸 Spanish</option>
              <option value="ar">🇸🇦 Arabic</option>
              <option value="zh">🇨🇳 Chinese</option>
            </select>
          </div>
          <button class="swap-btn" onclick="swapLanguages()" title="Tukar bahasa">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
              <path d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4"/>
            </svg>
          </button>
          <div class="lang-select-wrap">
            <select class="lang-select" id="targetLang" onchange="onLangChange()">
              <option value="en" selected>🇬🇧 English</option>
              <option value="id">🇮🇩 Indonesian</option>
              <option value="ja">🇯🇵 Japanese</option>
              <option value="ko">🇰🇷 Korean</option>
              <option value="fr">🇫🇷 French</option>
              <option value="de">🇩🇪 German</option>
              <option value="es">🇪🇸 Spanish</option>
              <option value="ar">🇸🇦 Arabic</option>
              <option value="zh">🇨🇳 Chinese</option>
            </select>
          </div>
        </div>

        <!-- Two text areas -->
        <div class="grid grid-cols-1 md:grid-cols-2">
          <!-- Source -->
          <div class="p-5 flex flex-col gap-2 border-b md:border-b-0 md:border-r border-academic-border">
            <div class="flex items-center justify-between">
              <span class="text-xs font-bold text-academic-muted uppercase tracking-wider">Source Text</span>
              <div class="flex items-center gap-2">
                <button class="clear-btn" onclick="clearSource()">Clear</button>
                <button class="speaker-btn" id="srcSpeaker" onclick="speakText('source')" title="Dengarkan teks asal">
                  <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/>
                  </svg>
                </button>
              </div>
            </div>
            <textarea
              class="trans-textarea"
              id="sourceText"
              placeholder="Ketik atau tempel teks di sini..."
              oninput="updateCharCount()"
            ></textarea>
            <div class="char-count"><span id="charCount">0</span> / 5000</div>
          </div>

          <!-- Target -->
          <div class="p-5 flex flex-col gap-2">
            <div class="flex items-center justify-between">
              <span class="text-xs font-bold text-academic-muted uppercase tracking-wider">Translation</span>
              <div class="flex items-center gap-2">
                <button class="copy-btn" id="copyBtn" onclick="copyResult()" title="Salin terjemahan">
                  <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                  </svg>
                </button>
                <button class="speaker-btn" id="tgtSpeaker" onclick="speakText('target')" title="Dengarkan hasil terjemahan">
                  <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/>
                  </svg>
                </button>
              </div>
            </div>
            <textarea
              class="trans-textarea result-area"
              id="targetText"
              placeholder="Terjemahan akan muncul di sini..."
              readonly
            ></textarea>
            <div class="char-count"><span id="resultCharCount">0</span> karakter</div>
          </div>
        </div>

        <!-- Translate button -->
        <div class="px-5 pb-5">
          <button class="translate-btn" id="translateBtn" onclick="translateText()">
            <svg width="18" height="18" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
              <path d="M5 8l6 6M4 14l6-6 2-3M2 5h12M7 2h1M22 22l-5-10-5 10M14 18h6"/>
            </svg>
            Translate
          </button>
        </div>
      </section>
    </div>

    <!-- RIGHT COLUMN -->
    <div class="col-span-12 lg:col-span-4 flex flex-col gap-6">

      <!-- Tips panel -->
      <section class="bg-white rounded-custom border border-academic-border p-5 shadow-sm">
        <h3 class="text-xs font-bold text-academic-muted uppercase tracking-wider mb-4">Tips Penggunaan</h3>
        <ul class="space-y-3">
          <li class="flex items-start gap-3 text-sm text-gray-600">
            <span class="mt-0.5 text-green-600 flex-shrink-0">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                <path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"/>
              </svg>
            </span>
            Gunakan kalimat lengkap untuk hasil yang lebih akurat.
          </li>
          <li class="flex items-start gap-3 text-sm text-gray-600">
            <span class="mt-0.5 text-green-600 flex-shrink-0">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                <path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"/>
              </svg>
            </span>
            Klik ikon speaker untuk mendengar pengucapan yang benar.
          </li>
          <li class="flex items-start gap-3 text-sm text-gray-600">
            <span class="mt-0.5 text-green-600 flex-shrink-0">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                <path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"/>
              </svg>
            </span>
            Gunakan tombol swap ⇅ untuk balik arah terjemahan sekaligus.
          </li>
          <li class="flex items-start gap-3 text-sm text-gray-600">
            <span class="mt-0.5 text-green-600 flex-shrink-0">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                <path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"/>
              </svg>
            </span>
            Hindari singkatan yang tidak umum untuk hasil terbaik.
          </li>
        </ul>
      </section>

      <!-- Supported Languages -->
      <section class="bg-white rounded-custom border border-academic-border p-5 shadow-sm">
        <h3 class="text-xs font-bold text-academic-muted uppercase tracking-wider mb-4">Bahasa yang Didukung</h3>
        <div class="grid grid-cols-2 gap-2">
          <div class="flex items-center gap-2 text-sm text-gray-600 py-1">
            <span>🇮🇩</span><span>Indonesian</span>
          </div>
          <div class="flex items-center gap-2 text-sm text-gray-600 py-1">
            <span>🇬🇧</span><span>English</span>
          </div>
          <div class="flex items-center gap-2 text-sm text-gray-600 py-1">
            <span>🇯🇵</span><span>Japanese</span>
          </div>
          <div class="flex items-center gap-2 text-sm text-gray-600 py-1">
            <span>🇰🇷</span><span>Korean</span>
          </div>
          <div class="flex items-center gap-2 text-sm text-gray-600 py-1">
            <span>🇫🇷</span><span>French</span>
          </div>
          <div class="flex items-center gap-2 text-sm text-gray-600 py-1">
            <span>🇩🇪</span><span>German</span>
          </div>
          <div class="flex items-center gap-2 text-sm text-gray-600 py-1">
            <span>🇪🇸</span><span>Spanish</span>
          </div>
          <div class="flex items-center gap-2 text-sm text-gray-600 py-1">
            <span>🇸🇦</span><span>Arabic</span>
          </div>
          <div class="flex items-center gap-2 text-sm text-gray-600 py-1">
            <span>🇨🇳</span><span>Chinese</span>
          </div>
        </div>
      </section>

      <!-- Translation History -->
      <section class="bg-white rounded-custom border border-academic-border p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-xs font-bold text-academic-muted uppercase tracking-wider">Riwayat Terjemahan</h3>
          <button onclick="clearHistory()" class="text-xs text-red-400 hover:text-red-600 font-medium transition-colors">Hapus</button>
        </div>
        <div id="historyList">
          <p class="text-sm text-gray-400 text-center py-4">Belum ada riwayat.</p>
        </div>
      </section>

    </div>
  </main>
</div>

<div class="status-toast" id="toast"></div>

<script>
let translationHistory = [];
let currentUtterance  = null;

/* ── char count ── */
function updateCharCount() {
  const txt = document.getElementById('sourceText').value;
  document.getElementById('charCount').textContent = txt.length;
}

/* ── result char count ── */
function updateResultCharCount() {
  const txt = document.getElementById('targetText').value;
  document.getElementById('resultCharCount').textContent = txt.length;
}

/* ── lang change ── */
function onLangChange() {
  document.getElementById('targetText').value = '';
  document.getElementById('targetText').classList.remove('has-result');
  updateResultCharCount();
}

/* ── clear source ── */
function clearSource() {
  document.getElementById('sourceText').value = '';
  document.getElementById('targetText').value = '';
  document.getElementById('targetText').classList.remove('has-result');
  updateCharCount();
  updateResultCharCount();
}

/* ── set lang pair from pills ── */
function setLangPair(src, tgt, btn) {
  document.getElementById('sourceLang').value = src;
  document.getElementById('targetLang').value = tgt;
  document.querySelectorAll('.lang-pill').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  onLangChange();
}

/* ── swap ── */
function swapLanguages() {
  const sl = document.getElementById('sourceLang');
  const tl = document.getElementById('targetLang');
  const srcTxt = document.getElementById('sourceText');
  const tgtTxt = document.getElementById('targetText');

  const tmpLang = sl.value; sl.value = tl.value; tl.value = tmpLang;
  const tmpText = srcTxt.value; srcTxt.value = tgtTxt.value; tgtTxt.value = tmpText;

  tgtTxt.classList.toggle('has-result', !!tgtTxt.value.trim());
  updateCharCount();
  updateResultCharCount();
}

/* ── translate ── */
async function translateText() {
  const text   = document.getElementById('sourceText').value.trim();
  const source = document.getElementById('sourceLang').value;
  const target = document.getElementById('targetLang').value;
  const tgtBox = document.getElementById('targetText');
  const btn    = document.getElementById('translateBtn');

  if (!text)           { showToast('Masukkan teks terlebih dahulu.'); return; }
  if (source === target) { showToast('Pilih bahasa yang berbeda.'); return; }
  if (text.length > 5000) { showToast('Teks terlalu panjang (maks 5000 karakter).'); return; }

  btn.disabled = true;
  btn.innerHTML = `<svg width="18" height="18" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg> Menerjemahkan...`;
  tgtBox.value = '';
  tgtBox.classList.remove('has-result');

  try {
    const url = `https://translate.googleapis.com/translate_a/single?client=gtx&sl=${source}&tl=${target}&dt=t&q=${encodeURIComponent(text)}`;
    const res  = await fetch(url);
    const data = await res.json();

    let result = '';
    if (data && data[0]) data[0].forEach(item => { if (item[0]) result += item[0]; });

    if (!result) {
      showToast('Terjemahan tidak ditemukan.');
    } else {
      tgtBox.value = result;
      tgtBox.classList.add('has-result');
      updateResultCharCount();
      addHistory(source, target, text, result);
    }
  } catch (e) {
    showToast('Gagal menerjemahkan. Periksa koneksi internet.');
  } finally {
    btn.disabled = false;
    btn.innerHTML = `<svg width="18" height="18" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 8l6 6M4 14l6-6 2-3M2 5h12M7 2h1M22 22l-5-10-5 10M14 18h6"/></svg> Translate`;
  }
}

/* ── copy result ── */
function copyResult() {
  const result = document.getElementById('targetText').value;
  if (!result) { showToast('Tidak ada teks untuk disalin.'); return; }
  navigator.clipboard.writeText(result).then(() => showToast('Terjemahan disalin!')).catch(() => showToast('Gagal menyalin.'));
}

/* ── speak ── */
function speakText(side) {
  const btnId  = side === 'source' ? 'srcSpeaker' : 'tgtSpeaker';
  const textId = side === 'source' ? 'sourceText' : 'targetText';
  const langId = side === 'source' ? 'sourceLang' : 'targetLang';

  const text = document.getElementById(textId).value.trim();
  const lang = document.getElementById(langId).value;
  const btn  = document.getElementById(btnId);

  if (!text) { showToast('Tidak ada teks untuk diputar.'); return; }
  if (!('speechSynthesis' in window)) { showToast('Browser tidak mendukung TTS.'); return; }

  if (currentUtterance) {
    window.speechSynthesis.cancel();
    document.querySelectorAll('.speaker-btn').forEach(b => b.classList.remove('speaking'));
    currentUtterance = null;
    return;
  }

  const langMap = { id:'id-ID', en:'en-US', ja:'ja-JP', ko:'ko-KR', fr:'fr-FR', de:'de-DE', es:'es-ES', ar:'ar-SA', zh:'zh-CN' };
  const utt = new SpeechSynthesisUtterance(text);
  utt.lang = langMap[lang] || lang;
  utt.rate = 0.95;
  currentUtterance = utt;
  btn.classList.add('speaking');

  utt.onend = utt.onerror = () => {
    btn.classList.remove('speaking');
    currentUtterance = null;
  };

  window.speechSynthesis.speak(utt);
}

/* ── history ── */
const LANG_NAMES = { id:'ID', en:'EN', ja:'JA', ko:'KO', fr:'FR', de:'DE', es:'ES', ar:'AR', zh:'ZH' };

function addHistory(src, tgt, text, result) {
  translationHistory.unshift({ src, tgt, text, result });
  if (translationHistory.length > 5) translationHistory.pop();
  renderHistory();
}

function renderHistory() {
  const list = document.getElementById('historyList');
  if (!translationHistory.length) {
    list.innerHTML = '<p class="text-sm text-gray-400 text-center py-4">Belum ada riwayat.</p>';
    return;
  }
  list.innerHTML = translationHistory.map((h, i) => `
    <div class="history-item mb-2" onclick="loadHistory(${i})">
      <div>
        <span class="h-langs">${LANG_NAMES[h.src] || h.src} → ${LANG_NAMES[h.tgt] || h.tgt}</span>
      </div>
      <div class="flex-1 min-w-0">
        <div class="h-text truncate">${escHtml(h.text.slice(0, 60))}${h.text.length > 60 ? '…' : ''}</div>
        <div class="h-result truncate">${escHtml(h.result.slice(0, 60))}${h.result.length > 60 ? '…' : ''}</div>
      </div>
    </div>
  `).join('');
}

function loadHistory(i) {
  const h = translationHistory[i];
  if (!h) return;
  document.getElementById('sourceLang').value = h.src;
  document.getElementById('targetLang').value = h.tgt;
  document.getElementById('sourceText').value  = h.text;
  document.getElementById('targetText').value  = h.result;
  document.getElementById('targetText').classList.add('has-result');
  updateCharCount();
  updateResultCharCount();
}

function clearHistory() {
  translationHistory = [];
  renderHistory();
}

function escHtml(s) {
  return String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[m]));
}

/* ── toast ── */
function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg; t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2800);
}

/* ── keyboard shortcut ── */
document.addEventListener('keydown', e => {
  if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') translateText();
});
</script>

<?= $this->endSection() ?>