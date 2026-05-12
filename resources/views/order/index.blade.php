<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #eef6fc;
            color: #333;
            text-align: center;
        }

        h1 {
            font-size: 2.5rem;
            color: #0077B6;
            margin: 2rem 0;
        }

        table {
            width: 90%;
            margin: 1rem auto;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 1rem;
            text-align: left;
        }

        th {
            background-color: #0077B6;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background-color: #f0faff;
        }

        tr:hover {
            background-color: #e3f3ff;
        }

        td {
            color: #555;
            border-bottom: 1px solid #ddd;
        }

        a, button {
            text-decoration: none;
            border: none;
            cursor: pointer;
            padding: 0.8rem 1.5rem;
            border-radius: 4px;
            font-size: 1rem;
            display: inline-block;
            margin: 0.2rem;
            transition: background-color 0.3s ease;
        }

        .btn-edit {
            background-color: #0077B6;
            color: white;
        }

        .btn-edit:hover {
            background-color: #005f8c;
        }

        .btn-delete {
            background-color: #DC3545; /* merah */
            color: white;
        }

        .btn-delete:hover {
            background-color: #b02a37;
        }

        .status-box {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.9rem;
            color: white;
        }

        .status-antrian { background-color: #FFAA00; }
        .status-Proses { background-color: #0077B6; }
        .status-Selesai { background-color: #28A745; }
        .status-Dibatalkan { background-color: #FF0000; }

        p {
            font-size: 1rem;
            margin-top: 1rem;
        }

        @media (max-width: 768px) {
            table {
                font-size: 0.9rem;
            }

            th, td {
                padding: 0.8rem;
            }

            a, button {
                font-size: 0.9rem;
                padding: 0.6rem 1.2rem;
            }
        }
        .btn-create {
            background-color: #0077B6;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 10px;
            transition: background-color 0.3s ease;
            }

        .btn-create:hover {
            background-color: #005f8c;
        }

        .btn-back {
            background-color: #6c757d;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 4px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .btn-back:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>

    <h1>Daftar Pesanan</h1>

    @if(session('success'))
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#0077B6', // warna tombol OK
            background: '#f0f9ff', // warna background popup
            color: '#333', // warna teks
            iconColor: '#28a745', // warna icon success
            customClass: {
                popup: 'swal-wide', // class tambahan untuk styling custom
            },
        });
    </script>

    <style>
        .swal-wide {
            border-radius: 20px !important;
            padding: 2rem !important;
            width: 400px !important;
            font-family: 'Poppins', sans-serif;
        }
    </style>
    @endif

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Alamat</th>
                <th>Nomor HP</th>
                <th>Layanan</th>
                <th>Berat (kg)</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td> <!-- Nomor urut otomatis -->
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->address }}</td>
                    <td>{{ $order->phone }}</td>
                    <td>{{ $order->service->name ?? 'Layanan Tidak Ditemukan' }}</td>
                    <td>{{ $order->weight }}</td>
                    <td>{{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>
                        @if ($order->transaksi)
                            @if ($order->transaksi->status === 'antrian')
                                <span class="status-box status-antrian">Antrian</span>
                            @elseif ($order->transaksi->status === 'Proses')
                                <span class="status-box status-Proses">Proses</span>
                            @elseif ($order->transaksi->status === 'Selesai')
                                <span class="status-box status-Selesai">Selesai</span>
                            @elseif ($order->transaksi->status === 'Dibatalkan')
                                <span class="status-box status-Dibatalkan">Dibatalkan</span>
                            @else
                                <span class="status-box">Unknown</span>
                            @endif
                        @else
                            <span class="status-box">Belum Ada Transaksi</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('order.edit', $order->id) }}" class="btn-edit">Edit</a>

                        <form action="{{ route('order.destroy', $order->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px;">
    <a href="{{ route('order.create') }}" class="btn-create">Buat Order Baru</a>
    <a href="{{ route('home.konsumen') }}" class="btn-back">Kembali ke Dashboard</a>
    </div>

</body>
</html>
