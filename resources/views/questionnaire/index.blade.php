<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes Minat Karir AI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

    <!-- Navbar Sederhana -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-3xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold">K</div>
                <span class="font-bold text-lg tracking-tight text-slate-900">KarirKu AI</span>
            </div>
        </div>
    </nav>

    <main class="max-w-2xl mx-auto px-6 py-10">
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-slate-900 mb-3">Temukan Karir Impianmu</h1>
            <p class="text-slate-500">Jawab pertanyaan berikut sejujur mungkin untuk hasil analisis AI yang akurat.</p>
        </div>

        <form action="{{ route('tes.process') }}" method="POST" class="space-y-8">
            @csrf
            
            <!-- Pertanyaan 1: Tech -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:border-indigo-200 transition-colors">
                <label class="block mb-4 font-semibold text-lg text-slate-800">
                    1. Seberapa tertarik Anda memecahkan masalah logika atau matematika yang rumit?
                </label>
                <div class="flex justify-between items-center text-xs text-slate-400 font-medium uppercase tracking-wider mb-2">
                    <span>Tidak Tertarik</span>
                    <span>Sangat Tertarik</span>
                </div>
                <input type="range" name="tech_score" min="1" max="5" value="3" 
                       class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600">
                <div class="flex justify-between text-xs text-slate-400 mt-2 px-1">
                    <span>1</span><span>2</span><span>3</span><span>4</span><span>5</span>
                </div>
            </div>

            <!-- Pertanyaan 2: Art -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:border-indigo-200 transition-colors">
                <label class="block mb-4 font-semibold text-lg text-slate-800">
                    2. Bagaimana perasaan Anda tentang mendesain visual atau menciptakan karya seni?
                </label>
                <div class="flex justify-between items-center text-xs text-slate-400 font-medium uppercase tracking-wider mb-2">
                    <span>Benci</span>
                    <span>Sangat Suka</span>
                </div>
                <input type="range" name="art_score" min="1" max="5" value="3" 
                       class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600">
                <div class="flex justify-between text-xs text-slate-400 mt-2 px-1">
                    <span>1</span><span>2</span><span>3</span><span>4</span><span>5</span>
                </div>
            </div>

            <!-- Pertanyaan 3: Social -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:border-indigo-200 transition-colors">
                <label class="block mb-4 font-semibold text-lg text-slate-800">
                    3. Apakah Anda menikmati berinteraksi dengan banyak orang dan membantu masalah mereka?
                </label>
                <div class="flex justify-between items-center text-xs text-slate-400 font-medium uppercase tracking-wider mb-2">
                    <span>Menghindari</span>
                    <span>Menikmati</span>
                </div>
                <input type="range" name="social_score" min="1" max="5" value="3" 
                       class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600">
                <div class="flex justify-between text-xs text-slate-400 mt-2 px-1">
                    <span>1</span><span>2</span><span>3</span><span>4</span><span>5</span>
                </div>
            </div>

            <!-- Pertanyaan 4: Data -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:border-indigo-200 transition-colors">
                <label class="block mb-4 font-semibold text-lg text-slate-800">
                    4. Seberapa teliti Anda dalam menganalisis data atau detail kecil?
                </label>
                <div class="flex justify-between items-center text-xs text-slate-400 font-medium uppercase tracking-wider mb-2">
                    <span>Ceroboh</span>
                    <span>Sangat Teliti</span>
                </div>
                <input type="range" name="data_score" min="1" max="5" value="3" 
                       class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600">
                <div class="flex justify-between text-xs text-slate-400 mt-2 px-1">
                    <span>1</span><span>2</span><span>3</span><span>4</span><span>5</span>
                </div>
            </div>

            <!-- Pertanyaan 5: Business -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:border-indigo-200 transition-colors">
                <label class="block mb-4 font-semibold text-lg text-slate-800">
                    5. Apakah Anda tertarik memimpin tim atau mengelola strategi bisnis?
                </label>
                <div class="flex justify-between items-center text-xs text-slate-400 font-medium uppercase tracking-wider mb-2">
                    <span>Tidak</span>
                    <span>Sangat Ambisius</span>
                </div>
                <input type="range" name="biz_score" min="1" max="5" value="3" 
                       class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600">
                <div class="flex justify-between text-xs text-slate-400 mt-2 px-1">
                    <span>1</span><span>2</span><span>3</span><span>4</span><span>5</span>
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="pt-6">
                <button type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg shadow-indigo-200 transition-all duration-200 transform hover:-translate-y-1">
                    Lihat Hasil Analisis AI ✨
                </button>
            </div>
        </form>
    </main>

</body>
</html>