<!DOCTYPE html>
<html>
<head>
    <title>Form Input Tamu</title>
</head>
<body>
    <h2>Input Data Tamu</h2>

    <form action="/simpantamu" method="POST">
        @csrf
        <label>Nama Tamu:</label><br>
        <input type="text" name="Nama_Tamu"><br><br>

        <label>Nomor Kamar</label><br>
        <input type="text" name="Nomor_Kamar"><br><br>

        <label>Tanggal Check-in:</label><br>
        <input type="date" name="Tanggal_Checkin"><br><br>

        <label>Tanggal Check-out:</label><br>
        <input type="date" name="Tanggal_Checkout"><br><br>

        <label>Status Pembayaran:</label><br>
        <input type="text" name="Status_Pembayaran"><br><br>


        <button type="submit">Simpan</button>
    </form>
</body>
</html>