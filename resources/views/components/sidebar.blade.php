<nav id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-parking"></i> Parkir Kampus</h3>
        <p>UMI Medan - Kampus 1</p>
    </div>
    <ul class="list-unstyled components">
        <li><a href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="{{ route('kendaraan.index') }}"><i class="fas fa-car"></i> Kendaraan</a></li>
        <li><a href="{{ route('transaksi.index') }}"><i class="fas fa-exchange-alt"></i> Transaksi</a></li>
        <li><a href="{{ route('transaksi.masuk') }}"><i class="fas fa-sign-in-alt"></i> Parkir Masuk</a></li>
        <li><a href="{{ route('transaksi.laporan') }}"><i class="fas fa-chart-line"></i> Laporan</a></li>
        <li><a href="{{ route('pembayaran.index') }}"><i class="fas fa-money-bill"></i> Tarif Parkir</a></li>
        <li><a href="{{ route('users.index') }}"><i class="fas fa-users"></i> Pengguna</a></li>
    </ul>
</nav>