<?php

namespace App\Http\Controllers;

use App\Models\{Question, Score, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller {

    public function getQuestions() {
        return response()->json(Question::with(['quiz.category', 'answers'])->get());
    }

    public function saveScore(Request $request) {
        // T-aked belli l-user m-connecti
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $score = Score::create([
            'user_id' => Auth::id(),
            'quiz_id' => $request->quiz_id,
            'score' => $request->score,
            'total_questions' => $request->total_questions,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Score enregistré !']);
    }

    public function leaderboard() {
        // Jib top 10 dyal l-players li 3ndhom akber majmou3 dyal l-points
        $topPlayers = User::withSum('scores', 'score')
            ->orderByDesc('scores_sum_score')
            ->take(10)
            ->get();
        return view('leaderboard', compact('topPlayers'));
    }

    public function myResults() {
        // Jib history dyal l-user li m-connecti daba
        $results = Score::with('quiz')->where('user_id', Auth::id())->latest()->get();
        return view('results', compact('results'));
    }
}