<div class="form_full pad15">
	<div class="setting_element">
		<div style="width:100%;display: block;" class="input_item main_item base_main">
		    <?php if(!empty($data['profile_music'])){ ?>
			   <video style="width: 240px;height: 25px;" controls="" autoplay="" loop=""><source src="upload/upload/<?php echo $data['profile_music']; ?>"></video>
			  <br>
			  <button onclick="deleteProfileMusic();" type="button" class="clear_top reg_button delete_btn">
			  <i class="fa fa-trash"></i>  <?php echo $lang['delete']; ?> </button>	
			  <?php } else { ?>
			        <input id="pf_music" type="file" class="clear_top reg_button" onChange='uploadPMusic();'/>
			  <?php } ?>
		</div>	  
	</div>
</div>
<?php if(boomAllow($data['addons_access'])){ ?>
<script data-cfasync="false" type="text/javascript">
$(document).ready(function() {
	    var pf_loader = '<div style="padding:50px 20px;" class="pad15 centered_element"><p><i style="font-size:70px;" class="fa fa-spinner fa-spin success"></i></p><p class="text_small tpad15"></p></div>'; 
		var waitUpload = 0;
		uploadPMusic = function(){
			var file_data = $("#pf_music").prop("files")[0];
			var filez = ($("#pf_music")[0].files[0].size / 1024 / 1024).toFixed(2);
			if( filez > <?php echo $data['custom1']; ?> ){
				callSaved(system.fileBig, 3);
			}
			else if($("#pf_music").val() === ""){
				callSaved(system.noFile, 3);
			}
			else {
				if(waitUpload == 0){
					waitUpload = 1;
					var form_data = new FormData();
					form_data.append("save_profile_music", 1)
					form_data.append("file", file_data)
					form_data.append("token", utk)
					showModal(pf_loader, 500);
					$.ajax({
						url: "addons/<?php echo $data['addons']; ?>/system/action.php",
						dataType: 'script',
						cache: false,
						contentType: false,
						processData: false,
						data: form_data,
						type: 'post',
						success: function(response){
							if(response == 0){
								callSaved(system.wrongFile, 3);
							}
							if(response == 1){
								callSaved(system.saved, 1);
				                profileMusicBox(); 
							}
							waitUpload = 0;
						}
					})
				}
				else {
					return false;
				}
			}
		}
		deleteProfileMusic = function() {
			$.post('addons/<?php echo $data['addons']; ?>/system/action.php', {
				remove_profile_music: 1,
				token: utk,
			}, function(response) {
				callSaved(system.saved, 1);
				profileMusicBox();
			});
		}
});
</script> 
<?php } ?>