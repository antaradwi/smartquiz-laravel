<?php

namespace App\Http\Controllers;
use App\Models\Question;
use App\Models\Score;
use Illuminate\Http\Request;

class QuizController extends Controller {
    public function index() {
        $questions = Question::all();
        // Ambil 5 skor tertinggi
        $leaderboard = Score::orderBy('score', 'desc')->take(5)->get();
        return view('quiz', compact('questions', 'leaderboard'));
    }

    public function adminIndex() {
        $questions = \App\Models\Question::all();
        return view('admin.index', compact('questions'));
    }

    public function storeQuestion(Request $request) {
        \App\Models\Question::create([
            'question_text' => $request->question_text,
            'options' => json_encode($request->options),
            'correct_answer_index' => $request->correct_answer_index
        ]);
        return back();
    }

    public function deleteQuestion($id) {
        \App\Models\Question::destroy($id);
        return back();
    }

    public function saveScore(Request $request)
    {
        // Menggunakan Model Score untuk menyimpan
        \App\Models\Score::create([
            'name' => $request->name,
            'score' => $request->score
        ]);

        return response()->json(['status' => 'Berhasil simpan!']);
    }
}