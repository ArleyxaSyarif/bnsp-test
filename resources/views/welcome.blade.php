    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>QuickBus - Perjalanan Nyaman Dimulai Di Sini</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            * {
                font-family: 'Instrument Sans', sans-serif;
            }

            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes slideInLeft {
                from {
                    opacity: 0;
                    transform: translateX(-30px);
                }

                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }

            @keyframes pulse-glow {

                0%,
                100% {
                    box-shadow: 0 0 20px rgba(37, 99, 235, 0.3);
                }

                50% {
                    box-shadow: 0 0 40px rgba(37, 99, 235, 0.5);
                }
            }

            .animate-fadeInUp {
                animation: fadeInUp 0.8s ease-out;
            }

            .animate-slideInLeft {
                animation: slideInLeft 0.8s ease-out;
            }

            .pulse-glow {
                animation: pulse-glow 3s ease-in-out infinite;
            }

            .gradient-text {
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .glass-effect {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .dark .glass-effect {
                background: rgba(20, 20, 20, 0.95);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .hover-lift {
                transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            }

            .hover-lift:hover {
                transform: translateY(-8px);
            }
        </style>
    </head>

    <body class="bg-white dark:bg-neutral-950 text-neutral-900 dark:text-white overflow-x-hidden">

        <!-- Navigation -->
        <nav class="fixed top-0 w-full z-50 backdrop-blur-md bg-neutral-900/70 border-b border-neutral-800 shadow-lg">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-4">
                <div class="flex justify-between items-center text-neutral-200">
                    <!-- Logo -->
                    <div class="flex items-center space-x-2">
                        <h1
                            class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-green-400 bg-clip-text text-transparent">
                            QuickBus
                        </h1>
                    </div>

                    <!-- Menu Desktop -->
                    <div class="hidden md:flex space-x-8 font-medium">
                        <a href="#home" class="hover:text-blue-400 transition duration-300">Beranda</a>
                        <a href="#services" class="hover:text-blue-400 transition duration-300">Daftar Kelas</a>
                        <a href="{{route('pemesanan.index')}}" class="hover:text-blue-400 transition duration-300">Daftar Pembeli</a>
                        <a href="#contact" class="hover:text-blue-400 transition duration-300">Kontak</a>
                    </div>

                    <!-- Menu Mobile Icon -->
                    <button class="md:hidden text-2xl focus:outline-none hover:text-blue-400 transition duration-300">
                        ☰
                    </button>
                </div>
            </div>
        </nav>


        <!-- Hero Section -->
        <section id="home"
            class="pt-32 pb-20 px-6 lg:px-8 min-h-screen flex items-center relative overflow-hidden">
            <div class="absolute inset-0 -z-10">
                <div
                    class="absolute top-0 right-0 w-96 h-96 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse">
                </div>
                <div class="absolute bottom-0 left-0 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"
                    style="animation-delay: 2s;"></div>
                <div class="absolute top-1/2 left-1/2 w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-pulse"
                    style="animation-delay: 4s;"></div>
            </div>

            <div class="max-w-7xl mx-auto w-full grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8 animate-fadeInUp">
                    <h2 class="text-6xl lg:text-7xl font-black leading-tight">
                        Perjalanan <span class="gradient-text">Nyaman</span> Dimulai di Sini
                    </h2>
                    <p class="text-xl text-neutral-600 dark:text-neutral-400 leading-relaxed max-w-lg">
                        Rasakan pengalaman perjalanan bis terbaik dengan QuickBus. Pesan tiket online dengan mudah,
                        aman,
                        dan cepat ke 150+ kota di Indonesia.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <a href="{{ route('pemesanan.create') }}"
                            class="px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-full shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 pulse-glow">
                            Mulai Pesan Sekarang
                        </a>
                        <a href="{{ route('bus.index') }}"
                            class="px-8 py-4 border-2 border-blue-600 text-blue-600 font-bold rounded-full hover:bg-blue-50 dark:hover:bg-neutral-900 transition-all duration-300">
                            Daftar Kelas
                        </a>
                    </div>
                    <div class="flex gap-8 pt-4 text-sm font-semibold">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl"></span>
                            <span>200+ Armada Terpercaya</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-2xl"></span>
                            <span>Booking Instan</span>
                        </div>
                    </div>
                </div>

                <div class="hidden lg:flex justify-center animate-slideInLeft">
                    <div class="relative w-full max-w-md">
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-blue-600 to-blue-400 rounded-3xl transform rotate-3 opacity-20 blur-xl">
                        </div>
                        <div
                            class="relative bg-gradient-to-br from-blue-50 to-blue-100 dark:from-neutral-800 dark:to-neutral-900 rounded-3xl p-8 shadow-2xl border border-blue-200 dark:border-neutral-700">
                            <div class="text-center space-y-6">
                                <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-600 rounded-full">
                                    <span class="text-4xl">🎫</span>
                                </div>
                                <h3 class="text-2xl font-bold">Tiket Siap</h3>
                                <p class="text-neutral-600 dark:text-neutral-400">Dapatkan tiket digital dalam hitungan
                                    detik</p>
                                <div class="pt-6 space-y-3">
                                    <div class="flex items-center gap-3 text-sm">
                                        <span class="text-blue-600 font-bold">✓</span>
                                        <span>Pembayaran Aman</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-sm">
                                        <span class="text-blue-600 font-bold">✓</span>
                                        <span>E-Ticket Langsung</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-sm">
                                        <span class="text-blue-600 font-bold">✓</span>
                                        <span>Dukungan 24/7</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <!-- Services Section -->


        <!-- About Section -->
        <section id="about" class="px-6 lg:px-8 py-20">
            <div class="max-w-6xl mx-auto">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-8">
                        <h3 class="text-5xl font-bold leading-tight">
                            Mengapa Memilih <span class="gradient-text">QuickBus</span>?
                        </h3>
                        <p class="text-lg text-neutral-600 dark:text-neutral-400 leading-relaxed">
                            Sejak didirikan, QuickBus telah melayani jutaan penumpang dengan dedikasi tinggi. Kami
                            memahami
                            bahwa setiap perjalanan adalah momen berharga dalam hidup Anda.
                        </p>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-4">
                                <span class="text-2xl text-blue-600 flex-shrink-0">✓</span>
                                <div>
                                    <h5 class="font-bold text-lg mb-1">Jutaan Penumpang Puas</h5>
                                    <p class="text-neutral-600 dark:text-neutral-400">Kepercayaan pelanggan adalah aset
                                        terbesar kami</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <span class="text-2xl text-blue-600 flex-shrink-0">✓</span>
                                <div>
                                    <h5 class="font-bold text-lg mb-1">Teknologi Terdepan</h5>
                                    <p class="text-neutral-600 dark:text-neutral-400">Platform modern untuk kemudahan
                                        maksimal</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <span class="text-2xl text-blue-600 flex-shrink-0">✓</span>
                                <div>
                                    <h5 class="font-bold text-lg mb-1">Harga Terjangkau</h5>
                                    <p class="text-neutral-600 dark:text-neutral-400">Kualitas premium dengan harga yang
                                        kompetitif</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="hidden lg:grid grid-cols-2 gap-6">
                        <div class="glass-effect rounded-2xl p-8 text-center border-blue-200 dark:border-neutral-700">
                            <div class="text-5xl font-bold gradient-text mb-2">5M+</div>
                            <p class="text-neutral-600 dark:text-neutral-400 font-semibold">Penumpang Terlayani</p>
                        </div>
                        <div class="glass-effect rounded-2xl p-8 text-center border-blue-200 dark:border-neutral-700">
                            <div class="text-5xl font-bold gradient-text mb-2">200+</div>
                            <p class="text-neutral-600 dark:text-neutral-400 font-semibold">Armada Partner</p>
                        </div>
                        <div
                            class="glass-effect rounded-2xl p-8 text-center border-blue-200 dark:border-neutral-700 col-span-2">
                            <div class="text-5xl font-bold gradient-text mb-2">150+</div>
                            <p class="text-neutral-600 dark:text-neutral-400 font-semibold">Kota Tujuan</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="px-6 lg:px-8 py-20 bg-gradient-to-r from-blue-600 to-blue-800 text-white">
            <div class="max-w-4xl mx-auto text-center space-y-8">
                <h3 class="text-5xl font-bold">Siap untuk Petualangan Berikutnya?</h3>
                <p class="text-xl opacity-90">
                    Jangan lewatkan kesempatan untuk merasakan perjalanan yang nyaman, aman, dan berkesan bersama
                    QuickBus.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center pt-4">
                    <button
                        class="px-10 py-4 bg-white text-blue-600 font-bold rounded-full hover:bg-neutral-100 transition transform hover:scale-105">
                        Pesan Tiket Sekarang
                    </button>
                    <button
                        class="px-10 py-4 border-2 border-white text-white font-bold rounded-full hover:bg-white/10 transition">
                        Hubungi Tim Kami
                    </button>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="px-6 lg:px-8 py-12 bg-neutral-900 text-neutral-300 border-t border-neutral-800">
            <div class="max-w-7xl mx-auto">
                <div class="grid md:grid-cols-4 gap-8 mb-8">
                    <div>
                        <h4 class="text-white font-bold mb-4 flex items-center gap-2">
                        </h4>
                        <p class="text-sm opacity-75">Perjalanan nyaman dimulai dari sini</p>
                    </div>
                    <div>
                        <h5 class="text-white font-bold mb-4">Menu</h5>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-blue-400 transition">Beranda</a></li>
                            <li><a href="#" class="hover:text-blue-400 transition">Layanan</a></li>
                            <li><a href="#" class="hover:text-blue-400 transition">Tentang Kami</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="text-white font-bold mb-4">Layanan</h5>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-blue-400 transition">Pesan Tiket</a></li>
                            <li><a href="#" class="hover:text-blue-400 transition">Lacak Pemesanan</a></li>
                            <li><a href="#" class="hover:text-blue-400 transition">Refund & Tukar</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="text-white font-bold mb-4">Kontak</h5>
                        <ul class="space-y-2 text-sm">
                            <li> 1500-BIS</li>
                            <li> support@quickbus.id</li>
                            <li> Jakarta, Indonesia</li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-neutral-700 pt-8 text-center text-sm opacity-75">
                    © 2025 QuickBus. All rights reserved. | Dibuat dengan ❤️ untuk Indonesia
                </div>
            </div>
        </footer>

    </body>

    </html>
