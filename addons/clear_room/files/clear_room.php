<?php if (boomAllow($addons['addons_access']) && canManageAddons()) { ?>
    <script data-cfasync="false">
        $(function() {

            var clearBtn = $('<div class="main_item base_main">\
              <img src="https://el-fara3na.cc.cd/addons/clear_room/files/a_clean_high_resolution_game_icon_style_illustra.png" style="width:30px;" alt="Golden Magic Broom">\
                  </div>').on('click', function() {
                $.post('ajax/cmd.php', {
                    content: '/clear'
                });
            });

            var pos = <?php echo (int)$addons['custom1']; ?>;
            var target = null;

            switch (pos) {
                case 1:
                    target = '#get_private';
                    break;
                case 2:
                    target = '#rlist_open';
                    break;
                case 3:
                    target = '#my_menu .bcell_mid';
                    break;
                case 4:
                    target = '#users_option';
                    break;
                 case 5:
                    target = '#empty_top_mob';
                    break;
            }

            if (target) {
                clearBtn.insertBefore(target);
            }

        });
    </script>
<?php } ?>