<?php
$hesaplandi = false;
$hata = null;
$t_saniye = 0;
$saat = 0;
$dakika = 0;
$saniye = 0;
$form_goster = "E(x) = t = -(1/k) * ln((T_son - Ts) / (T0 - Ts))";

// Form gönderildiğinde verileri al
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Ts = floatval($_POST['Ts']);
    $T0 = floatval($_POST['T0']);
    $T_son = floatval($_POST['T_son']);
    $k = floatval($_POST['k']);

    // FİZİK KURALLARI KONTROLÜ
    if ($T_son <= $Ts) {
        $hata = "Fiziksel Hata: Ölçülen sıcaklık ($T_son °C), ortam sıcaklığından ($Ts °C) küçük/eşit olamaz.";
    } elseif ($T0 <= $T_son) {
        $hata = "Mantık Hatası: Başlangıç sıcaklığı ($T0 °C), son sıcaklıktan ($T_son °C) düşük olamaz.";
    } else {
        // Hesaplama
        $bolum = ($T_son - $Ts) / ($T0 - $Ts);
        $t_saat = -(1 / $k) * log($bolum);
        
        $t_saniye = round($t_saat * 3600);
        $saat = floor($t_saniye / 3600);
        $dakika = floor(($t_saniye % 3600) / 60);
        $saniye = $t_saniye % 60;
        
        $hesaplandi = true;
    }
} else {
    // Sayfa ilk açıldığında varsayılan değerler
    $Ts = ''; $T0 = '37'; $T_son = ''; $k = '0.1';
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSI: Ölüm Saati Hesaplayıcı</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Inter:wght@400;600;700&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #0d1117; /* Koyu arka plan */
            color: #e6edf3;
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .main-wrapper {
            display: flex;
            gap: 25px;
            width: 100%;
            max-width: 1000px;
            flex-wrap: wrap; /* Mobilde alt alta geçmesi için */
        }

        /* --- SOL PANEL (INPUTLAR) --- */
        .left-panel {
            flex: 1;
            min-width: 350px;
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .left-panel .title {
            text-align: center;
            font-size: 20px;
            font-weight: 700;
            color: #58a6ff;
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #58a6ff;
            text-transform: uppercase;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .input-group input {
            width: 100%;
            background-color: #0d1117;
            border: 1px solid #30363d;
            color: #ffffff;
            font-family: 'JetBrains Mono', monospace;
            font-size: 16px;
            padding: 12px 15px;
            border-radius: 6px;
            outline: none;
            transition: border-color 0.3s;
        }

        .input-group input:focus {
            border-color: #58a6ff;
            box-shadow: 0 0 0 1px #58a6ff;
        }

        .btn-submit {
            width: 100%;
            background-color: #58a6ff;
            color: #0d1117;
            border: none;
            padding: 14px;
            font-size: 15px;
            font-weight: 700;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.2s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-submit:hover {
            background-color: #79c0ff;
        }

        /* --- SAĞ PANEL (SONUÇLAR / TERMİNAL) --- */
        .right-panel {
            flex: 1.2;
            min-width: 350px;
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            display: flex;
            flex-direction: column;
        }

        .right-panel-title {
            font-size: 16px;
            font-weight: 600;
            color: #c9d1d9;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .terminal-box {
            background-color: #010409;
            border-left: 4px solid #58a6ff;
            border-radius: 4px 8px 8px 4px;
            padding: 25px;
            flex-grow: 1;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            color: #8b949e;
            line-height: 1.6;
        }

        .term-highlight { color: #58a6ff; font-weight: bold; }
        .term-white { color: #c9d1d9; }
        .term-error { color: #f85149; font-weight: bold; border-left-color: #f85149; }
        
        .divider {
            border-bottom: 1px dashed #30363d;
            margin: 15px 0;
        }

        .result-title {
            color: #58a6ff;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
            letter-spacing: 1px;
            margin-top: 20px;
        }

        .result-value {
            font-size: 32px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.2;
        }

        .result-sub {
            font-size: 14px;
            color: #8b949e;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="main-wrapper">

    <!-- SOL PANEL: GİRİŞLER -->
    <div class="left-panel">
        <div class="title"><i class="fa-solid fa-shield-halved"></i> NEWTON COOLING</div>
        
        <form method="POST" action="">
            <div class="input-group">
                <label>ORTAM SICAKLIĞI (Ts)</label>
                <input type="number" step="any" name="Ts" required value="<?= $Ts ?>" placeholder="Örn: 20">
            </div>

            <div class="input-group">
                <label>BAŞLANGIÇ SICAKLIĞI (T0)</label>
                <input type="number" step="any" name="T0" required value="<?= $T0 ?>">
            </div>

            <div class="input-group">
                <label>ÖLÇÜLEN SICAKLIK (T_SON)</label>
                <input type="number" step="any" name="T_son" required value="<?= $T_son ?>" placeholder="Örn: 28">
            </div>

            <div class="input-group">
                <label>SOĞUMA SABİTİ (k)</label>
                <input type="number" step="any" name="k" required value="<?= $k ?>">
            </div>

            <button type="submit" class="btn-submit"><i class="fa-solid fa-lock"></i> HESAPLA</button>
        </form>
    </div>

    <!-- SAĞ PANEL: ÇIKTI -->
    <div class="right-panel">
        <div class="right-panel-title">
            <i class="fa-solid fa-terminal"></i> Canlı İşlem Çıktısı
        </div>
        
        <div class="terminal-box <?= $hata ? 'term-error' : '' ?>" style="<?= $hata ? 'border-left-color: #f85149;' : '' ?>">
            
            <?php if ($_SERVER["REQUEST_METHOD"] != "POST"): ?>
                > Sistem hazır...<br>
                > Veri girişi bekleniyor...<br><br>
                Formül: <?= $form_goster ?>
            <?php elseif ($hata): ?>
                > Analiz başlatıldı...<br>
                > <span class="term-error">KRİTİK HATA TESPİT EDİLDİ:</span><br><br>
                <?= $hata ?><br><br>
                > İşlem durduruldu.
            <?php elseif ($hesaplandi): ?>
                > Analiz başlatıldı...<br>
                <br>
                <span class="term-highlight">Girdi Verileri:</span><br>
                Ts = <span class="term-white"><?= $Ts ?></span>, T0 = <span class="term-white"><?= $T0 ?></span><br>
                T_son = <span class="term-white"><?= $T_son ?></span>, k = <span class="term-white"><?= $k ?></span><br>
                <br>
                Formül: <?= $form_goster ?>
                
                <div class="divider"></div>

                <div class="result-title">GEÇEN SÜRE (SANİYE):</div>
                <div class="result-value"><?= number_format($t_saniye, 0, ',', '.') ?></div>
                <div class="result-sub">> <?= sprintf("%02d", $saat) ?> Saat, <?= sprintf("%02d", $dakika) ?> Dakika, <?= sprintf("%02d", $saniye) ?> Saniye</div>
            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>