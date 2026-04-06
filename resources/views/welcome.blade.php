<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CINDICO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-white shadow p-5 flex justify-between items-center border-b-4 border-indigo-600">
        <h1 onclick="location.reload()" class="text-3xl font-black text-indigo-600 cursor-pointer">CINDICO</h1>
        <div class="flex gap-6 font-bold text-gray-700 items-center">
            @auth
                <a href="{{ route('results') }}" class="hover:text-indigo-600">Mes Scores</a>
                <a href="{{ route('leaderboard') }}" class="hover:text-indigo-600">Top 10</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf 
                    <button type="submit" class="text-red-500 hover:underline">Déconnexion</button>
                </form>
            @else
                <a href="/login">Connexion</a>
                <a href="/register" class="bg-indigo-600 text-white px-4 py-2 rounded-xl">S'inscrire</a>
            @endauth
        </div>
    </nav>

    <main class="max-w-6xl mx-auto py-10 px-4">
        <div id="step-categories" class="grid grid-cols-1 md:grid-cols-5 gap-4"></div>

        <div id="step-quizzes" class="hidden text-center">
            <button onclick="location.reload()" class="mb-6 text-indigo-600 font-bold underline">← RETOUR</button>
            <div id="quiz-list" class="max-w-md mx-auto space-y-3"></div>
        </div>

        <div id="step-quiz" class="hidden max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-xl border">
            <h3 id="question-text" class="text-2xl font-bold mb-8 italic"></h3>
            <div id="answers-box" class="space-y-3"></div>
        </div>

        <div id="step-result" class="hidden text-center bg-white p-12 rounded-3xl shadow-xl border-4 border-indigo-50">
            <h2 class="text-4xl font-black mb-4 uppercase text-gray-800">Quiz Terminé !</h2>
            <p id="final-score" class="text-7xl font-black text-indigo-600 mb-8"></p>
            <button onclick="location.reload()" class="bg-indigo-600 text-white px-10 py-4 rounded-xl font-bold hover:bg-indigo-700 shadow-lg transition">REJOUER</button>
        </div>
    </main>

    <script>
        let allData = [], currentQuestions = [], qIndex = 0, score = 0, currentQuizId = null;

        // 1. Initialisation : Jib l-as'ila mn l-API
        async function init() {
            try {
                const res = await fetch('/api/questions');
                allData = await res.json();
                renderCategories();
            } catch (err) {
                console.error("Erreur chargement questions:", err);
            }
        }

        function renderCategories() {
            const list = document.getElementById('step-categories');
            const cats = [...new Set(allData.map(q => q.quiz.category.name))];
            list.innerHTML = cats.map(cat => `
                <div onclick="showQuizzes('${cat}')" class="bg-white p-8 rounded-2xl shadow cursor-pointer hover:scale-105 transition border-b-8 border-indigo-500 text-center">
                    <div class="text-5xl mb-3">${cat.split(' ').pop()}</div>
                    <div class="font-black text-xs uppercase tracking-widest text-gray-600">${cat.replace(/[^a-zA-Z ]/g, "").trim()}</div>
                </div>`).join('');
        }

        // 2. Afficher les Quiz (Niveaux)
        function showQuizzes(cat) {
            document.getElementById('step-categories').classList.add('hidden');
            document.getElementById('step-quizzes').classList.remove('hidden');
            const quizzes = [...new Map(allData.filter(q => q.quiz.category.name === cat).map(i => [i.quiz.id, i.quiz])).values()];
            document.getElementById('quiz-list').innerHTML = quizzes.map(q => `
                <button onclick="startQuiz(${q.id})" class="w-full bg-white border-2 border-gray-100 p-5 rounded-2xl font-black hover:border-indigo-600 hover:bg-indigo-50 transition shadow-sm">${q.title}</button>`).join('');
        }

        // 3. Démarrer le Quiz
        function startQuiz(id) {
            document.getElementById('step-quizzes').classList.add('hidden');
            document.getElementById('step-quiz').classList.remove('hidden');
            currentQuizId = id;
            currentQuestions = allData.filter(q => q.quiz_id === id);
            qIndex = 0; 
            score = 0; 
            showQuestion();
        }

        // 4. Afficher la Question
        function showQuestion() {
            if(qIndex >= currentQuestions.length) return finishQuiz();
            
            const q = currentQuestions[qIndex];
            document.getElementById('question-text').innerText = q.question_text;
            const box = document.getElementById('answers-box');
            box.innerHTML = '';

            // Randomize answers
            [...q.answers].sort(() => Math.random() - 0.5).forEach(ans => {
                const btn = document.createElement('button');
                btn.className = "w-full text-left p-5 border-2 border-gray-100 rounded-2xl font-bold hover:bg-indigo-50 hover:border-indigo-600 transition shadow-sm mb-2";
                btn.innerText = ans.answer_text;
                btn.onclick = () => { 
                    if(ans.is_correct == 1) score++; 
                    qIndex++; 
                    showQuestion(); 
                };
                box.appendChild(btn);
            });
        }

        // 5. Fin du Quiz et Enregistrement du score
        async function finishQuiz() {
            document.getElementById('step-quiz').classList.add('hidden');
            document.getElementById('step-result').classList.remove('hidden');
            document.getElementById('final-score').innerText = `${score} / ${currentQuestions.length}`;

            // Check if user is logged in before saving
            @auth
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            try {
                const response = await fetch('/save-score', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        quiz_id: currentQuizId,
                        score: score,
                        total_questions: currentQuestions.length
                    })
                });
                
                const data = await response.json();
                console.log("Score enregistré avec succès:", data);
            } catch (error) {
                console.error("Erreur lors de la sauvegarde du score:", error);
            }
            @endauth
        }

        init();
    </script>
</body>
</html>