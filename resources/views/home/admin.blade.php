<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      background: rgba(255,255,255,0.08)
        /* url('https://images.unsplash.com/photo-1604335398980-ededcadcc37d?q=80&w=2070&auto=format&fit=crop')
        center/cover no-repeat; */
      /* background-attachment: fixed; */
      /* color: #fff; */
    }

    /* === NAVBAR === */
    nav {
      background: #0077B6;
      padding: 14px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      box-shadow: 0 3px 8px rgba(0,0,0,0.5);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    nav .brand {
      font-size: 1.2rem;
      font-weight: bold;
      color: #fff;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
      align-items: center;
    }

    nav ul li a {
      color: #ccc;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    nav ul li a:hover {
      color: #fff;
    }

    /* === DROPDOWN === */
    .dropdown {
      position: relative;
    }

    .dropdown-toggle {
    cursor: pointer;
    color: #ccc;
    background: none;
    border: none;
    font-size: 1rem;
    font-weight: 500;
    transition: color 0.3s;
    }

    .dropdown-toggle:hover {
    color: #fff;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      top: 35px;
      right: 0;
      background: rgba(218, 251, 255, 0.93);
      border-radius: 8px;
      min-width: 150px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.4);
      overflow: hidden;
      flex-direction: column;
    }

    .dropdown-content a,
    .dropdown-content button {
      color: #000;
      padding: 10px;
      text-align: left;
      background: none;
      border: none;
      width: 100%;
      cursor: pointer;
      font-size: 0.9rem;
      text-decoration: none;
      transition: 0.3s;
    }

    .dropdown-content a:hover,
    .dropdown-content button:hover {
      background: rgba(111, 111, 111, 0.1);
    }

    .dropdown.active .dropdown-content {
      display: flex;
    }

    /* === DASHBOARD === */
    main {
      flex: 1;
      padding: 40px 5%;
    }

    .row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
    }

    .stat-card {
      border-radius: 10px;
      padding: 25px 15px;
      color: #fff;
      text-align: center;
      font-weight: bold;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 15px rgba(0,0,0,0.3);
    }

    .stat-card h3 {
      font-size: 2rem;
      margin-bottom: 5px;
    }

    .stat-card p {
      font-size: 1.1rem;
    }

    .blue { background-color: #007bff; }
    .yellow { background-color: rgb(213, 234, 60); color: #000; }
    .green { background-color: #28a745; }
    .red { background-color: #dc3545; }

    /* === FOOTER === */
    footer {
      text-align: center;
      padding: 12px 0;
      background: #0077B6;
      color: #fff;
      font-size: 0.9rem;
      box-shadow: 0 -3px 8px rgba(0,0,0,0.5);
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
      nav ul {
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
      }

      main {
        padding: 30px 20px;
      }

      .dropdown-content {
        right: auto;
        left: 0;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav>
    <div class="brand">Admin Dashboard</div>
    <ul>
      <li><a href="{{ route('transaksi.index') }}">Transaksi</a></li>
      <li><a href="{{ route('pembelian.index') }}">Pembelian</a></li>
      <li><a href="{{ route('services.index') }}">Layanan</a></li>
      <li><a href="{{ route('laporan.index') }}">Laporan</a></li>
      <li class="dropdown" id="userDropdown">
        <button class="dropdown-toggle">{{ Auth::user()->name }}</button>
        <div class="dropdown-content">
          <a href="{{ route('profile') }}">Profil</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
          </form>
        </div>
      </li>
    </ul>
  </nav>

  <!-- Main Content -->
  <main>
    <div class="row">
      <div class="stat-card blue">
        <h3>{{ $antrian }}</h3>
        <p>Antrian</p>
      </div>
      <div class="stat-card yellow">
        <h3>{{ $proses }}</h3>
        <p>Proses</p>
      </div>
      <div class="stat-card green">
        <h3>{{ $selesai }}</h3>
        <p>Selesai</p>
      </div>
      <div class="stat-card red">
        <h3>{{ $dibatalkan }}</h3>
        <p>Dibatalkan</p>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer>
    &copy; {{ date('Y') }} Fast Laundry. All Rights Reserved.
  </footer>

  <script>
    const dropdown = document.getElementById('userDropdown');
    const toggleBtn = dropdown.querySelector('.dropdown-toggle');

    toggleBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      dropdown.classList.toggle('active');
    });

    document.addEventListener('click', (e) => {
      if (!dropdown.contains(e.target)) {
        dropdown.classList.remove('active');
      }
    });
  </script>
</body>
</html>
