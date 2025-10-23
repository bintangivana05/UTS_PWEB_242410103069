<footer class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5><i class="bi bi-recycle"></i> Sistem Manajemen Sampah</h5>
                <p class="mb-0">Solusi digital untuk pengelolaan sampah yang lebih efisien dan terorganisir.</p>
            </div>
            <div class="col-md-3">
                <h6>Menu</h6>
                <ul class="list-unstyled">
                    @if(request('username'))
                        <li><a href="{{ route('dashboard', ['username' => request('username')]) }}" class="text-white-50 text-decoration-none">Dashboard</a></li>
                        <li><a href="{{ route('pengelolaan', ['username' => request('username')]) }}" class="text-white-50 text-decoration-none">Pengelolaan</a></li>
                        <li><a href="{{ route('profile', ['username' => request('username')]) }}" class="text-white-50 text-decoration-none">Profile</a></li>
                    @endif
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Kontak</h6>
                <ul class="list-unstyled text-white-50">
                    <li><i class="bi bi-envelope"></i> info@sampah.com</li>
                    <li><i class="bi bi-telephone"></i> (021) 12345678</li>
                    <li><i class="bi bi-geo-alt"></i> Jakarta, Indonesia</li>
                </ul>
            </div>
        </div>
        <hr class="bg-white">
        <div class="text-center">
            <p class="mb-0">&copy; 2025 Sistem Manajemen Sampah - UTS PWEB. Created with <i class="bi bi-heart-fill text-danger"></i></p>
        </div>
    </div>
</footer>
