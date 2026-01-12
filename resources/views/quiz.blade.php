<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartQuiz Kids 🌟</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
        .title-font { font-family: 'Fredoka One', cursive; }
        .bubble { border-radius: 2.5rem; }
        .floating { animation: float 3s ease-in-out infinite; }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        .fade-in { animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-sky-100 min-h-screen flex flex-col items-center justify-center p-4">

    <div id="quiz-container" class="bg-white w-full max-w-md bubble shadow-2xl overflow-hidden border-8 border-white">
        <div id="header-color" class="bg-yellow-400 p-6 text-center relative transition-colors duration-500">
            <h1 class="title-font text-white drop-shadow-md text-3xl">SmartQuiz 🚀</h1>
        </div>

        <div class="p-8">
            <div id="name-screen" class="text-center">
                <div class="floating text-6xl mb-6">🎈</div>
                <h2 class="title-font text-2xl text-blue-500 mb-4 text-center">Halo Teman Pintar!</h2>
                <input type="text" id="user-name" placeholder="Ketik namamu..." 
                    class="w-full p-4 mb-6 border-4 border-dashed border-blue-200 rounded-2xl focus:outline-none focus:border-blue-400 text-center font-bold text-xl uppercase">
                <button onclick="startQuiz()" class="w-full bg-pink-500 hover:bg-pink-600 text-white title-font py-4 rounded-2xl shadow-lg transition-all active:scale-95 text-xl">
                    Mulai Main! 🎮
                </button>
            </div>

            <div id="quiz-screen" class="hidden">
                <div class="flex justify-between items-center mb-4">
                    <span class="bg-orange-100 text-orange-600 px-4 py-1 rounded-full font-bold text-sm">
                        Soal <span id="current-index">1</span>/{{ count($questions) }}
                    </span>
                    <span id="score-display" class="font-bold text-green-500 text-center">Skor: 0</span>
                </div>
                <div class="w-full bg-gray-100 h-4 rounded-full mb-8 overflow-hidden border-2 border-gray-50">
                    <div id="progress-bar" class="bg-green-400 h-full transition-all duration-500" style="width: 0%"></div>
                </div>
                <div id="question-area" class="fade-in">
                    <h2 id="question-text" class="text-2xl font-bold text-blue-600 text-center mb-8 leading-tight"></h2>
                    <div id="options-container" class="grid gap-4"></div>
                </div>
            </div>

            <div id="result-screen" class="hidden text-center fade-in">
                <div class="floating text-7xl mb-6 text-center">👑</div>
                <h2 class="title-font text-3xl text-purple-600 mb-1 text-center">Hebat, <span id="display-name">Juara</span>!</h2>
                <div class="bg-gradient-to-br from-yellow-300 to-orange-400 p-8 rounded-3xl my-6 shadow-inner text-white">
                    <p class="text-sm uppercase font-black opacity-80">Skor Kamu</p>
                    <p class="text-7xl font-black drop-shadow-lg"><span id="final-score">0</span></p>
                </div>
                <button onclick="location.reload()" class="w-full bg-blue-500 hover:bg-blue-600 text-white title-font py-4 rounded-2xl shadow-lg text-xl">
                    Main Lagi 🔄
                </button>
            </div>
        </div>
    </div>

    <div class="w-full max-w-md mt-6">
        <h3 class="title-font text-center text-orange-500 text-xl mb-4">🏆 PAPAN JUARA 🏆</h3>
        <div class="bg-white/50 p-4 rounded-3xl border-4 border-white">
            @foreach($leaderboard as $index => $s)
            <div class="flex justify-between items-center bg-white p-3 rounded-2xl mb-2 shadow-sm">
                <span class="font-bold text-gray-700">{{ $index + 1 }}. {{ strtoupper($s->name) }}</span>
                <span class="bg-orange-400 text-white px-3 py-1 rounded-full font-black">{{ $s->score }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <script>
        const questions = @json($questions->map(function($q) {
            return [
                'q' => $q->question_text,
                'o' => json_decode($q->options),
                'a' => $q->correct_answer_index
            ];
        }));

        let currentPos = 0;
        let score = 0;
        let playerName = "";

        function playSound(type) {
            const context = new (window.AudioContext || window.webkitAudioContext)();
            const osc = context.createOscillator();
            const gain = context.createGain();
            osc.connect(gain); gain.connect(context.destination);
            if (type === 'correct') {
                osc.frequency.setValueAtTime(523, context.currentTime); 
                osc.frequency.exponentialRampToValueAtTime(880, context.currentTime + 0.1);
            } else {
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(150, context.currentTime); 
            }
            osc.start(); osc.stop(context.currentTime + 0.2);
        }

        function startQuiz() {
            playerName = document.getElementById('user-name').value;
            if (!playerName.trim()) return alert("Tulis namamu ya! 😊");
            document.getElementById('name-screen').classList.add('hidden');
            document.getElementById('quiz-screen').classList.remove('hidden');
            loadQuestion();
        }

        function loadQuestion() {
            const q = questions[currentPos];
            document.getElementById('current-index').innerText = currentPos + 1;
            document.getElementById('question-text').innerText = q.q;
            document.getElementById('progress-bar').style.width = ((currentPos + 1) / questions.length * 100) + '%';
            const container = document.getElementById('options-container');
            container.innerHTML = '';
            q.o.forEach((opt, index) => {
                const btn = document.createElement('button');
                btn.className = "w-full py-4 px-6 text-left font-bold text-gray-700 bg-gray-50 border-4 border-gray-100 rounded-2xl hover:bg-blue-50 transition-all text-lg";
                btn.innerText = opt;
                btn.onclick = () => checkAnswer(index);
                container.appendChild(btn);
            });
        }

        function checkAnswer(idx) {
            const isCorrect = idx === questions[currentPos].a;
            if (isCorrect) {
                score += (100 / questions.length);
                playSound('correct');
                document.getElementById('header-color').className = "bg-green-400 p-6 text-center transition-colors";
            } else {
                playSound('wrong');
                document.getElementById('header-color').className = "bg-red-400 p-6 text-center transition-colors";
            }

            setTimeout(() => {
                document.getElementById('header-color').className = "bg-yellow-400 p-6 text-center transition-colors";
                if (currentPos < questions.length - 1) {
                    currentPos++;
                    loadQuestion();
                } else {
                    showResult();
                }
            }, 600);
        }

        function showResult() {
            document.getElementById('quiz-screen').classList.add('hidden');
            document.getElementById('result-screen').classList.remove('hidden');
            document.getElementById('display-name').innerText = playerName;
            document.getElementById('final-score').innerText = Math.round(score);

            // ANIMASI CONFETTI
            confetti({ particleCount: 150, spread: 70, origin: { y: 0.6 } });

            // SIMPAN SKOR KE DATABASE
            fetch("/save-score", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ name: playerName, score: Math.round(score) })
            })
            .then(response => {
                console.log("Skor tersimpan!");
                // Kamu bisa tambahkan perintah refresh otomatis di sini jika mau:
                // setTimeout(() => { location.reload(); }, 3000); 
            });
        }
    </script>
</body>
</html>