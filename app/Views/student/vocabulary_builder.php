<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ══════════════════════════════════
   BASE
══════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; }

body {
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    background-color: #F4F6F4;
    color: #111827;
    min-height: 100vh;
}

/* ══════════════════════════════════
   LAYOUT
══════════════════════════════════ */
.vb-wrap {
    max-width: 1100px;
    margin: 0 auto;
    padding: 32px 24px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    min-height: 100vh;
}

/* ══════════════════════════════════
   HEADER
══════════════════════════════════ */
.vb-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 12px;
}

.vb-header .eyebrow {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 500;
    color: #6B7280;
    margin-bottom: 4px;
}

.vb-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #111827;
    letter-spacing: -0.4px;
    margin: 0 0 4px;
    line-height: 1.1;
}

.vb-header p {
    font-size: 14px;
    color: #9CA3AF;
    margin: 0;
}

.saved-pill {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 8px 16px;
    background: #fff;
    border: 1px solid #E5E7EB;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 500;
    color: #374151;
    box-shadow: 0 1px 3px rgba(0,0,0,.05);
    white-space: nowrap;
}

.saved-pill svg { color: #FBBF24; flex-shrink: 0; }

/* ══════════════════════════════════
   SEARCH ROW
══════════════════════════════════ */
.search-row {
    display: flex;
    gap: 10px;
    align-items: center;
}

.search-wrap {
    position: relative;
    flex: 1;
}

.search-wrap svg {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    width: 17px;
    height: 17px;
    color: #9CA3AF;
    pointer-events: none;
}

.search-wrap input {
    width: 100%;
    padding: 11px 14px 11px 42px;
    border-radius: 14px;
    border: 1px solid #E5E7EB;
    background: #fff;
    font-size: 14px;
    color: #111827;
    outline: none;
    font-family: inherit;
    transition: border-color .15s, box-shadow .15s;
    box-shadow: 0 1px 3px rgba(0,0,0,.04);
}

.search-wrap input:focus {
    border-color: #1B4332;
    box-shadow: 0 0 0 3px rgba(27,67,50,.1);
}

.search-wrap input::placeholder { color: #9CA3AF; }

.search-btn {
    padding: 11px 22px;
    background: #1B4332;
    color: #fff;
    border: none;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    white-space: nowrap;
    transition: opacity .15s, transform .12s;
    box-shadow: 0 1px 4px rgba(27,67,50,.25);
}

.search-btn:hover  { opacity: .88; }
.search-btn:active { transform: scale(.97); }

/* ══════════════════════════════════
   HISTORY BAR
══════════════════════════════════ */
.history-bar {
    display: none;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    padding: 10px 16px;
    background: #fff;
    border-radius: 14px;
    border: 1px solid #E5E7EB;
}

.history-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: #9CA3AF;
    white-space: nowrap;
}

.history-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    flex: 1;
}

.hchip {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    padding: 3px 10px;
    background: #F3F4F6;
    border: 1px solid #E5E7EB;
    border-radius: 999px;
    font-size: 12px;
    color: #374151;
    cursor: pointer;
    transition: all .12s;
    font-family: inherit;
    user-select: none;
}

.hchip:hover { background: #E8F5E9; color: #1B4332; border-color: #A7D7B7; }

.hchip .chip-del {
    font-size: 14px;
    line-height: 1;
    color: #9CA3AF;
    margin-left: 2px;
    transition: color .12s;
}

.hchip .chip-del:hover { color: #EF4444; }

.history-clear {
    font-size: 11px;
    color: #EF4444;
    background: none;
    border: none;
    cursor: pointer;
    font-family: inherit;
    font-weight: 500;
    white-space: nowrap;
}

.history-clear:hover { text-decoration: underline; }

/* ══════════════════════════════════
   DETAIL PANEL
══════════════════════════════════ */
.detail-panel {
    background: #fff;
    border-radius: 24px;
    border: 1px solid #E5E7EB;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    min-height: 440px;
    box-shadow: 0 1px 4px rgba(0,0,0,.04);
}

/* ── Empty state ── */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    flex: 1;
    padding: 52px 32px;
    text-align: center;
    gap: 8px;
}

.empty-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    background: #D1FAE5;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1B4332;
    margin-bottom: 8px;
}

.empty-state h3 {
    font-size: 18px;
    font-weight: 600;
    color: #111827;
    margin: 0;
}

.empty-state p {
    font-size: 14px;
    color: #9CA3AF;
    max-width: 300px;
    line-height: 1.6;
    margin: 0;
}

.example-pills {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 6px;
    margin-top: 6px;
}

.epill {
    padding: 5px 14px;
    background: #F3F4F6;
    border: 1px solid #E5E7EB;
    border-radius: 999px;
    font-size: 13px;
    color: #374151;
    cursor: pointer;
    transition: all .12s;
    font-family: inherit;
}

.epill:hover { background: #E8F5E9; color: #1B4332; border-color: #A7D7B7; }

/* ── State boxes (loading / error) ── */
.state-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    flex: 1;
    padding: 52px 32px;
    text-align: center;
    color: #6B7280;
    font-size: 14px;
    gap: 12px;
}

.state-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: #FEE2E2;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #DC2626;
    margin-bottom: 4px;
}

/* Loading dots */
.loading-dots {
    display: flex;
    gap: 6px;
    margin-bottom: 4px;
}

.loading-dots span {
    width: 8px;
    height: 8px;
    background: #1B4332;
    border-radius: 50%;
    animation: vb-bounce 1.4s infinite ease-in-out both;
}

.loading-dots span:nth-child(1) { animation-delay: -0.32s; }
.loading-dots span:nth-child(2) { animation-delay: -0.16s; }

@keyframes vb-bounce {
    0%, 80%, 100% { transform: scale(0); opacity: .4; }
    40%           { transform: scale(1); opacity: 1; }
}

/* ── Word card ── */
.word-card { display: flex; flex-direction: column; }
.word-card + .word-card { border-top: 6px solid #F4F6F4; }

.wcard-header {
    padding: 26px 32px 20px;
    border-bottom: 1px solid #F3F4F6;
    background: linear-gradient(135deg, #F0FDF4 0%, #fff 60%);
}

.wtitle-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 6px;
}

.wtitle-left { display: flex; align-items: center; gap: 10px; }

.wtitle-left h2 {
    font-size: 30px;
    font-weight: 700;
    color: #111827;
    letter-spacing: -0.4px;
    margin: 0;
}

.audio-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 33px;
    height: 33px;
    border-radius: 50%;
    background: #F3F4F6;
    border: 1px solid #E5E7EB;
    cursor: pointer;
    color: #6B7280;
    transition: all .15s;
    flex-shrink: 0;
}

.audio-btn:hover { background: #D1FAE5; color: #1B4332; border-color: #6EE7B7; }

.star-btn {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 26px;
    color: #D1D5DB;
    line-height: 1;
    transition: color .15s, transform .18s;
    padding: 2px;
}

.star-btn:hover  { color: #FBBF24; transform: scale(1.15); }
.star-btn.active { color: #FBBF24; }

.phonetic {
    font-size: 16px;
    color: #9CA3AF;
    margin-bottom: 10px;
    font-style: italic;
}

.pos-badge {
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 12px;
    border-radius: 999px;
    background: #D1FAE5;
    color: #065F46;
    text-transform: uppercase;
    letter-spacing: .6px;
}

/* ── Card body ── */
.wcard-body {
    padding: 22px 32px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    overflow-y: auto;
}

.wcard-body::-webkit-scrollbar { width: 4px; }
.wcard-body::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 4px; }

.section-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .7px;
    color: #9CA3AF;
    margin-bottom: 10px;
}

.trans-badge {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 10px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 999px;
    background: #EFF6FF;
    color: #1D4ED8;
    text-transform: none;
    letter-spacing: 0;
    margin-left: 4px;
}

/* Translated definition (Indonesian) */
.meaning-id {
    font-size: 15px;
    line-height: 1.75;
    color: #374151;
    padding: 13px 18px;
    background: #F9FAFB;
    border-radius: 12px;
    border-left: 3px solid #1B4332;
    margin-bottom: 6px;
}

/* Original English definition */
.meaning-en {
    font-size: 12px;
    color: #9CA3AF;
    line-height: 1.6;
    padding: 8px 13px;
    background: #F9FAFB;
    border-radius: 10px;
    border-left: 3px solid #E5E7EB;
    font-style: italic;
}

.meaning-block + .meaning-block { margin-top: 10px; }

/* Synonyms & Antonyms */
.syn-ant-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.syn-ant-block h4 {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: #9CA3AF;
    margin: 0 0 8px;
}

.tag-list { display: flex; flex-wrap: wrap; gap: 5px; }

.tag {
    font-size: 12px;
    font-weight: 500;
    padding: 4px 11px;
    border-radius: 999px;
    cursor: default;
    transition: transform .12s;
}

.tag:hover  { transform: scale(1.03); }
.tag-syn    { background: #D1FAE5; color: #065F46; }
.tag-ant    { background: #FEE2E2; color: #991B1B; }

/* Examples */
.examples h4 {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: #9CA3AF;
    margin: 0 0 10px;
}

.examples ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.examples ul li {
    font-size: 13px;
    color: #6B7280;
    line-height: 1.65;
    padding: 10px 14px;
    background: #F9FAFB;
    border-radius: 10px;
    font-style: italic;
    position: relative;
}

.examples ul li::before { content: '"'; color: #1B4332; font-weight: 700; font-style: normal; font-size: 16px; }
.examples ul li::after  { content: '"'; color: #1B4332; font-weight: 700; font-style: normal; font-size: 16px; }

/* ══════════════════════════════════
   RESPONSIVE
══════════════════════════════════ */
@media (max-width: 640px) {
    .vb-wrap       { padding: 20px 16px; }
    .wcard-header  { padding: 20px 20px 16px; }
    .wcard-body    { padding: 18px 20px; }
    .wtitle-left h2 { font-size: 24px; }
    .syn-ant-grid  { grid-template-columns: 1fr; }
    .search-btn    { padding: 11px 16px; }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="vb-wrap">

    <!-- ══ HEADER ══ -->
    <header class="vb-header">
        <div>
            <div class="eyebrow">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                </svg>
                Learning
            </div>
            <h1>Vocabulary Builder</h1>
            <p>Master 500+ essential TOEFL vocabulary words</p>
        </div>
        <div class="saved-pill">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
            <span id="favCount">0</span> words saved
        </div>
    </header>

    <!-- ══ SEARCH ROW ══ -->
    <div class="search-row">
        <div class="search-wrap">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
            </svg>
            <input id="vocabInput" type="text" placeholder="Cari atau ketik kata baru..." autocomplete="off"/>
        </div>
        <button class="search-btn" onclick="doSearch()">Cari</button>
    </div>

    <!-- ══ HISTORY BAR ══ -->
    <div class="history-bar" id="historyBar">
        <span class="history-label">
            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:inline;vertical-align:-1px;margin-right:3px">
                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
            </svg>
            Riwayat
        </span>
        <div class="history-chips" id="historyChips"></div>
        <button class="history-clear" onclick="clearHistory()">Hapus semua</button>
    </div>

    <!-- ══ DETAIL PANEL ══ -->
    <section class="detail-panel" id="detailPanel">
        <div class="empty-state" id="emptyState">
            <div class="empty-icon">
                <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                </svg>
            </div>
            <h3>Cari kata untuk melihat definisi</h3>
        </div>
    </section>

</div><!-- end .vb-wrap -->

<!-- ══════════════════════════════════
     JAVASCRIPT
══════════════════════════════════ -->
<script>
/* ══════════════════════
   STATE
══════════════════════ */
const MAX_HISTORY = 10;

let history_  = (() => {
    try { return JSON.parse(localStorage.getItem('vb_history') || '[]'); }
    catch { return []; }
})();

let favorites = (() => {
    try { return (JSON.parse(localStorage.getItem('vb_favorites') || '[]') || []).map(f => String(f).toLowerCase()); }
    catch { return []; }
})();

/* ══════════════════════
   INIT
══════════════════════ */
(function init() {
    const input = document.getElementById('vocabInput');
    if (input) {
        input.addEventListener('keydown', e => { if (e.key === 'Enter') doSearch(); });
    }
    updateFavCount();
    renderHistory();
})();

/* ══════════════════════
   SEARCH & FETCH
══════════════════════ */
async function doSearch(wordOverride) {
    const word = (wordOverride || document.getElementById('vocabInput').value).trim().toLowerCase();
    if (!word) return;

    document.getElementById('vocabInput').value = word;
    addToHistory(word);
    setLoading(`Mencari <em>${escHtml(word)}</em>…`);

    try {
        const res  = await fetch(`https://api.dictionaryapi.dev/api/v2/entries/en/${encodeURIComponent(word)}`);
        const data = await res.json();

        if (!Array.isArray(data) || !data.length) {
            setError(`Kata <strong>${escHtml(word)}</strong> tidak ditemukan.`);
            return;
        }

        /* Collect only definition strings (no examples) for translation */
        const rawDefs = [];
        data.slice(0, 4).forEach(entry => {
            (entry.meanings || []).forEach(m => {
                (m.definitions || []).slice(0, 2).forEach(d => {
                    if (d.definition) rawDefs.push(d.definition);
                });
            });
        });

        setLoading('Menerjemahkan definisi…');
        const translations = await translateToID(rawDefs);
        renderResults(data, rawDefs, translations);

    } catch (e) {
        console.error(e);
        setError('Gagal terhubung ke API. Periksa koneksi internet Anda.');
    }
}

/* ══════════════════════
   TRANSLATE (definitions only)
══════════════════════ */
async function translateToID(texts) {
    if (!texts.length) return {};
    const out = {};
    for (let i = 0; i < texts.length; i++) {
        try {
            const url  = `https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=id&dt=t&q=${encodeURIComponent(texts[i])}`;
            const res  = await fetch(url);
            const data = await res.json();
            let t = '';
            if (data && data[0]) data[0].forEach(item => { if (item[0]) t += item[0]; });
            out[i] = t || texts[i];
        } catch {
            out[i] = texts[i];
        }
    }
    return out;
}

/* ══════════════════════
   RENDER RESULTS
══════════════════════ */
function renderResults(entries, rawDefs, translations) {
    let defIdx = 0;
    const cards = [];
    entries.slice(0, 3).forEach(entry => {
        const [html, next] = buildCard(entry, rawDefs, translations, defIdx);
        cards.push(html);
        defIdx = next;
    });
    document.getElementById('detailPanel').innerHTML = cards.join('');
    updateFavCount();
}

function buildCard(entry, rawDefs, translations, defIdx) {
    const word     = entry.word || '';
    const phonetic = entry.phonetic || (entry.phonetics || []).find(p => p.text)?.text || '';
    const audio    = (entry.phonetics || []).find(p => p.audio)?.audio || '';
    const isFav    = favorites.includes(word.toLowerCase());
    const firstPos = (entry.meanings || [])[0]?.partOfSpeech || '';

    const meanings    = [];
    const allSyns     = new Set();
    const allAnts     = new Set();
    const allExamples = [];

    (entry.meanings || []).forEach(m => {
        (m.definitions || []).slice(0, 2).forEach(d => {
            if (d.definition) {
                meanings.push({
                    en: d.definition,
                    id: translations[defIdx] || d.definition
                });
                defIdx++;
            }
            (d.synonyms || []).forEach(s => allSyns.add(s));
            (d.antonyms || []).forEach(a => allAnts.add(a));
            if (d.example) allExamples.push(d.example);
        });
        (m.synonyms || []).forEach(s => allSyns.add(s));
        (m.antonyms || []).forEach(a => allAnts.add(a));
    });

    const hasTrans = Object.keys(translations).length > 0;

    /* Audio button */
    const audioBtn = audio
        ? `<button class="audio-btn" onclick="playAudio('${escHtml(audio)}')" title="Dengarkan pengucapan">
               <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
                   <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3A4.5 4.5 0 0014 7.97v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
               </svg>
           </button>`
        : '';

    /* Translation badge */
    const transBadge = hasTrans
        ? `<span class="trans-badge">
               <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:-1px">
                   <path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="M22 22l-5-10-5 10"/><path d="M14 18h6"/>
               </svg>
               Diterjemahkan
           </span>`
        : '';

    /* Meanings HTML — Indonesian translation + English original */
    const meaningsHtml = meanings.slice(0, 2).map(m => `
        <div class="meaning-block">
            <div class="meaning-id">${escHtml(m.id)}</div>
            ${hasTrans ? `<div class="meaning-en">${escHtml(m.en)}</div>` : ''}
        </div>`).join('') || '<div class="meaning-id">Definisi tidak tersedia.</div>';

    /* Synonym / antonym tags */
    const synTags = [...allSyns].slice(0, 6).map(s => `<span class="tag tag-syn">${escHtml(cap(s))}</span>`).join('');
    const antTags = [...allAnts].slice(0, 4).map(a => `<span class="tag tag-ant">${escHtml(cap(a))}</span>`).join('');

    /* Example sentences (kept in English, not translated) */
    const exItems = allExamples.slice(0, 2).map(e => `<li>${escHtml(e)}</li>`).join('');

    const html = `
    <div class="word-card">
        <div class="wcard-header">
            <div class="wtitle-row">
                <div class="wtitle-left">
                    <h2>${escHtml(cap(word))}</h2>
                    ${audioBtn}
                </div>
                <button class="star-btn ${isFav ? 'active' : ''}"
                        id="star-${escHtml(word.toLowerCase())}"
                        onclick="toggleFav('${escHtml(word.toLowerCase())}')"
                        title="${isFav ? 'Hapus dari simpanan' : 'Simpan kata'}">
                    ${isFav ? '★' : '☆'}
                </button>
            </div>
            ${phonetic ? `<div class="phonetic">${escHtml(phonetic)}</div>` : ''}
            ${firstPos ? `<span class="pos-badge">${escHtml(firstPos)}</span>` : ''}
        </div>

        <div class="wcard-body">

            <!-- Meanings -->
            <div>
                <div class="section-label">
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/>
                    </svg>
                    Arti ${transBadge}
                </div>
                ${meaningsHtml}
            </div>

            <!-- Synonyms & Antonyms -->
            ${(synTags || antTags) ? `
            <div>
                <div class="section-label">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                    </svg>
                    Sinonim &amp; Antonim
                </div>
                <div class="syn-ant-grid">
                    ${synTags ? `<div class="syn-ant-block">
                        <h4>Sinonim</h4>
                        <div class="tag-list">${synTags}</div>
                    </div>` : '<div></div>'}
                    ${antTags ? `<div class="syn-ant-block">
                        <h4>Antonim</h4>
                        <div class="tag-list">${antTags}</div>
                    </div>` : ''}
                </div>
            </div>` : ''}

            <!-- Example sentences (English only, not translated) -->
            ${exItems ? `
            <div class="examples">
                <h4>Contoh Kalimat</h4>
                <ul>${exItems}</ul>
            </div>` : ''}

        </div>
    </div>`;

    return [html, defIdx];
}

/* ══════════════════════
   AUDIO
══════════════════════ */
function playAudio(url) {
    if (!url) return;
    new Audio(url.startsWith('//') ? 'https:' + url : url).play();
}

/* ══════════════════════
   FAVORITES
══════════════════════ */
function toggleFav(word) {
    const w   = String(word).toLowerCase();
    const idx = favorites.indexOf(w);
    if (idx === -1) favorites.push(w);
    else            favorites.splice(idx, 1);
    localStorage.setItem('vb_favorites', JSON.stringify(favorites));
    updateFavCount();
    syncStarBtn(w);
}

function syncStarBtn(w) {
    const active = favorites.includes(w);
    const btn    = document.getElementById('star-' + w);
    if (btn) {
        btn.classList.toggle('active', active);
        btn.textContent = active ? '★' : '☆';
        btn.title       = active ? 'Hapus dari simpanan' : 'Simpan kata';
    }
}

function updateFavCount() {
    const el = document.getElementById('favCount');
    if (el) el.textContent = favorites.length;
}

/* ══════════════════════
   HISTORY
══════════════════════ */
function addToHistory(word) {
    history_ = history_.filter(w => w !== word);
    history_.unshift(word);
    if (history_.length > MAX_HISTORY) history_ = history_.slice(0, MAX_HISTORY);
    localStorage.setItem('vb_history', JSON.stringify(history_));
    renderHistory();
}

function renderHistory() {
    const bar   = document.getElementById('historyBar');
    const chips = document.getElementById('historyChips');
    if (!history_.length) { if (bar) bar.style.display = 'none'; return; }
    if (bar) bar.style.display = 'flex';
    if (chips) chips.innerHTML = history_.map(w => `
        <span class="hchip">
            <span onclick="doSearch('${escHtml(w)}')">${escHtml(cap(w))}</span>
            <span class="chip-del" onclick="removeHistory('${escHtml(w)}')" title="Hapus">×</span>
        </span>`).join('');
}

function removeHistory(word) {
    history_ = history_.filter(w => w !== word);
    localStorage.setItem('vb_history', JSON.stringify(history_));
    renderHistory();
}

function clearHistory() {
    if (!history_.length) return;
    if (!confirm('Hapus semua riwayat pencarian?')) return;
    history_ = [];
    localStorage.setItem('vb_history', JSON.stringify(history_));
    renderHistory();
}

/* ══════════════════════
   STATE HELPERS
══════════════════════ */
function setLoading(msg) {
    document.getElementById('detailPanel').innerHTML = `
        <div class="state-box">
            <div class="loading-dots"><span></span><span></span><span></span></div>
            <div style="color:#6B7280;font-size:14px;margin-top:4px">${msg}</div>
        </div>`;
}

function setError(msg) {
    document.getElementById('detailPanel').innerHTML = `
        <div class="state-box">
            <div class="state-icon">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>
            <div style="font-size:14px;color:#374151">${msg}</div>
        </div>`;
}

/* ══════════════════════
   UTILS
══════════════════════ */
function cap(s) {
    return String(s).charAt(0).toUpperCase() + String(s).slice(1);
}

function escHtml(s) {
    return String(s).replace(/[&<>"']/g, m => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));
}
</script>

<?= $this->endSection() ?>