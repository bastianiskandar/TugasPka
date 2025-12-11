<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Rekomendasi Karir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-4xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold">K</div>
                <span class="font-bold text-lg text-slate-900">KarirKu AI</span>
            </div>
            <a href="{{ route('tes.form') }}" class="text-sm font-medium text-slate-500 hover:text-indigo-600 flex items-center gap-1">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i> Ulangi Tes
            </a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 py-10">
        
        <h1 class="text-2xl font-bold text-slate-900 mb-8">Hasil Rekomendasi Untuk Anda</h1>

        @if(count($recommendations) > 0)
            <!-- Rekomendasi Utama (Top 1) -->
            @php $topMatch = $recommendations[0]; @endphp
            <div class="bg-gradient-to-br from-indigo-600 to-violet-700 rounded-3xl p-8 text-white mb-10 shadow-xl shadow-indigo-200 relative overflow-hidden">
                <!-- Dekorasi Background -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full -translate-y-1/2 translate-x-1/3 blur-3xl"></div>

                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-medium mb-4 text-indigo-50 border border-white/20">
                        <i data-lucide="sparkles" class="w-4 h-4 text-yellow-300"></i> Pilihan Terbaik ({{ $topMatch['score'] }}% Cocok)
                    </div>
                    
                    <h2 class="text-4xl font-bold mb-4">{{ $topMatch['career']->title }}</h2>
                    <p class="text-indigo-100 text-lg mb-6 leading-relaxed max-w-2xl">
                        {{ $topMatch['career']->description }}
                    </p>

                    <div class="bg-white/10 p-4 rounded-xl border border-white/10 inline-block">
                        <p class="text-sm font-medium text-indigo-200 mb-1">Analisis Kecocokan</p>
                        <div class="flex items-center gap-3">
                            <div class="w-48 bg-black/20 rounded-full h-2">
                                <div class="bg-yellow-400 h-2 rounded-full" style="width: {{ $topMatch['score'] }}%"></div>
                            </div>
                            <span class="font-bold">{{ $topMatch['score'] }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rekomendasi Lainnya -->
            <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i data-lucide="briefcase" class="w-5 h-5 text-slate-400"></i> Alternatif Karir Lainnya
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($recommendations as $index => $item)
                    @if($index > 0) <!-- Skip yang pertama karena sudah ditampilkan diatas -->
                        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all hover:border-indigo-200 group">
                            <div class="flex justify-between items-start mb-4">
                                <div class="w-10 h-10 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                    <span class="font-bold">{{ $index + 1 }}</span>
                                </div>
                                <span class="bg-slate-100 text-slate-600 text-xs font-bold px-2 py-1 rounded-md">
                                    {{ $item['score'] }}% Match
                                </span>
                            </div>
                            
                            <h4 class="text-lg font-bold text-slate-800 mb-2">{{ $item['career']->title }}</h4>
                            <p class="text-slate-500 text-sm line-clamp-3 mb-4">
                                {{ $item['career']->description }}
                            </p>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="text-center py-20 bg-white rounded-2xl border border-dashed border-slate-300">
                <p class="text-slate-500">Belum ada data karir di database. Silakan jalankan seeder.</p>
            </div>
        @endif

    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>