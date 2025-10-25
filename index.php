<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penggunaan For</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('batik.png') no-repeat center center fixed;
            background-size: cover;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            height: 150vh;
            margin: 0;
            padding-top: 40px;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255,255,255, 0,2); /* lapisan putih transparan */
            z-index: -1;
        }


        h1 {
            color: white;
            text-shadow: 1px 1px 3px #000;
            margin-bottom: 30px;
        }

        table {
            border-collapse: collapse;
            background-color: rgba(255, 255, 255, 0.5); /* putih 70% opasitas */
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            border-radius: 8px;
            overflow: hidden;
            animation: fadeIn 1.2s ease-in-out;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px 15px;
            text-align: center;
            transition: 0.2s ease;
        }

        th {
            background-color: #5563DE;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #cfe8ff;
            transform: scale(1.02);
        }

        /* Animasi muncul */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsif untuk layar kecil */
        @media (max-width: 600px) {
            table, th, td {
                font-size: 14px;
                padding: 8px;
            }

            h1 {
                font-size: 20px;
                text-align: center;
            }
        }

        footer {
            margin-top: 30px;
            color: white;
            font-size: 14px;
            text-shadow: 1px 1px 3px #000;
        }
    </style>
</head>
<body>
    <h1>Daftar Angka 1 - 24</h1>

    <table>
        <tr>
            <th>No</th>
            <th>Angka</th>
        </tr>

        <?php
        for ($bil = 1; $bil < 25; $bil++) {
            echo "<tr>
                    <td>$bil</td>
                    <td>Angka ke-$bil</td>
                  </tr>";
        }
        ?>
    </table>

    <footer>
        &copy; <?php echo date("Y"); ?> Dibuat oleh Elis
    </footer>
</body>
</html>
