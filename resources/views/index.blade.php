<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin SmartQuiz</title>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Kelola Soal Kuis</h1>
            <a href="/quiz" class="bg-blue-500 text-white px-4 py-2 rounded">Lihat Kuis</a>
        </div>

        <form action="{{ route('admin.store') }}" method="POST" class="mb-10 p-6 bg-blue-50 rounded-lg">
            @csrf
            <div class="grid gap-4">
                <input type="text" name="question_text" placeholder="Teks Pertanyaan" class="p-2 border rounded" required>
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="options[]" placeholder="Pilihan 1" class="p-2 border rounded" required>
                    <input type="text" name="options[]" placeholder="Pilihan 2" class="p-2 border rounded" required>
                    <input type="text" name="options[]" placeholder="Pilihan 3" class="p-2 border rounded" required>
                    <input type="text" name="options[]" placeholder="Pilihan 4" class="p-2 border rounded" required>
                </div>
                <select name="correct_answer_index" class="p-2 border rounded">
                    <option value="0">Jawaban Benar: Pilihan 1</option>
                    <option value="1">Jawaban Benar: Pilihan 2</option>
                    <option value="2">Jawaban Benar: Pilihan 3</option>
                    <option value="3">Jawaban Benar: Pilihan 4</option>
                </select>
                <button type="submit" class="bg-green-500 text-white p-2 rounded font-bold">Tambah Soal +</button>
            </div>
        </form>

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">Soal</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($questions as $q)
                <tr>
                    <td class="p-2 border">{{ $q->question_text }}</td>
                    <td class="p-2 border text-center">
                        <form action="{{ route('admin.delete', $q->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="text-red-500 font-bold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>