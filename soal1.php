<?php

$view = 1;
$baris = 0;
$kolom = 0;

 if(!empty($_GET)) {
    $view = $_GET['view'] ?? 1;
    $baris = $_GET['jumlah_baris'] ?? 0;
    $kolom = $_GET['jumlah_kolom'] ?? 0;
 } 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOAL 1 | mrijal</title>
</head>
<body>
    <form action="">
        <?php if($view == 1): ?>
            <div style="">
                <label for="jumlahBaris">Inputkan Jumlah Baris:</label>
                <input type="number" name="jumlah_baris" id="jumlahBaris">
                <span>Contoh: 1</span>
                <br>

                <label for="jumlahKolom">Inputkan Jumlah Kolom:</label>
                <input type="number" name="jumlah_kolom" id="jumlahKolom">
                <span>Contoh: 3</span>
                <br>

                <input type="hidden" name="view" value="2">
                <button type="submit" name="submit">Submit</button>
            </div>
        <?php elseif($view == 2): ?>
            <?php for($i = 0; $i < $baris; $i++): ?>
                <?php for($j = 0; $j < $kolom; $j++): ?>
                    <span><?= $i + 1 ?>.<?= $j + 1 ?></span> <input type="text" name="input<?= $i ?>_<?= $j ?>" id="input<?= $i ?>_<?= $j ?>">
                <?php endfor; ?>
                <br>
            <?php endfor; ?>
            <br>

            <input type="hidden" name="jumlah_baris" value="<?= $baris ?>">
            <input type="hidden" name="jumlah_kolom" value="<?= $kolom ?>"> 
            <input type="hidden" name="view" value="3">

            <button type="submit" name="submit">Submit</button>
        <?php elseif($view == 3): ?>
            <?php for($i = 0; $i < $baris; $i++): ?>
                <?php for($j = 0; $j < $kolom; $j++): ?>
                    <span style="font-weight: bold;"><?= $i + 1 ?>.<?= $j + 1 ?> <?= htmlspecialchars($_GET['input'.$i.'_'.$j] ?? '') ?></span>
                    <br>
                <?php endfor; ?>
            <?php endfor; ?>
        <?php endif; ?>
    </form>
</body>
</html>