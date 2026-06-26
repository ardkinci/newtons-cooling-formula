<?php
$hesaplandi = false;
$hata = null;
$t_saniye = 0;
$saat = 0;
$dakika = 0;
$saniye = 0;

// Matematiksel adımları ekranda göstermek için değişkenler
$pay = 0;
$payda = 0;
$ln_ici = 0;
$ln_degeri = 0;
$t_saat = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Ts = floatval($_POST['Ts']);
    $T0 = floatval($_POST['T0']);
    $T_son = floatval($_POST['T_son']);
    $k = floatval($_POST['k']);

    if ($T_son <= $Ts) {
        $hata = "Cesedin bulunduğu andaki sıcaklık ($T_son °C), odanın sıcaklığından ($Ts °C) daha düşük veya ona eşit olamaz.";
    } elseif ($T0 <= $T_son) {
        $hata = "Cesedin ilk sıcaklığı ($T0 °C), şu anki sıcaklıktan ($T_son °C) daha düşük olamaz.";
    } else {
        // MATEMATİKSEL HESAPLAMA ADIMLARI
        $pay = $T_son - $Ts;
        $payda = $T0 - $Ts;
        $ln_ici = $pay / $payda;
        $ln_degeri = log($ln_ici); // Doğal logaritma (ln)

        $t_saat = - (1 / $k) * $ln_degeri;

        $t_saniye = round($t_saat * 3600);
        $saat = floor($t_saniye / 3600);
        $dakika = floor(($t_saniye % 3600) / 60);
        $saniye = $t_saniye % 60;

        $hesaplandi = true;
    }
} else {
    $Ts = '';
    $T0 = '37.0';
    $T_son = '';
    $k = '0.1';
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newton'un Soğuma Yasası | Matematik Projesi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Kalam:wght@400&display=swap');
        /* El yazısı / Matematik hissi için */

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f0f2f5;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            /* Mobilde yukarıdan başlasın */
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            background: #ffffff;
            width: 100%;
            max-width: 1100px;
            /* Matematik alanı için genişletildi */
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            display: flex;
            overflow: hidden;
            flex-wrap: wrap;
        }

        /* SOL TARAF: FORM */
        .form-panel {
            flex: 1;
            min-width: 350px;
            padding: 40px;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
        }

        .form-panel h2 {
            font-size: 24px;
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

        /* SAĞ TARAF: SONUÇ VE MATEMATİK */
        .result-panel {
            flex: 1.2;
            /* Sağ taraf daha geniş olsun */
            min-width: 350px;
            padding: 40px;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
        }

        /* Başarılı Sonuç Üst Alan */
        .result-header {
            text-align: center;
            margin-bottom: 25px;
            animation: fadeIn 0.4s ease-in-out;
        }

        .result-header h3 {
            color: #64748b;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .big-time {
            font-size: 40px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1;
        }

        .time-label {
            font-size: 16px;
            color: #10b981;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .human-readable {
            font-size: 16px;
            font-weight: 600;
            color: #334155;
        }

        /* MATEMATİK ANLATIM KUTUSU */
        .math-box {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 25px;
            margin-top: 15px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
            animation: fadeIn 0.6s ease-in-out;
        }

        .math-box h4 {
            font-size: 16px;
            color: #3b82f6;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 10px;
        }

        .math-step {
            font-family: 'Kalam', cursive;
            /* Matematiksel/El yazısı görünümü */
            font-size: 18px;
            color: #1e293b;
            margin-bottom: 12px;
            padding-left: 10px;
            border-left: 3px solid #e2e8f0;
        }

        .math-var {
            font-style: italic;
            color: #ef4444;
        }

        .explanation-text {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        /* Boş Durum & Hata Durumu */
        .idle-state,
        .error-state {
            text-align: center;
            padding: 40px 20px;
        }

        /* Sadece en üstteki FontAwesome ikonu büyüsün */
        .idle-state i.fa-solid {
            font-size: 50px;
            color: #cbd5e1;
            margin-bottom: 15px;
        }

        /* Formülün taşmasını engelleyen ve şık gösteren yeni sınıf */
        .math-formula {
            display: inline-block;
            font-family: 'Kalam', cursive;
            font-size: 24px;
            /* Taşmayacak ideal boyut */
            color: #ef4444;
            /* Senin temana uygun kırmızı vurgu */
            background: rgba(239, 68, 68, 0.1);
            /* Hafif kırmızı arka plan */
            padding: 5px 15px;
            border-radius: 8px;
            margin: 15px 0;
            white-space: nowrap;
            /* Formülün ortasından alt satıra kırılmasını kesinlikle engeller */
        }

        .idle-state h2 {
            color: #64748b;
            margin-bottom: 10px;
        }

        .idle-state p {
            color: #94a3b8;
            font-size: 14px;
        }

        .error-state {
            background: #fef2f2;
            border: 2px solid #fecaca;
            border-radius: 12px;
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

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- SOL TARAF: FORM GİRİŞLERİ -->
        <div class="form-panel">
            <h2>Süre Hesaplayıcı</h2>
            <p class="desc">Değerleri doldurun ve matematiksel çözümü görün.</p>

            <form method="POST" action="">
                <div class="input-group">
                    <label>Oda (Ortam) Sıcaklığı - <span style="color:#ef4444">Ts</span></label>
                    <small>Olay yerindeki odanın sıcaklığı kaç derece?</small>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-house"></i>
                        <input type="number" step="any" name="Ts" required value="<?= $Ts ?>" placeholder="Örn: 22">
                    </div>
                </div>

                <div class="input-group">
                    <label>Ölçülen (Son) Sıcaklık - <span style="color:#ef4444">T(t)</span></label>
                    <small>Cesedi bulduğunuzda ölçtüğünüz sıcaklık.</small>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-thermometer-half"></i>
                        <input type="number" step="any" name="T_son" required value="<?= $T_son ?>" placeholder="Örn: 27">
                    </div>
                </div>

                <div class="input-group">
                    <label>İlk (Başlangıç) Sıcaklığı - <span style="color:#ef4444">T0</span></label>
                    <small>Sağlıklı bir insanın vücut ısısı sabittir.</small>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user"></i>
                        <input type="number" step="any" name="T0" required value="<?= $T0 ?>">
                    </div>
                </div>

                <div class="input-group">
                    <label>Soğuma Sabiti - <span style="color:#ef4444">k</span></label>
                    <small>Cismin yapısına göre soğuma hızı katsayısı.</small>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-wind"></i>
                        <input type="number" step="any" name="k" required value="<?= $k ?>">
                    </div>
                </div>

                <button type="submit" class="btn"><i class="fa-solid fa-calculator"></i> Çözümü Göster</button>
            </form>
        </div>

        <!-- SAĞ TARAF: SONUÇ VE MATEMATİKSEL İZAH -->
        <div class="result-panel">

            <?php if ($_SERVER["REQUEST_METHOD"] != "POST") : ?>

                <div class="idle-state">
                    <i class="fa-solid fa-square-root-variable"></i>
                    <h2>Matematiksel Model</h2>
                    <p>
                        <strong>Newton'un Soğuma Yasası</strong> diferansiyel denkleminin<br>
                        <span class="math-formula">dT/dt = -k(T - Ts)</span><br>
                        geriye dönük zaman (t) hesabı için adli tıpta nasıl kullanıldığını test etmek için değer girin.
                    </p>
                </div>

            <?php elseif ($hata) : ?>

                <div class="error-state">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <h3>Fiziksel / Mantıksal Hata!</h3>
                    <p><?= $hata ?></p>
                </div>

            <?php elseif ($hesaplandi) : ?>

                <!-- HERKESİN ANLAYACAĞI NET SONUÇ -->
                <div class="result-header">
                    <h3><i class="fa-solid fa-stopwatch"></i> Geçen Toplam Süre</h3>
                    <div class="big-time"><?= number_format($t_saniye, 0, ',', '.') ?> <span class="time-label">Saniye</span></div>
                    <div class="human-readable"><i class="fa-regular fa-clock"></i> <?= $saat ?> Saat, <?= $dakika ?> Dakika, <?= $saniye ?> Saniye</div>
                </div>

                <!-- PROJE İÇİN MATEMATİKSEL ADIMLAR -->
                <div class="math-box">
                    <h4><i class="fa-solid fa-square-root-variable"></i> Adım Adım Matematiksel Çözüm</h4>

                    <p class="explanation-text">Diferansiyel denklem integral alınarak çözüldüğünde zaman (t) denklemi şu hali alır:</p>
                    <div class="math-step">
                        t = &minus;(1 / <span class="math-var">k</span>) &times; ln[ (<span class="math-var">T(t)</span> &minus; <span class="math-var">Ts</span>) / (<span class="math-var">T0</span> &minus; <span class="math-var">Ts</span>) ]
                    </div>

                    <p class="explanation-text">Verilen değişkenler formülde yerine koyulursa:</p>
                    <div class="math-step">
                        t = &minus;(1 / <?= $k ?>) &times; ln[ (<?= $T_son ?> &minus; <?= $Ts ?>) / (<?= $T0 ?> &minus; <?= $Ts ?>) ]
                    </div>

                    <p class="explanation-text">Parantez içindeki çıkarma ve bölme işlemleri yapılır:</p>
                    <div class="math-step">
                        t = &minus;<?= round(1 / $k, 2) ?> &times; ln( <?= $pay ?> / <?= $payda ?> )<br>
                        t = &minus;<?= round(1 / $k, 2) ?> &times; ln( <?= round($ln_ici, 4) ?> )
                    </div>

                    <p class="explanation-text">Doğal logaritma (ln) alınarak denklem sonuca ulaştırılır:</p>
                    <div class="math-step">
                        t = &minus;<?= round(1 / $k, 2) ?> &times; (<?= round($ln_degeri, 4) ?>)<br>
                        t = <?= round($t_saat, 4) ?> saat
                    </div>

                    <p class="explanation-text">Sonuç saniyeye çevrilmek için 3600 ile çarpılır:</p>
                    <div class="math-step" style="border-left-color: #10b981;">
                        t = <?= round($t_saat, 4) ?> &times; 3600 &cong; <?= number_format($t_saniye, 0, '', '') ?> saniye
                    </div>
                </div>

            <?php endif; ?>

        </div>

    </div>

</body>

</html>