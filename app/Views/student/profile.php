<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            dark: '#1B4332',
                            primary: '#2D6A4F',
                            light: '#D8E2DC',
                            surface: '#F8F9FA'
                        }
                    }
                }
            }
        }
    </script>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; color: #1a1a1a; }
    .card-shadow { box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .profile-avatar { background-color: #386641; }
    .page-content { width: 100% !important; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="px-6 py-6 md:px-10 md:py-8 max-w-6xl mx-auto">
    <header class="mb-8" data-purpose="page-title-section">
        <div class="flex items-center gap-2 text-xs text-gray-500 mb-1">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
            <span>Account</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">My Profile</h1>
    </header>

    <main class="space-y-6">
        <section class="bg-white rounded-2xl p-6 border border-gray-100 card-shadow" data-purpose="personal-info-section">
            <div class="flex justify-between items-start mb-6">
                <h2 class="text-sm font-bold text-gray-700">Personal Information</h2>
                <button onclick="openEditModal()" class="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-lg text-xs font-semibold text-gray-600 hover:bg-gray-50 transition-colors">Edit Profile</button>
            </div>
            <div class="flex flex-col md:flex-row gap-8 items-center md:items-start">
                <div class="relative">
                    <div class="w-24 h-24 rounded-2xl profile-avatar flex items-center justify-center text-white text-4xl font-bold"><?= strtoupper(substr($user['full_name'] ?? 'U', 0, 1)) ?></div>
                    <div class="absolute -bottom-1 -right-1 bg-white p-1 rounded-full border border-gray-200 shadow-sm">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                </div>

                <div class="flex-1 w-full grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white border border-gray-200 rounded-xl p-3">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Full Name</label>
                        <div class="text-sm font-semibold text-gray-700"><?= esc($user['full_name'] ?? '—') ?></div>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-xl p-3">
                        <div class="flex items-center gap-1 mb-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Email</label>
                        </div>
                        <div class="text-sm font-semibold text-gray-700"><?= esc($user['email'] ?? '—') ?></div>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-xl p-3 md:col-span-2">
                        <div class="flex items-center gap-1 mb-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Password</label>
                        </div>
                        <div class="text-sm font-semibold text-gray-700">••••••••</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white rounded-2xl p-6 border border-gray-100 card-shadow" data-purpose="statistics-section">
            <h2 class="text-sm font-bold text-gray-700 mb-6">TOEFL Statistics</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-brand-dark rounded-2xl p-6 text-white text-center flex flex-col items-center justify-center">
                    <div class="flex items-center gap-2 mb-2 opacity-80 text-xs">Best Score</div>
                    <div class="text-4xl font-bold"><?= $bestScore ?></div>
                    <div class="text-[10px] mt-1 opacity-70">out of 677</div>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl p-6 text-center flex flex-col items-center justify-center">
                    <div class="text-4xl font-bold text-gray-800"><?= $totalSimulations ?></div>
                    <div class="text-[10px] mt-1 text-gray-400">completed</div>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl p-6 text-center flex flex-col items-center justify-center">
                    <div class="text-4xl font-bold text-gray-800"><?= $latestScore ?></div>
                    <div class="text-[10px] mt-1 text-gray-400"><?= $latestDate ? date('F j, Y', strtotime($latestDate)) : '—' ?></div>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl p-6 text-center flex flex-col items-center justify-center">
                    <div class="flex items-center gap-2 mb-2 text-purple-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-2.293.707L5.586 15z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                        <span class="text-xs font-semibold">Listening</span>
                    </div>
                    <div class="text-4xl font-bold text-gray-800"><?= $avgListening ?></div>
                    <div class="text-[10px] mt-1 text-gray-400">/ 170</div>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl p-6 text-center flex flex-col items-center justify-center">
                    <div class="flex items-center gap-2 mb-2 text-green-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                        <span class="text-xs font-semibold">Structure</span>
                    </div>
                    <div class="text-4xl font-bold text-gray-800"><?= $avgStructure ?></div>
                    <div class="text-[10px] mt-1 text-gray-400">/ 140</div>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl p-6 text-center flex flex-col items-center justify-center">
                    <div class="flex items-center gap-2 mb-2 text-cyan-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                        <span class="text-xs font-semibold">Reading</span>
                    </div>
                    <div class="text-4xl font-bold text-gray-800"><?= $avgReading ?></div>
                    <div class="text-[10px] mt-1 text-gray-400">/ 227</div>
                </div>
            </div>
        </section>

        <section class="bg-white rounded-2xl p-6 border border-gray-100 card-shadow" data-purpose="achievements-section">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-sm font-bold text-gray-700">Achievements</h2>
                <span class="text-[10px] font-bold text-gray-400 uppercase"><?= count($recentAchievements) ?> earned</span>
            </div>
            <?php if (!empty($recentAchievements)): ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <?php foreach ($recentAchievements as $achievement): ?>
                        <div class="bg-[#f2f8f2] border border-green-100 rounded-2xl p-4 flex items-center gap-4">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center border border-gray-100 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                                    <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                                    <path d="M4 22h16"></path>
                                    <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                                    <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                                    <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-gray-700"><?= esc($achievement['title']) ?></div>
                                <div class="text-[10px] text-gray-400"><?= date('F j, Y', strtotime($achievement['unlocked_at'])) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-8 text-center">
                    <p class="text-gray-400 text-sm">No achievements earned yet. Start learning to unlock your first achievement!</p>
                </div>
            <?php endif; ?>
        </section>

    </main>
</main>

<!-- Edit Profile Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-800">Edit Profile</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <?php if (session('success')): ?>
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm mb-4"><?= esc(session('success')) ?></div>
        <?php endif; ?>
        <?php if (session('errors')): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm mb-4">
                <?php foreach (session('errors') as $e): ?><p><?= esc($e) ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form action="<?= site_url('/student/profile/update') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="full_name" value="<?= esc($user['full_name'] ?? '') ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary focus:border-transparent"
                           required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Phone</label>
                    <input type="text" name="phone" value="<?= esc($profile['phone'] ?? '') ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary focus:border-transparent"
                           placeholder="+62 812 3456 7890">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Target Score</label>
                    <input type="number" name="target_score" value="<?= esc($profile['target_score'] ?? 500) ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary focus:border-transparent"
                           min="310" max="677" required>
                    <p class="text-[10px] text-gray-400 mt-1">Range: 310 - 677</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Current Level</label>
                    <select name="current_level" 
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary focus:border-transparent"
                            required>
                        <option value="Beginner" <?= ($profile['current_level'] ?? '') === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                        <option value="Intermediate" <?= ($profile['current_level'] ?? '') === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                        <option value="Advanced" <?= ($profile['current_level'] ?? '') === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Bio</label>
                    <textarea name="bio" rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary focus:border-transparent"
                              placeholder="Tell us about yourself..."><?= esc($profile['bio'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeEditModal()" 
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                <button type="submit" 
                        class="flex-1 px-4 py-2 bg-brand-primary text-white rounded-lg text-sm font-semibold hover:bg-brand-dark transition-colors">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal() {
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editModal').classList.add('flex');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.getElementById('editModal').classList.remove('flex');
}

// Close modal when clicking outside
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});
</script>

<?= $this->endSection() ?>
