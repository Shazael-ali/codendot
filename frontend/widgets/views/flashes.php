<?php
$flashes = Yii::$app->session->allFlashes;
if (!empty($flashes)) {
?>
    <div class="flashes">
        <?php
        foreach ($flashes as $type => $flash) {
        ?>
            <div class="flash flash-<?= $type ?>">
                <div class="container">
                    <?= $flash ?>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
<?php
}
