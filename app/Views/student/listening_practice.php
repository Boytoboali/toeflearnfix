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
          colors: {
            'academic-green': '#2D6A4F',
            'academic-green-dark': '#1B4332',
            'academic-light-green': '#E9F5EE',
            'academic-border': '#D1D5DB',
            'academic-text-muted': '#6B7280',
          },
          fontFamily: {
            sans: ['Hanken Grotesk', 'sans-serif'],
          },
          borderRadius: {
            'academic': '12px',
          }
        }
      }
    }
</script>
<style data-purpose="custom-layout">
    body {
      background-color: #F9FAFB;
      color: #111827;
    }
    textarea::placeholder {
      color: #9CA3AF;
    }
    .audio-progress-bar {
      height: 6px;
      background: #E5E7EB;
      border-radius: 3px;
      position: relative;
    }
    .audio-progress-fill {
      height: 100%;
      background: #D1D5DB;
      width: 0%;
      border-radius: 3px;
    }
    .opts-wrap{display:grid;grid-template-columns:1fr 1fr;gap:.4rem}
    .opt-btn{display:flex;align-items:center;gap:.5rem;padding:.55rem .75rem;border:1.5px solid #E2E8F0;border-radius:8px;background:#F8FAFF;color:#334155;font-size:.83rem;cursor:pointer;transition:all .13s;font-family:'Hanken Grotesk',sans-serif;font-weight:500;text-align:left}
    .opt-btn:hover:not(.locked):not(.disabled-q){border-color:#2D6A4F;background:#E9F5EE;color:#1B4332}
    .opt-btn.selected{border-color:#2D6A4F;background:#E9F5EE;color:#1B4332;font-weight:700}
    .opt-btn.correct{border-color:#10B981;background:#ECFDF5;color:#065F46;font-weight:700}
    .opt-btn.wrong{border-color:#EF4444;background:#FEF2F2;color:#991B1B}
    .opt-btn.locked,.opt-btn.disabled-q{cursor:default}
    .opt-btn.disabled-q{opacity:.4}
    .opt-ltr{font-weight:700;font-size:.75rem;width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#fff;border:1.5px solid #E2E8F0;flex-shrink:0}
    .opt-btn.selected .opt-ltr{background:#2D6A4F;color:#fff;border-color:#2D6A4F}
    .opt-btn.correct .opt-ltr{background:#10B981;color:#fff;border-color:#10B981}
    .opt-btn.wrong .opt-ltr{background:#EF4444;color:#fff;border-color:#EF4444}
    .opt-text{font-size:.82rem}
    .q-block{margin-bottom:1rem;padding-bottom:1rem;border-bottom:0.5px solid #E5EEFF;transition:background .3s,border-radius .3s,padding .3s}
    .q-block:last-child{border-bottom:none;margin-bottom:0;padding-bottom:0}
    .q-num-label{font-size:.7rem;font-weight:700;color:#2D6A4F;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.5rem}
    .q-unlock-badge{display:inline-flex;align-items:center;gap:4px;background:#ECFDF5;border:1px solid #A7F3D0;border-radius:99px;padding:.15rem .6rem;font-size:.68rem;font-weight:700;color:#065F46;animation:fadein .4s ease}
    @keyframes fadein{from{opacity:0;transform:translateY(-4px)}to{opacity:1;transform:translateY(0)}}
    .q-highlight{animation:hl .8s ease}
    @keyframes hl{0%,100%{background:transparent}40%{background:#E9F5EE;border-radius:10px;padding:.6rem}}
    .tab-btn{transition:all .2s}
    .tab-btn.active{background:#2D6A4F;border-color:#2D6A4F;color:#fff}
    .hidden-view{display:none}
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="min-h-screen p-8 bg-[#F9FAFB]">
    <div class="max-w-[1200px] mx-auto">
        <header class="mb-8" data-purpose="page-header">
            <div class="flex items-center gap-2 text-academic-text-muted text-sm mb-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                <span class="font-medium">Learning</span>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-1">Listening Practice</h1>
            <p class="text-academic-text-muted">Improve your listening comprehension with audio exercises and note-taking</p>
        </header>

        <main class="grid grid-cols-12 gap-8">
            <!-- BEGIN: Sidebar -->
            <aside class="col-span-12 lg:col-span-4" data-purpose="sidebar-navigation">
                <h2 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">Audio Exercises</h2>
                <div class="space-y-4">
                    <div class="bg-academic-light-green border-2 border-[#D8E9DF] rounded-academic p-5 cursor-pointer" data-purpose="exercise-card-active">
                        <div class="flex gap-2 mb-3">
                            <span class="bg-[#D1E9FF] text-[#1E40AF] text-[10px] font-bold px-2 py-0.5 rounded uppercase">Conversation</span>
                            <span class="bg-[#FEF3C7] text-[#92400E] text-[10px] font-bold px-2 py-0.5 rounded uppercase" id="diffLvl">Medium</span>
                        </div>
                        <h3 class="text-academic-green-dark font-bold text-lg mb-1" id="sidebarTitle">Campus Conversation</h3>
                        <p class="text-academic-text-muted text-sm mb-4 leading-snug" id="sidebarSub">A student and professor discuss upcoming office hours and assignment deadlines.</p>
                        <div class="flex items-center text-academic-text-muted text-sm">
                            <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                            <span id="durationLbl">2:15</span>
                        </div>
                    </div>
                </div>
            </aside>
            <!-- END: Sidebar -->

            <!-- BEGIN: ContentArea -->
            <div class="col-span-12 lg:col-span-8 space-y-6" data-purpose="main-content-area">
                <!-- Audio Player -->
                <section class="bg-white border border-gray-100 rounded-academic p-8 shadow-sm" data-purpose="audio-player-card">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900" id="playerTitle">Campus Conversation</h2>
                            <p class="text-academic-text-muted text-sm mt-1" id="playerSub">A student and professor discuss upcoming office hours and assignment deadlines.</p>
                        </div>
                    </div>
                    <div class="mt-8">
                        <div class="audio-progress-bar w-full">
                            <div class="audio-progress-fill" id="progFill"></div>
                        </div>
                        <div class="flex justify-between mt-2 text-xs font-medium text-academic-text-muted">
                            <span id="timeCur">0:00</span>
                            <span id="timeDur">2:15</span>
                        </div>
                    </div>
                    <div class="flex justify-center mt-4">
                        <button class="bg-academic-green-dark text-white p-5 rounded-full hover:bg-opacity-90 transition-all shadow-lg" id="playBtn" onclick="togglePlay()">
                            <svg id="iconPlay" class="h-10 w-10 fill-current" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 5v14l11-7z"></path>
                            </svg>
                            <svg id="iconPause" class="h-10 w-10 fill-current hidden" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"></path>
                            </svg>
                        </button>
                    </div>
                </section>

                <!-- Action Tabs -->
                <div class="flex gap-4" data-purpose="interaction-modes">
                    <button class="tab-btn active flex-1 flex items-center justify-center gap-2 bg-academic-green-dark text-white py-3.5 px-6 rounded-academic font-semibold transition-colors hover:bg-[#153427]" onclick="switchTab('listen')">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        Listen & Notes
                    </button>
                    <button class="tab-btn flex-1 flex items-center justify-center gap-2 bg-white border border-gray-200 text-gray-700 py-3.5 px-6 rounded-academic font-semibold transition-colors hover:bg-gray-50" onclick="switchTab('quiz')">
                        <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        Comprehension Quiz
                    </button>
                </div>

                <!-- Notes Tab -->
                <section class="bg-white border border-gray-100 rounded-academic p-6 shadow-sm min-h-[300px] flex flex-col" id="notesPanel" data-purpose="notes-card">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2 text-gray-900 font-bold">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                            <span>Your Notes</span>
                        </div>
                        <span class="text-academic-text-muted text-sm italic">Take notes while listening</span>
                    </div>
                    <textarea class="flex-1 w-full border-none focus:ring-0 p-0 text-gray-700 resize-none placeholder-gray-300 leading-relaxed" id="noteInput" placeholder="Jot down key points, names, dates, and important details..."></textarea>
                </section>

                <!-- Transcript Section -->
                <section class="bg-white border border-gray-100 rounded-academic p-5 shadow-sm" id="transcriptPanel" data-purpose="transcript-toggle">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-gray-50 p-2 rounded-lg">
                                <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                </svg>
                            </div>
                            <span class="font-bold text-gray-900">Transcript</span>
                        </div>
                        <button id="transcriptToggleBtn" class="flex items-center gap-1 text-academic-text-muted text-sm font-medium hover:text-gray-600">
                            <span id="transcriptToggle">Show after listening</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </button>
                    </div>
                    <div id="transcriptContent" class="hidden mt-4"></div>
                </section>

                <!-- Quiz Tab -->
                <section class="bg-white border border-gray-100 rounded-academic p-6 shadow-sm hidden-view" id="quizPanel" data-purpose="quiz-card">
                    <div class="mb-4">
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-bold text-gray-900">Comprehension Questions</h3>
                            <span class="bg-[#D1E9FF] text-[#1E40AF] text-[10px] font-bold px-2 py-0.5 rounded uppercase" id="qCountBadge">—</span>
                        </div>
                        <p class="text-academic-text-muted text-sm">Answer all questions based on the audio you heard.</p>
                    </div>
                    <div id="qContainer" class="mb-6"></div>
                    <button class="w-full bg-academic-green-dark text-white py-3 px-6 rounded-academic font-semibold transition-colors hover:bg-[#153427]" id="submitBtn" onclick="submitAnswers()" disabled>
                        ✓ Submit Answers
                    </button>
                </section>

                <!-- Results View -->
                <section class="bg-white border border-gray-100 rounded-academic p-6 shadow-sm hidden-view" id="resultPanel" data-purpose="result-card">
                    <div class="score-card mb-6" id="scoreBanner">
                        <div class="text-4xl font-bold mb-2" id="scoreNum">—</div>
                        <div class="text-sm" id="scoreMsg">—</div>
                    </div>
                    <div id="reviewContainer" class="mb-6"></div>
                    <div class="mb-4">
                        <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-2">Your Notes</h4>
                        <div class="bg-gray-50 p-4 rounded-lg" id="noteReviewContent"></div>
                    </div>
                    <div class="mb-4">
                        <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-2">Transcript</h4>
                        <div id="transcriptBody" class="bg-gray-50 p-4 rounded-lg space-y-2"></div>
                    </div>
                    <div class="flex gap-3">
                        <button class="flex-1 border border-gray-300 bg-white text-gray-700 py-2 px-4 rounded-academic font-semibold transition-colors hover:bg-gray-50" onclick="resetSame()">🔁 Try Again</button>
                        <button class="flex-1 bg-academic-green-dark text-white py-2 px-4 rounded-academic font-semibold transition-colors hover:bg-[#153427]" onclick="nextConv()">🔀 Next Exercise</button>
                    </div>
                </section>

            </div>
            <!-- END: ContentArea -->
        </main>
    </div>
</div>



<script>
const LETTERS = ['A','B','C','D'];

const convs = [
    {
    title: "Office Hours",
    sub: "Student and Professor",
    text: `Student: Professor, do you have a minute? I'm still confused about yesterday's lecture.
Professor: Of course. Why don't you stop by my office tomorrow afternoon? It'll be easier to explain everything with your notes.
Student: That sounds great. I'll bring my notebook.
Professor: Good. We should be able to clear things up pretty quickly.

Now listen to the questions.

Question 1. What does the professor suggest the student do?
A. Review the lecture alone.
B. Visit during office hours.
C. Ask another professor.
D. Attend the lecture again.

Question 2. Why does the professor want the student to bring the notebook?
A. To check the student's handwriting.
B. To use it while explaining the lecture.
C. To collect class notes.
D. To prepare for an exam.

Question 3. What can be inferred about the student?
A. The student understood the lecture completely.
B. The student missed yesterday's lecture.
C. The student still has questions about the lesson.
D. The student wants to change classes.

Question 4. What does the professor mean when saying, "We should be able to clear things up pretty quickly"?
A. The discussion will probably solve the student's confusion.
B. The meeting will be canceled.
C. The lecture was too difficult to explain.
D. The student should study alone.

Question 5. Why does the professor ask the student to come tomorrow afternoon?
A. The professor is unavailable today.
B. The professor wants more students to join.
C. Tomorrow is the assignment deadline.
D. The classroom will be empty.`,
    questions: [
        {
            q: "What does the professor suggest the student do?",
            opts: [
                "Review the lecture alone.",
                "Visit during office hours.",
                "Ask another professor.",
                "Attend the lecture again."
            ],
            ans: 1
        },
        {
            q: "Why does the professor want the student to bring the notebook?",
            opts: [
                "To check the student's handwriting.",
                "To use it while explaining the lecture.",
                "To collect class notes.",
                "To prepare for an exam."
            ],
            ans: 1
        },
        {
            q: "What can be inferred about the student?",
            opts: [
                "The student understood the lecture completely.",
                "The student missed yesterday's lecture.",
                "The student still has questions about the lesson.",
                "The student wants to change classes."
            ],
            ans: 2
        },
        {
            q: "What does the professor mean when saying, 'We should be able to clear things up pretty quickly'?",
            opts: [
                "The discussion will probably solve the student's confusion.",
                "The meeting will be canceled.",
                "The lecture was too difficult to explain.",
                "The student should study alone."
            ],
            ans: 0
        },
        {
            q: "Why does the professor ask the student to come tomorrow afternoon?",
            opts: [
                "The professor is unavailable today.",
                "The professor wants more students to join.",
                "Tomorrow is the assignment deadline.",
                "The classroom will be empty."
            ],
            ans: 0
        }
    ],
    transcript: [
        {
            s: "Student",
            t: "Professor, do you have a minute? I'm still confused about yesterday's lecture."
        },
        {
            s: "Professor",
            t: "Of course. Why don't you stop by my office tomorrow afternoon? It'll be easier to explain everything with your notes."
        },
        {
            s: "Student",
            t: "That sounds great. I'll bring my notebook."
        },
        {
            s: "Professor",
            t: "Good. We should be able to clear things up pretty quickly."
        }
    ]
},
    {
    title: "Library Database",
    sub: "Student and Librarian",
    text: `Student: I'm having trouble finding recent articles for my psychology paper.
Librarian: Have you tried the online research database? It includes journals that aren't available on the regular library shelves.
Student: I didn't realize I had access to that.
Librarian: Just sign in with your student account, and you should have no problem.

Now listen to the questions.

Question 1. What does the student mean when saying, "I didn't realize I had access to that"?
A. The student forgot the account password.
B. The student was unaware the database was available.
C. The student had already used the database before.
D. The student does not need journal articles.

Question 2. Why does the librarian mention the online research database?
A. To recommend a better source of information.
B. To explain why the library is closed.
C. To advertise a new computer system.
D. To encourage the student to buy books.

Question 3. What can be inferred about the student's research?
A. The student has already completed the paper.
B. The student is looking for up-to-date academic sources.
C. The student prefers printed books only.
D. The student borrowed too many books.

Question 4. According to the conversation, how can the student access the database?
A. By purchasing a membership.
B. By asking a professor for permission.
C. By signing in with a student account.
D. By visiting another library.

Question 5. What will the student probably do next?
A. Continue searching the library shelves.
B. Use the online research database.
C. Change the paper topic.
D. Ask another student for notes.`,
    questions: [
        {
            q: "What does the student mean when saying, 'I didn't realize I had access to that'?",
            opts: [
                "The student forgot the account password.",
                "The student was unaware the database was available.",
                "The student had already used the database before.",
                "The student does not need journal articles."
            ],
            ans: 1
        },
        {
            q: "Why does the librarian mention the online research database?",
            opts: [
                "To recommend a better source of information.",
                "To explain why the library is closed.",
                "To advertise a new computer system.",
                "To encourage the student to buy books."
            ],
            ans: 0
        },
        {
            q: "What can be inferred about the student's research?",
            opts: [
                "The student has already completed the paper.",
                "The student is looking for up-to-date academic sources.",
                "The student prefers printed books only.",
                "The student borrowed too many books."
            ],
            ans: 1
        },
        {
            q: "According to the conversation, how can the student access the database?",
            opts: [
                "By purchasing a membership.",
                "By asking a professor for permission.",
                "By signing in with a student account.",
                "By visiting another library."
            ],
            ans: 2
        },
        {
            q: "What will the student probably do next?",
            opts: [
                "Continue searching the library shelves.",
                "Use the online research database.",
                "Change the paper topic.",
                "Ask another student for notes."
            ],
            ans: 1
        }
    ],
    transcript: [
        {
            s: "Student",
            t: "I'm having trouble finding recent articles for my psychology paper."
        },
        {
            s: "Librarian",
            t: "Have you tried the online research database? It includes journals that aren't available on the regular library shelves."
        },
        {
            s: "Student",
            t: "I didn't realize I had access to that."
        },
        {
            s: "Librarian",
            t: "Just sign in with your student account, and you should have no problem."
        }
    ]
},
    {
    title: "Group Presentation",
    sub: "Two university students",
    text: `Woman: Have you finished your part of the group presentation?
Man: Almost. I just need to add a few references before sending it to everyone.
Woman: That's good. I was worried we'd have to postpone our rehearsal.
Man: Don't worry. I'll email the final version tonight.

Now listen to the questions.

Question 1. What does the woman imply at the beginning of the conversation?
A. She thinks the presentation is too difficult.
B. She is concerned about the group's schedule.
C. She wants to change the presentation topic.
D. She has already completed everyone's work.

Question 2. Why hasn't the man sent his work yet?
A. He needs to include additional references.
B. He is waiting for the professor's approval.
C. He has not started the assignment.
D. He cannot find the presentation slides.

Question 3. What can be inferred about the rehearsal?
A. It has already been canceled.
B. It depends on everyone finishing their work.
C. It will take place next month.
D. The professor will lead it.

Question 4. What does the man mean when he says, "Don't worry"?
A. He believes everything will be finished on time.
B. He wants to postpone the presentation.
C. He has decided to quit the group.
D. He thinks the rehearsal is unnecessary.

Question 5. What will the man most likely do next?
A. Meet the professor.
B. Revise the entire presentation.
C. Send the completed file to the group.
D. Practice the presentation alone.`,
    questions: [
        {
            q: "What does the woman imply at the beginning of the conversation?",
            opts: [
                "She thinks the presentation is too difficult.",
                "She is concerned about the group's schedule.",
                "She wants to change the presentation topic.",
                "She has already completed everyone's work."
            ],
            ans: 1
        },
        {
            q: "Why hasn't the man sent his work yet?",
            opts: [
                "He needs to include additional references.",
                "He is waiting for the professor's approval.",
                "He has not started the assignment.",
                "He cannot find the presentation slides."
            ],
            ans: 0
        },
        {
            q: "What can be inferred about the rehearsal?",
            opts: [
                "It has already been canceled.",
                "It depends on everyone finishing their work.",
                "It will take place next month.",
                "The professor will lead it."
            ],
            ans: 1
        },
        {
            q: "What does the man mean when he says, 'Don't worry'?",
            opts: [
                "He believes everything will be finished on time.",
                "He wants to postpone the presentation.",
                "He has decided to quit the group.",
                "He thinks the rehearsal is unnecessary."
            ],
            ans: 0
        },
        {
            q: "What will the man most likely do next?",
            opts: [
                "Meet the professor.",
                "Revise the entire presentation.",
                "Send the completed file to the group.",
                "Practice the presentation alone."
            ],
            ans: 2
        }
    ],
    transcript: [
        {
            s: "Woman",
            t: "Have you finished your part of the group presentation?"
        },
        {
            s: "Man",
            t: "Almost. I just need to add a few references before sending it to everyone."
        },
        {
            s: "Woman",
            t: "That's good. I was worried we'd have to postpone our rehearsal."
        },
        {
            s: "Man",
            t: "Don't worry. I'll email the final version tonight."
        }
    ]
},
   {
    title: "Campus Parking",
    sub: "Two university students",
    text: `Man: You look frustrated. Is something wrong?
Woman: I spent nearly twenty minutes looking for a parking space, and I still ended up parking across the street.
Man: That's becoming pretty common around here. The new science building has brought in a lot more students.
Woman: I guess I'll have to start leaving home earlier.

Now listen to the questions.

Question 1. What does the woman imply about parking on campus?
A. Parking has recently become more difficult.
B. Parking permits are too expensive.
C. Students are no longer allowed to park on campus.
D. The university plans to build another parking lot.

Question 2. Why does the man mention the new science building?
A. To recommend that the woman visit it.
B. To explain why parking has become more crowded.
C. To suggest taking classes there.
D. To complain about construction noise.

Question 3. What can be inferred about the woman?
A. She arrived late because she overslept.
B. She usually rides the bus to campus.
C. She did not expect parking to be so difficult.
D. She forgot where she parked her car.

Question 4. What does the woman mean when she says, "I guess I'll have to start leaving home earlier"?
A. She plans to avoid driving altogether.
B. She intends to allow more time before class.
C. She wants to move closer to campus.
D. She has decided to change her class schedule.

Question 5. What will the woman most likely do next time?
A. Leave home earlier.
B. Buy a new car.
C. Ask a friend for a ride.
D. Drop her morning class.`,
    questions: [
        {
            q: "What does the woman imply about parking on campus?",
            opts: [
                "Parking has recently become more difficult.",
                "Parking permits are too expensive.",
                "Students are no longer allowed to park on campus.",
                "The university plans to build another parking lot."
            ],
            ans: 0
        },
        {
            q: "Why does the man mention the new science building?",
            opts: [
                "To recommend that the woman visit it.",
                "To explain why parking has become more crowded.",
                "To suggest taking classes there.",
                "To complain about construction noise."
            ],
            ans: 1
        },
        {
            q: "What can be inferred about the woman?",
            opts: [
                "She arrived late because she overslept.",
                "She usually rides the bus to campus.",
                "She did not expect parking to be so difficult.",
                "She forgot where she parked her car."
            ],
            ans: 2
        },
        {
            q: "What does the woman mean when she says, 'I guess I'll have to start leaving home earlier'?",
            opts: [
                "She plans to avoid driving altogether.",
                "She intends to allow more time before class.",
                "She wants to move closer to campus.",
                "She has decided to change her class schedule."
            ],
            ans: 1
        },
        {
            q: "What will the woman most likely do next time?",
            opts: [
                "Leave home earlier.",
                "Buy a new car.",
                "Ask a friend for a ride.",
                "Drop her morning class."
            ],
            ans: 0
        }
    ],
    transcript: [
        {
            s: "Man",
            t: "You look frustrated. Is something wrong?"
        },
        {
            s: "Woman",
            t: "I spent nearly twenty minutes looking for a parking space, and I still ended up parking across the street."
        },
        {
            s: "Man",
            t: "That's becoming pretty common around here. The new science building has brought in a lot more students."
        },
        {
            s: "Woman",
            t: "I guess I'll have to start leaving home earlier."
        }
    ]
},
    {
    title: "Career Fair",
    sub: "Student and Career Advisor",
    text: `Student: I was thinking about skipping tomorrow's career fair. I'm not graduating until next year.
Advisor: That's exactly why you should go. It's a great opportunity to learn what employers are looking for before you start applying.
Student: I hadn't thought of it that way.
Advisor: You might even find an internship that interests you.

Now listen to the questions.

Question 1. Why does the student plan to skip the career fair?
A. The student already has a full-time job.
B. The student believes it is too early to attend.
C. The student has another class at the same time.
D. The student attended the fair last week.

Question 2. What does the advisor imply about attending the career fair?
A. It is only useful for graduating students.
B. It can help students prepare for future job applications.
C. It is required for all students.
D. It mainly focuses on graduate school opportunities.

Question 3. What does the student mean by saying, "I hadn't thought of it that way"?
A. The student disagrees with the advisor.
B. The student has changed his perspective.
C. The student still plans to skip the event.
D. The student misunderstood the schedule.

Question 4. What can be inferred from the conversation?
A. The advisor believes gaining experience early is beneficial.
B. The student has already accepted an internship.
C. The career fair is only open to seniors.
D. The advisor will accompany the student to the event.

Question 5. What will the student most likely do after the conversation?
A. Ignore the advisor's suggestion.
B. Apply for graduation.
C. Attend the career fair.
D. Cancel an internship interview.`,
    questions: [
        {
            q: "Why does the student plan to skip the career fair?",
            opts: [
                "The student already has a full-time job.",
                "The student believes it is too early to attend.",
                "The student has another class at the same time.",
                "The student attended the fair last week."
            ],
            ans: 1
        },
        {
            q: "What does the advisor imply about attending the career fair?",
            opts: [
                "It is only useful for graduating students.",
                "It can help students prepare for future job applications.",
                "It is required for all students.",
                "It mainly focuses on graduate school opportunities."
            ],
            ans: 1
        },
        {
            q: "What does the student mean by saying, 'I hadn't thought of it that way'?",
            opts: [
                "The student disagrees with the advisor.",
                "The student has changed his perspective.",
                "The student still plans to skip the event.",
                "The student misunderstood the schedule."
            ],
            ans: 1
        },
        {
            q: "What can be inferred from the conversation?",
            opts: [
                "The advisor believes gaining experience early is beneficial.",
                "The student has already accepted an internship.",
                "The career fair is only open to seniors.",
                "The advisor will accompany the student to the event."
            ],
            ans: 0
        },
        {
            q: "What will the student most likely do after the conversation?",
            opts: [
                "Ignore the advisor's suggestion.",
                "Apply for graduation.",
                "Attend the career fair.",
                "Cancel an internship interview."
            ],
            ans: 2
        }
    ],
    transcript: [
        {
            s: "Student",
            t: "I was thinking about skipping tomorrow's career fair. I'm not graduating until next year."
        },
        {
            s: "Advisor",
            t: "That's exactly why you should go. It's a great opportunity to learn what employers are looking for before you start applying."
        },
        {
            s: "Student",
            t: "I hadn't thought of it that way."
        },
        {
            s: "Advisor",
            t: "You might even find an internship that interests you."
        }
    ]
},
{
    title: "Class Schedule",
    sub: "Two university students",
    text: `Woman: Aren't you supposed to be in Economics right now?
Man: Normally, yes. But Professor Harris canceled today's lecture because he's attending a conference.
Woman: That explains why the classroom looked empty when I walked by.
Man: At least it gives me extra time to finish my history paper.

Now listen to the questions.

Question 1. What does the woman imply when she asks, "Aren't you supposed to be in Economics right now?"
A. She believes the man is in the wrong classroom.
B. She expected the man to be attending class.
C. She wants the man to study Economics.
D. She forgot today's class schedule.

Question 2. Why isn't the man in class?
A. He overslept.
B. His class has been canceled.
C. He finished the course early.
D. He is studying in the library.

Question 3. What does the woman mean when she says, "That explains why the classroom looked empty"?
A. She had been wondering why no students were there.
B. She thinks students are skipping class.
C. She believes she entered the wrong building.
D. She plans to attend the next lecture.

Question 4. What can be inferred about the man?
A. He has another class this afternoon.
B. He plans to use the extra time productively.
C. He is attending the conference with the professor.
D. He has already finished his history paper.

Question 5. What will the man most likely do next?
A. Go to the conference.
B. Meet Professor Harris.
C. Work on his history paper.
D. Attend another Economics lecture.`,
    questions: [
        {
            q: "What does the woman imply when she asks, 'Aren't you supposed to be in Economics right now?'",
            opts: [
                "She believes the man is in the wrong classroom.",
                "She expected the man to be attending class.",
                "She wants the man to study Economics.",
                "She forgot today's class schedule."
            ],
            ans: 1
        },
        {
            q: "Why isn't the man in class?",
            opts: [
                "He overslept.",
                "His class has been canceled.",
                "He finished the course early.",
                "He is studying in the library."
            ],
            ans: 1
        },
        {
            q: "What does the woman mean when she says, 'That explains why the classroom looked empty'?",
            opts: [
                "She had been wondering why no students were there.",
                "She thinks students are skipping class.",
                "She believes she entered the wrong building.",
                "She plans to attend the next lecture."
            ],
            ans: 0
        },
        {
            q: "What can be inferred about the man?",
            opts: [
                "He has another class this afternoon.",
                "He plans to use the extra time productively.",
                "He is attending the conference with the professor.",
                "He has already finished his history paper."
            ],
            ans: 1
        },
        {
            q: "What will the man most likely do next?",
            opts: [
                "Go to the conference.",
                "Meet Professor Harris.",
                "Work on his history paper.",
                "Attend another Economics lecture."
            ],
            ans: 2
        }
    ],
    transcript: [
        {
            s: "Woman",
            t: "Aren't you supposed to be in Economics right now?"
        },
        {
            s: "Man",
            t: "Normally, yes. But Professor Harris canceled today's lecture because he's attending a conference."
        },
        {
            s: "Woman",
            t: "That explains why the classroom looked empty when I walked by."
        },
        {
            s: "Man",
            t: "At least it gives me extra time to finish my history paper."
        }
    ]
},

];

let curIdx = -1, curConv = null, isPlaying = false, speed = 1.0;
let utterance = null, totalChars = 0, hasPlayed = false, userAnswers = {};
let qUnlockPositions = [];
let unlockedUpTo = -1;
let currentTab = 'listen';

function init() {
    pickRandom();
    const transcriptToggle = document.getElementById('transcriptToggleBtn');
    transcriptToggle?.addEventListener('click', toggleTranscript);
}

function pickRandom() {
    let n;
    do { n = Math.floor(Math.random() * convs.length); } while (n === curIdx && convs.length > 1);
    curIdx = n; curConv = convs[n];
    updateSidebar();
    buildUnlockPositions();
    renderQuestions();
    setAllLocked(true);
    currentTab = 'listen';
    switchTab('listen');
    resetTranscript();
}

function updateSidebar() {
    document.getElementById('sidebarTitle').textContent = curConv.title;
    document.getElementById('sidebarSub').textContent = curConv.sub;
    document.getElementById('playerTitle').textContent = curConv.title;
    document.getElementById('playerSub').textContent = curConv.sub;
    document.getElementById('qCountBadge').textContent = curConv.questions.length + ' questions';
    document.getElementById('durationLbl').textContent = fmt(estimateDuration(curConv.text.length));
    updateTranscript();
}

function buildUnlockPositions() {
    qUnlockPositions = [];
    const text = curConv.text;
    curConv.questions.forEach((_, qi) => {
        const marker = 'Question ' + (qi + 1) + '.';
        const pos = text.indexOf(marker);
        qUnlockPositions.push(pos >= 0 ? pos : text.length);
    });
}

function renderQuestions() {
    document.getElementById('qContainer').innerHTML = curConv.questions.map((q, qi) => `
        <div class="q-block" id="qblock-${qi}">
            <div class="q-num-label" id="qlabel-${qi}">Question ${qi + 1}</div>
            <div class="opts-wrap">
                ${q.opts.map((o, oi) => `
                    <button class="opt-btn disabled-q" id="opt-${qi}-${oi}" disabled onclick="selAns(${qi},${oi},${q.opts.length})">
                        <span class="opt-ltr">${LETTERS[oi]}</span>
                        <span class="opt-text">${esc(o)}</span>
                    </button>`).join('')}
            </div>
        </div>`).join('');
}

function setAllLocked(on) {
    curConv.questions.forEach((_, qi) => setQuestionLocked(qi, on));
    if (!on) checkSubmit();
}

function setQuestionLocked(qi, on) {
    curConv.questions[qi].opts.forEach((_, oi) => {
        const b = document.getElementById('opt-' + qi + '-' + oi);
        if (!b) return;
        b.disabled = on;
        b.classList.toggle('disabled-q', on);
    });
}

function unlockQuestion(qi) {
    setQuestionLocked(qi, false);
    const label = document.getElementById('qlabel-' + qi);
    if (label && !label.querySelector('.q-unlock-badge')) {
        const badge = document.createElement('span');
        badge.className = 'q-unlock-badge';
        badge.textContent = '🔓 Unlocked';
        label.appendChild(badge);
        setTimeout(() => badge.remove(), 3000);
    }
}

function selAns(qi, oi, total) {
    for (let i = 0; i < total; i++) {
        const b = document.getElementById('opt-' + qi + '-' + i);
        if (b) b.classList.remove('selected');
    }
    document.getElementById('opt-' + qi + '-' + oi)?.classList.add('selected');
    userAnswers[qi] = oi;
    checkSubmit();
}

function checkSubmit() {
    const answeredAll = curConv.questions.every((_, qi) => {
        const isUnlocked = !document.getElementById('opt-' + qi + '-0')?.disabled;
        return !isUnlocked || userAnswers[qi] !== undefined;
    });
    const allUnlocked = unlockedUpTo >= curConv.questions.length - 1;
    document.getElementById('submitBtn').disabled = !(allUnlocked && Object.keys(userAnswers).length === curConv.questions.length);
}

function togglePlay() { if (isPlaying) stopAudio(); else startTTS(); }

function startTTS() {
    if (!('speechSynthesis' in window)) { alert('Browser tidak mendukung Text-to-Speech.'); return; }
    window.speechSynthesis.cancel();

    const text = curConv.text;
    totalChars = text.length;
    unlockedUpTo = -1;

    utterance = new SpeechSynthesisUtterance(text);
    utterance.lang  = 'en-US';
    utterance.rate  = speed;
    utterance.pitch = 1;

    utterance.onboundary = e => {
        if (e.name !== 'word') return;
        const ci = e.charIndex;
        updateProg(ci / totalChars);

        qUnlockPositions.forEach((pos, qi) => {
            if (ci >= pos && qi > unlockedUpTo) {
                unlockedUpTo = qi;
                unlockQuestion(qi);
                hasPlayed = true;
            }
        });
    };

    utterance.onend = () => {
        isPlaying = false; setPlayUI(false); updateProg(1);
        hasPlayed = true;
        curConv.questions.forEach((_, qi) => {
            if (qi > unlockedUpTo) unlockQuestion(qi);
        });
        unlockedUpTo = curConv.questions.length - 1;
        checkSubmit();
    };

    utterance.onerror = () => { isPlaying = false; setPlayUI(false); };
    window.speechSynthesis.speak(utterance);
    isPlaying = true; setPlayUI(true);
}

function stopAudio()  { window.speechSynthesis?.cancel(); isPlaying = false; setPlayUI(false); }

function rewindAudio() {
    stopAudio();
    resetProg();
    unlockedUpTo = -1;
    hasPlayed = false;
    userAnswers = {};
    setAllLocked(true);
    document.querySelectorAll('.q-unlock-badge').forEach(b => b.remove());
    setTimeout(startTTS, 150);
}

function setPlayUI(p) {
    document.getElementById('iconPlay').classList.toggle('hidden', p);
    document.getElementById('iconPause').classList.toggle('hidden', !p);
}

function estimateDuration(chars) {
    const words = Math.max(1, Math.round(chars / 5.3));
    const seconds = Math.round(words / 2.7) + 10;
    return seconds;
}

function updateProg(r) {
    document.getElementById('progFill').style.width = (r * 100) + '%';
    const est = Math.round(totalChars / (13 * speed));
    document.getElementById('timeCur').textContent = fmt(Math.round(r * est));
    document.getElementById('timeDur').textContent = fmt(est);
}

function resetProg() {
    document.getElementById('progFill').style.width = '0%';
    document.getElementById('timeCur').textContent  = '0:00';
    document.getElementById('timeDur').textContent  = '0:00';
}

function fmt(s) { return Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0'); }

function switchTab(tab) {
    currentTab = tab;
    const tabs = document.querySelectorAll('.tab-btn');
    tabs.forEach(t => t.classList.remove('active'));
    
    if (tab === 'listen') {
        tabs[0].classList.add('active');
        document.getElementById('notesPanel').classList.remove('hidden-view');
        document.getElementById('transcriptPanel').classList.remove('hidden-view');
        document.getElementById('quizPanel').classList.add('hidden-view');
        document.getElementById('resultPanel').classList.add('hidden-view');
    } else {
        tabs[1].classList.add('active');
        document.getElementById('notesPanel').classList.add('hidden-view');
        document.getElementById('transcriptPanel').classList.add('hidden-view');
        if (Object.keys(userAnswers).length > 0 && unlockedUpTo >= curConv.questions.length - 1) {
            document.getElementById('quizPanel').classList.add('hidden-view');
            document.getElementById('resultPanel').classList.remove('hidden-view');
        } else {
            document.getElementById('quizPanel').classList.remove('hidden-view');
            document.getElementById('resultPanel').classList.add('hidden-view');
        }
    }
}

function toggleTranscript() {
    const content = document.getElementById('transcriptContent');
    const toggle = document.getElementById('transcriptToggle');
    if (!content || !toggle) return;
    if (!hasPlayed) {
        toggle.textContent = 'Listen first to unlock transcript';
        return;
    }
    const isHidden = content.classList.contains('hidden');
    content.classList.toggle('hidden');
    toggle.textContent = isHidden ? 'Hide transcript' : 'Show after listening';
}

function resetTranscript() {
    const content = document.getElementById('transcriptContent');
    const toggle = document.getElementById('transcriptToggle');
    if (content) content.classList.add('hidden');
    if (toggle) toggle.textContent = 'Show after listening';
}

function submitAnswers() {
    let score = 0;
    curConv.questions.forEach((q, qi) => {
        if (userAnswers[qi] === q.ans) score++;
        for (let i = 0; i < q.opts.length; i++) {
            const b = document.getElementById('opt-' + qi + '-' + i);
            if (b) {
                b.classList.add('locked'); b.disabled = true;
                if (i === q.ans) b.classList.add('correct');
                else if (i === userAnswers[qi] && userAnswers[qi] !== q.ans) b.classList.add('wrong');
            }
        }
    });
    document.getElementById('submitBtn').disabled = true;
    setTimeout(() => showResult(score), 300);
}

function showResult(score) {
    const total = curConv.questions.length, good = (score / total) >= 0.6;
    const sc = document.getElementById('scoreBanner');
    const scoreEl = document.getElementById('scoreNum');
    const msgEl = document.getElementById('scoreMsg');
    
    scoreEl.textContent = score + ' / ' + total;
    scoreEl.className = good ? 'text-4xl font-bold mb-2 text-green-600' : 'text-4xl font-bold mb-2 text-orange-600';
    msgEl.innerHTML = good
        ? '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:middle;margin-right:8px;"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg> Great job! You understood the conversation well.'
        : '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:middle;margin-right:8px;"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg> Keep practicing! Listen again more carefully.';
    msgEl.className = 'text-sm ' + (good ? 'text-green-700' : 'text-orange-700');

    document.getElementById('reviewContainer').innerHTML = curConv.questions.map((q, qi) => {
        const chosen = userAnswers[qi], correct = q.ans;
        return `<div style="margin-bottom:1rem;padding-bottom:1rem;border-bottom:0.5px solid #E5EEFF">
            <div class="q-num-label">Question ${qi + 1}</div>
            <div style="font-size:.82rem;font-weight:600;color:#1E293B;margin-bottom:.5rem;line-height:1.45;padding:.5rem .6rem;background:#F8FAFF;border-radius:6px;border-left:3px solid #2D6A4F">${esc(q.q)}</div>
            <div class="opts-wrap">${q.opts.map((o, oi) => `
                <div class="opt-btn locked ${oi===correct?'correct':oi===chosen&&chosen!==correct?'wrong':''}">
                    <span class="opt-ltr">${LETTERS[oi]}</span>
                    <span class="opt-text">${esc(o)}${oi===correct?' ✓':oi===chosen&&chosen!==correct?' ✗':''}</span>
                </div>`).join('')}
            </div>
        </div>`;
    }).join('');

    const notes = document.getElementById('noteInput').value.trim();
    document.getElementById('noteReviewContent').innerHTML = notes
        ? `<p class="text-sm text-gray-700 whitespace-pre-wrap">${esc(notes)}</p>`
        : `<p class="text-sm text-gray-500 italic">No notes were taken.</p>`;

    switchTab('quiz');
}

function updateTranscript() {
    const transcriptHTML = curConv.transcript.map(l =>
        `<div class="text-sm text-gray-700 mb-1"><strong class="text-gray-900">${esc(l.s)}:</strong> ${esc(l.t)}</div>`
    ).join('');
    document.getElementById('transcriptContent').innerHTML = transcriptHTML;
    document.getElementById('transcriptBody').innerHTML = transcriptHTML;
}

function resetSame() {
    stopAudio();
    hasPlayed = false; userAnswers = {}; unlockedUpTo = -1;
    resetProg();
    renderQuestions(); setAllLocked(true);
    document.getElementById('submitBtn').disabled  = true;
    document.getElementById('resultPanel').classList.add('hidden-view');
    document.getElementById('quizPanel').classList.remove('hidden-view');
    switchTab('listen');
}

function nextConv() {
    stopAudio();
    hasPlayed = false; userAnswers = {}; unlockedUpTo = -1;
    resetProg();
    document.getElementById('noteInput').value = '';
    document.getElementById('submitBtn').disabled  = true;
    pickRandom();
}

function esc(s) {
    return String(s).replace(/[&<>"']/g, m =>
        ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[m]));
}

init();
</script>

<?= $this->endSection() ?>
