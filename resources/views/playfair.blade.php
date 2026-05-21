<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Playfair OS - Visualizer Enkripsi</title>

    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    animation: {
                        'blob': 'blob 10s infinite alternate',
                        'slide-up': 'slideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                    },
                    keyframes: {
                        blob: {
                            '0%': { transform: 'translate(0, 0) scale(1)' },
                            '100%': { transform: 'translate(40px, -40px) scale(1.1)' },
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(40px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* 1. GLASSMORPHISM & LAYOUT */
        .ultra-glass {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.03));
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .dark .ultra-glass {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.6), rgba(15, 23, 42, 0.4));
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5);
        }

        .ultra-glass:hover {
            box-shadow: 0 12px 40px 0 rgba(99, 102, 241, 0.15);
        }

        /* 2. NAVIGATION STYLES */
        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #6366f1;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after,
        .nav-active::after {
            width: 100%;
        }

        .nav-active {
            color: #6366f1 !important;
        }

        /* 3. SEGMENTED CONTROL (ENCRYPT/DECRYPT) */
        .segmented-control input[type="radio"] {
            display: none;
        }

        .segmented-control label {
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .segmented-control input[type="radio"]:checked+label {
            background: linear-gradient(to right, #6366f1, #06b6d4);
            color: white;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }

        /* 4. MATRIX GRID & HIGHLIGHTERS */
        .matrix-container {
            position: relative;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 0.75rem;
            width: 100%;
        }

        .matrix-cell {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.5rem;
            font-weight: bold;
            z-index: 10;
            transition: all 0.3s ease;
        }

        .matrix-cell:hover {
            transform: scale(1.05);
            background: rgba(99, 102, 241, 0.2);
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.5);
        }

        .highlighter {
            position: absolute;
            width: calc(20% - 0.6rem);
            aspect-ratio: 1;
            border-radius: 0.75rem;
            z-index: 5;
            transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            opacity: 0;
            pointer-events: none;
        }

        #hl-1 {
            background: rgba(99, 102, 241, 0.4);
            border: 2px solid #6366f1;
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.8);
        }

        #hl-2 {
            background: rgba(6, 182, 212, 0.4);
            border: 2px solid #06b6d4;
            box-shadow: 0 0 20px rgba(6, 182, 212, 0.8);
        }

        /* 5. LOG BOX & SCROLLBAR */
        .log-box {
            transition: all 0.5s ease;
            max-height: 400px;
            overflow-y: auto;
            scroll-behavior: smooth;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(99, 102, 241, 0.5);
            border-radius: 10px;
        }

        /* 6. CURSOR GLOW */
        #cursor-glow {
            position: fixed;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(6, 182, 212, 0.1) 40%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            transform: translate(-50%, -50%);
            z-index: 0;
            transition: opacity 0.3s ease;
            filter: blur(40px);
            opacity: 0;
        }
    </style>
</head>

<body
    class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen relative overflow-x-hidden font-sans transition-colors duration-500">

    <div id="cursor-glow" class="hidden lg:block"></div>

    <div class="fixed inset-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div
            class="absolute top-[-10%] left-[-5%] w-[600px] h-[600px] bg-indigo-500/20 rounded-full filter blur-[120px] animate-blob">
        </div>
        <div class="absolute bottom-[-10%] right-[-5%] w-[500px] h-[500px] bg-cyan-500/20 rounded-full filter blur-[120px] animate-blob"
            style="animation-delay: 3s"></div>
    </div>

    <nav class="w-full ultra-glass fixed top-0 z-40 px-8 py-4 flex justify-between items-center">
        <div class="flex items-center gap-4 cursor-pointer hover:scale-105 transition-transform"
            onclick="window.location.href='{{ route('playfair.index') }}'">
            <div
                class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-cyan-400 rounded-xl flex items-center justify-center text-white shadow-[0_0_15px_rgba(99,102,241,0.6)]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4">
                    </path>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-extrabold tracking-tight">Playfair<span class="text-indigo-500">OS</span></h1>
                <p class="text-[10px] font-bold text-slate-500 tracking-widest uppercase">Visualizer by Nug</p>
            </div>
        </div>

        <div
            class="hidden md:flex items-center gap-6 bg-white/10 dark:bg-slate-900/50 px-6 py-2 rounded-full border border-white/20 backdrop-blur-md">
            <a href="{{ route('playfair.index') }}"
                class="text-sm font-bold text-indigo-600 dark:text-indigo-400 nav-link nav-active">Visualizer</a>
            <a href="{{ route('playfair.about') }}"
                class="text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-indigo-500 nav-link">Teori
                Algoritma</a>
            <a href="{{ route('playfair.math') }}"
                class="text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-indigo-500 nav-link">Kalkulasi
                Matematis</a>
        </div>

        <div class="flex items-center gap-3 z-50">
            <a href="{{ route('playfair.index') }}"
                class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 dark:bg-slate-800/50 hover:bg-red-500/20 hover:text-red-600 dark:hover:bg-red-500/20 dark:hover:text-red-400 transition-all border border-white/20 text-sm font-bold shadow-sm backdrop-blur-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                    </path>
                </svg>
                RESET
            </a>
            <button id="theme-toggle"
                class="p-2.5 rounded-xl bg-white/20 dark:bg-slate-800/50 hover:bg-white/40 dark:hover:bg-slate-700/80 transition-all border border-white/20 shadow-sm backdrop-blur-md">
                <span id="theme-icon"></span>
            </button>
        </div>
    </nav>

    <main class="container mx-auto px-6 pt-32 pb-16 max-w-[1400px]">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

            <div class="flex flex-col gap-8 z-10 w-full">

                <div class="ultra-glass rounded-3xl p-8 animate-slide-up relative overflow-hidden group w-full">
                    <div
                        class="absolute -right-10 -top-10 w-32 h-32 bg-indigo-500/20 rounded-full blur-2xl pointer-events-none group-hover:bg-indigo-500/40 transition-all duration-500">
                    </div>
                    <form action="{{ route('playfair.process') }}" method="POST">
                        @csrf
                        <div
                            class="bg-slate-200/50 dark:bg-slate-900/50 p-1.5 rounded-2xl flex mb-6 segmented-control border border-white/10 shadow-inner">
                            <div class="w-1/2 text-center">
                                <input type="radio" id="act-encrypt" name="action" value="encrypt" {{ (!isset($action) || $action == 'encrypt') ? 'checked' : '' }}>
                                <label for="act-encrypt"
                                    class="block w-full py-3 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-300">🔒
                                    ENKRIPSI DATA</label>
                            </div>
                            <div class="w-1/2 text-center">
                                <input type="radio" id="act-decrypt" name="action" value="decrypt" {{ (isset($action) && $action == 'decrypt') ? 'checked' : '' }}>
                                <label for="act-decrypt"
                                    class="block w-full py-3 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-300">🔓
                                    DEKRIPSI DATA</label>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label
                                class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 uppercase tracking-wide">Kunci
                                Akses</label>
                            <input type="text" name="key" value="{{ $key ?? '' }}" required
                                class="w-full bg-white/40 dark:bg-black/40 border border-white/30 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 outline-none font-mono uppercase text-lg shadow-inner hover:bg-white/60 dark:hover:bg-black/60 transition-colors"
                                placeholder="Ketik kunci rahasia...">
                        </div>

                        <div class="mb-6">
                            <label
                                class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 uppercase tracking-wide">Data
                                Teks</label>
                            <textarea name="text_input" rows="3" required
                                class="w-full bg-white/40 dark:bg-black/40 border border-white/30 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 outline-none font-mono uppercase text-lg resize-none shadow-inner hover:bg-white/60 dark:hover:bg-black/60 transition-colors"
                                placeholder="Ketik teks transmisi...">{{ $textInput ?? '' }}</textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-gradient-to-r from-indigo-600 to-cyan-500 hover:from-indigo-500 hover:to-cyan-400 text-white font-bold py-4 rounded-2xl shadow-[0_10px_25px_-5px_rgba(99,102,241,0.5)] hover:shadow-[0_15px_35px_-5px_rgba(99,102,241,0.7)] transition-all transform hover:-translate-y-1 flex justify-center items-center gap-2">
                            <svg class="w-5 h-5 animate-spin-slow" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                            INISIALISASI ALGORITMA
                        </button>
                    </form>
                </div>

                <div class="ultra-glass rounded-3xl p-8 animate-slide-up w-full" style="animation-delay: 0.1s;">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-sm font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                            <span
                                class="w-3 h-3 rounded-full {{ $isStandby ? 'bg-yellow-500' : 'bg-green-500 animate-pulse' }} shadow-[0_0_10px_currentColor]"></span>
                            Matriks Sensor 5x5
                        </h2>
                        <span
                            class="text-xs font-bold text-indigo-500 bg-indigo-500/10 px-3 py-1 rounded-full border border-indigo-500/20">I/J
                            GABUNG</span>
                    </div>

                    <div
                        class="bg-slate-200/40 dark:bg-black/50 rounded-2xl p-5 border border-white/20 shadow-inner relative overflow-hidden group">
                        <div class="matrix-container" id="playfairMatrix">
                            <div id="hl-1" class="highlighter"></div>
                            <div id="hl-2" class="highlighter"></div>

                            @foreach($matrix as $r_idx => $row)
                                @foreach($row as $c_idx => $col)
                                    <div class="matrix-cell bg-white/70 dark:bg-slate-800/80 border border-white/50 dark:border-slate-700 shadow-sm"
                                        id="cell-{{$r_idx}}-{{$c_idx}}" data-char="{{ $col }}">
                                        <span class="{{ $isStandby ? 'standby-char' : 'char-display' }}">{{ $col }}</span>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                        @if($isStandby)
                            <div
                                class="absolute inset-0 bg-slate-100/70 dark:bg-slate-900/80 backdrop-blur-sm flex flex-col items-center justify-center z-20 rounded-2xl transition-opacity group-hover:bg-slate-100/60 dark:group-hover:bg-slate-900/60">
                                <svg class="w-10 h-10 text-indigo-500 mb-2 animate-bounce" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                                <p class="text-slate-800 dark:text-white font-mono tracking-widest font-bold">STANDBY MODE
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-8 z-10 w-full">

                @if(!$isStandby)

                    <div class="ultra-glass rounded-3xl p-8 animate-slide-up relative overflow-hidden group w-full">
                        <div
                            class="absolute -right-10 -bottom-10 w-32 h-32 bg-green-500/20 rounded-full blur-2xl pointer-events-none group-hover:bg-green-500/40 transition-all duration-500">
                        </div>
                        <div class="flex justify-between items-start mb-4">
                            <span
                                class="text-xs font-bold uppercase tracking-widest text-indigo-600 dark:text-indigo-400 block flex items-center gap-2">
                                <span class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse"></span>
                                TAHAP AKHIR: {{ $resultLabel }}
                            </span>
                            <button onclick="copyText(document.getElementById('finalOutputDisplay').innerText)"
                                class="text-slate-400 hover:text-indigo-500 transition-colors" title="Salin Hasil">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3">
                                    </path>
                                </svg>
                            </button>
                        </div>

                        <div
                            class="bg-white/40 dark:bg-black/30 p-5 rounded-2xl border border-white/20 shadow-inner min-h-[100px] flex items-center">
                            <div class="font-mono text-3xl md:text-4xl font-bold tracking-[0.2em] text-slate-900 dark:text-white break-all leading-relaxed"
                                id="finalOutputDisplay">
                                <span class="animate-pulse text-slate-400 text-lg tracking-normal font-sans"
                                    id="outputStatusIndicator">Memproses blok sandi...</span>
                            </div>
                        </div>
                    </div>

                    <div class="ultra-glass rounded-3xl p-8 animate-slide-up bg-indigo-50/10 w-full"
                        style="animation-delay: 0.2s;">
                        <h3
                            class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Penjelasan Logika Pergeseran
                        </h3>

                        <div class="log-box pr-2 space-y-4" id="analysisLog">
                            <div class="text-slate-500 text-sm text-center animate-pulse py-4" id="waitingLogMsg">
                                Menganalisis matriks... perhatikan pergerakan sensor di panel kiri.</div>
                        </div>
                    </div>

                    <div class="ultra-glass rounded-3xl p-8 border-l-4 border-l-cyan-500 animate-slide-up hover:border-l-cyan-400 transition-colors w-full"
                        style="animation-delay: 0.4s;">
                        <div id="verify-pre-state">
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-2">Verifikasi Akurasi Dua Arah
                            </h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">Buktikan bahwa algoritmanya bisa
                                memutar balik hasil ke bentuk asal dengan presisi 100%.</p>
                            <button id="btnVerify"
                                class="w-full bg-slate-800 dark:bg-white text-white dark:text-slate-900 font-bold py-4 rounded-xl shadow-[0_10px_20px_rgba(0,0,0,0.2)] transition-all hover:scale-[1.02] flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                    </path>
                                </svg>
                                MULAILAH PEMBUKTIAN BALIK
                            </button>
                        </div>

                        <div id="verify-post-state" class="hidden">
                            <span class="text-xs font-bold uppercase text-cyan-600 dark:text-cyan-400 mb-3 block">
                                HASIL VERIFIKASI: {{ $proofLabel }}
                            </span>
                            <div
                                class="bg-white/50 dark:bg-black/40 rounded-xl p-5 border border-cyan-200 dark:border-cyan-800 shadow-inner min-h-[80px] flex items-center">
                                <div class="font-mono text-2xl font-bold text-cyan-600 tracking-widest break-all"
                                    id="proofTextEl">
                                    <span class="animate-pulse text-slate-400 text-sm tracking-normal font-sans"
                                        id="proofStatusIndicator">Menunggu pergeseran matriks...</span>
                                </div>
                            </div>

                            <div class="mt-5 p-4 rounded-xl bg-cyan-100/50 dark:bg-cyan-900/20 text-sm shadow-inner"
                                id="verifyExplainBox">
                                <div class="text-slate-500 text-center animate-pulse" id="waitingVerifyMsg">Sistem sedang
                                    memutar ulang logika sebaliknya...</div>
                                <div id="verifyLogContent" class="space-y-3 mt-2 max-h-[250px] overflow-y-auto pr-2"></div>
                            </div>
                        </div>
                    </div>

                @else
                <div
                    class="ultra-glass rounded-3xl h-full w-full flex flex-col items-center justify-center p-12 min-h-[500px] border-dashed border border-slate-300 dark:border-slate-700">
                    <div
                        class="w-24 h-24 mb-6 rounded-full bg-slate-200/50 dark:bg-slate-800/50 flex items-center justify-center shadow-[0_0_30px_rgba(99,102,241,0.2)]">
                        <svg class="w-12 h-12 text-indigo-400 animate-spin-slow" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold tracking-widest text-slate-700 dark:text-slate-300">SYSTEM STANDBY</h3>
                    <p class="text-sm text-slate-500 mt-2 text-center max-w-sm">Siap melayani perintah kriptografi.
                        Masukkan kunci dan data di panel kiri.</p>
                </div>
                @endisset
            </div>
        </div>
    </main>

    <div id="toast"
        class="fixed bottom-10 left-1/2 transform -translate-x-1/2 ultra-glass text-slate-900 dark:text-white px-8 py-4 rounded-full transition-all duration-300 opacity-0 translate-y-10 pointer-events-none z-50 flex items-center gap-3 border border-white/30 shadow-2xl">
        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span class="font-bold text-sm tracking-wide" id="toast-msg">HASIL DISALIN!</span>
    </div>

    <script>
        // --- KURSOR GLOW FOLLOWER ---
        const cursorGlow = document.getElementById('cursor-glow');
        document.addEventListener('mousemove', (e) => {
            cursorGlow.style.opacity = '1';
            cursorGlow.style.left = e.clientX + 'px';
            cursorGlow.style.top = e.clientY + 'px';
        });

        // --- THEME TOGGLE LOGIC ---
        const themeBtn = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');

        themeIcon.innerText = document.documentElement.classList.contains('dark') ? '☀️' : '🌙';

        themeBtn.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
            const isDark = document.documentElement.classList.contains('dark');
            themeIcon.innerText = isDark ? '☀️' : '🌙';
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });

        // --- COPY TO CLIPBOARD ---
        function copyText(text) {
            if (!text || text.includes('Memproses')) return;
            navigator.clipboard.writeText(text).then(() => {
                const toast = document.getElementById('toast');
                toast.classList.remove('opacity-0', 'translate-y-10');
                toast.classList.add('opacity-100', 'translate-y-0');
                setTimeout(() => {
                    toast.classList.remove('opacity-100', 'translate-y-0');
                    toast.classList.add('opacity-0', 'translate-y-10');
                }, 3000);
            });
        }

        // --- ANIMASI MATRIX ACAK SAAT STANDBY ---
        const standbyChars = document.querySelectorAll('.standby-char');
        if (standbyChars.length > 0) {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            setInterval(() => {
                standbyChars.forEach(el => {
                    if (Math.random() > 0.8) el.innerText = chars[Math.floor(Math.random() * chars.length)];
                });
            }, 150);
        }

        // --- ANIMASI FISIK MATRIX & LOG INFORMATIF ---
        function sleep(ms) { return new Promise(resolve => setTimeout(resolve, ms)); }

        // Kalkulasi posisi absolut Highlighter
        function moveHighlighter(hlId, r, c) {
            const cell = document.getElementById(`cell-${r}-${c}`);
            const hl = document.getElementById(hlId);
            if (!cell || !hl) return;

            hl.style.opacity = '1';
            hl.style.width = cell.offsetWidth + 'px';
            hl.style.height = cell.offsetHeight + 'px';
            hl.style.transform = `translate(${cell.offsetLeft}px, ${cell.offsetTop}px)`;
        }

        // Membangun HTML untuk Trace Log per langkah
        function buildExplanation(step, index) {
            let icon, color, penjelasan;
            const bAwal = `<span class="font-bold text-slate-800 dark:text-white">[${step.char1}${step.char2}]</span>`;
            const bAkhir = `<span class="font-bold text-indigo-600 dark:text-indigo-400">[${step.res1}${step.res2}]</span>`;

            if (step.rule === 'Persegi') {
                icon = '🟦'; color = 'border-l-indigo-500';
                penjelasan = `${step.char1} sejajar dgn ${step.res1}, dan ${step.char2} sejajar dgn ${step.res2}. Mengambil titik sudut menyilang dari baris masing-masing menghasilkan ${bAkhir}.`;
            } else if (step.rule === 'Sebaris') {
                icon = '↔️'; color = 'border-l-cyan-500';
                penjelasan = `Posisi sebaris. Masing-masing bergeser 1 kolom ke ${step.direction}. ${step.char1} ➔ ${step.res1}, ${step.char2} ➔ ${step.res2}.`;
            } else {
                icon = '↕️'; color = 'border-l-purple-500';
                penjelasan = `Posisi sekolom. Masing-masing bergeser 1 baris ke ${step.direction}. ${step.char1} ➔ ${step.res1}, ${step.char2} ➔ ${step.res2}.`;
            }

            return `
            <div class="bg-white/60 dark:bg-slate-800/60 p-4 rounded-xl border-l-4 ${color} shadow-sm animate-slide-up mb-3 hover:scale-[1.02] transition-transform">
                <div class="flex justify-between items-center mb-2 border-b border-slate-200 dark:border-slate-700 pb-2">
                    <span class="text-xs font-bold text-white bg-slate-800 px-2 py-1 rounded">Blok ${index + 1}</span>
                    <span class="font-bold text-sm flex items-center gap-1">${icon} Aturan ${step.rule}</span>
                </div>
                <div class="flex items-center gap-3 text-lg mb-2">
                    ${bAwal} <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg> ${bAkhir}
                </div>
                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">${penjelasan}</p>
            </div>`;
        }

        // Fungsi Utama Menjalankan Animasi (Maju & Mundur)
        async function playMatrixAnimation(traceData, logContainerId, waitingMsgId, outputDisplayId) {
            const logContainer = document.getElementById(logContainerId);
            const msg = document.getElementById(waitingMsgId);
            const outputDisplay = document.getElementById(outputDisplayId);

            if (msg) msg.style.display = 'none';
            if (outputDisplay) outputDisplay.innerHTML = '';

            const hl1 = document.getElementById('hl-1');
            const hl2 = document.getElementById('hl-2');
            logContainer.innerHTML = '';

            let accumulatedResult = '';

            for (let i = 0; i < traceData.length; i++) {
                const step = traceData[i];

                // Scanner meluncur ke posisi awal
                moveHighlighter('hl-1', step.pos1.row, step.pos1.col);
                moveHighlighter('hl-2', step.pos2.row, step.pos2.col);
                await sleep(800);

                // Scanner meluncur ke posisi hasil
                moveHighlighter('hl-1', step.res_pos1.row, step.res_pos1.col);
                moveHighlighter('hl-2', step.res_pos2.row, step.res_pos2.col);

                // Tambah Log ke Panel Kanan
                logContainer.innerHTML += buildExplanation(step, i);
                logContainer.scrollTop = logContainer.scrollHeight;

                // Ketik Hasil ke Layar
                accumulatedResult += `<span class="opacity-0 animate-slide-up inline-block text-indigo-600 dark:text-indigo-400 ml-2" style="animation-duration: 0.3s;">${step.res1}${step.res2}</span>`;
                if (outputDisplay) outputDisplay.innerHTML = accumulatedResult;

                await sleep(1000);

                // Reset Highlight
                hl1.style.opacity = '0';
                hl2.style.opacity = '0';
                await sleep(200);
            }

            // Finishing teks akhir
            if (outputDisplay) {
                const finalStr = traceData.map(d => d.res1 + d.res2).join(' ');
                outputDisplay.innerHTML = `<span class="text-slate-900 dark:text-white">${finalStr}</span>`;
            }
        }

        // --- INIT SAAT HALAMAN DIMUAT ---
        document.addEventListener('DOMContentLoaded', () => {
            @isset($traceLogJson)
                const traceData = {!! $traceLogJson !!};
                const verifyTraceData = {!! $verifyTraceLogJson ?? 'null' !!};

                // 1. Eksekusi Animasi Utama
                setTimeout(() => {
                    playMatrixAnimation(traceData, 'analysisLog', 'waitingLogMsg', 'finalOutputDisplay');
                }, 600);

                // 2. Eksekusi Animasi Pembuktian Balik (Jika tombol ditekan)
                const btnVerify = document.getElementById('btnVerify');
                if (btnVerify) {
                    btnVerify.addEventListener('click', async () => {
                        document.getElementById('verify-pre-state').classList.add('hidden');
                        document.getElementById('verify-post-state').classList.remove('hidden');

                        await playMatrixAnimation(verifyTraceData, 'verifyLogContent', 'waitingVerifyMsg', 'proofTextEl');
                    });
                }
            @endisset
        });
    </script>
</body>

</html>
