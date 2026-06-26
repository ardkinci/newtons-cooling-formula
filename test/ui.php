<?php
$hesaplandi = false;
$hata = null;
$t_saniye = 0;
$saat = 0;
$dakika = 0;
$saniye = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Formdan gelen verileri alıyoruz ve güvenliğe alıyoruz (floatval)
    $Ts = floatval($_POST['Ts']);
    $T0 = floatval($_POST['T0']);
    $T_son = floatval($_POST['T_son']);
    $k = floatval($_POST['k']);

    // FİZİK KURALLARI KONTROLÜ (NAN Hatasını Önlemek İçin)
    if ($T_son <= $Ts) {
        $hata = "Fiziksel Hata: Ölçülen sıcaklık ($T_son °C), ortam sıcaklığından ($Ts °C) küçük veya eşit olamaz. Cisim daha fazla soğuyamaz.";
    } elseif ($T0 <= $T_son) {
        $hata = "Mantık Hatası: Başlangıç sıcaklığı ($T0 °C), ölçülen son sıcaklıktan ($T_son °C) düşük olamaz.";
    } else {
        // Hata yoksa hesaplamaya geçiyoruz
        $bolum = ($T_son - $Ts) / ($T0 - $Ts);
        $t_saat = -(1 / $k) * log($bolum);
        
        $t_saniye = round($t_saat * 3600);

        // Zaman dilimlerine ayırma
        $saat = floor($t_saniye / 3600);
        $dakika = floor(($t_saniye % 3600) / 60);
        $saniye = $t_saniye % 60;

        $hesaplandi = true;
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adli Tıp: Ölüm Saati Hesaplayıcı</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: #ffffff;
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            overflow: hidden;
            transform: translateY(0);
            transition: all 0.3s ease;
        }

        .header {
            background: #1e293b;
            color: #fff;
            padding: 30px 20px;
            text-align: center;
        }

        .header h2 {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .header p {
            font-size: 13px;
            color: #cbd5e1;
            margin-top: 5px;
        }

        .form-content {
            padding: 30px;
        }

        .input-group {
            margin-bottom: 20px;
            position: relative;
        }

        .input-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px 12px 40px;
            font-size: 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .input-group input:focus {
            border-color: #3b82f6;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 38px;
            color: #94a3b8;
            font-size: 16px;
        }

        .btn-submit {
            width: 100%;
            background: #3b82f6;
            color: white;
            border: none;
            padding: 15px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: #2563eb;
        }

        /* Sonuç ve Hata Kartları Animasyonlu */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .result-box {
            margin: 25px 30px 30px 30px;
            padding: 20px;
            background: #ecfdf5;
            border-left: 5px solid #10b981;
            border-radius: 8px;
            animation: fadeIn 0.5s ease;
        }

        .result-box h3 {
            color: #065f46;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .result-box p.big-time {
            font-size: 24px;
            font-weight: 700;
            color: #047857;
            margin-bottom: 5px;
        }

        .result-box p.small-time {
            font-size: 14px;
            color: #059669;
        }

        .error-box {
            margin: 25px 30px 30px 30px;
            padding: 15px;
            background: #fef2f2;
            border-left: 5px solid #ef4444;
            border-radius: 8px;
            color: #b91c1c;
            font-size: 14px;
            animation: fadeIn 0.5s ease;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2><i class="fa-solid fa-microscope"></i> CSI Hesaplayıcı</h2>
        <p>Newton'un Soğuma Yasası ile Süre Tahmini</p>
    </div>

    <div class="form-content">
        <form method="POST" action="">
            <div class="input-group">
                <label for="Ts">Ortam / Oda Sıcaklığı (°C)</label>
                <i class="fa-solid fa-house"></i>
                <input type="number" step="any" name="Ts" id="Ts" required placeholder="Örn: 20" 
                       value="<?= isset($_POST['Ts']) ? $_POST['Ts'] : '' ?>">
            </div>

            <div class="input-group">
                <label for="T0">Başlangıç Sıcaklığı (°C)</label>
                <i class="fa-solid fa-thermometer-full"></i>
                <input type="number" step="any" name="T0" id="T0" required placeholder="Örn: 37" 
                       value="<?= isset($_POST['T0']) ? $_POST['T0'] : '37' ?>">
            </div>

            <div class="input-group">
                <label for="T_son">Bulunduğu Andaki Sıcaklık (°C)</label>
                <i class="fa-solid fa-thermometer-half"></i>
                <input type="number" step="any" name="T_son" id="T_son" required placeholder="Örn: 28"
                       value="<?= isset($_POST['T_son']) ? $_POST['T_son'] : '' ?>">
            </div>

            <div class="input-group">
                <label for="k">Soğuma Sabiti (k)</label>
                <i class="fa-solid fa-chart-line"></i>
                <input type="number" step="any" name="k" id="k" required placeholder="Örn: 0.1"
                       value="<?= isset($_POST['k']) ? $_POST['k'] : '0.1' ?>">
            </div>

            <button type="submit" class="btn-submit"><i class="fa-solid fa-calculator"></i> Süreyi Hesapla</button>
        </form>
    </div>

    <!-- Hata varsa burası görünür -->
    <?php if ($hata): ?>
        <div class="error-box">
            <i class="fa-solid fa-triangle-exclamation"></i> <strong>Hata:</strong> <br> <?= $hata ?>
        </div>
    <?php endif; ?>

    <!-- Hesaplama başarılıysa burası görünür -->
    <?php if ($hesaplandi): ?>
        <div class="result-box">
            <h3><i class="fa-solid fa-clock"></i> Tahmini Geçen Süre</h3>
            <p class="big-time"><?= number_format($t_saniye, 0, ',', '.') ?> Saniye</p>
            <p class="small-time"><?= $saat ?> Saat, <?= $dakika ?> Dakika, <?= $saniye ?> Saniye</p>
        </div>
    <?php endif; ?>

</div>

</body>
</html>