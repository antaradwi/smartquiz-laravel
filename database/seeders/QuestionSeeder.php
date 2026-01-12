<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        \App\Models\Question::truncate(); // Menghapus data lama agar tidak dobel
        
        \App\Models\Question::insert([
            [
                'question_text' => 'Siapa nama hewan yang lehernya sangat panjang?',
                'options' => json_encode(['Gajah', 'Jerapah', 'Kelinci', 'Monyet']),
                'correct_answer_index' => 1
            ],
            [
                'question_text' => 'Buah apa yang warnanya merah dan rasanya manis?',
                'options' => json_encode(['Semangka', 'Pisang', 'Jeruk', 'Salak']),
                'correct_answer_index' => 0
            ],
            [
                'question_text' => 'Kendaraan yang berjalan di atas rel adalah...',
                'options' => json_encode(['Mobil', 'Pesawat', 'Kereta Api', 'Kapal']),
                'correct_answer_index' => 2
            ],
            [
                'question_text' => 'Berapa jumlah jari tangan kananmu?',
                'options' => json_encode(['3', '4', '5', '10']),
                'correct_answer_index' => 2
            ],
            [
                'question_text' => 'Matahari terbit di sebelah mana ya?',
                'options' => json_encode(['Utara', 'Selatan', 'Barat', 'Timur']),
                'correct_answer_index' => 3
            ],
        ]);
    }
}