<footer class="footer-element">
    <div class="container-footer">
        <div class="content-utama">
            <div class="logo-desk">
                <a href="/" class="text-2xl flex items-center font-bold text-blue-500 z-[100] transition-all duration-300">
                    <img src="{{ asset('images/story-book.svg') }}" class="icon size-8" style='filter: brightness(0) saturate(100%) invert(24%) sepia(98%) saturate(600%) hue-rotate(190deg); margin-right: 10px;'/> RuangAksara
                </a>
                <p>Ruang Aksara adalah platform peminjaman buku yang memudahkan pengguna mengakses dan meminjam koleksi bacaan secara praktis. Kami berkomitmen menghadirkan layanan peminjaman yang tertata, informatif, dan nyaman, mulai dari pengelolaan data buku, proses peminjaman, hingga pengembalian yang terjadwal dengan jelas.</p>
            </div>
            <div class="link-cepat">
                <h3>Link Cepat</h3>
                <a href="/">Beranda</a>
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register.post') }} ">Register</a>
                <a href="{{ route('buku.home') }}">Buku Data</a>
                <a href="{{ route('kategori.home') }}">Kategori Data</a>
            </div>
            <div class="medsos-content">
                <h3>Sosial Media</h3>
                <div>
                    <a href="https://www.youtube.com/@fktech.nology" target="_blank"><i class='bx bxl-youtube' ></i></a>
                    <a href="https://www.tiktok.com/@fk_clippers" target="_blank"><i class='bx bxl-tiktok' ></i></a>
                    <a href="https://www.instagram.com/liasnt.ef?igsh=MWZiYmkxYmFraDF5bQ==" target="_blank"><i class='bx bxl-instagram'></i></a>
                </div>
            </div>
        </div>
        <div class="container-contact">
            <a>
                <div ><i class='bx bx-map'></i></div>
                <h5>Semboro Jember Jawa Timur</h5>
            </a>
            <a>
                <div><i class='bx bxs-envelope' ></i></div>
                <h5>RuangAksara@gmail.com</h5>
            </a>
            <a>
                <div><i class='bx bxl-whatsapp' ></i></div>
                <h5>+62 895 3241 59243</h5>
            </a>
        </div>
    </div>
    <div class="copyright-content">
        <h5>&copy; Ruang Aksara 2025 - Platform Peminjaman Buku</h5>
    </div>
</footer>  