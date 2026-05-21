<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulasi Matematis - Playfair OS</title>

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
                    animation: { 'slide-up': 'slideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards' },
                    keyframes: { slideUp: { '0%': { opacity: '0', transform: 'translateY(30px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } } }
                }
            }
        }
    </script>

    <style>
        .ultra-glass {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.03));
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.15);
        }

        .dark .ultra-glass {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.6), rgba(15, 23, 42, 0.4));
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Nav Link */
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

        /* Terminal Math UI */
        .terminal-box {
            background: #0f172a;
            border-radius: 20px;
            padding: 40px 30px 30px 30px;
            position: relative;
        }

        .terminal-header {
            position: absolute;
            top: -15px;
            left: 30px;
            padding: 8px 24px;
            border-radius: 20px;
            font-weight: bold;
            font-family: 'Inter', sans-serif;
            color: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .math-card {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .math-text {
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.1rem;
            color: #94a3b8;
            line-height: 2;
        }

        .math-result-box {
            background: #000;
            padding: 15px 20px;
            border-radius: 12px;
            font-size: 1.25rem;
            margin-top: 20px;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            color: #f8fafc;
        }

        /* Matrix Mini */
        .matrix-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 6px;
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
        }

        .matrix-cell {
            background: #1e293b;
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.25rem;
            font-weight: 700;
            color: #64748b;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .cell-highlight-row {
            background: rgba(99, 102, 241, 0.2);
            color: #818cf8;
            border-color: rgba(99, 102, 241, 0.4);
        }

        .cell-active {
            background: #6366f1;
            color: #fff;
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.5);
            border-color: #818cf8;
        }

        .cell-active-cyan {
            background: #06b6d4;
            color: #fff;
            box-shadow: 0 0 15px rgba(6, 182, 212, 0.5);
            border-color: #67e8f9;
        }
    </style>
</head>

<body
    class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen relative overflow-x-hidden font-sans transition-colors duration-500 pb-20">

    <div class="fixed inset-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute top-[-10%] left-[-5%] w-[500px] h-[500px] bg-cyan-500/20 rounded-full filter blur-[120px]">
        </div>
        <div
            class="absolute bottom-[-10%] right-[-5%] w-[400px] h-[400px] bg-indigo-500/20 rounded-full filter blur-[120px]">
        </div>
    </div>

    <nav class="w-full ultra-glass fixed top-0 z-40 px-8 py-4 flex justify-between items-center">
        <div class="flex items-center gap-4 cursor-pointer hover:scale-105 transition-transform"
            onclick="window.location.href='{{ route('playfair.index') }}'">
            <div
                class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-cyan-400 rounded-xl flex items-center justify-center text-white shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4">
                    </path>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-extrabold tracking-tight">Playfair<span class="text-indigo-500">OS</span></h1>
            </div>
        </div>
        <div
            class="hidden md:flex items-center gap-8 bg-white/40 dark:bg-slate-900/50 px-8 py-3 rounded-full border border-slate-200 dark:border-white/10 backdrop-blur-md shadow-sm">
            <a href="{{ route('playfair.index') }}"
                class="text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-indigo-500 nav-link">Visualizer</a>
            <a href="{{ route('playfair.about') }}"
                class="text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-indigo-500 nav-link">Teori
                Algoritma</a>
            <a href="{{ route('playfair.math') }}"
                class="text-sm font-bold text-indigo-600 dark:text-indigo-400 nav-link nav-active">Kalkulasi
                Matematis</a>
        </div>
        <button id="theme-toggle"
            class="p-3 rounded-xl bg-white/40 dark:bg-slate-800/50 hover:bg-white/60 dark:hover:bg-slate-700/80 transition-all border border-slate-200 dark:border-white/10 shadow-sm"><span
                id="theme-icon">🌙</span></button>
    </nav>

    <main class="container mx-auto px-6 pt-36 max-w-7xl">
        <div class="text-center mb-16 animate-slide-up">
            <span class="text-cyan-600 dark:text-cyan-400 font-bold tracking-widest text-sm uppercase mb-3 block">Modul
                Perhitungan Presisi</span>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-6 text-slate-900 dark:text-white">Anatomi
                Modulo & Kalkulasi Geometris</h1>
            <p class="text-lg text-slate-600 dark:text-slate-400 max-w-4xl mx-auto leading-relaxed">
                Membongkar rahasia di balik pergeseran matriks. Pelajari bagaimana operasi <strong>Modulo 5</strong>
                mengunci pergerakan dalam batas matriks dan menjamin Ciphertext dapat diputar balik (reversibel) 100%
                menjadi Plaintext.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16 animate-slide-up" style="animation-delay: 0.1s;">
            <div class="ultra-glass p-8 rounded-3xl h-full flex flex-col justify-center">
                <h3
                    class="text-xl font-bold mb-6 text-center text-slate-900 dark:text-white border-b border-slate-700 pb-4">
                    Grid Koordinat Kunci "NUG"</h3>
                <div class="matrix-grid">
                    <div class="matrix-cell">N</div>
                    <div class="matrix-cell">U</div>
                    <div class="matrix-cell">G</div>
                    <div class="matrix-cell">A</div>
                    <div class="matrix-cell">B</div>
                    <div class="matrix-cell cell-highlight-row">C</div>
                    <div class="matrix-cell cell-highlight-row">D</div>
                    <div class="matrix-cell cell-active">E</div>
                    <div class="matrix-cell cell-highlight-row">F</div>
                    <div class="matrix-cell cell-active">H</div>
                    <div class="matrix-cell">I</div>
                    <div class="matrix-cell">K</div>
                    <div class="matrix-cell">L</div>
                    <div class="matrix-cell">M</div>
                    <div class="matrix-cell">O</div>
                    <div class="matrix-cell">P</div>
                    <div class="matrix-cell">Q</div>
                    <div class="matrix-cell">R</div>
                    <div class="matrix-cell">S</div>
                    <div class="matrix-cell">T</div>
                    <div class="matrix-cell">V</div>
                    <div class="matrix-cell">W</div>
                    <div class="matrix-cell">X</div>
                    <div class="matrix-cell">Y</div>
                    <div class="matrix-cell">Z</div>
                </div>
                <p class="text-center text-sm text-slate-500 mt-6">*Indeks Baris & Kolom dimulai dari <strong>0 hingga
                        4</strong>.</p>
            </div>

            <div class="ultra-glass p-8 rounded-3xl lg:col-span-2 h-full border-t-4 border-t-cyan-500">
                <div class="flex items-center gap-4 mb-6">
                    <div
                        class="w-12 h-12 bg-cyan-100 dark:bg-cyan-900/50 text-cyan-600 dark:text-cyan-400 rounded-2xl flex items-center justify-center font-extrabold text-2xl">
                        %</div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Operasi Modulo (Sisa Bagi)</h2>
                </div>
                <p class="text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
                    Jika sebuah huruf berada di kolom ujung kanan (indeks 4) dan bergeser ke Kanan (+1), koordinatnya
                    menjadi 5. Karena matriks hanya memiliki batas indeks maksimal 4, angka 5 akan memicu <em>Error Out
                        of Bounds</em>. Modulo menyelesaikan ini dengan metode <strong>Wrap-around</strong> (kembali
                    berputar ke titik awal).
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div
                        class="bg-white/50 dark:bg-slate-900/60 p-5 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
                        <p class="font-bold text-indigo-500 text-sm mb-3">CONTOH MAJU (ENKRIPSI)</p>
                        <p class="font-mono text-slate-800 dark:text-white text-lg leading-relaxed">
                            <span class="text-slate-500">4 + 1</span> = 5<br>
                            <span class="text-cyan-500">5 mod 5</span> = <strong class="text-green-500">0</strong>
                        </p>
                        <p class="text-xs text-slate-500 mt-2">Maka indeks berputar ke kolom pertama (0).</p>
                    </div>
                    <div
                        class="bg-white/50 dark:bg-slate-900/60 p-5 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
                        <p class="font-bold text-cyan-500 text-sm mb-3">CONTOH MUNDUR (DEKRIPSI)</p>
                        <p class="font-mono text-slate-800 dark:text-white text-lg leading-relaxed">
                            <span class="text-slate-500">0 - 1</span> = -1 <span class="text-pink-500">+ 5</span> =
                            4<br>
                            <span class="text-cyan-500">4 mod 5</span> = <strong class="text-green-500">4</strong>
                        </p>
                        <p class="text-xs text-slate-500 mt-2">Ditambah +5 agar tidak error minus. Berputar ke ujung.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mb-10 animate-slide-up" style="animation-delay: 0.2s;">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Simulasi Kalkulasi: Aturan Sebaris (Row)
            </h2>
            <p class="text-slate-600 dark:text-slate-400 max-w-3xl mx-auto">
                Mengeksekusi blok <strong>"HE"</strong>. Huruf <strong>H</strong> berada di koordinat <span
                    class="font-mono bg-slate-800 px-2 py-1 rounded text-white">[1, 4]</span> dan <strong>E</strong> di
                <span class="font-mono bg-slate-800 px-2 py-1 rounded text-white">[1, 2]</span>. Keduanya berada tepat
                di <strong>Baris 1</strong>.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 animate-slide-up" style="animation-delay: 0.3s;">

            <div class="terminal-box border border-indigo-500/30">
                <div class="terminal-header bg-indigo-500 shadow-[0_0_15px_rgba(99,102,241,0.6)]">
                    Tahap 1: Enkripsi (+1 Kanan)
                </div>

                <div class="math-card mt-6">
                    <h3 class="text-2xl font-bold text-white mb-4 border-b border-white/10 pb-3">Huruf H <span
                            class="text-indigo-400 text-lg ml-2">[1, 4]</span></h3>
                    <div class="math-text">
                        <p>C<sub>baru</sub> = (4 + 1) mod 5</p>
                        <p>C<sub>baru</sub> = <span class="text-pink-400">5</span> mod 5 = <span
                                class="text-indigo-400 font-bold text-2xl">0</span></p>
                    </div>
                    <div class="math-result-box">
                        <span class="text-slate-400 font-normal text-sm uppercase">Menjadi Posisi: </span> [1, 0] =
                        <span class="text-indigo-400 text-3xl align-middle">C</span>
                    </div>
                </div>

                <div class="math-card">
                    <h3 class="text-2xl font-bold text-white mb-4 border-b border-white/10 pb-3">Huruf E <span
                            class="text-indigo-400 text-lg ml-2">[1, 2]</span></h3>
                    <div class="math-text">
                        <p>C<sub>baru</sub> = (2 + 1) mod 5</p>
                        <p>C<sub>baru</sub> = <span class="text-pink-400">3</span> mod 5 = <span
                                class="text-indigo-400 font-bold text-2xl">3</span></p>
                    </div>
                    <div class="math-result-box">
                        <span class="text-slate-400 font-normal text-sm uppercase">Menjadi Posisi: </span> [1, 3] =
                        <span class="text-indigo-400 text-3xl align-middle">F</span>
                    </div>
                </div>
            </div>

            <div class="terminal-box border border-cyan-500/30">
                <div class="terminal-header bg-cyan-500 text-slate-900 shadow-[0_0_15px_rgba(6,182,212,0.6)]">
                    Tahap 2: Dekripsi (-1 Kiri)
                </div>

                <div class="math-card mt-6">
                    <h3 class="text-2xl font-bold text-white mb-4 border-b border-white/10 pb-3">Huruf C <span
                            class="text-cyan-400 text-lg ml-2">[1, 0]</span></h3>
                    <div class="math-text">
                        <p>C<sub>baru</sub> = (0 - 1 <span class="text-pink-500">+ 5</span>) mod 5</p>
                        <p>C<sub>baru</sub> = <span class="text-pink-400">4</span> mod 5 = <span
                                class="text-cyan-400 font-bold text-2xl">4</span></p>
                    </div>
                    <div class="math-result-box">
                        <span class="text-slate-400 font-normal text-sm uppercase">Kembali ke Posisi: </span> [1, 4] =
                        <span class="text-cyan-400 text-3xl align-middle">H</span>
                    </div>
                </div>

                <div class="math-card">
                    <h3 class="text-2xl font-bold text-white mb-4 border-b border-white/10 pb-3">Huruf F <span
                            class="text-cyan-400 text-lg ml-2">[1, 3]</span></h3>
                    <div class="math-text">
                        <p>C<sub>baru</sub> = (3 - 1 <span class="text-pink-500">+ 5</span>) mod 5</p>
                        <p>C<sub>baru</sub> = <span class="text-pink-400">7</span> mod 5 = <span
                                class="text-cyan-400 font-bold text-2xl">2</span></p>
                    </div>
                    <div class="math-result-box">
                        <span class="text-slate-400 font-normal text-sm uppercase">Kembali ke Posisi: </span> [1, 2] =
                        <span class="text-cyan-400 text-3xl align-middle">E</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="ultra-glass p-10 rounded-3xl mt-16 animate-slide-up border-t-4 border-t-purple-500"
            style="animation-delay: 0.4s;">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Simulasi Kalkulasi: Aturan Persegi
                    (Diagonal)</h2>
                <p class="text-slate-600 dark:text-slate-400 max-w-3xl mx-auto">
                    Jika dua huruf tidak berada di baris atau kolom yang sama, tidak diperlukan operasi modulo. Sistem
                    akan melakukan <strong>Pertukaran Silang Koordinat Kolom</strong>. Kasus: <strong>UT</strong> ➔
                    <strong>BQ</strong>.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div
                    class="bg-white/60 dark:bg-slate-900/60 p-8 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col justify-center items-center">
                    <div class="matrix-grid" style="max-width: 250px;">
                        <div class="matrix-cell cell-active">N</div>
                        <div class="matrix-cell cell-active-cyan">U</div>
                        <div class="matrix-cell">G</div>
                        <div class="matrix-cell">A</div>
                        <div class="matrix-cell cell-active-cyan">B</div>
                        <div class="matrix-cell">C</div>
                        <div class="matrix-cell">D</div>
                        <div class="matrix-cell">E</div>
                        <div class="matrix-cell">F</div>
                        <div class="matrix-cell">H</div>
                        <div class="matrix-cell">I</div>
                        <div class="matrix-cell">K</div>
                        <div class="matrix-cell">L</div>
                        <div class="matrix-cell">M</div>
                        <div class="matrix-cell">O</div>
                        <div class="matrix-cell">P</div>
                        <div class="matrix-cell cell-active-cyan">Q</div>
                        <div class="matrix-cell">R</div>
                        <div class="matrix-cell">S</div>
                        <div class="matrix-cell cell-active-cyan">T</div>
                        <div class="matrix-cell">V</div>
                        <div class="matrix-cell">W</div>
                        <div class="matrix-cell">X</div>
                        <div class="matrix-cell">Y</div>
                        <div class="matrix-cell">Z</div>
                    </div>
                    <p class="mt-6 text-sm text-slate-500">Membentuk persegi panjang antara sudut U, B, Q, T.</p>
                </div>

                <div class="terminal-box border border-purple-500/30">
                    <div class="terminal-header bg-purple-500 shadow-[0_0_15px_rgba(168,85,247,0.6)]">
                        Cross-Swap Logic
                    </div>
                    <div class="mt-4">
                        <p class="text-slate-400 font-bold mb-2 uppercase tracking-widest text-sm">Posisi Awal:</p>
                        <div class="bg-black/40 p-4 rounded-xl font-mono text-white mb-6 border border-white/10">
                            U = <span class="text-purple-400">[0, 1]</span> <br>
                            T = <span class="text-purple-400">[3, 4]</span>
                        </div>

                        <p class="text-slate-400 font-bold mb-2 uppercase tracking-widest text-sm">Proses Pertukaran
                            Kolom:</p>
                        <div class="bg-black/40 p-4 rounded-xl font-mono text-white border border-white/10">
                            U ambil kolom T <span class="text-slate-500">➔</span> [0, <span
                                class="text-cyan-400">4</span>] = <strong
                                class="text-2xl text-purple-400 align-middle">B</strong><br>
                            T ambil kolom U <span class="text-slate-500">➔</span> [3, <span
                                class="text-cyan-400">1</span>] = <strong
                                class="text-2xl text-purple-400 align-middle">Q</strong>
                        </div>
                        <p class="text-sm text-slate-400 mt-4 leading-relaxed">*Aturan dekripsinya sama persis. B [0,4]
                            ambil kolom Q (1) kembali menjadi [0,1] yaitu U.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-12 text-center pb-10">
            <div
                class="inline-flex items-center gap-3 bg-green-500/10 text-green-600 dark:text-green-400 font-bold py-4 px-10 rounded-full shadow-sm border border-green-500/20 text-lg">
                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center"><i
                        class="fa-solid fa-check"></i></div>
                Pembuktian Selesai: Sistem Terverifikasi 100% Sesuai Teori Playfair
            </div>
        </div>

    </main>

    <script>
        const themeBtn = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');
        themeIcon.innerText = document.documentElement.classList.contains('dark') ? '☀️' : '🌙';
        themeBtn.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
            const isDark = document.documentElement.classList.contains('dark');
            themeIcon.innerText = isDark ? '☀️' : '🌙';
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
    </script>
</body>

</html>
