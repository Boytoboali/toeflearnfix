<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title><?= esc($category['title'] ?? 'Listening') ?> Quiz - TOEFLearn</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
  body { font-family: 'Hanken Grotesk', sans-serif; background-color: #f3f4f5; color: #334155; }
</style>
</head>
<body class="min-h-screen">
<div class="max-w-6xl mx-auto px-4 py-6">
  <a href="<?= base_url('/student/quiz-by-type') ?>" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-800 mb-6 transition-colors">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Back
  </a>

  <header class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800"><?= esc($category['title'] ?? 'Listening') ?></h1>
    <p class="text-gray-500 text-sm"><?= esc($category['estimated_minutes']) ?> min • <?= esc(count($quizQuestions)) ?> questions</p>
  </header>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
      <?php if (!empty($quizListeningSet)): ?>
        <div class="bg-white border border-gray-100 rounded-2xl p-6 mb-6 shadow-sm">
          <h2 class="text-base font-bold text-slate-800 mb-4"><?= esc($quizListeningSet['title'] ?? 'Listening Audio') ?></h2>
          
          <?php if (!empty($quizListeningSet['audio_file'])): ?>
            <div class="mb-4">
              <audio controls class="w-full rounded-lg" style="outline: none;">
                <?php
                $setAudioUrl = $quizListeningSet['audio_file'] ?? '';
                if (!empty($setAudioUrl)) {
                    if (!str_starts_with($setAudioUrl, 'http://') && !str_starts_with($setAudioUrl, 'https://')) {
                        $setAudioUrl = base_url() . ltrim($setAudioUrl, '/');
                    } else {
                        $setAudioUrl = str_replace('/index.php/uploads/', '/uploads/', $setAudioUrl);
                    }
                }
                ?>
                <source src="<?= esc($setAudioUrl) ?>" type="audio/mpeg" />
              </audio>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($quizQuestions)): ?>
        <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
          <div class="flex justify-between items-center mb-6">
            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Question <span id="current-q">1</span> of <?= esc(count($quizQuestions)) ?></span>
            <button id="flag-btn" class="flex items-center gap-1 px-3 py-1.5 border border-gray-200 rounded-lg text-xs font-medium text-gray-500 hover:bg-gray-50 transition-colors">
              <span class="material-symbols-outlined text-base">flag</span>
              Flag
            </button>
          </div>

          <div id="question-container"></div>

          <div class="flex justify-between gap-4 mt-6">
            <button id="prev-btn" class="w-12 h-12 flex items-center justify-center rounded-full border border-gray-200 text-gray-500 hover:bg-gray-50 transition-colors disabled:opacity-30 disabled:cursor-not-allowed">
              <span class="material-symbols-outlined">arrow_back</span>
            </button>
            <button id="next-btn" class="w-12 h-12 flex items-center justify-center rounded-full bg-green-600 text-white hover:bg-green-700 transition-colors disabled:opacity-30 disabled:cursor-not-allowed">
              <span class="material-symbols-outlined">arrow_forward</span>
            </button>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <aside class="lg:col-span-1">
      <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm sticky top-6">
        <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Navigator</h3>
        <div class="grid grid-cols-5 gap-2 mb-5" id="question-nav">
          <?php foreach ($quizQuestions as $idx => $q): ?>
            <button class="w-full aspect-square flex items-center justify-center text-xs font-bold rounded-xl border transition-all" data-index="<?= esc($idx) ?>" <?= $idx === 0 ? 'class="bg-green-600 text-white border-green-600"' : 'class="bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100"' ?>>
              <?= esc($idx + 1) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="space-y-1.5 text-xs mb-5">
          <div class="flex items-center gap-2"><div class="w-3 h-3 bg-green-600 rounded"></div><span class="text-gray-500">Current</span></div>
          <div class="flex items-center gap-2"><div class="w-3 h-3 bg-green-100 border border-green-300 rounded"></div><span class="text-gray-500">Answered</span></div>
          <div class="flex items-center gap-2"><div class="w-3 h-3 bg-yellow-100 border border-yellow-300 rounded"></div><span class="text-gray-500">Flagged</span></div>
        </div>

        <div class="mb-4 p-3 bg-gray-50 rounded-lg">
          <p class="text-xs text-gray-500"><span id="answered-count">0</span>/<?= esc(count($quizQuestions)) ?> answered</p>
          <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden mt-1.5">
            <div id="progress-bar" class="h-full bg-green-600 transition-all duration-300" style="width: 0%;"></div>
          </div>
        </div>

        <button id="submit-btn" class="w-full py-3 bg-green-600 text-white rounded-xl font-bold text-sm hover:bg-green-700 transition-colors shadow-sm">
          Submit Quiz
        </button>
      </div>
    </aside>
  </div>
</div>

<script>
  const quizQuestions = <?= json_encode($quizQuestions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
  const categoryId = <?= json_encode($category['id'] ?? null) ?>;
  const csrfToken = '<?= csrf_token() ?>';
  const csrfHeader = '<?= csrf_header() ?>';
  let currentIndex = 0;
  const selectedAnswers = {};
  const flaggedQuestions = new Set();

  // --- AUDIO PLAY LIMIT LOGIC ---
  const audioPlayCounts = {};
  document.addEventListener('ended', (e) => {
      if (e.target.tagName && e.target.tagName.toLowerCase() === 'audio') {
          const src = e.target.querySelector('source') ? e.target.querySelector('source').src : e.target.src;
          if (src && src.trim() !== '' && !src.endsWith('/')) {
              audioPlayCounts[src] = (audioPlayCounts[src] || 0) + 1;
              checkAudioLimits(e.target, src);
          }
      }
  }, true);
  document.addEventListener('play', (e) => {
      if (e.target.tagName && e.target.tagName.toLowerCase() === 'audio') {
          const src = e.target.querySelector('source') ? e.target.querySelector('source').src : e.target.src;
          if (src && src.trim() !== '' && !src.endsWith('/')) {
              if ((audioPlayCounts[src] || 0) >= 2) {
                  e.preventDefault();
                  e.target.pause();
              }
              checkAudioLimits(e.target, src);
          }
      }
  }, true);
  function checkAudioLimits(audioEl, src) {
      if (!audioEl) return;
      const count = audioPlayCounts[src] || 0;
      let msgEl = audioEl.nextElementSibling;
      if (!msgEl || !msgEl.classList.contains('audio-limit-msg')) {
          msgEl = document.createElement('div');
          msgEl.className = 'audio-limit-msg text-xs mt-2 font-bold';
          audioEl.parentNode.insertBefore(msgEl, audioEl.nextSibling);
      }
      if (count >= 2) {
          audioEl.removeAttribute('controls');
          msgEl.className = 'audio-limit-msg text-xs mt-2 font-bold text-red-500';
          msgEl.textContent = 'Batas maksimal pemutaran audio (2 kali) telah tercapai.';
      } else {
          audioEl.setAttribute('controls', 'controls');
          msgEl.className = 'audio-limit-msg text-xs mt-2 font-bold text-gray-500';
          msgEl.textContent = `Diputar ${count}/2 kali`;
      }
  }
  function enforceAllAudioLimits() {
      document.querySelectorAll('audio').forEach(audioEl => {
          const src = audioEl.querySelector('source') ? audioEl.querySelector('source').src : audioEl.src;
          if (src && src.trim() !== '' && !src.endsWith('/')) checkAudioLimits(audioEl, src);
          else {
              let msgEl = audioEl.nextElementSibling;
              if (msgEl && msgEl.classList.contains('audio-limit-msg')) {
                  msgEl.remove();
              }
          }
      });
  }
  // -------------------------------

  function renderQuestion() {
    const q = quizQuestions[currentIndex];
    let audioHtml = '';
    if (q.audio_file) {
      audioHtml = `
        <div class="mb-6 p-4 bg-slate-50 border border-slate-200 rounded-xl">
          <p class="text-xs text-gray-500 mb-2 font-semibold flex items-center gap-1">
            <span class="material-symbols-outlined text-sm" style="font-size: 16px;">headphones</span> Listen to the audio for this question:
          </p>
          <audio controls class="w-full">
            <source src="${q.audio_file}" type="audio/mpeg" />
            Your browser does not support the audio element.
          </audio>
        </div>
      `;
    }
    const html = `
      <div>
        ${audioHtml}
        <h3 class="text-lg font-semibold text-gray-800 mb-6">
          <span class="text-gray-400">Q${currentIndex + 1}.</span> ${escapeHtml(q.question_text)}
        </h3>
        <div class="space-y-3" id="options-list">
          ${(q.options || []).map(opt => `
            <label class="flex items-start gap-4 p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
              <input type="radio" name="question_${q.id}" value="${escapeHtml(opt.option_label)}" class="mt-1" ${selectedAnswers[q.id] === opt.option_label ? 'checked' : ''} />
              <div class="flex-1">
                <span class="font-bold text-gray-700">${escapeHtml(opt.option_label)}.</span>
                <span class="text-gray-700">${escapeHtml(opt.option_text)}</span>
              </div>
            </label>
          `).join('')}
        </div>
      </div>
    `;
    document.getElementById('question-container').innerHTML = html;
    updateUI();
    setTimeout(enforceAllAudioLimits, 50);
  }

  function updateUI() {
    document.getElementById('current-q').textContent = currentIndex + 1;
    document.getElementById('prev-btn').disabled = currentIndex === 0;
    document.getElementById('next-btn').disabled = currentIndex === quizQuestions.length - 1;
    
    // Update navigator
    document.querySelectorAll('#question-nav button').forEach((btn, idx) => {
      btn.className = '';
      const isAnswered = !!selectedAnswers[quizQuestions[idx].id];
      const isFlagged = flaggedQuestions.has(idx);
      const isCurrent = idx === currentIndex;
      if (isFlagged) {
        btn.className = 'w-full aspect-square flex items-center justify-center text-xs font-bold rounded-xl bg-yellow-100 text-yellow-700 border border-yellow-300';
      } else if (isCurrent) {
        btn.className = 'w-full aspect-square flex items-center justify-center text-xs font-bold rounded-xl bg-green-600 text-white border border-green-600';
      } else if (isAnswered) {
        btn.className = 'w-full aspect-square flex items-center justify-center text-xs font-bold rounded-xl bg-green-100 text-green-700 border border-green-300';
      } else {
        btn.className = 'w-full aspect-square flex items-center justify-center text-xs font-bold rounded-xl bg-gray-50 text-gray-600 border border-gray-200 hover:bg-gray-100';
      }
    });
  }

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  document.getElementById('prev-btn').addEventListener('click', () => {
    const current = quizQuestions[currentIndex];
    const selected = document.querySelector(`input[name="question_${current.id}"]:checked`);
    if (selected) {
      selectedAnswers[current.id] = selected.value;
    }
    if (currentIndex > 0) {
      currentIndex--;
      renderQuestion();
    }
  });

  document.getElementById('next-btn').addEventListener('click', () => {
    const current = quizQuestions[currentIndex];
    const selected = document.querySelector(`input[name="question_${current.id}"]:checked`);
    if (selected) {
      selectedAnswers[current.id] = selected.value;
    }
    if (currentIndex < quizQuestions.length - 1) {
      currentIndex++;
      renderQuestion();
    }
  });

  document.getElementById('flag-btn').addEventListener('click', () => {
    const btn = document.getElementById('flag-btn');
    if (flaggedQuestions.has(currentIndex)) {
      flaggedQuestions.delete(currentIndex);
      btn.classList.remove('bg-yellow-100', 'border-yellow-400', 'text-yellow-700');
    } else {
      flaggedQuestions.add(currentIndex);
      btn.classList.add('bg-yellow-100', 'border-yellow-400', 'text-yellow-700');
    }
    updateUI();
  });

  document.getElementById('question-nav').addEventListener('click', (e) => {
    if (e.target.dataset.index !== undefined) {
      const current = quizQuestions[currentIndex];
      const selected = document.querySelector(`input[name="question_${current.id}"]:checked`);
      if (selected) {
        selectedAnswers[current.id] = selected.value;
      }
      currentIndex = parseInt(e.target.dataset.index);
      renderQuestion();
    }
  });

  document.getElementById('submit-btn').addEventListener('click', () => {
    const current = quizQuestions[currentIndex];
    const selected = document.querySelector(`input[name="question_${current.id}"]:checked`);
    if (selected) {
      selectedAnswers[current.id] = selected.value;
    }

    const answered = Object.keys(selectedAnswers).length;
    if (answered === 0) { alert('Please answer at least one question'); return; }

    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black/40';
    modal.innerHTML = `
      <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-2xl text-center">
        <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
          <span class="material-symbols-outlined text-green-700 text-3xl">quiz</span>
        </div>
        <p class="text-lg font-semibold text-gray-800 mb-2">Submit Quiz</p>
        <p class="text-sm text-gray-500 mb-6">You have answered \${answered} of \${quizQuestions.length} questions. Continue?</p>
        <div class="flex gap-3">
          <button class="flex-1 py-3 rounded-xl border border-gray-300 text-gray-600 font-semibold text-sm hover:bg-gray-50 transition-all" onclick="this.closest('.fixed').remove()">Cancel</button>
          <button class="flex-1 py-3 rounded-xl bg-green-600 text-white font-semibold text-sm hover:brightness-110 transition-all" id="confirm-submit-\${Date.now()}">Submit</button>
        </div>
      </div>
    `;
    document.body.appendChild(modal);
    modal.querySelector('button:last-child').onclick = () => {
      modal.remove();
      const answers = {};
      quizQuestions.forEach(q => {
        if (selectedAnswers[q.id] !== undefined) answers[q.id] = selectedAnswers[q.id];
      });

      fetch('<?= base_url('/student/submit-quiz') ?>', {
        method: 'POST',
        headers: { 
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          [csrfHeader]: csrfToken
        },
        body: JSON.stringify({ answers, is_simulation: false, flagged: flaggedQuestions.size, total_questions: quizQuestions.length })
      })
      .then(async r => {
        const data = await r.json();
        if (!r.ok) throw new Error(`HTTP ${r.status}: ${data.message || 'Unknown error'}`);
        return data;
      })
      .then(data => {
        if (data.success) {
          window.location.href = '<?= base_url('/student/quiz-results/') ?>' + data.attempt_id;
        } else {
          alert('Submission failed: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(err => {
        console.error(err);
        alert('Error submitting quiz:\n' + err.message);
      });
    };
  });

  renderQuestion();
</script>

</body>
</html>
