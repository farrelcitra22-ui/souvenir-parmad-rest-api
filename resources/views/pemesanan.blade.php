
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Souvenir Parmad</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #0001;
        }

        h2 {
            text-align: center;
            color: #183b65;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 7px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 22px;
            background: #183b65;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Pemesanan Souvenir Parmad</h2>

    <form>
        <label>Nama Lengkap</label>
        <input type="text" placeholder="Masukkan nama lengkap">

        <label>Nomor WhatsApp</label>
        <input type="text" placeholder="Masukkan nomor WhatsApp">

        <label>Provinsi</label>
        <select id="provinsi">
            <option value="">Pilih Provinsi</option>
            <option value="DKI Jakarta">DKI Jakarta</option>
            <option value="Jawa Barat">Jawa Barat</option>
            <option value="Jawa Tengah">Jawa Tengah</option>
            <option value="Jawa Timur">Jawa Timur</option>
            <option value="Banten">Banten</option>
        </select>

        <label>Kota/Kabupaten</label>
        <input type="text" placeholder="Masukkan kota/kabupaten">

        <label>Alamat Lengkap</label>
        <textarea rows="4" placeholder="Masukkan alamat pengiriman"></textarea>

        <button type="button">Kirim Pesanan</button>
    </form>
</div>

</body>
</html>
