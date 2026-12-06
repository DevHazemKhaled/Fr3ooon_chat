<div class="sub_list_item welcomebot<?php echo $boom['welcomebot_id']; ?>" dir="rtl">
	<div class="sub_list_content hpad5">
		<?php echo $boom['welcomebot_title']; ?>
	</div>
	<div onclick="editWelcomebot(<?php echo $boom['welcomebot_id']; ?>);" class="sub_list_option">
		<i class="fa fa-edit"></i>
	</div>
	<div onclick="deleteWelcomebot(<?php echo $boom['welcomebot_id']; ?>);" class="sub_list_option">
		<i class="fa fa-times"></i>
	</div>
</div>
