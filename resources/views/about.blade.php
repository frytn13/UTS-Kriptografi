<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teori Algoritma - Playfair OS</title>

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
                        'slide-up': 'slideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                    },
                    keyframes: {
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(30px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .ultra-glass {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.03));
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.15);
        }

        .dark .ultra-glass {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.6), rgba(15, 23, 42, 0.4));
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5);
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(99, 102, 241, 0.5);
            border-radius: 10px;
        }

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
    </style>
</head>

<body
    class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen relative overflow-x-hidden font-sans transition-colors duration-500 pb-20">

    <div class="fixed inset-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div
            class="absolute top-[-10%] left-[-5%] w-[500px] h-[500px] bg-indigo-500/20 rounded-full filter blur-[120px]">
        </div>
        <div
            class="absolute bottom-[-10%] right-[-5%] w-[400px] h-[400px] bg-cyan-500/20 rounded-full filter blur-[120px]">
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
                class="text-sm font-bold text-indigo-600 dark:text-indigo-400 nav-link nav-active">Teori Algoritma</a>
            <a href="{{ route('playfair.math') }}"
                class="text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-indigo-500 nav-link">Kalkulasi
                Matematis</a>
        </div>

        <button id="theme-toggle"
            class="p-3 rounded-xl bg-white/40 dark:bg-slate-800/50 hover:bg-white/60 dark:hover:bg-slate-700/80 transition-all border border-slate-200 dark:border-white/10 shadow-sm">
            <span id="theme-icon">🌙</span>
        </button>
    </nav>

    <main class="container mx-auto px-6 pt-36 max-w-[1200px]">

        <div class="text-center mb-16 animate-slide-up">
            <span
                class="text-indigo-600 dark:text-indigo-400 font-bold tracking-widest text-sm uppercase mb-3 block">Dokumentasi
                Akademik Ekstensif</span>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-6 text-slate-900 dark:text-white">
                Ensiklopedia Playfair Cipher</h1>
            <p class="text-lg text-slate-600 dark:text-slate-400 max-w-4xl mx-auto leading-relaxed">
                Studi mendalam mengenai sejarah, ketahanan kriptografis, arsitektur matriks, hingga kelemahan sistem
                dari sandi substitusi polialfabetik yang pernah merajai komunikasi militer dunia.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12 animate-slide-up" style="animation-delay: 0.1s;">
            <div class="ultra-glass p-10 rounded-3xl h-full border-t-4 border-t-indigo-500">
                <div
                    class="w-14 h-14 bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center mb-6 shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold mb-4 text-slate-900 dark:text-white">Asal Usul & Rekam Jejak</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed mb-4 text-lg">
                    Sandi ini diciptakan pada tahun 1854 oleh <strong>Sir Charles Wheatstone</strong>, namun dinamai
                    menurut nama <strong>Lord Playfair</strong> yang mempromosikannya. Sandi ini menjadi standar
                    komunikasi taktis militer Inggris pada Perang Boer Kedua dan Perang Dunia I.
                </p>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-lg">
                    Fakta menarik: Playfair Cipher masih digunakan oleh pasukan Australia selama Perang Dunia II.
                    Bahkan, masa depan Presiden AS John F. Kennedy diselamatkan oleh pesan Playfair saat kapal PT-109
                    miliknya karam di Kepulauan Solomon.
                </p>
            </div>

            <div class="ultra-glass p-10 rounded-3xl h-full border-t-4 border-t-cyan-500">
                <div
                    class="w-14 h-14 bg-cyan-100 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 rounded-2xl flex items-center justify-center mb-6 shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold mb-4 text-slate-900 dark:text-white">Keunggulan Kriptografis</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed mb-4 text-lg">
                    Sandi klasik seperti Caesar Cipher sangat rentan terhadap <em>Frequency Analysis</em>. Playfair
                    mematahkan serangan tersebut dengan mengenkripsi <strong>Digraph</strong> (pasangan huruf).
                </p>
                <div class="bg-cyan-50 dark:bg-cyan-900/20 p-4 rounded-xl border border-cyan-200 dark:border-cyan-800">
                    <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed">
                        Jika ada 25 karakter di matriks, maka ada <strong>600 kombinasi pasangan huruf</strong> (25 x
                        24). Selain itu, jumlah kemungkinan susunan kunci pada matriks 5x5 mencapai <strong>25 Faktorial
                            (<span class="font-mono">25!</span>)</strong>, yaitu sekitar <strong>1.55 ×
                            10<sup>25</sup></strong> variasi kunci, sehingga mustahil dipecahkan dengan metode <em>Brute
                            Force</em> konvensional di masa lalu.
                    </p>
                </div>
            </div>
        </div>

        <div class="ultra-glass p-10 rounded-3xl mb-12 animate-slide-up" style="animation-delay: 0.2s;">
            <div class="flex flex-col lg:flex-row gap-12 items-start">
                <div class="flex-1">
                    <h2 class="text-3xl font-bold mb-8 text-slate-900 dark:text-white">Arsitektur Matriks Kunci 5x5</h2>
                    <ul class="space-y-6">
                        <li class="flex items-start gap-5">
                            <div
                                class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-xl flex-shrink-0 mt-1 shadow-inner">
                                1</div>
                            <div>
                                <h4 class="text-xl font-bold text-slate-800 dark:text-slate-200">Input Kunci Unik
                                    (Distinct Key)</h4>
                                <p class="text-base text-slate-600 dark:text-slate-400 mt-2">Seluruh huruf yang
                                    terduplikasi di dalam kata kunci akan dibuang. Contoh: Kunci "NUSANTARA" akan
                                    difilter menjadi "NUSART". Kata unik ini diletakkan di sel-sel awal matriks dari
                                    kiri ke kanan.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <div
                                class="w-10 h-10 rounded-full bg-cyan-100 dark:bg-cyan-900/50 text-cyan-600 dark:text-cyan-400 flex items-center justify-center font-bold text-xl flex-shrink-0 mt-1 shadow-inner">
                                2</div>
                            <div class="w-full">
                                <h4 class="text-xl font-bold text-slate-800 dark:text-slate-200">Peleburan Leksikal I
                                    dan J</h4>
                                <div
                                    class="bg-white/50 dark:bg-black/20 border border-slate-200 dark:border-slate-700 p-5 rounded-2xl mt-3">
                                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                        Alfabet Latin standar memiliki 26 huruf. Agar pas masuk ke dalam bujursangkar
                                        5x5 (25 sel), satu huruf harus dikorbankan. Secara tradisional, huruf
                                        <strong>'J'</strong> digabungkan dengan <strong>'I'</strong>. Secara linguistik
                                        (bahasa Inggris/Indonesia), kemunculan 'J' cukup jarang, dan penerima pesan
                                        tetap dapat menebak konteks aslinya secara gramatikal (contoh: "IALAN" otomatis
                                        dibaca "JALAN").
                                    </p>
                                </div>
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <div
                                class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-xl flex-shrink-0 mt-1 shadow-inner">
                                3</div>
                            <div>
                                <h4 class="text-xl font-bold text-slate-800 dark:text-slate-200">Pengisian Sisa Alfabet
                                    (Padding)</h4>
                                <p class="text-base text-slate-600 dark:text-slate-400 mt-2">Sisa sel kosong di matriks
                                    diisi dengan huruf alfabet (A-Z, tanpa J) yang belum digunakan oleh kata kunci,
                                    diurutkan secara alfabetis.</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div
                    class="w-full lg:w-[400px] bg-slate-200/50 dark:bg-black/30 p-8 rounded-3xl border border-slate-300 dark:border-slate-700 shadow-inner flex-shrink-0">
                    <p class="text-center font-bold text-slate-500 mb-6 text-sm tracking-widest uppercase">Visualisasi
                        Kunci "NUG"</p>
                    <div class="grid grid-cols-5 gap-3 text-center font-mono font-bold text-2xl">
                        <div
                            class="bg-indigo-500 text-white rounded-xl aspect-square flex items-center justify-center shadow-md">
                            N</div>
                        <div
                            class="bg-indigo-500 text-white rounded-xl aspect-square flex items-center justify-center shadow-md">
                            U</div>
                        <div
                            class="bg-indigo-500 text-white rounded-xl aspect-square flex items-center justify-center shadow-md">
                            G</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            A</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            B</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            C</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            D</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            E</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            F</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            H</div>
                        <div
                            class="bg-cyan-500 text-white rounded-xl border border-cyan-400 aspect-square flex flex-col items-center justify-center text-base leading-none shadow-[0_0_15px_rgba(6,182,212,0.5)]">
                            <span class="block">I</span><span
                                class="block border-t border-white/50 w-full mt-1 pt-1">J</span></div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            K</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            L</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            M</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            O</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            P</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            Q</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            R</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            S</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            T</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            V</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            W</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            X</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            Y</div>
                        <div
                            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-300 dark:border-slate-600 aspect-square flex items-center justify-center">
                            Z</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="ultra-glass p-10 rounded-3xl mb-12 animate-slide-up" style="animation-delay: 0.3s;">
            <h2 class="text-3xl font-bold mb-8 text-center text-slate-900 dark:text-white">Standarisasi Input
                (Preprocessing)</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div
                    class="bg-white/60 dark:bg-slate-900/60 p-8 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div
                        class="w-14 h-14 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 rounded-full flex items-center justify-center text-2xl mb-6">
                        <i class="fa-solid fa-scissors"></i></div>
                    <h4 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">1. Pemisahan Huruf Kembar</h4>
                    <p class="text-slate-600 dark:text-slate-400 mb-6 leading-relaxed text-lg">
                        Aturan pergeseran "Persegi" tidak dapat memproses dua huruf yang menempati sel matriks yang sama
                        persis. Karenanya, huruf ganda yang berdekatan disisipi <em>filler</em> <strong>'X'</strong>.
                        Jika huruf ganda aslinya adalah 'X', biasanya disisipi 'Q'.
                    </p>
                    <div
                        class="bg-slate-100 dark:bg-black p-5 rounded-2xl font-mono text-center border border-slate-200 dark:border-slate-800">
                        <span class="text-slate-500">KATA: </span> <span
                            class="font-bold text-slate-800 dark:text-white text-xl">COMMUNICATION</span><br>
                        <span class="text-slate-400 my-2 block">➔</span>
                        <span class="font-bold text-indigo-500 tracking-[0.2em] text-xl">CO MX MU NI CA TI ON</span>
                    </div>
                </div>

                <div
                    class="bg-white/60 dark:bg-slate-900/60 p-8 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div
                        class="w-14 h-14 bg-cyan-100 dark:bg-cyan-900/50 text-cyan-600 rounded-full flex items-center justify-center text-2xl mb-6">
                        <i class="fa-solid fa-puzzle-piece"></i></div>
                    <h4 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">2. Penyeimbang Karakter Ganjil
                    </h4>
                    <p class="text-slate-600 dark:text-slate-400 mb-6 leading-relaxed text-lg">
                        Sistem ini mewajibkan pemrosesan data secara berpasangan. Jika jumlah karakter totalnya ganjil,
                        program wajib menambahkan huruf <strong>'X'</strong> di posisi paling akhir pesan untuk
                        menggenapi blok.
                    </p>
                    <div
                        class="bg-slate-100 dark:bg-black p-5 rounded-2xl font-mono text-center border border-slate-200 dark:border-slate-800">
                        <span class="text-slate-500">KATA: </span> <span
                            class="font-bold text-slate-800 dark:text-white text-xl">PROJECT</span><br>
                        <span class="text-slate-400 my-2 block">➔</span>
                        <span class="font-bold text-cyan-500 tracking-[0.2em] text-xl">PR OJ EC TX</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="ultra-glass p-10 rounded-3xl mb-12 animate-slide-up" style="animation-delay: 0.4s;">
            <h2 class="text-3xl font-bold mb-8 text-center text-slate-900 dark:text-white">Tiga Hukum Geometris Playfair
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white/80 dark:bg-slate-800/80 p-8 rounded-3xl border-t-4 border-t-indigo-500 shadow-md">
                    <div
                        class="w-14 h-14 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 mb-6 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                        <i class="fa-solid fa-arrows-left-right"></i></div>
                    <h4 class="text-xl font-bold mb-3 text-slate-900 dark:text-white">Hukum 1: Sebaris</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-base">
                        Jika pasangan huruf mendarat pada <strong>Baris (Row) yang sama</strong>, ganti masing-masing
                        huruf dengan huruf di sebelah kanannya. Jika huruf berada di ujung kanan matriks, lakukan
                        <em>wrap-around</em> kembali ke kolom paling kiri pada baris tersebut.
                    </p>
                </div>
                <div class="bg-white/80 dark:bg-slate-800/80 p-8 rounded-3xl border-t-4 border-t-cyan-500 shadow-md">
                    <div
                        class="w-14 h-14 bg-cyan-100 dark:bg-cyan-900/50 text-cyan-600 mb-6 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                        <i class="fa-solid fa-arrows-up-down"></i></div>
                    <h4 class="text-xl font-bold mb-3 text-slate-900 dark:text-white">Hukum 2: Sekolom</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-base">
                        Jika pasangan huruf mendarat pada <strong>Kolom (Column) yang sama</strong>, ganti masing-masing
                        huruf dengan huruf tepat di bawahnya. Jika huruf berada di dasar matriks, putar kembali ke baris
                        teratas pada kolom tersebut.
                    </p>
                </div>
                <div class="bg-white/80 dark:bg-slate-800/80 p-8 rounded-3xl border-t-4 border-t-purple-500 shadow-md">
                    <div
                        class="w-14 h-14 bg-purple-100 dark:bg-purple-900/50 text-purple-600 mb-6 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                        <i class="fa-solid fa-vector-square"></i></div>
                    <h4 class="text-xl font-bold mb-3 text-slate-900 dark:text-white">Hukum 3: Persegi</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-base">
                        Jika huruf berada di baris dan kolom yang berbeda, mereka membentuk diagonal sebuah
                        <strong>Persegi Panjang</strong>. Ganti huruf pertama dengan huruf yang ada di barisnya sendiri
                        namun pada kolom huruf pasangannya. Lakukan hal yang sama untuk huruf kedua.
                    </p>
                </div>
            </div>
        </div>

        <div class="ultra-glass p-10 rounded-3xl mb-12 animate-slide-up border border-red-500/20 bg-red-50/5 dark:bg-red-900/10"
            style="animation-delay: 0.5s;">
            <div class="flex items-center gap-4 mb-6">
                <div
                    class="w-12 h-12 bg-red-500/20 text-red-500 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                    <i class="fa-solid fa-shield-virus"></i></div>
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Analisis Celah Keamanan (Vulnerabilities)
                </h2>
            </div>
            <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-lg mb-6">
                Meskipun sangat tangguh di era pra-komputer, Playfair Cipher tidak kebal terhadap metode kriptoanalisis
                modern. Terdapat beberapa "pola cacat" yang bisa dimanfaatkan oleh peretas:
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div
                    class="bg-white/50 dark:bg-slate-900/60 p-6 rounded-xl border border-red-200 dark:border-red-900/30">
                    <h4 class="font-bold text-red-500 dark:text-red-400 mb-2">1. Reversed Digraph Leak</h4>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Jika pasangan kata <span
                            class="font-mono text-slate-800 dark:text-white">AB</span> dienkripsi menjadi <span
                            class="font-mono text-slate-800 dark:text-white">XY</span>, maka otomatis pasangan <span
                            class="font-mono text-slate-800 dark:text-white">BA</span> akan terenkripsi menjadi <span
                            class="font-mono text-slate-800 dark:text-white">YX</span>. Pola pembalikan ini meninggalkan
                        jejak statistik yang bisa dideteksi pada pesan yang sangat panjang.</p>
                </div>
                <div
                    class="bg-white/50 dark:bg-slate-900/60 p-6 rounded-xl border border-red-200 dark:border-red-900/30">
                    <h4 class="font-bold text-red-500 dark:text-red-400 mb-2">2. Ketiadaan Double Letters</h4>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Karena aturan pra-pemrosesan menyisipkan 'X'
                        pada huruf kembar, <em>Ciphertext</em> Playfair tidak akan pernah memiliki dua huruf identik
                        yang berdampingan (seperti <span class="font-mono">EE</span>). Hal ini mempersempit ruang
                        pencarian (search space) bagi kriptoanalis.</p>
                </div>
            </div>
        </div>

        <div class="mt-12 text-center pb-10">
            <a href="{{ route('playfair.math') }}"
                class="inline-flex items-center gap-3 bg-slate-900 dark:bg-white text-white dark:text-slate-900 font-bold py-4 px-10 rounded-full hover:scale-105 transition-transform shadow-[0_10px_20px_rgba(0,0,0,0.2)] dark:shadow-[0_10px_20px_rgba(255,255,255,0.2)] text-lg">
                Selanjutnya: Bedah Rumus & Kalkulasi Matematis <i class="fa-solid fa-arrow-right"></i>
            </a>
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
