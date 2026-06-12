<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran</title>
    <style>
        body{
            background:#f3f4f6;
            font-family:Arial;
        }

        .card{
            width:400px;
            margin:50px auto;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 0 20px rgba(0,0,0,.1);
        }

        input{
            width:100%;
            padding:12px;
            margin-top:10px;
            border:1px solid #ddd;
            border-radius:8px;
        }

        button{
            width:100%;
            padding:12px;
            margin-top:15px;
            border:none;
            background:#2563eb;
            color:white;
            border-radius:8px;
            cursor:pointer;
        }

        h2{
            text-align:center;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Form Pendaftaran</h2>

    <form action="kirim.php" method="POST">

        <input type="text"
               name="nama"
               placeholder="Nama Lengkap"
               required>

        <input type="email"
               name="email"
               placeholder="Email"
               required>

        <button type="submit" name="kirim">
            Daftar Sekarang
        </button>

    </form>

</div>

</body>
</html>