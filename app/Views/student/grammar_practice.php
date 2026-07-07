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
<style data-purpose="custom-styling">
  body { background-color: #f3f4f6; color: #1a1a1a; }
  textarea::-webkit-scrollbar { width: 8px; }
  textarea::-webkit-scrollbar-track { background: transparent; }
  textarea::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 4px; }
  .content-container { max-width: 1100px; margin: 0 auto; }

  .error-summary {
    background: #FDF6E7; border: 1px solid #E8D5A3; border-radius: 14px;
    padding: 16px 18px; display: flex; justify-content: space-between;
    align-items: center; margin-bottom: 18px;
  }
  .err-count { font-size: 16px; font-weight: 700; color: #92600A; }
  .err-label { font-size: 13px; color: #B07E2A; }

  .error-card {
    border: 1px solid #E6EFE8; border-radius: 16px; padding: 16px;
    background: white; margin-bottom: 14px; transition: .2s;
  }
  .error-card:hover { box-shadow: 0 6px 18px rgba(27,67,50,.08); }
  .error-card.applied {
    opacity: 0.5; border-color: #A8D5B5;
    background: #F7FBF8;
  }

  .error-num {
    width: 28px; height: 28px; background: #2D6A4F; border-radius: 50%;
    color: white; display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; flex-shrink: 0;
  }
  .error-card.applied .error-num { background: #A8D5B5; }
  .error-card-header { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 4px; }
  .error-msg { font-size: 14px; font-weight: 600; color: #374151; line-height: 1.4; }

  .error-context {
    background: #F7FBF8; border: 1px solid #D6E9DD; border-radius: 10px;
    padding: 10px 12px; margin: 12px 0; font-size: 13px; color: #374151;
  }
  .error-context mark {
    background: #FEE2E2; color: #991B1B; border-radius: 4px; padding: 1px 3px;
  }
  .error-card.applied .error-context mark {
    background: #D1FAE5; color: #065F46; text-decoration: none;
  }

  /* AI badge on suggestion chips */
  .ai-chip-badge {
    display: inline-flex; align-items: center; gap: 4px;
    background: linear-gradient(135deg, #E9F3ED, #D4ECD9);
    border: 1px solid #A8D5B5; color: #1B4332;
    border-radius: 999px; padding: 6px 12px; font-size: 13px; font-weight: 600;
    cursor: pointer; transition: .15s;
  }
  .ai-chip-badge:hover { background: #C8E6CE; }
  .ai-chip-badge .ai-star {
    font-size: 11px; color: #2D6A4F;
  }

  .suggestion-chip {
    background: #E9F3ED; border: 1px solid #A8D5B5; color: #1B4332;
    border-radius: 999px; padding: 6px 12px; font-size: 13px; font-weight: 600;
    cursor: pointer; transition: .15s; display: inline-block;
  }
  .suggestion-chip:hover { background: #D4ECD9; }
  .suggestion-chip:disabled,
  .suggestion-chip[disabled] {
    opacity: 0.4; cursor: not-allowed; pointer-events: none;
  }
  .suggestion-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .suggestion-label { font-size: 12px; color: #6B7280; font-weight: 500; }

  .applied-badge {
    font-size: 11px; font-weight: 600; color: #065F46;
    background: #D1FAE5; border-radius: 999px;
    padding: 3px 10px; display: inline-flex; align-items: center; gap: 4px;
  }

  /* AI explanation tooltip */
  .ai-explanation {
    font-size: 12px; color: #374151; background: #F0FAF4;
    border-left: 3px solid #2D6A4F; border-radius: 0 8px 8px 0;
    padding: 8px 10px; margin: 8px 0; line-height: 1.5;
  }
  .ai-loading {
    display: flex; align-items: center; gap: 6px;
    font-size: 12px; color: #6B7280; padding: 6px 0;
  }
  .ai-dot {
    width: 6px; height: 6px; background: #2D6A4F; border-radius: 50%;
    animation: dotBounce 1.2s infinite;
  }
  .ai-dot:nth-child(2) { animation-delay: .2s; }
  .ai-dot:nth-child(3) { animation-delay: .4s; }
  @keyframes dotBounce {
    0%,80%,100% { transform: scale(.7); opacity:.4 }
    40% { transform: scale(1.1); opacity:1 }
  }

  .result-empty {
    min-height: 280px; display: flex; flex-direction: column;
    justify-content: center; align-items: center;
    text-align: center; color: #6B7280; gap: 12px;
  }

  /* ── Suggested Corrections panel ── */
  #suggestedPanel {
    background: white; border: 1px solid #E6EFE8;
    border-radius: 16px; overflow: hidden;
  }
  .suggested-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 18px; background: #F0FAF4; border-bottom: 1px solid #D6E9DD;
  }
  .suggested-title {
    display: flex; align-items: center; gap: 8px;
    font-size: 14px; font-weight: 700; color: #1B4332;
  }
  .suggested-title svg { width: 18px; height: 18px; }

  /* AI badge in panel header */
  .ai-powered-badge {
    font-size: 11px; font-weight: 600; color: #065F46;
    background: #D1FAE5; border-radius: 999px;
    padding: 3px 8px; display: inline-flex; align-items: center; gap: 3px;
  }

  .suggested-body { padding: 14px 18px; min-height: 80px; }

  .sug-item {
    display: flex; align-items: center; gap: 12px;
    padding: 10px 0; border-bottom: 1px solid #F0F4F1;
    transition: .2s;
  }
  .sug-item:last-child { border-bottom: none; }
  .sug-item.applied { opacity: 0.45; }

  .sug-num {
    width: 24px; height: 24px; background: #E9F3ED; border-radius: 50%;
    color: #1B4332; display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700; flex-shrink: 0;
  }
  .sug-item.applied .sug-num { background: #D1FAE5; color: #065F46; }
  .sug-content { flex: 1; min-width: 0; }
  .sug-original {
    font-size: 12px; color: #9CA3AF; text-decoration: line-through;
    margin-bottom: 3px;
  }
  .sug-replacement {
    font-size: 14px; font-weight: 600; color: #1B4332;
    display: flex; align-items: center; gap: 6px;
  }
  .sug-replacement svg { width: 13px; height: 13px; color: #6B7280; flex-shrink: 0; }
  .sug-ai-note {
    font-size: 11px; color: #6B7280; margin-top: 3px; font-style: italic;
  }
  .sug-apply-btn {
    background: white; border: 1px solid #A8D5B5; color: #1B4332;
    border-radius: 8px; padding: 5px 12px; font-size: 12px; font-weight: 600;
    cursor: pointer; transition: .15s; white-space: nowrap;
  }
  .sug-apply-btn:hover { background: #E9F3ED; }
  .sug-apply-btn:disabled {
    background: #D1FAE5; border-color: #6EE7B7; color: #065F46;
    cursor: default;
  }

  .sug-no-replacement {
    font-size: 13px; color: #9CA3AF; font-style: italic; padding: 4px 0;
  }

  .skeleton {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%; animation: shimmer 1.4s infinite;
    border-radius: 8px; height: 16px; margin-bottom: 10px;
  }
  @keyframes shimmer { 0%{ background-position:200% 0 } 100%{ background-position:-200% 0 } }

  /* AI analyzing overlay in suggestion panel */
  .ai-analyzing {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 10px; padding: 24px 0; color: #6B7280;
  }
  .ai-analyzing p { font-size: 13px; }
  .ai-dots-row { display: flex; gap: 6px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="min-h-screen font-sans antialiased p-8 bg-[#f3f4f6]">
  <header class="content-container mb-8">
    <div class="flex items-center gap-2 text-academic-muted text-sm mb-2">
      <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
      </svg>
      <span>Learning</span>
    </div>
    <h1 class="text-3xl font-bold text-academic-dark mb-2">Grammar Checker</h1>
  </header>

  <main class="content-container grid grid-cols-12 gap-6">

    <!-- LEFT COLUMN -->
    <div class="col-span-12 lg:col-span-7 flex flex-col gap-6">

      <!-- Sample texts -->
      <section class="bg-white rounded-custom border border-academic-border p-5 shadow-sm">
        <h3 class="text-xs font-bold text-academic-muted uppercase tracking-wider mb-4">Try a Sample Text</h3>
        <div class="flex gap-3 flex-wrap">
          <button type="button" class="sample-text-btn px-5 py-2 bg-white border border-academic-border rounded-full text-sm font-medium hover:bg-gray-50 transition-colors"
            data-sample="She have been study English since three years, and she still make many mistakes on the articles.">Sample 1</button>
          <button type="button" class="sample-text-btn px-5 py-2 bg-white border border-academic-border rounded-full text-sm font-medium hover:bg-gray-50 transition-colors"
            data-sample="The students was excited about they're new teacher who teached them a lot of informations.">Sample 2</button>
          <button type="button" class="sample-text-btn px-5 py-2 bg-white border border-academic-border rounded-full text-sm font-medium hover:bg-gray-50 transition-colors"
            data-sample="The professor explained the difference between practical experience and theoretical knowledge during the lecture.">Sample 3 (no errors)</button>
        </div>
      </section>

      <!-- Textarea -->
      <section class="flex-grow flex flex-col bg-white rounded-custom border border-academic-border overflow-hidden shadow-sm">
        <div class="flex justify-between items-center px-6 py-4 border-b border-academic-border bg-gray-50/50">
          <span class="text-sm font-semibold text-gray-700">Your Text</span>
          <span class="text-sm text-academic-muted" id="word-count">0 words</span>
        </div>
        <textarea
          id="grammar-input"
          class="flex-grow w-full p-6 text-base border-none focus:ring-0 resize-none min-h-[300px] placeholder:text-gray-400"
          placeholder="Paste or type your English text here for TOEFL grammar analysis..."
        ></textarea>
      </section>

      <button id="grammar-submit-btn" class="w-full bg-academic-accent text-white py-4 rounded-xl font-bold text-lg hover:opacity-90 transition-opacity flex items-center justify-center gap-2 shadow-md">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        </svg>
        Check Grammar
      </button>
    </div>

    <!-- RIGHT COLUMN -->
    <div class="col-span-12 lg:col-span-5 flex flex-col gap-6">

      <!-- Error cards panel -->
      <section id="grammarResult" class="bg-white rounded-custom border border-academic-border p-8 shadow-sm min-h-[280px]">
        <div class="result-empty">
          <svg width="52" height="52" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path d="M12 3c-1.2 5.4-5 7-9 7 0 5.4 3.4 9.8 9 11 5.6-1.2 9-5.6 9-11-4 0-7.8-1.6-9-7z"/>
            <path d="M12 8v4M12 16h.01" stroke-linecap="round"/>
          </svg>
          <p>Paste your text and click <strong>Check Grammar</strong> to start.</p>
        </div>
      </section>

      <!-- Suggested Corrections panel -->
      <div id="suggestedPanel" style="display:none;">
        <div class="suggested-header">
          <div class="suggested-title">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Suggested Corrections
          </div>
          <span class="ai-powered-badge">✨ AI-powered</span>
        </div>
        <div class="suggested-body" id="suggestedBody"></div>
      </div>

      <!-- TOEFL tips -->
      <section class="bg-white rounded-custom border border-academic-border p-8 shadow-sm">
        <h3 class="text-xs font-bold text-academic-muted uppercase tracking-wider mb-6">Common TOEFL Errors</h3>
        <ul class="space-y-4">
          <li class="flex items-start gap-3 text-academic-dark">
            <span class="mt-1 text-orange-400"><svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" fill-rule="evenodd"/></svg></span>
            <span class="text-sm font-medium">Non-count nouns with plural verbs</span>
          </li>
          <li class="flex items-start gap-3 text-academic-dark">
            <span class="mt-1 text-orange-400"><svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" fill-rule="evenodd"/></svg></span>
            <span class="text-sm font-medium">Wrong article (a/an/the/Ø)</span>
          </li>
          <li class="flex items-start gap-3 text-academic-dark">
            <span class="mt-1 text-orange-400"><svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" fill-rule="evenodd"/></svg></span>
            <span class="text-sm font-medium">Subject-verb agreement</span>
          </li>
          <li class="flex items-start gap-3 text-academic-dark">
            <span class="mt-1 text-orange-400"><svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" fill-rule="evenodd"/></svg></span>
            <span class="text-sm font-medium">Parallel structure violations</span>
          </li>
          <li class="flex items-start gap-3 text-academic-dark">
            <span class="mt-1 text-orange-400"><svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" fill-rule="evenodd"/></svg></span>
            <span class="text-sm font-medium">Redundant expressions</span>
          </li>
        </ul>
      </section>

    </div>
  </main>
</div>

<script data-purpose="grammar-api">
  const textarea       = document.getElementById('grammar-input');
  const wordCount      = document.getElementById('word-count');
  const submitBtn      = document.getElementById('grammar-submit-btn');
  const resultPane     = document.getElementById('grammarResult');
  const suggestedPanel = document.getElementById('suggestedPanel');
  const suggestedBody  = document.getElementById('suggestedBody');

  let currentMatches = [];
  // aiCorrections: array parallel to currentMatches
  // each entry: { contextualReplacement: string|null, explanation: string }
  let aiCorrections  = [];

  /* ── word count ── */
  function updateCount() {
    const t = textarea.value.trim();
    wordCount.innerText = (t ? t.split(/\s+/).length : 0) + ' words';
  }
  textarea.addEventListener('input', updateCount);

  /* ── sample buttons ── */
  document.querySelectorAll('.sample-text-btn').forEach(btn => {
    btn.addEventListener('click', () => { textarea.value = btn.dataset.sample; updateCount(); });
  });

  /* ── helpers ── */
  function escHtml(s) {
    return String(s).replace(/[&<>"']/g, m =>
      ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[m]));
  }
  function escJs(s) {
    return String(s).replace(/\\/g,'\\\\').replace(/'/g,"\\'");
  }

  /* ── Call Claude API for contextual corrections ── */
  async function getAICorrections(text, matches) {
    if (!matches.length) return [];

    // Build a structured list of errors to send to Claude
    const errorList = matches.map((m, i) => {
      const wrongWord = text.slice(m.offset, m.offset + m.length);
      const ctxStart  = Math.max(0, m.offset - 40);
      const ctxEnd    = Math.min(text.length, m.offset + m.length + 40);
      const context   = text.slice(ctxStart, ctxEnd);
      const ltSuggestions = (m.replacements || []).slice(0, 3).map(r => r.value).join(', ');
      return `${i + 1}. Wrong word/phrase: "${wrongWord}" | Context: "...${context}..." | LT suggestions: [${ltSuggestions || 'none'}] | Error type: ${m.message}`;
    }).join('\n');

    const prompt = `You are an expert English grammar teacher. I have a student's text with grammar errors detected by LanguageTool. Your job is to provide the MOST CONTEXTUALLY APPROPRIATE correction for each error — considering the full meaning and intent of the sentence, not just what looks like the closest dictionary word.

FULL STUDENT TEXT:
"${text}"

DETECTED ERRORS (with LanguageTool's suggestions which may be wrong/out-of-context):
${errorList}

CRITICAL RULES:
- For each error, provide the single BEST correction that fits the context and the writer's clear intent.
- Example: if someone writes "helo myname is kia", "helo" → "Hello", "myname" → "my name", "kia" → "Kia" (it's clearly a name, not "KIA" the car brand).
- Consider names, informal phrasing, and intent. Don't over-correct stylistic choices.
- If an error has no clear fix or the context is ambiguous, set replacement to null.
- For each correction, give a SHORT (max 10 words) plain-English explanation of WHY.

Respond ONLY with a valid JSON array (no markdown, no backticks), with exactly ${matches.length} objects in this format:
[
  {"replacement": "corrected word or phrase", "explanation": "why this fix"},
  {"replacement": null, "explanation": "no clear fix"}
]`;

    try {
      const res = await fetch('https://api.anthropic.com/v1/messages', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          model: 'claude-sonnet-4-6',
          max_tokens: 1000,
          messages: [{ role: 'user', content: prompt }]
        })
      });
      const data = await res.json();
      const raw  = (data.content || []).map(b => b.text || '').join('');
      // Strip possible markdown fences
      const clean = raw.replace(/```json|```/g, '').trim();
      const parsed = JSON.parse(clean);
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      console.error('Claude API error:', e);
      return [];
    }
  }

  /* ── apply a suggestion by match index ── */
  window.applySuggestion = function(matchIdx, replacementValue) {
    const m = currentMatches[matchIdx];
    if (!m || m._applied) return;

    const text       = textarea.value;
    const liveOffset = m._offset;
    const liveLength = m._length;

    textarea.value =
      text.slice(0, liveOffset) +
      replacementValue +
      text.slice(liveOffset + liveLength);
    updateCount();

    const lengthDelta = replacementValue.length - liveLength;
    m._applied     = true;
    m._replacement = replacementValue;

    currentMatches.forEach((other, idx) => {
      if (idx !== matchIdx && !other._applied && other._offset > liveOffset) {
        other._offset += lengthDelta;
      }
    });

    refreshErrorCards();
    refreshSuggestions();
  };

  /* ── rebuild error cards ── */
  function refreshErrorCards() {
    const text = textarea.value;

    let html = `
      <div class="error-summary">
        <span class="err-count">${currentMatches.length} issue${currentMatches.length !== 1 ? 's' : ''}</span>
        <span class="err-label">found in your text</span>
      </div>`;

    currentMatches.slice(0, 6).forEach((m, i) => {
      const isApplied = m._applied;
      const ai        = aiCorrections[i];

      // Context snippet
      let contextHtml = '';
      if (isApplied && m._replacement !== undefined) {
        const repOff   = m._offset;
        const repLen   = m._replacement.length;
        const ctxStart = Math.max(0, repOff - 25);
        const ctxEnd   = Math.min(text.length, repOff + repLen + 25);
        contextHtml = `…${escHtml(text.slice(ctxStart, repOff))}<mark>${escHtml(text.slice(repOff, repOff + repLen)) || '(empty)'}</mark>${escHtml(text.slice(repOff + repLen, ctxEnd))}…`;
      } else {
        const ctxStart = Math.max(0, m._offset - 25);
        const ctxEnd   = Math.min(text.length, m._offset + m._length + 25);
        contextHtml = `…${escHtml(text.slice(ctxStart, m._offset))}<mark>${escHtml(text.slice(m._offset, m._offset + m._length)) || '(empty)'}</mark>${escHtml(text.slice(m._offset + m._length, ctxEnd))}…`;
      }

      // AI explanation block
      let aiBlock = '';
      if (ai && ai.explanation && !isApplied) {
        aiBlock = `<div class="ai-explanation">✨ ${escHtml(ai.explanation)}</div>`;
      }

      // Chips: AI suggestion first, then LT suggestions
      let chips = '';
      if (isApplied) {
        chips = `<span class="applied-badge">✓ Applied</span>`;
      } else {
        // AI contextual suggestion (top priority, styled differently)
        if (ai && ai.replacement) {
          chips += `<span class="ai-chip-badge" onclick="applySuggestion(${i},'${escJs(ai.replacement)}')"><span class="ai-star">✨</span>${escHtml(ai.replacement)}</span>`;
        }
        // LT suggestions (fallback, up to 2)
        const ltSugs = (m.replacements || []).slice(0, 2).filter(s => !ai || s.value !== ai.replacement);
        ltSugs.forEach(s => {
          chips += `<span class="suggestion-chip" onclick="applySuggestion(${i},'${escJs(s.value)}')">${escHtml(s.value)}</span>`;
        });
      }

      html += `
        <div class="error-card${isApplied ? ' applied' : ''}">
          <div class="error-card-header">
            <div class="error-num">${isApplied ? '✓' : i + 1}</div>
            <div class="error-msg">${escHtml(m.message)}</div>
          </div>
          <div class="error-context">${contextHtml}</div>
          ${aiBlock}
          ${chips ? `<div class="suggestion-row"><span class="suggestion-label">${isApplied ? '' : 'Fix:'}</span>${chips}</div>` : ''}
        </div>`;
    });

    if (currentMatches.length > 6) {
      html += `<p style="font-size:13px;color:#6B7280;text-align:center;margin-top:8px;">+ ${currentMatches.length - 6} more issue(s) not shown</p>`;
    }
    resultPane.innerHTML = html;
  }

  /* ── rebuild suggested corrections panel ── */
  function refreshSuggestions() {
    suggestedPanel.style.display = 'block';

    if (!currentMatches.length) {
      suggestedBody.innerHTML = `
        <div class="result-empty" style="min-height:100px;">
          <div style="font-size:28px;">✅</div>
          <p style="font-size:13px;">No corrections needed.</p>
        </div>`;
      return;
    }

    let html = '';
    currentMatches.slice(0, 6).forEach((m, i) => {
      const ai        = aiCorrections[i];
      const isApplied = m._applied;
      const original  = m._originalText || '(empty)';

      // Prefer AI suggestion over LT's first suggestion
      const bestReplacement = (ai && ai.replacement) ? ai.replacement : ((m.replacements || [])[0] ? m.replacements[0].value : null);
      const aiNote          = (ai && ai.replacement && ai.explanation) ? ai.explanation : null;

      if (bestReplacement) {
        html += `
          <div class="sug-item${isApplied ? ' applied' : ''}">
            <div class="sug-num">${isApplied ? '✓' : i + 1}</div>
            <div class="sug-content">
              <div class="sug-original">${escHtml(original)}</div>
              <div class="sug-replacement">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                ${escHtml(isApplied ? (m._replacement || bestReplacement) : bestReplacement)}
                ${ai && ai.replacement && !isApplied ? '<span style="font-size:11px;color:#2D6A4F;margin-left:4px;">✨ AI</span>' : ''}
              </div>
              ${aiNote && !isApplied ? `<div class="sug-ai-note">${escHtml(aiNote)}</div>` : ''}
            </div>
            ${isApplied
              ? `<span class="applied-badge">✓ Done</span>`
              : `<button class="sug-apply-btn" onclick="applySuggestion(${i},'${escJs(bestReplacement)}')">Apply</button>`
            }
          </div>`;
      } else {
        html += `
          <div class="sug-item${isApplied ? ' applied' : ''}">
            <div class="sug-num">${isApplied ? '✓' : i + 1}</div>
            <div class="sug-content">
              <div class="sug-original">${escHtml(original)}</div>
              <div class="sug-no-replacement">${isApplied ? '✓ Removed' : 'No replacement available'}</div>
            </div>
          </div>`;
      }
    });

    suggestedBody.innerHTML = html;
  }

  function showAILoadingInSuggestions() {
    suggestedPanel.style.display = 'block';
    suggestedBody.innerHTML = `
      <div class="ai-analyzing">
        <div class="ai-dots-row">
          <div class="ai-dot"></div>
          <div class="ai-dot"></div>
          <div class="ai-dot"></div>
        </div>
        <p>AI is reading context to suggest better corrections…</p>
      </div>`;
  }

  function setNoErrors() {
    currentMatches = [];
    aiCorrections  = [];
    resultPane.innerHTML = `
      <div class="result-empty">
        <div style="font-size:40px;">✅</div>
        <h3 style="font-weight:700;color:#1B4332;">No grammar issues found!</h3>
        <p>Your text looks great for TOEFL writing.</p>
      </div>`;
    suggestedPanel.style.display = 'none';
  }

  function setError(msg) {
    resultPane.innerHTML = `
      <div class="result-empty"><p style="color:#EF4444;">⚠️ ${msg}</p></div>`;
  }

  /* ── main ── */
  async function checkGrammar() {
    const text = textarea.value.trim();
    if (!text) { setError('Please enter text first.'); return; }

    submitBtn.disabled = true;
    suggestedPanel.style.display = 'none';
    currentMatches = [];
    aiCorrections  = [];

    resultPane.innerHTML = `
      <div class="result-empty">
        <div style="font-size:28px;">🔍</div>
        <p>Analyzing with LanguageTool…</p>
      </div>`;

    try {
      // 1. LanguageTool check
      const form = new URLSearchParams();
      form.append('text', text);
      form.append('language', 'en-US');

      const ltRes  = await fetch('https://api.languagetool.org/v2/check', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: form
      });
      const ltData = await ltRes.json();
      const matches = ltData.matches || [];

      if (!matches.length) {
        setNoErrors();
        refreshSuggestions();
        return;
      }

      // 2. Enrich matches
      currentMatches = matches.map(m => ({
        ...m,
        _offset:       m.offset,
        _length:       m.length,
        _originalText: text.slice(m.offset, m.offset + m.length),
        _applied:      false,
        _replacement:  undefined,
      }));

      // 3. Show error cards immediately (with LT suggestions)
      aiCorrections = new Array(currentMatches.length).fill(null);
      refreshErrorCards();
      showAILoadingInSuggestions();

      // 4. Fetch AI contextual corrections
      const aiResults = await getAICorrections(text, matches);

      // Merge AI results
      aiResults.forEach((r, i) => {
        if (i < aiCorrections.length) {
          aiCorrections[i] = r;
        }
      });

      // 5. Re-render with AI corrections
      refreshErrorCards();
      refreshSuggestions();

    } catch (e) {
      console.error(e);
      setError('Failed to analyze. Please check your connection.');
    } finally {
      submitBtn.disabled = false;
    }
  }

  submitBtn.addEventListener('click', checkGrammar);
</script>

<?= $this->endSection() ?>