<footer id="footer" class="footer-16 footer position-relative">

    <div class="container">
        <div class="footer-main" data-aos="fade-up" data-aos-delay="100">
            <div class="row align-items-start">

                <div class="col-lg-5">
                    <div class="brand-section">
                        <a href="{{ route('home') }}" class="logo d-flex align-items-center mb-4">
                            {{-- Kotak putih supaya logo JPG tetap terlihat jelas di footer berwarna gelap --}}
                            <img src="{{ asset('assets-guest/img/logo-ari-dental-care.jpg') }}"
                                alt="Klinik Gigi Ari Dental Care"
                                style="max-height: 64px; width: auto; background: #fff; padding: 6px 12px; border-radius: 8px;">
                        </a>
                        <p class="brand-description">Klinik Gigi Ari Dental Care, pelayanan gigi yang profesional dan
                            nyaman untuk seluruh keluarga.</p>

                        <div class="contact-info mt-5">
                            {{-- LENGKAPI ALAMAT, TELEPON, DAN EMAIL SESUAI DATA KLINIK --}}
                            <div class="contact-item">
                                <i class="bi bi-geo-alt"></i>
                                <span>Pekanbaru, Riau</span>
                            </div>
                            <div class="contact-item">
                                <i class="bi bi-telephone"></i>
                                <span>0812-XXXX-XXXX</span>
                            </div>
                            <div class="contact-item">
                                <i class="bi bi-envelope"></i>
                                <span>email@klinikanda.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="footer-nav-wrapper">
                        <div class="row">
                            <div class="col-6 col-lg-4">
                                <div class="nav-column">
                                    <h6>Menu</h6>
                                    <nav class="footer-nav">
                                        <a href="{{ route('home') }}">Beranda</a>
                                        <a href="{{ route('contact') }}">Kontak</a>
                                        <a href="{{ route('login') }}">Masuk</a>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="bottom-content" data-aos="fade-up" data-aos-delay="300">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="copyright">
                            <p>© {{ date('Y') }} <span class="sitename">Klinik Gigi Ari Dental Care</span>. Hak
                                cipta dilindungi.</p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="legal-links">
                            <div class="credits">
                                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>. Distributed by <a
                                    href="https://themewagon.com" target="_blank">ThemeWagon</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</footer>

<!-- Scroll Top -->
<a href="#!" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
        class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>
