<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Laundry</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ADD8E6;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            width: 90%;
            max-width: 420px;
            background-color: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        h1 {
            font-size: 1.6rem;
            color: #0077B6;
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        input, textarea, select {
            width: 95%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        input:focus, textarea:focus, select:focus {
            border-color: #0077B6;
            outline: none;
            box-shadow: 0 0 3px #0077B6;
        }
        button {
            padding: 10px;
            font-size: 1rem;
            color: #fff;
            background-color: #3CB4C8;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background-color: #0077B6;
        }
        .back-button {
            display: inline-block;
            text-align: center;
            background-color: #999;
            color: #fff;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            margin: 0 auto;
            width: 100px;
        }
        .back-button:hover {
            background-color: #777;
        }
        textarea {
            resize: none;
            height: 80px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Form Order Laundry</h1>

        <form action="{{ route('order.store') }}" method="POST">
            @csrf

            <!-- Nama Pelanggan Otomatis -->
            <div style="pointer-events: none;">
                <label for="customer_name">Nama Pelanggan:</label>
                <input type="text" id="customer_name" name="customer_name"
                       value="{{ Auth::user()->name }}" readonly>
            </div>

             <!-- Alamat Pelanggan -->
            <div style="pointer-events: none;">
                <label for="address">Alamat Pelanggan:</label>
                <textarea id="address" name="address" readonly>{{ Auth::user()->alamat }}</textarea>
            </div>

            <!-- Nomor HP -->
            <div style="pointer-events: none;">
                <label for="phone">Nomor HP:</label>
                <input type="text" id="phone" name="phone" value="{{ Auth::user()->no_telepon }}" readonly>
            </div>

            <!-- Layanan -->
            <div>
                <label for="service_id">Layanan:</label>
                <select id="service_id" name="service_id" required>
                    <option value="">Pilih Layanan</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}">
                            {{ $service->name }} - Rp {{ number_format($service->price_per_kg, 0, ',', '.') }} /kg
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Berat -->
            <div>
                <label for="weight">Jumlah (Kg/Satuan):</label>
                <input type="number" id="weight" name="weight" required>
            </div>

            <!-- Total Harga -->
            <div>
                <label for="total_price">Total Harga:</label>
                <input type="text" id="total_price" readonly>
            </div>

            <!-- Tombol -->
            <button type="submit">Buat Order</button>
            <div style="display: flex; justify-content: center; margin-top: 10px;">
                <a href="{{ route('order.index') }}" class="back-button">Kembali</a>
            </div>
        </form>
    </div>

    <!-- Script Penghitungan Total Harga -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const serviceSelect = document.getElementById('service_id');
            const weightInput = document.getElementById('weight');
            const totalPriceInput = document.getElementById('total_price');
            const services = @json($services);

            function calculateTotalPrice() {
                const selectedService = services.find(service => service.id == serviceSelect.value);
                const weight = parseFloat(weightInput.value) || 0;

                if (selectedService) {
                    const totalPrice = selectedService.price_per_kg * weight;
                    totalPriceInput.value = totalPrice.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });
                } else {
                    totalPriceInput.value = '';
                }
            }

            serviceSelect.addEventListener('change', calculateTotalPrice);
            weightInput.addEventListener('input', calculateTotalPrice);
        });
    </script>
</body>
</html>
