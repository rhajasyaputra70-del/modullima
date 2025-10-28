<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tamu</title>
</head>
<body>
    <h2>Daftar Tamu</h2>
    <table border="1" callpading="5" callspacing="0">
        <tr>
            <th>ID</th>
            <th>NAMA TAMU</th>
            <th>NOMOR KAMAR</th>
            <th>TANGGAL CHECK-IN</th>
            <th>TANGGAL CHECK-OUT</th>
            <th>STATUS PEMBAYARAN</th>


        </tr>

        @foreach ($tamu as $t )
        <tr>
            <td>{{ $t->id }}</td>
            <td>{{ $t->Nama_Tamu }}</td>
            <td>{{ $t->Nomor_Kamar }}</td>
          <td>{{ $t->Tanggal_Checkin }}</td>
          <td>{{ $t->Tanggal_Checkout }}</td>
          <td>{{ $t->Status_Pembayaran }}</td>
        </tr>
        @endforeach

    </table>
</body>
</html>