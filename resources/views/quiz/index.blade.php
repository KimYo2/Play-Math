@extends('layouts.app')

@section('title', 'Daftar Quiz - Play Math')

@section('content')
    <div class="relative font-sans selection:bg-purple-500 selection:text-white" x-data="quizFilter()">

        <div class="mx-auto max-w-7xl px-4 py-8">
            <!-- Header -->
            <div class="mb-10 text-center md:text-left">
                <div
                    class="inline-flex items-center gap-2 mb-2 px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 text-xs font-bold uppercase tracking-widest border border-purple-500/30">
                    🎮 Quiz Arena
                </div>
                <h1
                    class="text-4xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-white via-purple-100 to-white drop-shadow-sm mb-4">
                    Semua Quiz
                </h1>
                <p class="text-lg text-white/70 max-w-2xl">
                    Uji kemampuanmu, pecahkan rekor, dan kumpulkan XP sebanyak-banyaknya!
                </p>
            </div>

            <!-- Filters -->
            <div class="mb-10 p-1 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md relative z-[50]">
                <div class="grid gap-4 md:grid-cols-2 p-4">
                    <!-- Module Filter (Custom Dropdown) -->
                    <div class="relative z-[10]" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" type="button"
                            class="w-full flex items-center justify-between rounded-xl border border-white/10 bg-black/20 px-4 py-3.5 text-sm font-bold text-white shadow-sm hover:bg-black/30 focus:border-purple-500 focus:bg-black/40 focus:ring-4 focus:ring-purple-500/20 transition-all outline-none cursor-pointer">
                            <div class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                                </svg>
                                <span x-text="selectedModule ? getModuleName(selectedModule) : '📚 Semua Modul'"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white/50 transition-transform" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                            class="absolute z-[100] mt-2 w-full rounded-xl border border-white/20 bg-gray-900/95 backdrop-blur-xl shadow-2xl overflow-hidden">
                            
                            <!-- Header -->
                            <div class="bg-gradient-to-r from-purple-600 to-blue-600 px-4 py-3 border-b border-white/10">
                                <div class="flex items-center gap-2 text-white font-bold text-sm">
                                    <span class="text-lg">📚</span>
                                    <span>Pilih Modul</span>
                                </div>
                            </div>

                            <!-- Options -->
                            <div class="max-h-64 overflow-y-auto custom-scrollbar">
                                <button @click="selectedModule = ''; filterQuizzes(); open = false" type="button"
                                    class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-white hover:bg-purple-500/20 transition-colors border-b border-white/5"
                                    :class="{ 'bg-purple-500/30': !selectedModule }">
                                    <span class="text-lg">🌐</span>
                                    <span>Semua Modul</span>
                                    <span x-show="!selectedModule" class="ml-auto text-purple-400">✓</span>
                                </button>

                                @foreach($modules as $module)
                                <button @click="selectedModule = '{{ $module->id }}'; filterQuizzes(); open = false" type="button"
                                    class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-white hover:bg-purple-500/20 transition-colors border-b border-white/5 last:border-0"
                                    :class="{ 'bg-purple-500/30': selectedModule == '{{ $module->id }}' }">
                                    <span class="text-lg">📖</span>
                                    <span>{{ $module->title }}</span>
                                    <span x-show="selectedModule == '{{ $module->id }}'" class="ml-auto text-purple-400">✓</span>
                                </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Status Filter (Custom Dropdown) -->
                    <div class="relative z-[10]" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" type="button"
                            class="w-full flex items-center justify-between rounded-xl border border-white/10 bg-black/20 px-4 py-3.5 text-sm font-bold text-white shadow-sm hover:bg-black/30 focus:border-blue-500 focus:bg-black/40 focus:ring-4 focus:ring-blue-500/20 transition-all outline-none cursor-pointer">
                            <div class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span x-text="selectedStatus ? getStatusName(selectedStatus) : '🎯 Semua Status'"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white/50 transition-transform" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                            class="absolute z-[100] mt-2 w-full rounded-xl border border-white/20 bg-gray-900/95 backdrop-blur-xl shadow-2xl overflow-hidden">
                            
                            <!-- Header -->
                            <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-4 py-3 border-b border-white/10">
                                <div class="flex items-center gap-2 text-white font-bold text-sm">
                                    <span class="text-lg">🎯</span>
                                    <span>Pilih Status</span>
                                </div>
                            </div>

                            <!-- Options -->
                            <div class="overflow-hidden">
                                <button @click="selectedStatus = ''; filterQuizzes(); open = false" type="button"
                                    class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-white hover:bg-blue-500/20 transition-colors border-b border-white/5"
                                    :class="{ 'bg-blue-500/30': !selectedStatus }">
                                    <span class="text-lg">🌐</span>
                                    <span>Semua Status</span>
                                    <span x-show="!selectedStatus" class="ml-auto text-blue-400">✓</span>
                                </button>

                                <button @click="selectedStatus = 'not_attempted'; filterQuizzes(); open = false" type="button"
                                    class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-white hover:bg-blue-500/20 transition-colors border-b border-white/5"
                                    :class="{ 'bg-blue-500/30': selectedStatus == 'not_attempted' }">
                                    <span class="text-lg">✨</span>
                                    <span>Belum Dikerjakan</span>
                                    <span x-show="selectedStatus == 'not_attempted'" class="ml-auto text-blue-400">✓</span>
                                </button>

                                <button @click="selectedStatus = 'attempted'; filterQuizzes(); open = false" type="button"
                                    class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-white hover:bg-blue-500/20 transition-colors border-b border-white/5"
                                    :class="{ 'bg-blue-500/30': selectedStatus == 'attempted' }">
                                    <span class="text-lg">📝</span>
                                    <span>Sudah Dikerjakan</span>
                                    <span x-show="selectedStatus == 'attempted'" class="ml-auto text-blue-400">✓</span>
                                </button>

                                <button @click="selectedStatus = 'passed'; filterQuizzes(); open = false" type="button"
                                    class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-white hover:bg-blue-500/20 transition-colors"
                                    :class="{ 'bg-blue-500/30': selectedStatus == 'passed' }">
                                    <span class="text-lg">✅</span>
                                    <span>Lulus</span>
                                    <span x-show="selectedStatus == 'passed'" class="ml-auto text-blue-400">✓</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Filters Display -->
                <div x-show="selectedModule || selectedStatus" x-transition class="px-4 pb-4 flex flex-wrap gap-2">
                    <span class="text-xs text-white/50 font-bold">Filter aktif:</span>
                    <template x-if="selectedModule">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 text-xs font-bold border border-purple-500/30">
                            <span x-text="getModuleName(selectedModule)"></span>
                            <button @click="selectedModule = ''; filterQuizzes()" class="hover:text-white transition-colors">✕</button>
                        </span>
                    </template>
                    <template x-if="selectedStatus">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-xs font-bold border border-blue-500/30">
                            <span x-text="getStatusName(selectedStatus)"></span>
                            <button @click="selectedStatus = ''; filterQuizzes()" class="hover:text-white transition-colors">✕</button>
                        </span>
                    </template>
                </div>
            </div>

            <!-- Quiz Grid -->
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <template x-for="quiz in filteredQuizzes" :key="quiz.id">
                    <div
                        class="group relative flex h-full flex-col overflow-hidden rounded-3xl border border-white/10 bg-white/5 backdrop-blur-md transition-all duration-300 hover:bg-white/10 hover:border-purple-500/50 hover:-translate-y-2 hover:shadow-2xl hover:shadow-purple-900/30">

                        <!-- Header with Gradient -->
                        <div class="relative bg-gradient-to-br from-purple-600 to-indigo-600 px-6 py-6 overflow-hidden">
                            <!-- Decorative Shapes -->
                            <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-white/10 blur-xl"></div>
                            <div class="absolute -left-4 -bottom-4 h-20 w-20 rounded-full bg-black/10 blur-lg"></div>

                            <div class="relative z-10">
                                <div class="flex justify-between items-start mb-2">
                                    <span
                                        class="px-2 py-0.5 rounded bg-black/20 text-[10px] font-bold uppercase tracking-wider text-white/80 border border-white/10 backdrop-blur-sm">
                                        Quiz
                                    </span>
                                    <span x-show="quiz.is_completed"
                                        class="flex items-center gap-1 rounded-full bg-green-500/20 px-2 py-0.5 text-[10px] font-bold text-green-200 border border-green-500/30 backdrop-blur-sm shadow-[0_0_10px_rgba(34,197,94,0.3)]">
                                        <span>✓</span> Selesai
                                    </span>
                                    <span x-show="!quiz.is_completed"
                                        class="flex items-center gap-1 rounded-full bg-yellow-500/20 px-2 py-0.5 text-[10px] font-bold text-yellow-200 border border-yellow-500/30 backdrop-blur-sm shadow-[0_0_10px_rgba(234,179,8,0.3)]">
                                        ✨ Baru
                                    </span>
                                </div>
                                <h3 class="text-xl font-black text-white leading-tight drop-shadow-md mb-1" x-text="quiz.title"></h3>
                            </div>
                        </div>

                        <!-- Body -->
                        <div class="flex flex-1 flex-col gap-4 p-6">
                            <div x-show="quiz.module" class="flex items-center gap-2 text-xs font-bold text-blue-300">
                                <span>📚</span> <span x-text="quiz.module"></span>
                            </div>

                            <p x-show="quiz.description" class="text-xs text-white/60 line-clamp-2 leading-relaxed" x-text="quiz.description"></p>

                            <!-- Stats Grid -->
                            <div class="grid grid-cols-3 gap-2 py-2">
                                <div
                                    class="rounded-xl bg-white/5 border border-white/10 p-2 text-center group-hover:bg-white/10 transition-colors">
                                    <p class="text-[10px] uppercase tracking-wider text-white/40 font-bold mb-1">Soal</p>
                                    <p class="text-base font-black text-blue-400" x-text="quiz.question_count"></p>
                                </div>
                                <div
                                    class="rounded-xl bg-white/5 border border-white/10 p-2 text-center group-hover:bg-white/10 transition-colors">
                                    <p class="text-[10px] uppercase tracking-wider text-white/40 font-bold mb-1">Waktu</p>
                                    <span class="text-base font-black text-green-400">15</span>
                                    <span class="text-[10px] text-green-400/70">m</span>
                                </div>
                                <div
                                    class="rounded-xl bg-white/5 border border-white/10 p-2 text-center group-hover:bg-white/10 transition-colors">
                                    <p class="text-[10px] uppercase tracking-wider text-white/40 font-bold mb-1">Poin</p>
                                    <p class="text-base font-black text-amber-400" x-text="quiz.max_score"></p>
                                </div>
                            </div>

                            <!-- Passing Grade & Score -->
                            <div class="space-y-2">
                                <div
                                    class="flex justify-between items-center rounded-lg bg-white/5 px-3 py-2 border border-dashed border-white/10">
                                    <span class="text-xs font-medium text-white/50">Nilai Lulus</span>
                                    <span class="text-xs font-bold text-white" x-text="quiz.passing_score + '%'"></span>
                                </div>

                                <div x-show="quiz.user_score !== null"
                                    class="flex justify-between items-center rounded-lg bg-green-500/10 px-3 py-2 border border-green-500/20">
                                    <span class="text-xs font-bold text-green-400">Skor Kamu</span>
                                    <span class="text-sm font-black text-green-300" x-text="quiz.user_score"></span>
                                </div>
                            </div>

                            <a :href="quiz.url"
                                class="mt-auto relative overflow-hidden flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 px-4 py-3 text-sm font-bold text-white shadow-lg transition-all hover:scale-[1.02] hover:shadow-purple-600/40 active:scale-95 group/btn">

                                <!-- Shine Effect -->
                                <div
                                    class="absolute inset-0 -translate-x-full group-hover/btn:animate-[shimmer_1.5s_infinite] bg-gradient-to-r from-transparent via-white/20 to-transparent z-10">
                                </div>

                                <template x-if="quiz.is_completed">
                                    <span>🔄 Ulangi Quiz</span>
                                </template>
                                <template x-if="!quiz.is_completed">
                                    <span>🚀 Mulai Quiz</span>
                                </template>
                            </a>
                        </div>
                    </div>
                </template>

                <!-- Empty State -->
                <div x-show="filteredQuizzes.length === 0" class="col-span-full rounded-3xl border border-dashed border-white/20 bg-white/5 p-12 text-center">
                    <div class="text-6xl mb-4 opacity-30">🔍</div>
                    <h3 class="text-xl font-bold text-white mb-2">Tidak Ada Quiz Ditemukan</h3>
                    <p class="text-white/60 mb-4">Coba ubah filter atau pilih modul lain</p>
                    <button @click="selectedModule = ''; selectedStatus = ''; filterQuizzes()" 
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-purple-500/20 text-purple-300 text-sm font-bold hover:bg-purple-500/30 transition-colors border border-purple-500/30">
                        🔄 Reset Filter
                    </button>
                </div>
            </div>

            <div class="mt-10">
                <a href="{{ route('dashboard') }}"
                    class="group inline-flex items-center gap-2 rounded-xl bg-white/10 px-5 py-3 text-sm font-bold text-white border border-white/20 hover:bg-white/20 hover:scale-105 transition-all duration-300 backdrop-blur-md shadow-lg">
                    <span class="group-hover:-translate-x-1 transition-transform">←</span>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <style>
        @keyframes shimmer {
            100% {
                transform: translateX(100%);
            }
        }

        /* Custom Scrollbar for Dropdown */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(147, 51, 234, 0.5);
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(147, 51, 234, 0.7);
        }
    </style>

    <script>
        function quizFilter() {
            return {
                selectedModule: '',
                selectedStatus: '',
                allQuizzes: @json($quizzes->items()),
                modules: @json($modules),
                userAttempts: @json($userAttempts),
                filteredQuizzes: [],

                init() {
                    this.processQuizzes();
                    this.filterQuizzes();
                },

                processQuizzes() {
                    this.allQuizzes = this.allQuizzes.map(quiz => {
                        const userScore = this.userAttempts[quiz.id] || null;
                        const isCompleted = userScore !== null;
                        
                        return {
                            ...quiz,
                            module: quiz.lesson?.module?.title || null,
                            module_id: quiz.lesson?.module?.id || null,
                            description: quiz.description || '',
                            question_count: quiz.questions?.length || 0,
                            max_score: quiz.max_score || 100,
                            passing_score: quiz.passing_score || 70,
                            user_score: userScore,
                            is_completed: isCompleted,
                            is_passed: userScore !== null && userScore >= (quiz.passing_score || 70),
                            url: `/quizzes/${quiz.id}`
                        };
                    });
                },

                filterQuizzes() {
                    let filtered = [...this.allQuizzes];

                    // Filter by module
                    if (this.selectedModule) {
                        filtered = filtered.filter(quiz => quiz.module_id == this.selectedModule);
                    }

                    // Filter by status
                    if (this.selectedStatus === 'not_attempted') {
                        filtered = filtered.filter(quiz => !quiz.is_completed);
                    } else if (this.selectedStatus === 'attempted') {
                        filtered = filtered.filter(quiz => quiz.is_completed);
                    } else if (this.selectedStatus === 'passed') {
                        filtered = filtered.filter(quiz => quiz.is_passed);
                    }

                    this.filteredQuizzes = filtered;
                },

                getModuleName(moduleId) {
                    const module = this.modules.find(m => m.id == moduleId);
                    return module ? module.title : '';
                },

                getStatusName(status) {
                    const statusMap = {
                        'not_attempted': 'Belum Dikerjakan',
                        'attempted': 'Sudah Dikerjakan',
                        'passed': 'Lulus'
                    };
                    return statusMap[status] || '';
                }
            }
        }
    </script>
@endsection