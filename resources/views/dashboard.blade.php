```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Seni</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html{
            scroll-behavior:smooth;
        }

        body{
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-[#f8f4ee]">

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 w-full bg-white/90 backdrop-blur-md shadow-sm z-50">

    <div class="max-w-7xl mx-auto px-8 py-4 flex justify-between items-center">

        <h1 class="text-2xl font-bold text-[#b08968]">
            Seni Portfolio
        </h1>

        <ul class="hidden md:flex gap-8 text-[#5c4b3b] font-medium">
            <li><a href="#home" class="hover:text-[#b08968] transition">Home</a></li>
            <li><a href="#about" class="hover:text-[#b08968] transition">About</a></li>
            <li><a href="#skills" class="hover:text-[#b08968] transition">Skills</a></li>
            <li><a href="#experience" class="hover:text-[#b08968] transition">Experience</a></li>
            <li><a href="#projects" class="hover:text-[#b08968] transition">Projects</a></li>
            <li><a href="#contact" class="hover:text-[#b08968] transition">Contact</a></li>
        </ul>

        <!-- LOGOUT (CREAM SOFT) -->
<form action="/logout" method="POST" class="inline">
    @csrf
    <button type="submit"
        class="bg-[#f1e5d8] text-[#6d5b4f] px-4 py-2 rounded-full shadow hover:bg-[#e8d5c4] transition">
        Logout
    </button>
</form>

    </div>

</nav>

<!-- HERO -->
<section id="home" class="min-h-screen flex items-center bg-gradient-to-r from-[#f8f4ee] via-white to-[#f8f4ee] pt-20">

    <div class="max-w-7xl mx-auto px-8 grid lg:grid-cols-2 gap-16 items-center">

        <!-- KIRI -->
        <div>

            <span class="bg-[#b08968]/20 text-[#b08968] px-4 py-2 rounded-full text-sm font-semibold">
                👋 Welcome To My Portfolio
            </span>

            <h1 class="mt-6 text-6xl lg:text-7xl font-bold text-[#3e3025] leading-tight">
                Hello, I'm
                <span class="text-[#b08968]">
                    Seni Aulia
                </span>
            </h1>

            <h2 class="mt-4 text-3xl text-[#6d5b4f] font-semibold">
                Web Developer & UI/UX Designer
            </h2>

            <p class="mt-6 text-[#7a6b5d] leading-8 text-lg">
                Saya membuat website modern, responsif,
                dan menarik menggunakan Laravel,
                PHP, MySQL serta Tailwind CSS.
            </p>

            <div class="mt-8 flex gap-4">

                <a href="#contact"
                    class="bg-[#b08968] text-white px-8 py-4 rounded-xl shadow-lg hover:scale-105 transition">
                    Hire Me
                </a>

                <a href="#projects"
                    class="border-2 border-[#b08968] text-[#b08968] px-8 py-4 rounded-xl hover:bg-[#b08968] hover:text-white transition">
                    View Projects
                </a>

            </div>

            <!-- STATISTIK -->
            <div class="flex gap-10 mt-12">

                <div>
                    <h3 class="text-3xl font-bold text-[#3e3025]">10+</h3>
                    <p class="text-gray-500">Projects</p>
                </div>

                <div>
                    <h3 class="text-3xl font-bold text-[#3e3025]">2+</h3>
                    <p class="text-gray-500">Years Learning</p>
                </div>

                <div>
                    <h3 class="text-3xl font-bold text-[#3e3025]">100%</h3>
                    <p class="text-gray-500">Responsive</p>
                </div>

            </div>

        </div>
        
<!-- FOTO -->
<div class="flex justify-center">

    <div class="relative">

        <!-- Blur Background -->
        <div class="absolute inset-0 bg-[#b08968]/20 blur-3xl rounded-full scale-110"></div>

        <!-- Decoration -->
        <div class="absolute -top-6 -right-6 w-24 h-24 bg-[#b08968]/20 rounded-full"></div>

        <div class="absolute -bottom-6 -left-6 w-16 h-16 border-4 border-[#b08968]/30 rounded-full"></div>

        <img
src="{{ asset('images/WhatsApp Image 2026-06-08 at 12.59.02.jpeg') }}"
alt="Seni Aulia"
class="relative
w-[500px]
lg:w-[550px]
max-w-full
rounded-[35px]
border-8 border-white
shadow-[0_20px_60px_rgba(0,0,0,0.15)]
hover:scale-105
transition-all
duration-500"
/>
    </div>

</div>


</section>

<!-- ABOUT -->
<section id="about" class="py-20 bg-[#f8f4ee]">

    <div class="max-w-3xl mx-auto px-6">

        <div class="bg-white rounded-3xl shadow-lg p-8 relative">

            <!-- FOTO -->
            <div class="flex justify-center -mt-16 mb-6">
                <img
                    src="{{ asset('images/WhatsApp Image 2026-06-08 at 11.34.51.jpeg') }}"
                    alt="Seni Aulia"
                    class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md"
                >
            </div>

            <h2 class="text-3xl font-bold text-center text-[#b08968] mb-6">
                About Me
            </h2>

            <div class="grid md:grid-cols-2 gap-8">

                <!-- KIRI -->
                <div>
                    <h3 class="text-xl font-semibold text-[#3e3025] mb-4">
                        Halooo! Saya Seni Aulia 👋
                    </h3>

                    <div class="space-y-2 text-[#6d5b4f]">
                        <p>🎓 SMKN 4 Tasikmalaya</p>
                        <p>💻 XI PPLG 4</p>
                        <p>📍 Tasikmalaya, Jawa Barat</p>
                    </div>
                </div>

                <!-- KANAN -->
                <div>
                    <p class="text-[#6d5b4f] leading-7">
                        Saya adalah siswi jurusan PPLG yang sedang
                        belajar dan mengembangkan kemampuan di bidang
                        Web Development menggunakan Laravel, PHP,
                        MySQL, dan Tailwind CSS.
                    </p>

                    <p class="text-[#6d5b4f] leading-7 mt-3">
                        Saya senang membuat website yang modern,
                        responsif, dan menarik untuk meningkatkan
                        pengalaman pengguna.
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>

<!-- SKILLS -->
<section id="skills" class="py-20 bg-[#f8f4ee]">

    <div class="max-w-5xl mx-auto px-6">

        <!-- Kotak Putih -->
        <div class="bg-white rounded-3xl shadow-lg p-6">

            <!-- Judul -->
            <div class="flex items-center gap-2 mb-6">
                <div class="w-1 h-6 bg-[#b08968] rounded-full"></div>

                <h2 class="text-lg font-bold text-[#3e3025] uppercase">
                    Skills
                </h2>
            </div>

            <!-- Skill Cards -->
            <div class="grid md:grid-cols-3 gap-4">

                <!-- Memasak -->
                <div class="bg-gradient-to-r from-[#f5e9dc] to-[#e8d5c4] rounded-xl p-4 shadow-sm">
                    <h3 class="text-[#7d5f4a] text-xs font-semibold text-center uppercase">
                        Memasak
                    </h3>

                    <div class="w-full bg-white/80 h-1.5 rounded-full mt-3">
                        <div class="bg-[#b08968] h-1.5 rounded-full w-[80%]"></div>
                    </div>

                    <p class="text-center mt-2 text-[#7d5f4a] text-sm font-bold">
                        80%
                    </p>
                </div>

                <!-- Membuat Game -->
                <div class="bg-gradient-to-r from-[#f8efe6] to-[#ead8c8] rounded-xl p-4 shadow-sm">
                    <h3 class="text-[#7d5f4a] text-xs font-semibold text-center uppercase">
                        Membuat Game
                    </h3>

                    <div class="w-full bg-white/80 h-1.5 rounded-full mt-3">
                        <div class="bg-[#b08968] h-1.5 rounded-full w-[40%]"></div>
                    </div>

                    <p class="text-center mt-2 text-[#7d5f4a] text-sm font-bold">
                        40%
                    </p>
                </div>

                <!-- HTML CSS Java -->
                <div class="bg-gradient-to-r from-[#faf3ec] to-[#eee0d3] rounded-xl p-4 shadow-sm">
                    <h3 class="text-[#7d5f4a] text-xs font-semibold text-center uppercase">
                        HTML / CSS / Java
                    </h3>

                    <div class="w-full bg-white/80 h-1.5 rounded-full mt-3">
                        <div class="bg-[#b08968] h-1.5 rounded-full w-[45%]"></div>
                    </div>

                    <p class="text-center mt-2 text-[#7d5f4a] text-sm font-bold">
                        45%
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>
<!-- EXPERIENCE -->
<section id="experience"
    class="py-20 bg-[#f8f4ee] flex justify-center items-center">

    <div class="max-w-xl mx-auto px-4">

        <div class="bg-white rounded-3xl shadow-lg p-6">

            <!-- Header -->
            <div class="flex items-center gap-3 mb-4">

                <div class="w-1 h-8 bg-[#b08968] rounded-full"></div>

                <h2 class="text-2xl font-bold text-[#3e3025] flex items-center gap-2">
                    💼 EXPERIENCE
                </h2>

            </div>

            <!-- Content -->
            <div class="space-y-3 text-[#6d5b4f] leading-7 text-sm">

                <p>
                    Saya memiliki pengalaman dan keterampilan dalam berbagai 
                    bidang yang mendukung pengembangan diri secara akademik maupun non-akademik. 
                    Saya mahir dalam memasak berbagai jenis makanan dengan memperhatikan cita rasa,
                     kebersihan, dan penyajian yang baik. Selain itu, saya juga memiliki ketertarikan
                     yang besar dalam dunia teknologi dengan aktif mempelajari coding, khususnya dasar-dasar 
                     pemrograman dan pengembangan website untuk meningkatkan kemampuan di bidang digital.
                     Saya juga memiliki pengalaman dalam bermain game, yang membantu melatih kemampuan berpikir strategis, 
                    kerja sama tim, komunikasi, dan pengambilan keputusan secara cepat. Di samping itu, saya aktif dalam kegiatan organisasi,
                    sehingga terbiasa bekerja sama dalam tim, mengelola kegiatan, berkomunikasi dengan berbagai pihak, serta mengembangkan jiwa 
                   kepemimpinan dan tanggung jawab dalam menyelesaikan tugas.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- PROJECTS -->
<section id="projects" class="py-20 bg-[#f8f4ee]">

    <div class="max-w-6xl mx-auto px-6">

        <!-- Kotak Putih -->
        <div class="bg-white rounded-3xl shadow-lg p-6">

            <!-- Judul -->
            <div class="flex items-center gap-2 mb-6">
                <div class="w-1 h-6 bg-[#b08968] rounded-full"></div>

                <h2 class="text-lg font-bold text-[#3e3025] uppercase">
                    📁 Projects
                </h2>
            </div>

            <!-- Project Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <!-- Project 1 -->
<div class="bg-[#fdf8f3] border border-[#f0e3d6] rounded-2xl p-5 hover:shadow-lg transition duration-300">

    <div class="flex items-center gap-2 mb-3">
        <div class="w-8 h-8 bg-[#e8d5c4] rounded-lg flex items-center justify-center">
            🎮
        </div>

        <span class="text-xs bg-[#f1e5d8] text-[#b08968] px-2 py-1 rounded-full">
            Platformer Game
        </span>
    </div>

    <h3 class="font-bold text-[#3e3025] mb-2">
        Gadget Girl Go!
    </h3>

    <p class="text-sm text-[#6d5b4f] leading-6">
        Game platformer sederhana di mana karakter utama
        melompat di berbagai platform untuk mengumpulkan
        koin dan menghindari rintangan. Game ini dibuat
        untuk melatih logika, kreativitas, dan desain gameplay.
    </p>

</div>
                <!-- Project 2 -->
                <div class="bg-[#fdf8f3] border border-[#f0e3d6] rounded-2xl p-5 hover:shadow-lg transition duration-300">

                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 bg-[#e8d5c4] rounded-lg flex items-center justify-center">
                            💻
                        </div>

                        <span class="text-xs bg-[#f1e5d8] text-[#b08968] px-2 py-1 rounded-full">
                            Web Project
                        </span>
                    </div>

                    <h3 class="font-bold text-[#3e3025] mb-2">
                        Sistem Kasir
                    </h3>

                    <p class="text-sm text-[#6d5b4f] leading-6">
                        Aplikasi kasir berbasis Laravel dengan fitur
                        transaksi, laporan penjualan, dan manajemen data.
                    </p>

                </div>

                <!-- Project 3 -->
                <div class="bg-[#fdf8f3] border border-[#f0e3d6] rounded-2xl p-5 hover:shadow-lg transition duration-300">

                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 bg-[#e8d5c4] rounded-lg flex items-center justify-center">
                            🎨
                        </div>

                        <span class="text-xs bg-[#f1e5d8] text-[#b08968] px-2 py-1 rounded-full">
                            Portfolio Project
                        </span>
                    </div>

                    <h3 class="font-bold text-[#3e3025] mb-2">
                        Portfolio Website
                    </h3>

                    <p class="text-sm text-[#6d5b4f] leading-6">
                        Website portfolio pribadi menggunakan Laravel
                        dan Tailwind CSS yang menampilkan profil,
                        skill, pengalaman, project, dan kontak dengan
                        desain responsif dan modern.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>
<!-- CONTACT -->
<section id="contact" class="py-24 bg-gradient-to-r from-[#f8f4ee] to-white">

    <div class="max-w-5xl mx-auto px-8">

        <h2 class="text-4xl font-bold text-center text-[#b08968] mb-4">
            Contact Me
        </h2>

        <p class="text-center text-gray-500 mb-12">
            Mari terhubung dan bekerja sama.
        </p>

        <!-- Contact Cards -->
        <div class="grid md:grid-cols-3 gap-6 mb-10">

            <!-- WA -->
            <a href="https://wa.me/6285643211170"
               target="_blank"
               class="bg-white p-6 rounded-3xl shadow-lg text-center hover:shadow-xl transition">

                <div class="text-4xl mb-3">📱</div>

                <h3 class="font-bold text-lg mb-2">
                    WhatsApp
                </h3>

                <p class="text-gray-500">
                    +62 856 4321 1170
                </p>

            </a>

            <!-- Instagram -->
            <a href="https://instagram.com/lixjenou"
               target="_blank"
               class="bg-white p-6 rounded-3xl shadow-lg text-center hover:shadow-xl transition">

                <div class="text-4xl mb-3">📸</div>

                <h3 class="font-bold text-lg mb-2">
                    Instagram
                </h3>

                <p class="text-gray-500">
                    @lixjenou
                </p>

            </a>

            <!-- Email -->
            <a href="mailto:seniaulis@gmail.com"
               class="bg-white p-6 rounded-3xl shadow-lg text-center hover:shadow-xl transition">

                <div class="text-4xl mb-3">📧</div>

                <h3 class="font-bold text-lg mb-2">
                    Email
                </h3>

                <p class="text-gray-500">
                    seniaulis@gmail.com
                </p>

            </a>

        </div>

        <!-- Form Kirim Pesan -->
        <div class="bg-white rounded-3xl shadow-lg p-8">

            <div class="flex items-center gap-2 mb-6">
                <div class="w-1 h-6 bg-[#b08968] rounded-full"></div>

                <h3 class="text-lg font-bold text-[#3e3025]">
                    Kirim Pesan
                </h3>
            </div>

            <form action="#" method="POST" class="space-y-5">

                <div>
                    <label class="block text-[#5c4b3b] mb-2">
                        Nama
                    </label>

                    <input
                        type="text"
                        placeholder="Masukkan nama Anda"
                        class="w-full border border-[#e8d5c4] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#b08968]"
                    >
                </div>

                <div>
                    <label class="block text-[#5c4b3b] mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        placeholder="Masukkan email Anda"
                        class="w-full border border-[#e8d5c4] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#b08968]"
                    >
                </div>

                <div>
                    <label class="block text-[#5c4b3b] mb-2">
                        Pesan
                    </label>

                    <textarea
                        rows="5"
                        placeholder="Tulis pesan Anda..."
                        class="w-full border border-[#e8d5c4] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#b08968]"
                    ></textarea>
                </div>

                <button
                    type="submit"
                    class="bg-[#b08968] text-white px-8 py-3 rounded-xl hover:bg-[#9c7556] transition">
                    Kirim Pesan
                </button>

            </form>

        </div>

    </div>

</section>

