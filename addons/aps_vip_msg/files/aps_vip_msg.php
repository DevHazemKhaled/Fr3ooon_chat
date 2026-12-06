<?php
/*===============================================*
 |                                               |
 |   Developer        :  [AMEER_PS]              |
 |                                               |
 |   addon name       :  [Vip_Message]           |
 |                                               |
 |   Version          :  [2.0]                   |
 |                                               |
 |   Codychat version :  [CODYCHAT 3.6]          |
 |                                               |
 *===============================================*/
$bbfv = boomFileVersion();
require(addonsLang('aps_vip_msg'));
?>
<?php if(boomAllow($addons['addons_access'])){ ?>
<script>
$(document).ready(function(){
	appLeftMenu('diamond', "<?php echo $lang['vip_meesage']; ?>", 'ShowVipMsg();');
});
</script>
<script src="addons/aps_vip_msg/files/yildiz_host.js<?php echo $bbfv; ?>"></script>
<?php } ?>
<script> boomAddCss('addons/aps_vip_msg/files/yildiz_host.css'); </script>
