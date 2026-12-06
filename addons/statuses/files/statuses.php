<?php

$statuses      = array();
$find_statuses = $mysqli->query("
          SELECT boom_status_list.* 
          FROM boom_status_list
          ORDER BY ordinal ASC
          ");
if ($find_statuses->num_rows > 0) {
    while ($row = mysqli_fetch_object($find_statuses)) {
        array_push($statuses, $row);
    }
}
mysqli_free_result($find_statuses);

$status_user      = array();
$find_status_user = $mysqli->query("
          SELECT boom_status_user.* 
          FROM boom_status_user
          ");

if ($find_status_user->num_rows > 0) {
    while ($row = mysqli_fetch_object($find_status_user)) {
        array_push($status_user, $row);
    }
}
mysqli_free_result($find_status_user);

$merged = [
    'statusList' => $statuses,
    'statusUser' => $status_user
];

?>
<script data-cfasync="false" type="text/javascript">
    window.statusData = <?php echo json_encode($merged, JSON_HEX_TAG); ?>;
    const config = {
        attributes: true, childList: true, characterData: true
    };

    $(document).ready(function () {

        const Enums = {
            CATEGORY: {
                USER_LIST_INLINE: 0,
                BY_AVATAR: 1
            },
            TYPE: {
                ICONS: 1,
                COLORS: 2
            }
        };

        getProfile = function (profile) {
            const userID = profile;
            $.post('system/box/profile.php', {
                get_profile: profile,
                cp: curPage,
                token: utk,
            }, function (response) {
                if (response == 1) {
                    return false;
                }
                if (response == 2) {
                    callSaved(system.noUser, 3);
                } else {
                    showEmptyModal(response, 580);

                    if (statusCollector(userID).length) {
                        $('.profile_tinfo').append(`<div class="pdetails pstatuses"></div>`);
                    }
                    $('.large_modal_in').css('box-shadow', 'none');
                    $('.large_modal_in').css('border', 'none');
                    let colorInProfileCounter = 0;

                    statusCollector(userID).forEach((status) => {
                        if (+status.show_profile) {

                            if (+status.type_id === Enums.TYPE.ICONS) {
                                $('.pstatuses').append(statusTemplateLiteral(status))
                            } else if (+status.type_id === Enums.TYPE.COLORS && colorInProfileCounter === 0) {
                                colorInProfileCounter++;
                                $('.large_modal_in').css('box-shadow', '0 0 19px ' + status.color + ' ');
                                $('.large_modal_in').css('border', '2px solid ' + status.color + ' ');
                            }
                        }
                    });
                }
            });
        };

        $(document).on('click', '.close_modal, .cancel_modal', function(){
            $('.large_modal_in').css('box-shadow', 'none');
            $('.large_modal_in').css('border', 'none');
        });


        const target = $("#chat_right_data")[0];

        const observerUserList = new MutationObserver(function (mutations) {

            mutations.forEach((mutation) => {
                const userList = document.querySelectorAll('.user_item');

                userList.forEach((item) => {
                    let $nodes = $(item); // jQuery set

                    $nodes.children().each(function () {
                        if ($(this).hasClass('pstatus-icon')) {
                            $(this).remove();
                        }
                    });

                    const userID = ($nodes.prop('onclick').toString()).split(',')[1];

                    let iconByAvatarCounter = 0;
                    let colorInUserListCounter = 0;
                    statusCollector(userID).forEach((status) => {

                        if (+status.show_user_list) {
                            if ((+status.type_id === Enums.TYPE.COLORS) && colorInUserListCounter === 0) {
                                colorInUserListCounter++;
                                $nodes.css('box-shadow', '0 0 19px ' + status.color + ' inset');
                            }

                            if ((+status.category_id === Enums.CATEGORY.BY_AVATAR) && iconByAvatarCounter === 0 && status.icon !== '') {
                                iconByAvatarCounter++;
                                $nodes.children('.user_item_avatar').append(statusByAvatarTemplateLiteral(status));
                            } else if (+status.category_id === Enums.CATEGORY.USER_LIST_INLINE && status.icon !== '') {
                                $nodes.append(statusTemplateLiteral(status));
                            }

                        }
                    });

                });

            });
            // change new icons on the second turn
            $.when($.post('addons/statuses/system/actions/get_statuses.php', {
                token: utk
            }).then(function (response) {
                statusData = JSON.parse(response);
            }));

        });

        observerUserList.observe(target, config);

        statusCollector = function (_UserID) {
            const tmpStatusList = [];
            const statusForUser = statusData.statusUser.filter((item) => item.user_id === _UserID);
            statusForUser.forEach((item) => tmpStatusList.push(statusData.statusList.find((st) => st.status_id === item.status_id)));
            tmpStatusList.sort((a, b) => a.ordinal - b.ordinal);
            return tmpStatusList;
        };

        statusTemplateLiteral = function (_Status) {
            const json = JSON.stringify(_Status).replace("'", "|");
            return `<div class="pstatus-icon user_item_icon icrank" data-status='${json}'>
                            <img src="${_Status.icon}" class="list_rank" title="${_Status.title}">
                        </div>`;
        };

        statusByAvatarTemplateLiteral = function (_Status) {
            const json = JSON.stringify(_Status).replace("'", "|");
            return `<img class="pstatus-icon status_by_avatar" src="${_Status.icon}" title="${_Status.title}" data-status='${json}'>`;
        };

        poupStatusTemplateLiteral = function (_Status) {
            return ` <div class="pad20 centered_element">
                        <p class="text_ultra theme_color"><img src="${_Status.icon}" class="modal-rank-icon" title="${_Status.title}"></p>
                        <p class="bpad15 bold">${_Status.title}</p>
                        <p class="bpad15">${_Status.description}</p>
                        <button class="reg_button cancel_over theme_btn">Ok</button>
                    </div>`;
        };


        $(document).on("click", ".pstatus-icon", function () {
            const json = JSON.parse($(this).attr('data-status').replace("|", "'"));
            overEmptyModal(poupStatusTemplateLiteral(json));
            return false;
        });

        boomAddCss('addons/statuses/files/statuses.css?12' + Math.random());

    })
    ;
</script>
<?php /*if (boomAllow($addons['addons_access'])) {} */ ?>
