<?php
$hesaplandi = false;
$hata = null;
$t_saniye = 0;
$saat = 0;
$dakika = 0;
$saniye = 0;

// Form gönderildiğinde verileri al
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Ts = floatval($_POST['Ts']);
    $T0 = floatval($_POST['T0']);
    $T_son = floatval($_POST['T_son']);
    $k = floatval($_POST['k']);

    // FİZİK KURALLARI KONTROLÜ (Mantıksız veriyi engelleme)
    if ($T_son <= $Ts) {
        $hata = "Cesedin bulunduğu andaki sıcaklık ($T_son °C), odanın sıcaklığından ($Ts °C) daha düşük veya ona eşit olamaz. Lütfen değerleri kontrol edin.";
    } elseif ($T0 <= $T_son) {
        $hata = "Cesedin normal (ilk) sıcaklığı ($T0 °C), şu anki sıcaklıktan ($T_son °C) daha düşük olamaz. Bu kişi ısınıyor olamaz, soğuması gerekir.";
    } else {
        // Matematiksel Hesaplama
        $bolum = ($T_son - $Ts) / ($T0 - $Ts);
        $t_saat = -(1 / $k) * log($bolum);
        
        $t_saniye = round($t_saat * 3600); // Saniyeye çevir ve yuvarla
        $saat = floor($t_saniye / 3600);
        $dakika = floor(($t_saniye % 3600) / 60);
        $saniye = $t_saniye % 60;
        
        $hesaplandi = true;
    }
} else {
    // Sayfa ilk açıldığında kutularda yazacak standart değerler
    $Ts = ''; $T0 = '37.0'; $T_son = ''; $k = '0.1';
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kolay Süre Hesaplayıcı</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f0f2f5; /* Çok açık gri, göz yormaz */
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
            max-width: 900px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            display: flex;
            overflow: hidden;
            flex-wrap: wrap; /* Telefondaysa alt alta geçer */
        }

        /* SOL TARAF: FORM */
        .form-panel {
            flex: 1;
            min-width: 320px;
            padding: 40px;
            background: #ffffff;
        }

        .form-panel h2 {
            font-size: 22px;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .form-panel p.desc {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 25px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 5px;
        }

        .input-group small {
            display: block;
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 15px 12px 40px;
            font-size: 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }

        .input-wrapper input:focus {
            border-color: #3b82f6;
        }

        .btn {
            width: 100%;
            padding: 15px;
            font-size: 16px;
            font-weight: 600;
            color: white;
            background-color: #3b82f6;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn:hover {
            background-color: #2563eb;
        }

        /* SAĞ TARAF: SONUÇ EKRANI */
        .result-panel {
            flex: 1;
            min-width: 320px;
            padding: 40px;
            background: #f8fafc;
            border-left: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        /* Durumlara göre sağ taraf kutuları */
        .state-box {
            width: 100%;
            padding: 30px;
            border-radius: 12px;
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* 1. Başlangıç Durumu (İşlem Yapılmadıysa) */
        .idle-state {
            color: #64748b;
        }
        .idle-state i {
            font-size: 50px;
            color: #cbd5e1;
            margin-bottom: 15px;
        }

        /* 2. Hata Durumu */
        .error-state {
            background-color: #fef2f2;
            border: 2px solid #fecaca;
        }
        .error-state i {
            font-size: 40px;
            color: #ef4444;
            margin-bottom: 15px;
        }
        .error-state h3 {
            color: #b91c1c;
            margin-bottom: 10px;
        }
        .error-state p {
            color: #991b1b;
            font-size: 14px;
        }

        /* 3. Başarılı Sonuç Durumu */
        .success-state {
            background-color: #fff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            border-top: 5px solid #10b981; /* Yeşil çizgi */
        }
        .success-state h3 {
            color: #64748b;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }
        
        .big-time {
            font-size: 45px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.1;
            margin-bottom: 5px;
        }
        .time-label {
            font-size: 18px;
            color: #10b981;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .human-readable {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            color: #334155;
        }

    </style>
</head>
<body>

<div class="container">

    <!-- SOL TARAF: FORM GİRİŞLERİ -->
    <div class="form-panel">
        <h2>Süre Hesaplayıcı</h2>
        <p class="desc">Değerleri doldurun ve hesaplaya basın.</p>

        <form method="POST" action="">
            
            <div class="input-group">
                <label>Oda (Ortam) Sıcaklığı (°C)</label>
                <small>Olay yerindeki odanın sıcaklığı kaç derece?</small>
                <div class="input-wrapper">
                    <i class="fa-solid fa-house"></i>
                    <input type="number" step="any" name="Ts" required value="<?= $Ts ?>" placeholder="Örn: 22">
                </div>
            </div>

            <div class="input-group">
                <label>Bulunduğu Andaki Sıcaklık (°C)</label>
                <small>Cesedi bulduğunuzda ölçtüğünüz sıcaklık.</small>
                <div class="input-wrapper">
                    <i class="fa-solid fa-thermometer-half"></i>
                    <input type="number" step="any" name="T_son" required value="<?= $T_son ?>" placeholder="Örn: 27">
                </div>
            </div>

            <div class="input-group">
                <label>İnsanın Normal Sıcaklığı (°C)</label>
                <small>Sağlıklı bir insanın vücut ısısı sabittir (37°C).</small>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user"></i>
                    <input type="number" step="any" name="T0" required value="<?= $T0 ?>">
                </div>
            </div>

            <div class="input-group">
                <label>Ortam Şartları Sabiti (k)</label>
                <small>Kıyafet ve rüzgar durumu sabiti (Genelde 0.1 girilir).</small>
                <div class="input-wrapper">
                    <i class="fa-solid fa-wind"></i>
                    <input type="number" step="any" name="k" required value="<?= $k ?>">
                </div>
            </div>

            <button type="submit" class="btn"><i class="fa-solid fa-calculator"></i> Süreyi Hesapla</button>

        </form>
    </div>

    <!-- SAĞ TARAF: SONUÇ EKRANI -->
    <div class="result-panel">
        
        <?php if ($_SERVER["REQUEST_METHOD"] != "POST"): ?>
            <!-- HİÇBİR ŞEY YAPILMADIYSA GÖRÜNEN EKRAN -->
            <div class="state-box idle-state">
                <i class="fa-solid fa-hand-pointer"></i>
                <h2>Sonuç Bekleniyor</h2>
                <p>Hesaplama yapmak için sol taraftaki formu doldurun.</p>
            </div>

        <?php elseif ($hata): ?>
            <!-- MANTIK HATASI YAPILDIYSA GÖRÜNEN EKRAN -->
            <div class="state-box error-state">
                <i class="fa-solid fa-circle-exclamation"></i>
                <h3>Mantık Hatası!</h3>
                <p><?= $hata ?></p>
            </div>

        <?php elseif ($hesaplandi): ?>
            <!-- İŞLEM BAŞARILIYSA GÖRÜNEN EKRAN -->
            <div class="state-box success-state">
                <h3>Geçen Toplam Süre</h3>
                
                <!-- Devasa Saniye Çıktısı -->
                <div class="big-time"><?= number_format($t_saniye, 0, ',', '.') ?></div>
                <div class="time-label">Saniye</div>

                <!-- İnsanın Okuyabileceği Saat Formatı -->
                <div class="human-readable">
                    <i class="fa-regular fa-clock"></i> 
                    <?= $saat ?> Saat, <?= $dakika ?> Dakika, <?= $saniye ?> Saniye
                </div>
            </div>
        <?php endif; ?>

    </div>

</div>

</body>
</html>