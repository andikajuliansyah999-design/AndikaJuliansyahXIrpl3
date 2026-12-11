<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoBank | Bank Sampah Digital</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f7f5;
            color: #243b2e;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #123d2b;
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 40px;
        }

        .brand span {
            color: #72e3a1;
        }

        .menu-title {
            color: #a9c4b5;
            font-size: 11px;
            margin: 25px 12px 12px;
            letter-spacing: 2px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #d5e7dc;
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 7px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #23734d;
            color: white;
        }

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            background: white;
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e7eee9;
        }

        .topbar h2 {
            font-size: 21px;
        }

        .admin {
            background: #e5f6eb;
            color: #187343;
            padding: 10px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: bold;
        }

        .content {
            padding: 30px;
            max-width: 1500px;
            margin: auto;
        }

        .welcome {
            background: linear-gradient(120deg, #145c3b, #26935c);
            color: white;
            padding: 30px;
            border-radius: 17px;
            margin-bottom: 25px;
            box-shadow: 0 8px 22px #145c3b20;
        }

        .welcome h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #d8f5e4;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 14px;
            border: 1px solid #e8eee9;
            box-shadow: 0 4px 15px #00000006;
        }

        .stat-icon {
            font-size: 25px;
            margin-bottom: 17px;
        }

        .stat-card p {
            color: #718078;
            font-size: 13px;
        }

        .stat-card h2 {
            color: #176a42;
            font-size: 27px;
            margin-top: 8px;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            border: 1px solid #e8eee9;
            box-shadow: 0 4px 15px #00000005;
        }

        .section h2 {
            font-size: 19px;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        input, select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dce5de;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus, select:focus {
            border-color: #26935c;
            box-shadow: 0 0 0 3px #26935c18;
        }

        button {
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            background: #18834d;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        button:hover {
            background: #105e37;
        }

        .form-button {
            margin-top: 15px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th {
            text-align: left;
            background: #f0f7f2;
            color: #52715d;
            padding: 14px;
            font-size: 12px;
            text-transform: uppercase;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #edf1ed;
            font-size: 13px;
        }

        tr:hover td {
            background: #fbfefc;
        }

        .delete {
            background: #fee9e7;
            color: #c33b32;
            padding: 8px 12px;
            font-size: 12px;
        }

        .delete:hover {
            background: #f8d2ce;
        }

        .search {
            max-width: 280px;
            margin-bottom: 16px;
        }

        .money {
            color: #16814b;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #89968e;
            font-size: 12px;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .form-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 650px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
            }

            .menu-title {
                margin-top: 15px;
            }

            .topbar {
                padding: 18px;
            }

            .content {
                padding: 15px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card h2 {
                font-size: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .welcome h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="brand">♻ Eco<span>Bank</span></div>

        <div class="menu-title">MENU UTAMA</div>
        <nav class="menu">
            <a href="#dashboard" class="active">▦ Dashboard</a>
            <a href="#nasabah">♙ Data Nasabah</a>
            <a href="#sampah">♻ Jenis Sampah</a>
            <a href="#transaksi">▤ Transaksi</a>
        </nav>

        <div class="menu-title">INFORMASI</div>
        <nav class="menu">
            <a href="#tentang">ⓘ Tentang Aplikasi</a>
        </nav>
    </aside>

    <main class="main">

        <header class="topbar">
            <h2>Dashboard Overview</h2>
            <div class="admin">● Administrator</div>
        </header>

        <div class="content" id="dashboard">

            <section class="welcome">
                <h1>Selamat Datang di Bank Sampah Digital! </h1>
                <p>Sistem Informasi Pengelolaan Bank Sampah Digital.</p>
                <p>Mari ubah sampah plastik menjadi nilai ekonomi.</p>
            </section>

            <section class="stats">

                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <p>Total Nasabah</p>
                    <h2>{{ $totalCustomers }}</h2>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📋</div>
                    <p>Total Transaksi</p>
                    <h2>{{ $totalTransactions }}</h2>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">♻️</div>
                    <p>Total Sampah Terkumpul</p>
                    <h2>{{ number_format($totalWeight, 2, ',', '.') }} kg</h2>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <p>Total Nilai Setoran</p>
                    <h2>Rp {{ number_format($totalMoney, 0, ',', '.') }}</h2>
                </div>

            </section>

            <section class="section" id="nasabah">
                <h2>👥 Tambah Nasabah</h2>

                <form action="{{ route('nasabah.store') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <input type="text" name="name"
                            placeholder="Nama lengkap nasabah" required>

                        <input type="text" name="phone"
                            placeholder="Nomor telepon" required>

                        <input type="text" name="address"
                            placeholder="Alamat nasabah" required>
                    </div>

                    <button class="form-button">+ Simpan Nasabah</button>
                </form>
            </section>

            <section class="section">
                <h2>📑 Daftar Nasabah</h2>

                <input class="search" type="text"
                    placeholder="Cari nasabah..."
                    onkeyup="searchTable(this, 'customerTable')">

                <div class="table-wrap">
                    <table id="customerTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Telepon</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($customers as $customer)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->phone }}</td>
                                <td>{{ $customer->address }}</td>
                                <td>
                                    <form action="{{ route('nasabah.delete', $customer->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus nasabah ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">Belum ada data nasabah.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="section" id="sampah">
                <h2>♻️ Tambah Jenis Sampah</h2>

                <form action="{{ route('sampah.store') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <input type="text" name="name"
                            placeholder="Nama sampah plastik" required>

                        <input type="number" name="price_per_kg"
                            placeholder="Harga per kg (Rp)" min="0" required>
                    </div>

                    <button class="form-button">+ Simpan Jenis Sampah</button>
                </form>
            </section>

            <section class="section">
                <h2>📦 Daftar Jenis Sampah</h2>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis Sampah</th>
                                <th>Harga Per Kg</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($wastes as $waste)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $waste->name }}</td>
                                <td class="money">
                                    Rp {{ number_format($waste->price_per_kg, 0, ',', '.') }}
                                </td>
                                <td>
                                    <form action="{{ route('sampah.delete', $waste->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus jenis sampah ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">Belum ada jenis sampah.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="section" id="transaksi">
                <h2>💰 Catat Setoran Sampah</h2>

                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <select name="customer_id" required>
                            <option value="">Pilih Nasabah</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>

                        <select name="waste_id" required>
                            <option value="">Pilih Jenis Sampah</option>
                            @foreach($wastes as $waste)
                                <option value="{{ $waste->id }}">
                                    {{ $waste->name }}
                                </option>
                            @endforeach
                        </select>

                        <input type="number" name="weight"
                            placeholder="Berat sampah (kg)"
                            min="0.01" step="0.01" required>
                    </div>

                    <button class="form-button">+ Simpan Transaksi</button>
                </form>
            </section>

            <section class="section">
                <h2>📊 Riwayat Transaksi</h2>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nasabah</th>
                                <th>Jenis Sampah</th>
                                <th>Berat</th>
                                <th>Total Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $transaction->customer->name }}</td>
                                <td>{{ $transaction->waste->name }}</td>
                                <td>{{ $transaction->weight }} kg</td>
                                <td class="money">
                                    Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                </td>
                                <td>
                                    <form action="{{ route('transaksi.delete', $transaction->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="section" id="tentang">
                <h2>🌍 Tentang EcoBank</h2>
                <p>
                    EcoBank merupakan aplikasi pengelolaan sampah plastik
                    untuk membantu pencatatan nasabah, pengumpulan sampah,
                    pengelolaan transaksi, serta mendukung lingkungan yang bersih.
                </p>
            </section>

        </div>

        <footer class="footer">
            © 2026 EcoBank - Bank Sampah Digital | Peduli Lingkungan 🌱
        </footer>

    </main>
</div>

<script>
function searchTable(input, tableId) {
    let filter = input.value.toLowerCase();
    let rows = document.querySelectorAll(
        '#' + tableId + ' tbody tr'
    );

    rows.forEach(function(row) {
        row.style.display =
            row.innerText.toLowerCase().includes(filter)
            ? ''
            : 'none';
    });
}
</script>

</body>
</html>