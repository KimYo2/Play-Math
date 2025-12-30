@extends('layouts.app')

@section('title', 'Quiz - ' . $quiz->title)

@section('content')
    <div class="relative min-h-screen font-sans selection:bg-purple-500 selection:text-white" x-data="quizApp()"
        x-init="init()">

        <!-- Sticky Header (Timer & Stats) -->
        <div class="sticky top-4 z-40 mx-auto max-w-6xl px-4 mb-8">
            <div class="rounded-3xl border border-white/20 bg-gray-900/80 backdrop-blur-xl shadow-2xl overflow-hidden p-4">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">

                    <!-- Quiz Title (Mobile Hidden) -->
                    <div class="hidden md:flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-600/20 text-2xl border border-purple-500/30 text-purple-300">
                            🎯
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-white leading-tight">
                                {{ \Illuminate\Support\Str::limit($quiz->title, 30) }}</h1>
                            <p class="text-xs text-white/50">Quiz sedang berlangsung</p>
                        </div>
                    </div>

                    <!-- Stats Container -->
                    <div class="flex items-center gap-3 md:gap-6 w-full md:w-auto justify-between md:justify-end">

                        <!-- Timer -->
                        <div
                            class="flex items-center gap-3 px-4 py-2 rounded-xl bg-gradient-to-r from-red-500/10 to-pink-500/10 border border-red-500/20 w-fit">
                            <span class="text-xl animate-pulse">⏰</span>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-red-300">Sisa Waktu</p>
                                <p class="text-xl font-black text-white tabular-nums tracking-wider"
                                    :class="timeRemaining <= 300 ? 'text-red-400 animate-pulse' : ''"
                                    x-text="formatTime(timeRemaining)"></p>
                            </div>
                        </div>

                        <!-- Progress -->
                        <div
                            class="flex items-center gap-3 px-4 py-2 rounded-xl bg-blue-500/10 border border-blue-500/20 w-fit">
                            <span class="text-xl">📊</span>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-blue-300">Progress</p>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-xl font-black text-white" x-text="answeredCount"></span>
                                    <span class="text-sm font-bold text-white/50">/ <span
                                            x-text="totalQuestions"></span></span>
                                </div>
                            </div>
                        </div>

                        <!-- Score (Hidden on small screens if too cramped) -->
                        <div
                            class="hidden sm:flex items-center gap-3 px-4 py-2 rounded-xl bg-green-500/10 border border-green-500/20 w-fit">
                            <span class="text-xl">⭐</span>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-green-300">Poin</p>
                                <p class="text-xl font-black text-white" x-text="currentScore"></p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Progress Bar Line -->
                <div class="absolute bottom-0 left-0 w-full h-1 bg-white/10">
                    <div class="h-full bg-gradient-to-r from-purple-500 to-pink-500 transition-all duration-1000 ease-out"
                        :style="`width: ${(answeredCount / totalQuestions * 100)}%`"></div>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-4xl px-4 pb-20 space-y-8 relative z-10">

            <!-- Warning Message -->
            <div x-show="showAutoSubmitWarning" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                class="p-4 bg-red-500/20 border border-red-500/50 backdrop-blur-md rounded-2xl flex items-center gap-4 animate-pulse shadow-[0_0_20px_rgba(239,68,68,0.2)]">
                <span class="text-3xl">⚠️</span>
                <div>
                    <p class="font-bold text-red-200">Waktu Hampir Habis!</p>
                    <p class="text-sm text-red-100/80">Quiz akan otomatis dikumpulkan dalam <span
                            class="font-bold text-white" x-text="timeRemaining"></span> detik.</p>
                </div>
            </div>

            <!-- Questions List -->
            <template x-for="(question, index) in questions" :key="question.id">
                <div class="group relative rounded-3xl border border-white/10 bg-white/5 backdrop-blur-md overflow-hidden transition-all duration-500 hover:bg-white/10 hover:border-purple-500/30 hover:shadow-2xl"
                    :class="userAnswers[question.id] ? 'border-green-500/50 ring-1 ring-green-500/30' : ''"
                    :id="'q-' + question.id">

                    <!-- Question Number & Header -->
                    <div class="relative bg-white/5 px-6 py-4 border-b border-white/5 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-purple-500/20 text-sm font-bold text-purple-300 border border-purple-500/30">
                                <span x-text="index + 1"></span>
                            </span>
                            <span class="text-xs font-bold uppercase tracking-wider text-white/40">Pertanyaan</span>
                        </div>
                        <div
                            class="px-3 py-1 rounded-full bg-white/5 border border-white/10 text-xs font-bold text-white/60">
                            <span x-text="question.score"></span> Poin
                        </div>
                    </div>

                    <div class="p-6 md:p-8">
                        <!-- Question Text -->
                        <h3 class="text-xl md:text-2xl font-bold text-white mb-8 leading-relaxed"
                            x-text="question.question_text"></h3>

                        <!-- Options Grid -->
                        <div class="grid gap-3">
                            <template x-for="option in ['A', 'B', 'C', 'D']" :key="option">
                                <button @click="selectAnswer(question.id, option, question.score)"
                                    :disabled="timeRemaining <= 0"
                                    class="relative w-full text-left p-4 rounded-xl border transition-all duration-200 group/option overflow-hidden"
                                    :class="[
                                            userAnswers[question.id] === option 
                                                ? 'bg-gradient-to-r from-purple-600 to-indigo-600 border-transparent shadow-lg text-white scale-[1.01]' 
                                                : 'bg-black/20 border-white/10 text-white/80 hover:bg-white/10 hover:border-white/30 hover:text-white'
                                        ]">

                                    <!-- Selection Indicator -->
                                    <div class="flex items-center gap-4 relative z-10">
                                        <span
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg font-bold text-lg transition-colors duration-200"
                                            :class="userAnswers[question.id] === option ? 'bg-white text-purple-600 shadow-inner' : 'bg-white/10 text-white/50 group-hover/option:bg-white/20 group-hover/option:text-white'">
                                            <span x-text="option"></span>
                                        </span>
                                        <span class="text-base md:text-lg font-medium"
                                            x-text="getOptionText(question, option)"></span>

                                        <!-- Checkmark -->
                                        <span x-show="userAnswers[question.id] === option" x-transition.scale
                                            class="ml-auto text-xl">
                                            ✨
                                        </span>
                                    </div>

                                    <!-- Glow Effect -->
                                    <div x-show="userAnswers[question.id] === option"
                                        class="absolute inset-0 bg-gradient-to-r from-white/10 to-transparent opacity-50">
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Submit Section -->
            <div
                class="fixed bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-gray-900 via-gray-900/90 to-transparent z-50 md:sticky md:bottom-4 md:bg-none pointer-events-none flex justify-center">
                <div class="pointer-events-auto flex gap-4 w-full max-w-4xl">
                    <a href="{{ route('home') }}"
                        class="px-6 py-4 rounded-2xl font-bold bg-white/10 text-gray-400 border border-white/10 hover:bg-white/20 hover:text-white transition-all backdrop-blur-md">
                        Batal
                    </a>

                    <button type="button" @click="submitQuiz()" :disabled="timeRemaining <= 0 || isSubmitting"
                        class="flex-1 relative overflow-hidden px-8 py-4 rounded-2xl font-black text-lg text-white shadow-xl transition-all hover:scale-[1.02] active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed group"
                        :class="isSubmitting ? 'bg-gray-600' : 'bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-400 hover:to-emerald-500'">

                        <div
                            class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        </div>

                        <span x-show="!isSubmitting" class="relative flex items-center justify-center gap-2">
                            <span>🚀</span> Selesaikan & Kumpulkan
                        </span>
                        <span x-show="isSubmitting" class="relative flex items-center justify-center gap-2">
                            <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"
                                    fill="none"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Menyimpan...
                        </span>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <script>
        function quizApp() {
            return {
                questions: @json($questions),
                userAnswers: {},
                timeRemaining: {{ $timeRemaining }},
                timeLimit: {{ $timeLimit }},
                totalQuestions: {{ $totalQuestions }},
                answeredCount: 0,
                currentScore: {{ $currentScore }},
                maxScore: {{ $quiz->max_score ?? 100 }},
                quizId: {{ $quiz->id }},
                isSubmitting: false,
                showAutoSubmitWarning: false,
                timerWarning: '',
                timerInterval: null,

                init() {
                    // Ensure timeRemaining is an integer
                    this.timeRemaining = Math.floor(this.timeRemaining);

                    const saved = localStorage.getItem(`quiz_${this.quizId}_answers`);
                    if (saved) {
                        this.userAnswers = JSON.parse(saved);
                        this.updateAnsweredCount();
                    }
                    this.startTimer();
                    setInterval(() => this.checkExpired(), 5000);
                },

                startTimer() {
                    this.timerInterval = setInterval(() => {
                        if (this.timeRemaining > 0) {
                            this.timeRemaining = Math.floor(this.timeRemaining) - 1;
                            this.updateTimerWarning();
                            if (this.timeRemaining <= 0) {
                                this.autoSubmitQuiz();
                            }
                        }
                    }, 1000);
                },

                updateTimerWarning() {
                    const time = Math.floor(this.timeRemaining);
                    if (time <= 0) {
                        this.timerWarning = 'Waktu habis! Menyimpan jawaban...';
                        this.showAutoSubmitWarning = true;
                    } else if (time <= 300) {
                        const mins = Math.floor(time / 60);
                        const secs = Math.floor(time % 60);
                        this.timerWarning = `${mins}m ${secs}s tersisa`;
                        this.showAutoSubmitWarning = true;
                    } else {
                        this.showAutoSubmitWarning = false;
                        const mins = Math.floor(time / 60);
                        const secs = Math.floor(time % 60);
                        this.timerWarning = `${mins}m ${secs}s`;
                    }
                },

                formatTime(seconds) {
                    const time = Math.floor(seconds);
                    const mins = Math.floor(time / 60);
                    const secs = Math.floor(time % 60);
                    return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
                },

                selectAnswer(questionId, option, score) {
                    if (this.timeRemaining <= 0) return;
                    this.userAnswers[questionId] = option;
                    localStorage.setItem(`quiz_${this.quizId}_answers`, JSON.stringify(this.userAnswers));
                    this.updateAnsweredCount();
                    this.saveAnswerToServer(questionId, option, score);
                },

                saveAnswerToServer(questionId, answer, score) {
                    if (!answer || answer.trim() === '') {
                        console.warn(`Empty answer for question ${questionId}, skipping save`);
                        return Promise.resolve({ success: false, message: 'Answer is empty' });
                    }

                    return fetch('{{ route("quizzes.answer.store") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            quiz_id: this.quizId,
                            question_id: questionId,
                            answer: String(answer).trim(),
                            time_spent: Math.max(0, {{ $timeLimit }} - this.timeRemaining),
                        }),
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                this.currentScore = data.total_score;
                            }
                            return data;
                        })
                        .catch(err => {
                            console.error('Error saving answer:', err);
                            return { success: false, error: err.message || err };
                        });
                },

                updateAnsweredCount() {
                    this.answeredCount = Object.keys(this.userAnswers).length;
                },

                getOptionText(question, option) {
                    return question[`option_${option.toLowerCase()}`];
                },

                async submitQuiz() {
                    if (this.isSubmitting) return;
                    this.isSubmitting = true;
                    clearInterval(this.timerInterval);

                    try {
                        const savedAnswers = localStorage.getItem(`quiz_${this.quizId}_answers`);
                        if (savedAnswers) {
                            const answers = JSON.parse(savedAnswers);
                            const savePromises = [];

                            for (const [questionId, answer] of Object.entries(answers)) {
                                const question = this.questions.find(q => q.id == questionId);
                                if (question && answer) {
                                    savePromises.push(
                                        this.saveAnswerToServer(parseInt(questionId), answer, question.score)
                                    );
                                }
                            }
                            await Promise.allSettled(savePromises);
                        }

                        await new Promise(resolve => setTimeout(resolve, 800));

                        const response = await fetch('{{ route("quizzes.submit") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ quiz_id: this.quizId }),
                        });

                        const data = await response.json();

                        if (data.success) {
                            localStorage.removeItem(`quiz_${this.quizId}_answers`);
                            this.showResultModal(data);
                        } else {
                            alert(data.message || 'Terjadi kesalahan saat menyimpan quiz');
                        }
                    } catch (error) {
                        console.error('Error submitting quiz:', error);
                        alert('Terjadi kesalahan saat menyimpan quiz. Pastikan koneksi internet Anda stabil.');
                    } finally {
                        this.isSubmitting = false;
                    }
                },

                async autoSubmitQuiz() {
                    clearInterval(this.timerInterval);
                    this.isSubmitting = true;

                    try {
                        const savedAnswers = localStorage.getItem(`quiz_${this.quizId}_answers`);
                        if (savedAnswers) {
                            const answers = JSON.parse(savedAnswers);
                            const savePromises = [];

                            for (const [questionId, answer] of Object.entries(answers)) {
                                const question = this.questions.find(q => q.id == questionId);
                                if (question && answer) {
                                    savePromises.push(
                                        this.saveAnswerToServer(parseInt(questionId), answer, question.score)
                                    );
                                }
                            }
                            await Promise.allSettled(savePromises);
                        }

                        await new Promise(resolve => setTimeout(resolve, 500));

                        const response = await fetch('{{ route("quizzes.submit") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ quiz_id: this.quizId }),
                        });

                        const data = await response.json();

                        if (data.success) {
                            localStorage.removeItem(`quiz_${this.quizId}_answers`);
                            this.showResultModal(data);
                        }
                    } catch (error) {
                        console.error('Error auto-submitting quiz:', error);
                    }
                },

                async checkExpired() {
                    try {
                        const response = await fetch('{{ route("quizzes.check-expired") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ quiz_id: this.quizId }),
                        });

                        const data = await response.json();
                        if (data.expired && this.timeRemaining > 0) {
                            this.timeRemaining = 0;
                            this.autoSubmitQuiz();
                        }
                    } catch (error) {
                        console.error('Error checking expiration:', error);
                    }
                },

                showResultModal(data) {
                    const resultHTML = `
                        <div class="fixed inset-0 bg-black/80 backdrop-blur-md z-50 flex items-center justify-center p-4 transition-all duration-500">
                            <div class="bg-gray-900 border border-white/10 rounded-[2rem] shadow-2xl max-w-lg w-full p-8 transform scale-100 animate-bounce-in relative overflow-hidden">
                                <!-- Background Glow -->
                                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-64 h-64 bg-purple-500/20 rounded-full blur-[80px]"></div>

                                <div class="relative z-10 text-center">
                                    ${data.is_passing ? `
                                        <div class="mx-auto w-28 h-28 bg-gradient-to-br from-green-400 to-emerald-600 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-green-500/30 animate-bounce">
                                            <span class="text-6xl">🏆</span>
                                        </div>
                                        <h2 class="text-4xl font-black text-white mb-2 tracking-tight">Luar Biasa!</h2>
                                        <p class="text-lg text-white/70 mb-8">Anda lulus dengan skor <strong class="text-green-400">${data.percentage}%</strong></p>
                                    ` : `
                                        <div class="mx-auto w-28 h-28 bg-gradient-to-br from-orange-400 to-red-600 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-red-500/30">
                                            <span class="text-6xl">💪</span>
                                        </div>
                                        <h2 class="text-4xl font-black text-white mb-2 tracking-tight">Tetap Semangat!</h2>
                                        <p class="text-lg text-white/70 mb-8">Skor Anda <strong class="text-orange-400">${data.percentage}%</strong>. Coba lagi ya!</p>
                                    `}

                                    <div class="bg-white/5 rounded-2xl p-6 mb-8 border border-white/10 backdrop-blur-sm">
                                        <div class="grid grid-cols-2 gap-6 relative">
                                            <!-- Vertical Divider -->
                                            <div class="absolute inset-y-0 left-1/2 w-px bg-white/10"></div>

                                            <div class="text-center">
                                                <p class="text-xs font-bold uppercase tracking-wider text-green-400 mb-1">Benar</p>
                                                <p class="text-4xl font-black text-white">${data.correct_count}</p>
                                            </div>
                                            <div class="text-center">
                                                <p class="text-xs font-bold uppercase tracking-wider text-red-400 mb-1">Salah</p>
                                                <p class="text-4xl font-black text-white">${data.wrong_count}</p>
                                            </div>
                                        </div>
                                        <div class="mt-6 pt-6 border-t border-white/10">
                                            <p class="text-xs font-bold uppercase tracking-wider text-white/50 mb-2">Total Skor Akhir</p>
                                            <p class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">${data.score}/${data.max_score}</p>
                                        </div>
                                    </div>

                                    ${data.xp_earned > 0 ? `
                                        <div class="bg-gradient-to-r from-yellow-500/20 to-orange-500/20 border border-yellow-500/30 rounded-2xl p-4 mb-8 flex items-center justify-center gap-3 animate-pulse">
                                            <span class="text-2xl">✨</span>
                                            <span class="font-bold text-yellow-300 text-lg">+${data.xp_earned} XP Ditambahkan Kedalam Akun Anda</span>
                                            <span class="text-2xl">✨</span>
                                        </div>
                                    ` : ''}

                                    <div class="flex gap-4">
                                        <a href="{{ route('home') }}" class="flex-1 py-4 px-6 bg-white/10 text-white rounded-xl font-bold hover:bg-white/20 border border-white/10 transition-all">
                                            Ke Dashboard
                                        </a>
                                        <a href="{{ route('quizzes.index') }}" class="flex-1 py-4 px-6 bg-purple-600 text-white rounded-xl font-bold hover:bg-purple-700 shadow-lg shadow-purple-600/30 transition-all">
                                            Lanjut Belajar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    document.body.insertAdjacentHTML('beforeend', resultHTML);
                }
            };
        }
    </script>

    <style>
        @keyframes bounce-in {
            0% {
                transform: scale(0.3);
                opacity: 0;
            }

            50% {
                transform: scale(1.05);
            }

            70% {
                transform: scale(0.9);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .animate-bounce-in {
            animation: bounce-in 0.6s ease-out;
        }
    </style>
@endsection