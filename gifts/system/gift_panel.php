<?php
$load_addons = 'gifts';
require('../../../system/config_addons.php');

if(!isset($_POST['target'])){ die(); }
if(checkFlood()){
	echo 100;
	die(); 
}
if(muted() || roomMuted()){
	die();
}
if(!boomAllow($data['addons_access'])){
	die();
}

if(isset($_POST['target'])){
	$target = escape($_POST['target']);
	$user = userDetails($target);
	if(empty($user)){
		die();
	}
	if(mySelf($user['user_id'])){ 
		die();
	}
}
?>
<div class="pad_box" style="overflow: auto;" align="center">
	<div align="center" class="boom_form">
		<div class="setting_element "  align="center" >
			
			<p class="giftheading"><font color="red">ارسال هدية</font>
            <div id="over_modal_content" class="modal_content over_modal_content"><div class="modal_menu">
            
            <ul>
            <div class="naseem">
		<li class="modal_menu_item" data="mmainaction" data-z="gift1">(3)الهدايا</li>
		<li class="modal_menu_item" data="mmainaction" data-z="gift2">(2)الهدايا</li>
		<li class="modal_menu_item modal_selected"  data="mmainaction" data-z="gift3">(1)الهدايا</li>
	



	</ul>
</div>
<div id="mmainaction">
			<div class="modal_zone pad20" id="gift1">
            
			
					
			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 1)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/1.gif">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>


			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 2)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/2.gif">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>

			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 3)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
						<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/3.gif">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>

			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 4)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/4.gif">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>
			
			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 5)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/5.gif">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>


			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 6)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/6.gif">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>

			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 7)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
						<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/7.gif">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>

			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 8)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/8.gif">
					<div class="gift-desc">شات الحب</div>
			
			


		
                    
                    
                    		</div>
		</div>
	</div>
	
	<div class="hide_zone modal_zone pad20" id="gift2">
    
                    
                    
			
				
			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 9)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/9.gif">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>


			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 10)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/10.png">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>

			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 11)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
						<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/11.gif">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>

			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 12)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/12.png">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>
			
			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 13)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/13.png">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>


			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 14)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/14.gif">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>

			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 15)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
						<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/15.png">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>

			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 16)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/16.png">
					<div class="gift-desc">شات الحب</div>
			
				
                    
                    
                    	<div class="clear"></div>
			</div>
		</div>
	</div>
	<div class="hide_zone modal_zone pad20" id="gift3">
    
    
			
				
			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 17)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/17.png">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>


			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 18)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/18.png">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>

			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 19)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
						<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/19.png">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>

			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 20)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/20.png">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>
			
			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 21)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/21.png">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>


			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 22)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/22.png">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>

			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 23)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
						<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/23.png">
					<div class="gift-desc">شات الحب</div>
				</div>
			</div>

			<div class="gift-responsive" onclick="sendUserGiftSuccessfully(this, 24)" data="<?php echo $user['user_id']; ?>">
				<div class="gift-container">
					<img src="<?php echo $data['domain']; ?>/addons/gifts/files/gift/24.png">
					<div class="gift-desc">شات الحب</div>
			
                    
                    
                    
                    
                    
                    
                  
                    
                    
                    
                    
                    
                    
                    
<div class="clear"></div>
			</div>
		</div>
	</div>

	
	<div class="modal_zone pad20" id="gift3">

	</div>
	
	<div class="modal_zone pad20" id="gift4">

	</div>

</div>
</div>
	</div>
</div>