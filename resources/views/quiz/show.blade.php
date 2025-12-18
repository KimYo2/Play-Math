@extends('layouts.app')

@section('title', 'Quiz - ' . $quiz->title)

@section('content')
    <div class="max-w-6xl mx-auto py-8 px-4" x-data="quizApp()" x-init="init()">
        <!-- Header -->
        <div
            class="bg-gradient-to-r from-purple-600 via-pink-600 to-orange-600 rounded-3xl shadow-2xl p-8 mb-8 text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-4 mb-4">
                    <div
                        class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-4xl animate-bounce">
                        🎯
                    </div>
                    <div>
                        <h1 class="text-4xl font-bold mb-2">{{ $quiz->title }}</h1>
                        <p class="text-lg opacity-95">{{ $quiz->description ?? 'Jawab semua pertanyaan dengan benar!' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Timer Card -->
            <div
                class="bg-gradient-to-br from-red-500 to-pink-500 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center gap-3 mb-3">
                    <span class="text-3xl animate-pulse">⏰</span>
                    <p class="text-lg font-bold">Sisa Waktu</p>
                </div>
                <div class="text-5xl font-bold mb-2" :class="timeRemaining <= 300 ? 'animate-pulse' : ''">
                    <span x-text="formatTime(timeRemaining)"></span>
                </div>
                <div class="h-3 bg-white/30 rounded-full overflow-hidden">
                    <div class="h-full bg-white rounded-full transition-all duration-300"
                        :style="`width: ${(timeRemaining / timeLimit * 100)}%`">
                    </div>
                </div>
                <p class="text-sm mt-2 opacity-90" x-text="timerWarning"></p>
            </div>

            <!-- Progress Card -->
            <div
                class="bg-gradient-to-br from-purple-500 to-indigo-500 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center gap-3 mb-3">
                    <span class="text-3xl">📊</span>
                    <p class="text-lg font-bold">Progress</p>
                </div>
                <div class="text-5xl font-bold mb-2">
                    <span x-text="answeredCount"></span>/<span x-text="totalQuestions"></span>
                </div>
                <div class="h-3 bg-white/30 rounded-full overflow-hidden">
                    <div class="h-full bg-white rounded-full transition-all duration-300"
                        :style="`width: ${(answeredCount / totalQuestions * 100)}%`">
                    </div>
                </div>
                <p class="text-sm mt-2 opacity-90" x-text="`${Math.round(answeredCount / totalQuestions * 100)}% Selesai`">
                </p>
            </div>

            <!-- Score Card -->
            <div
                class="bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center gap-3 mb-3">
                    <span class="text-3xl">⭐</span>
                    <p class="text-lg font-bold">Skor Saat Ini</p>
                </div>
                <div class="text-5xl font-bold mb-2">
                    <span x-text="currentScore"></span>
                </div>
                <p class="text-sm opacity-90">dari <span x-text="maxScore"></span> poin</p>
                <p class="text-xs mt-1 opacity-75" x-text="`${Math.round(currentScore / maxScore * 100)}%`"></p>
            </div>
        </div>

        <!-- Warning Message -->
        <div x-show="showAutoSubmitWarning" x-transition
            class="mb-6 p-5 bg-gradient-to-r from-red-500 to-orange-500 text-white rounded-2xl shadow-xl border-4 border-red-300 animate-pulse">
            <div class="flex items-center gap-3">
                <span class="text-3xl">⚠️</span>
                <div>
                    <p class="font-bold text-lg">Peringatan!</p>
                    <p>Waktu Anda hampir habis. Quiz akan otomatis disimpan dalam <span class="font-bold"
                            x-text="timeRemaining"></span> detik.</p>
                </div>
            </div>
        </div>

        <!-- Questions Container -->
        <div class="space-y-6">
            <template x-for="(question, index) in questions" :key="question.id">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border-l-8 transition-all duration-300 hover:shadow-2xl"
                    :class="userAnswers[question.id] ? 'border-green-500' : 'border-gray-300'">

                    <!-- Question Header -->
                    <div class="bg-gradient-to-r from-blue-500 to-cyan-500 p-6 text-white">
                        <div class="flex justify-between items-start">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center font-bold text-xl">
                                    <span x-text="index + 1"></span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold opacity-90 mb-1">
                                        Soal <span x-text="index + 1"></span> dari <span x-text="totalQuestions"></span>
                                    </p>
                                    <h3 class="text-xl font-bold" x-text="question.question_text"></h3>
                                </div>
                            </div>
                            <div class="text-right bg-white/20 backdrop-blur-sm rounded-xl px-4 py-2">
                                <p class="text-2xl font-bold" x-text="`${question.score}`"></p>
                                <p class="text-xs opacity-90">Poin</p>
                            </div>
                        </div>
                    </div>

                    <!-- Answer Options -->
                    <div class="p-6 space-y-3">
                        <template x-for="option in ['A', 'B', 'C', 'D']" :key="option">
                            <button @click="selectAnswer(question.id, option, question.score)"
                                :disabled="timeRemaining <= 0" :class="[
                                        'w-full text-left p-5 rounded-xl border-4 transition-all duration-300 transform hover:scale-102',
                                        userAnswers[question.id] === option
                                            ? 'border-green-500 bg-green-50 dark:bg-green-900/30 shadow-lg scale-102'
                                            : 'border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 hover:border-blue-400 hover:shadow-md',
                                        timeRemaining <= 0 ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer hover:-translate-y-1'
                                    ]">
                                <div class="flex items-center gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="flex items-center justify-center w-10 h-10 rounded-full font-bold text-lg transition-all duration-300"
                                            :class="userAnswers[question.id] === option
                                                    ? 'bg-green-500 text-white scale-110'
                                                    : 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300'">
                                            <span x-text="option"></span>
                                        </div>
                                    </div>
                                    <div class="flex-grow">
                                        <p class="font-semibold text-gray-800 dark:text-gray-200 text-lg"
                                            x-text="getOptionText(question, option)"></p>
                                    </div>
                                    <div x-show="userAnswers[question.id] === option" class="flex-shrink-0">
                                        <span class="text-3xl animate-bounce">✓</span>
                                    </div>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        <!-- Submit Button -->
        <div class="mt-8 flex gap-4">
            <button type="button" @click="submitQuiz()" :disabled="timeRemaining <= 0 || isSubmitting" :class="[
                        'flex-1 py-4 px-8 rounded-2xl font-bold text-lg transition-all duration-300 shadow-xl',
                        'disabled:opacity-50 disabled:cursor-not-allowed',
                        timeRemaining <= 0
                            ? 'bg-gray-400 text-white'
                            : 'bg-gradient-to-r from-green-500 to-emerald-500 text-white hover:from-green-600 hover:to-emerald-600 hover:scale-105 active:scale-95 hover:shadow-2xl'
                    ]">
                <span x-show="!isSubmitting" class="flex items-center justify-center gap-2">
                    <span class="text-2xl">🎉</span>
                    <span>Selesaikan Quiz</span>
                </span>
                <span x-show="isSubmitting" class="flex items-center justify-center gap-3">
                    <svg class="animate-spin h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <span>Menyimpan...</span>
                </span>
            </button>
            <a href="{{ route('home') }}"
                class="py-4 px-8 rounded-2xl font-bold text-lg bg-gradient-to-r from-gray-400 to-gray-500 text-white hover:from-gray-500 hover:to-gray-600 transition-all duration-300 shadow-xl hover:scale-105 hover:shadow-2xl">
                Kembali
            </a>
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
                        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl max-w-lg w-full p-8 transform scale-100 animate-bounce-in">
                                <div class="text-center">
                                    ${data.is_passing ? `
                                        <div class="mx-auto w-24 h-24 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full flex items-center justify-center mb-6 animate-bounce">
                                            <span class="text-5xl">🎉</span>
                                        </div>
                                        <h2 class="text-4xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent mb-3">Selamat!</h2>
                                        <p class="text-xl text-gray-600 dark:text-gray-300 mb-6">Anda telah lulus quiz dengan skor <strong class="text-green-600">${data.percentage}%</strong></p>
                                    ` : `
                                        <div class="mx-auto w-24 h-24 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center mb-6">
                                            <span class="text-5xl">💪</span>
                                        </div>
                                        <h2 class="text-4xl font-bold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent mb-3">Hampir Lulus!</h2>
                                        <p class="text-xl text-gray-600 dark:text-gray-300 mb-6">Skor Anda: <strong class="text-orange-600">${data.percentage}%</strong> (Butuh ${data.passing_score || 70}%)</p>
                                    `}

                                    <div class="bg-gradient-to-br from-blue-50 to-purple-50 dark:from-gray-700 dark:to-gray-600 rounded-2xl p-6 mb-6">
                                        <div class="grid grid-cols-2 gap-6">
                                            <div class="text-center">
                                                <p class="text-sm text-gray-600 dark:text-gray-300 font-semibold mb-2">Benar</p>
                                                <p class="text-4xl font-bold text-green-600">${data.correct_count}</p>
                                            </div>
                                            <div class="text-center">
                                                <p class="text-sm text-gray-600 dark:text-gray-300 font-semibold mb-2">Salah</p>
                                                <p class="text-4xl font-bold text-red-600">${data.wrong_count}</p>
                                            </div>
                                            <div class="col-span-2 text-center pt-4 border-t-2 border-gray-200 dark:border-gray-500">
                                                <p class="text-sm text-gray-600 dark:text-gray-300 font-semibold mb-2">Total Skor</p>
                                                <p class="text-5xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">${data.score}/${data.max_score}</p>
                                            </div>
                                        </div>
                                    </div>

                                    ${data.xp_earned > 0 ? `
                                        <div class="bg-gradient-to-r from-yellow-400 to-orange-400 rounded-2xl p-4 mb-6 transform hover:scale-105 transition-transform">
                                            <p class="text-lg font-bold text-white flex items-center justify-center gap-2">
                                                <span class="text-2xl">✨</span>
                                                <span>+${data.xp_earned} XP Diterima!</span>
                                                <span class="text-2xl">✨</span>
                                            </p>
                                        </div>
                                    ` : ''}

                                    <div class="flex gap-4">
                                        <a href="{{ route('home') }}" class="flex-1 py-4 px-6 bg-gradient-to-r from-blue-600 to-cyan-600 text-white rounded-xl font-bold hover:from-blue-700 hover:to-cyan-700 transition-all shadow-lg hover:shadow-xl hover:scale-105">
                                            Dashboard
                                        </a>
                                        <a href="{{ route('quizzes.index') }}" class="flex-1 py-4 px-6 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-bold hover:from-purple-700 hover:to-pink-700 transition-all shadow-lg hover:shadow-xl hover:scale-105">
                                            Quiz Lain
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

        .scale-102 {
            transform: scale(1.02);
        }
    </style>
@endsection