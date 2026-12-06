<?php
$load_addons = 'statuses';
$sys_path    = '';
include($sys_path . 'functions.php');
require_once('../../../system/config_addons.php');
require_once('../../../system/config_version.php');
require_once('addons_function.php');
if (!boomAllow(10)) {
    die();
}

require_once('../classes/encoded/' . $boom_version . '/status_class.php');

$status = new Status($data, $lang);
?>
<?php echo elementTitle('puzzle-piece', $data['addons'], 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full">
    <div>
        <div class="tab_menu">
            <ul>
                <li class="tab_menu_item tab_selected" data="statuses" data-z="status_icons"><i class="fa fa-braille"></i> <?php echo $lang['status_icons']; ?></li>
                <li class="tab_menu_item" data="statuses" data-z="status_colors-tab"><i class="fa fa-paint-brush"></i> <?php echo $lang['status_colors']; ?></li>
                <li class="tab_menu_item" data="statuses" data-z="status_help"><i class="fa fa-question-circle"></i> <?php echo $lang['help']; ?></li>
            </ul>
        </div>
    </div>
    <div class="page_element">
        <div id="statuses" class="tpad15">
            <div id="status_icons" class="tab_zone">
                <button onclick="statusForm(null, 1);" class="reg_button theme_btn"><i class="fa fa-plus-circle"></i> <?php echo $lang['add_status']; ?></button>
                <ol id="status_listing" class="sortable ui-sortable mjs-nestedSortable-branch mjs-nestedSortable-expanded">
                    <?php $status->getList($mysqli, 1); ?>
                </ol>
            </div>
            <div id="status_colors-tab" class="tab_zone hide_zone">
                <button onclick="statusForm(null, 2);" class="reg_button theme_btn"><i class="fa fa-plus-circle"></i> <?php echo $lang['add_color']; ?></button>
                <ol id="colors_listing" class="sortable ui-sortable mjs-nestedSortable-branch mjs-nestedSortable-expanded">
                    <?php $status->getList($mysqli, 2); ?>
                </ol>
            </div>
            <div id="status_help" class="tab_zone hide_zone">
                <div class="docu_box">
                    <div class="docu_head border_bottom sub_list">
                        How to use
                    </div>
                    <div class="docu_content">
                        <div class="docu_description">
                            <p>
                                The statuses addon functions in a way that you can assign special features, like additional icons and colors to the user list and or use profile, to any user.
                            </p>
                            <br />
                            <p>
                                But for some features, there are special rules.
                                <br />
                                On selected positions in which the features will be shown in the chat there can be no more than one icon or color per user so in that case, the position on the list of features is considered.
                                <br />
                                The features can be sorted on the list with drag and drop.
                            </p>
                            <br />
                            <p>
                                For example, there can be only one icon in the position by the avatar (the same is applied to color, only one per user); If the user has more than one color or icon assigned on that position, the color or the icon which is at the top of the list of features is considered as relevant.
                                <br />
                                The same is not the case with inline icons, the user can have assigned more than one, and both will be shown.
                            </p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="status_colors" class="sysmenu paint_options colors_box">
            <?php echo statusColors(); ?>
            <div class="clear"></div>
        </div>
        <div class="config_section">

            <script defer type="text/javascript" src="addons/statuses/vendors/jquery-ui/jquery-ui.min.js"></script>
            <script defer type="text/javascript" src="addons/statuses/vendors/touch-punch/jquery.ui.touch-punch.min.js"></script>
            <script defer type="text/javascript" src="addons/statuses/vendors/nestedSortable/jquery.mjs.nestedSortable.js"></script>
            <script data-cfasync="false" type="text/javascript">
                $(document).ready(function () {
                    window.statusID = null;
                    window.colorPanel = false;
                    $('.sortable').nestedSortable({
                                                      forcePlaceholderSize: true,
                                                      disableNesting: 'no-nest',
                                                      handle: '.sub_list_name',
                                                      helper: 'clone',
                                                      items: 'li',
                                                      opacity: .6,
                                                      placeholder: 'placeholder',
                                                      revert: 250,
                                                      tabSize: 25,
                                                      protectRoot: true,
                                                      tolerance: 'pointer',
                                                      // toleranceElement: 'div',
                                                      maxLevels: 0,
                                                      isTree: false,
                                                      expandOnHover: 700,

                                                      excludeRoot: false,
                                                      update: function () {
                                                          const hiered = $(this).nestedSortable('toHierarchy', {
                                                              startDepthCount: 0
                                                          });


                                                          $.post('addons/statuses/system/actions/set_ordinal.php', {
                                                              ordinal: JSON.stringify(hiered), token: utk
                                                          }, function (resp) {
                                                          });
                                                      }
                                                  });

                });

                let statusAdmin = 0;
                addStatus = function (_TypeID) {
                    const data = $('#add_status_form').serializeArray();
                    data.push({name: 'token', value: utk});
                    data.push({name: 'type_id', value: _TypeID});
                    const statusName = data.find((status) => status.name === 'set_status_name');

                    if (/^\s+$/.test(statusName.value) || statusName.value === '') {
                        callSaved(system.emptyField, 3);
                    } else if (statusAdmin === 0) {
                        statusAdmin = 1;
                        $.post('addons/statuses/system/actions/add_status.php', data, function (response) {
                            if (response === 0) {
                                callSaved(system.error, 3);
                            } else if (response === 1) {
                                callSaved(system.error, 3);
                            } else if (response === 2) {
                                callSaved(system.roomName, 3);
                            } else if (response === 6) {
                                callSaved(system.roomExist, 3);
                            } else {
                                if (_TypeID === 1) {
                                    $('#status_listing').append(response);
                                } else if (_TypeID === 2) {
                                    $('#colors_listing').append(response);
                                }

                                hideModal();
                            }
                            statusAdmin = 0;
                        });
                    } else {
                        return false;
                    }
                };

                modifyStatus = function () {
                    const data = $('#add_status_form').serializeArray();
                    data.push({name: 'token', value: utk});

                    let showUserList = data.find((item) => item.name === 'show_user_list');
                    let showProfile = data.find((item) => item.name === 'show_profile');

                    showUserList ? (showUserList.value) = 1 : data.push({name: 'show_user_list', value: 0});
                    showProfile ? (showProfile.value) = 1 : data.push({name: 'show_profile', value: 0});
                    const statusID = data.find((status) => status.name === 'id');
                    $.post('addons/statuses/system/actions/edit_status.php', data, function (response) {
                        if (response === 0) {
                            callSaved(system.error, 3);
                        } else if (response === 1) {
                            callSaved(system.error, 3);
                        } else if (response === 2) {
                            callSaved(system.roomName, 3);
                        } else if (response === 6) {
                            callSaved(system.roomExist, 3);
                        } else {
                            $('#status-' + statusID.value).replaceWith(response);
                            hideModal();
                        }
                        statusAdmin = 0;
                    });

                };

                cdUploadButton = function (_StatusID) {
                    const fd = new FormData();
                    const files = $('#cd_upload-' + _StatusID)[0].files[0];
                    fd.append('file', files);
                    fd.append('token', utk);
                    fd.append('status_id', _StatusID);
                    $.ajax({
                               url: 'addons/statuses/system/actions/upload.php',
                               type: 'post',
                               data: fd,
                               contentType: false,
                               processData: false,
                               success: function (response) {

                                   switch (response) {
                                       case '0':
                                           alert('file not uploaded');
                                           break;
                                       case '3':
                                           alert('file too large');
                                           break;
                                       default:
                                           $('#ico-box-' + _StatusID).html(`<img src="${response}">`);
                                   }
                               },
                           });
                };

                deleteStatus = function (_StatusID) {
                    $.post('addons/statuses/system/actions/delete_status.php', {
                        status_id: _StatusID, token: utk
                    }, function () {
                        $('#status-' + _StatusID).remove();
                        hideModal();
                    });
                };

                statusForm = function (_StatusID = null, _TypeID = null) {
                    $.post('addons/statuses/system/popups/status_form.php', {
                        token: utk, id: _StatusID, type_id: _TypeID
                    }, function (response) {
                        showModal(response);
                    });
                };

                usersForm = function (id = null) {

                    $.post('addons/statuses/system/popups/users_form.php', {

                        token: utk, id: id
                    }, function (response) {
                        showModal(response);
                    });
                };

                addUserToStatus = function (_StatusID, _UserID) {

                    $.post('addons/statuses/system/actions/add_status_user.php', {
                        token: utk, status_id: _StatusID, user_id: _UserID

                    }, function (response) {
                        $('#status_users').prepend(response);
                        $('#result-user-' + _UserID).remove();
                    });
                };

                removeUserFromStatus = function (_StatusID, _UserID) {

                    $.post('addons/statuses/system/actions/remove_status_user.php', {
                        token: utk, status_id: _StatusID, user_id: _UserID

                    }, function (response) {
                        $('#status-user-' + _UserID).remove();
                    });
                };

                const delay = (function () {
                    let timer = 0;
                    return function (callback, ms) {
                        clearTimeout(timer);
                        timer = setTimeout(callback, ms);
                    };
                })();

                $(document).on('keyup', '.evolve_users', function () {
                    const search_string = $('#evolve_users').val();
                    const statusID = $('#users_form_status_id').val();

                    if (search_string.length > 2) {
                        $("#ev_user_results").fadeIn().html('<div class="centered_element vpad15"><i class="fa fa-spinner fa-spin fa-3x fa-fw"></i></div>');
                        delay(function () {
                            $.post('addons/statuses/system/actions/user_search.php', {
                                query: search_string, token: utk, id: statusID
                            }, function (response) {
                                $('#ev_user_results').fadeIn().html(response);
                            });
                        }, 1000);
                    }
                });

                $(document).click(function () {
                    if (window.colorPanel) {
                        $('.colors_box').hide(() => {
                            window.colorPanel = false;
                        });
                    }
                });

                openColorPalette = function (_statusID) {
                    $('.colors_box').click(function (e) {
                        e.stopPropagation();
                        return false;
                    });
                    $('.colors_box').show(() => {
                        window.colorPanel = true;
                    });
                    window.statusID = _statusID;
                };

                selectStatusColor = function (_Color) {

                    $.post('addons/statuses/system/actions/set_color.php', {
                        status_id: window.statusID, color: _Color, token: utk
                    }, function () {
                        $('#dot-box-' + window.statusID).css("background-color", _Color);
                        $('.colors_box').hide();
                        window.colorPanel = false;
                    });
                };

                boomAddCss('addons/statuses/files/statuses.css');

            </script>
        </div>
    </div>
</div>
