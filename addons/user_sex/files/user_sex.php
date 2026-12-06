<?php if(boomAllow($addons['addons_access'])){ ?>
<style type="text/css">
.usxb img {width:14px; height:auto}
.usxg img { width:14px; height:auto}
.nosex img {width:14px; height:auto}
.usxb { color:rgb(17, 121, 255); }
.usxg { color:rgb(255, 17, 190);}
.nosex { color:#777;}
</style>
<script data-cfasync="false" type="text/javascript">
showUserSex = function(){
  $( ".user_item_avatar img" ).each(function() {
        if($(this).hasClass("boy")){
			$(this).removeClass("boy");
			$(this).removeClass("avsex");
		    if($(this).parent().parent().find(".usxb").is(":visible")){
			   return false;
		    } else {
				<?php if($addons['custom1'] == 1){ ?>
					$(this).parent().parent().append('<i title="<?php echo $lang['male']; ?>" class="user_item_icon usxb fa fa-mars"></i>');
				<?php } if($addons['custom1'] == 2) { ?>
				    $(this).parent().parent().append('<div class="user_item_icon icrank usxb"><img src="addons/user_sex/icons/png/boy.png"  title="<?php echo $lang['male']; ?>"></div>');
				<?php }  if($addons['custom1'] == 3) { ?>
				   $(this).parent().parent().append('<div class="user_item_icon icrank usxb"><img src="addons/user_sex/icons/svg/boy.svg"  title="<?php echo $lang['male']; ?>"></div>');
				<?php }  if($addons['custom1'] == 4) { ?>
				    $(this).parent().parent().append('<div class="user_item_icon icrank usxb"><img src="addons/user_sex/icons/gif/boy.gif"  title="<?php echo $lang['male']; ?>"></div>');
				<?php } ?>
			}
	    }
        if($(this).hasClass("nosex")){
			$(this).removeClass("nosex");
			$(this).removeClass("avsex");
		    if($(this).parent().parent().find(".nosex").is(":visible")){
			   return false;
		    } else {
				<?php   if($addons['custom1'] == 1) { ?>
				    $(this).parent().parent().append('<i title="<?php echo $lang['other']; ?>" class="user_item_icon nosex"></i>');
				<?php } if($addons['custom1'] == 2) { ?>
				    $(this).parent().parent().append('<div class="user_item_icon icrank nosex"><img src="addons/user_sex/icons/png/nosex.png"  title="<?php echo $lang['other']; ?>"></div>');
				<?php } if($addons['custom1'] == 3) { ?>
				    $(this).parent().parent().append('<div class="user_item_icon icrank nosex"><img src="addons/user_sex/icons/svg/nosex.svg"  title="<?php echo $lang['other']; ?>"></div>');
				<?php } if($addons['custom1'] == 4) { ?>
				    $(this).parent().parent().append('<div class="user_item_icon icrank nosex"><img src="addons/user_sex/icons/gif/nosex.gif"  title="<?php echo $lang['other']; ?>"></div>');
				<?php } ?>
			}
	    } 
		if($(this).hasClass("girl")){
			$(this).removeClass("girl");
			$(this).removeClass("avsex");
		    if($(this).parent().parent().find(".usxg").is(":visible")){
			   return false;
		    } else {
				<?php if($addons['custom1'] == 1){ ?>
					$(this).parent().parent().append('<i title="<?php echo $lang['female']; ?>" class="user_item_icon usxg fa fa-venus"></i>');
				<?php } if($addons['custom1'] == 2) { ?>
  				    $(this).parent().parent().append('<div class="user_item_icon icrank usxg"><img src="addons/user_sex/icons/png/Girl.png" title="<?php echo $lang['female']; ?>"></div>');
				<?php } if($addons['custom1'] == 3) { ?>
  				    $(this).parent().parent().append('<div class="user_item_icon icrank usxg"><img src="addons/user_sex/icons/svg/Girl.svg" title="<?php echo $lang['female']; ?>"></div>');
				<?php } if($addons['custom1'] == 4) { ?>
  				    $(this).parent().parent().append('<div class="user_item_icon icrank usxg"><img src="addons/user_sex/icons/gif/Girl.gif" title="<?php echo $lang['female']; ?>"></div>');
				<?php } ?>
			}
	    } 
  });
}

showSex = setInterval(showUserSex, 100);
showUserSex();
</script>
<?php } ?>