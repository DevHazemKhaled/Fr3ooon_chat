<?php

// Sound Effects v.1.0
// Custom plugin by JOOJ
// for Cody chat 3+

$load_addons = 'sound_effects';
require('../../../system/config_addons.php');

if (!canSendSound()) {
	die();
}
?>

<div class="pad_box text_box">
	<div class="sound_container">
		<?php getSoundList(); ?>
	</div>

</div>