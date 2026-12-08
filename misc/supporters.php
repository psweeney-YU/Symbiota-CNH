<?php
include_once('../config/symbini.php');
include_once($SERVER_ROOT . '/classes/utilities/Language.php');

Language::load(['templates/index','templates/supporters']);

header("Content-Type: text/html; charset=" . $CHARSET);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $DEFAULT_TITLE . ' | ' . $LANG['SUPPORTERS_TITLE']?></title>
    <?php
    include_once($SERVER_ROOT . '/includes/head.php');
    ?>
    <link href="<?= $CSS_BASE_PATH ?>/symbiota/supporters.css?ver=<?= $CSS_VERSION ?>" type="text/css" rel="stylesheet">
</head>

<body>
    <?php
    $displayLeftMenu = true;
    include($SERVER_ROOT . '/includes/header.php');
    ?>
    <div class="navpath">
        <a href="<?php echo htmlspecialchars($CLIENT_ROOT, ENT_COMPAT | ENT_HTML401 | ENT_SUBSTITUTE); ?>/index.php"><?php echo $LANG['HOME']; ?></a> &gt;&gt;
        <b><?php echo $LANG['SUPPORTERS_TITLE']; ?></b>
    </div>
    <!-- This is inner text! -->
    <div role="main" id="innertext">
        <h1 class="page-heading"><?= $LANG['SUPPORTERS_TITLE'] ?></h1>
        <p><?= $LANG['SUPPORTERS_MESSAGE'] ?></p>
        <div class="support-tiers">
            <!-- Tier 1 -->
            <ul name="support_tier_1" class="tier-1 table-view" aria-labelledby="tier-1-heading">
                <li>
                    <a href="https://peabody.yale.edu/explore/collections/botany" target="_blank"><img src="<?= $CLIENT_ROOT ?>/images/layout/yu_logo.jpg" alt=""></a>
                    <p>Yale University Herbarium</p>
                </li>
                <li>
                    <a href="https://colsa.unh.edu/unh-collections/albion-r-hodgdon-herbarium" target="_blank"><img src="<?= $CLIENT_ROOT ?>/images/layout/UNH.png" alt=""></a>
                    <p>Albion R. Hodgdon Herbarium, University of New Hampshire</p>
                </li>
                <li>
                    <a href="https://www.pollyhillarboretum.org/science/herbarium/" target="_blank"><img src="<?= $CLIENT_ROOT ?>/images/layout/PHARB.jpg" alt=""></a>
                <p>Polly Hill Arboretum Herbarium</p>
                </li>
                <li>
                    <a href="<?php $CLIENT_ROOT ?>/collections/misc/collprofiles.php?collid=69&emode=1" target="_blank"><img src="<?= $CLIENT_ROOT ?>/images/layout/HSF.png" alt=""></a>
                    <p>Highstead Herbarium</p>
                </li>
                <li>
                    <a href="https://ww1.oswego.edu/biological-sciences/herbarium" target="_blank"><img src="<?= $CLIENT_ROOT ?>/images/layout/suny_osw.png" alt=""></a>
                    <p style="margin-top:2rem">Herbarium SUNY Oswego</p>
                </li>
            </ul>
            <!-- Tier 2 -->
            <ul name="support_tier_2" class="tier-2 table-view" aria-labelledby="tier-2-heading">
            </ul>
            <!-- Tier 3
            <ul id="support_tier_3" name="support_tier_3" class="tier-3 bullet-view" aria-labelledby="tier-3-heading">
                <li>
                    <p>Super Cali Fragilistick Expi Alidocous</p>
                </li>
                <li>
                    <a href="https://symbiota.org">
                    <img src="<?= $CLIENT_ROOT ?>/images/layout/logo_symbiota.png" alt="">
                    <p>Super Cali Fragilistick Expi Alidocous</p></a>
                </li>
                <li>
                    <p>Supporter Eighteen</p>
                </li>
                <li>
                    <p>Supporter Nineteen</p>
                </li>
                <li>
                    <a href="https://symbiota.org">
                    <p>Supporter Twenty  Super Cali Fragilistick Expi Alidocous</p></a>
                </li>
                <li>
                    <p>Supporter Twenty-one</p>
                </li>
                <li>
                    <img src="<?= $CLIENT_ROOT ?>/images/layout/logo_symbiota.png" alt="">
                    <p>Supporter Twenty-two Super Cali Fragilistick Expi Alidocous</p>
                </li>
                <li>
                    <p>Supporter Twenty-three</p>
                </li>
                <li>
                    <p>Supporter Twenty-four</p>
                </li>
                <li>
                    <p>Supporter Twenty-five</p>
                </li>
                <li>
                    <p>Supporter Twenty-six</p>
                </li>
                <li>
                    <img src="<?= $CLIENT_ROOT ?>/images/layout/logo_symbiota.png" alt="">
                    <p>Supporter Twenty-seven</p>
                </li>
                <li>
                    <p>Supporter Twenty-eight  Super Cali Fragilistick Expi Alidocous</p>
                </li>
                <li>
                    <p>Supporter Twenty-nine  Super Cali Fragilistick Expi Alidocous</p>
                </li>
                <li>
                    <a href="https://symbiota.org">
                    <p>Supporter Thirty</p></a>
                </li>
            </ul> -->
        </div>
    </div>
    <?php
    include($SERVER_ROOT . '/includes/footer.php');
    ?>
</body>

</html>