<?php
if (!defined('BOOM')) {
    die();
}
$ad = array(
    'name' => 'statuses',
    'access' => 11,
    'custom1' => 1
);

$mysqli->query("CREATE TABLE IF NOT EXISTS `boom_status_list` (
				`status_id` int(10) NOT NULL AUTO_INCREMENT,
				`ordinal` int(10)  NOT NULL DEFAULT '0',
				`icon` varchar(100) NOT NULL DEFAULT '',
				`color` varchar(50) NOT NULL DEFAULT '',
				`title` varchar(50) NOT NULL DEFAULT '',
				`description` varchar(400) NOT NULL DEFAULT '',
				`category_id` int(1) NOT NULL DEFAULT '1',
				`type_id` int(1) NOT NULL DEFAULT '1',
				`show_user_list` tinyint(1) NOT NULL DEFAULT '1',
				`show_profile` tinyint(1) NOT NULL DEFAULT '1',
				PRIMARY KEY (`status_id`)
				) ENGINE=InnoDB DEFAULT CHARACTER SET utf8 DEFAULT COLLATE utf8_general_ci AUTO_INCREMENT=1");

$mysqli->query("CREATE TABLE IF NOT EXISTS `boom_status_user` (
				`status_id` int(10) NULL,
				`user_id` int(10) NULL
				) ENGINE=InnoDB DEFAULT CHARACTER SET utf8 DEFAULT COLLATE utf8_general_ci");
$mysqli->query("ALTER TABLE `boom_status_user` ADD UNIQUE uniqueIndex (`status_id`, `user_id`);");


$mysqli->query("INSERT INTO `boom_status_list` (`icon`, `title`, `description`, `category_id`) VALUES
('addons/statuses/SVG/kidaha-02.svg', 'Status Great One', 'A great status!', 1),
('addons/statuses/SVG/kidaha-03.svg', 'Rank Title', 'This is a description!', 1),
('addons/statuses/SVG/kidaha-06.svg', 'Awesome rank', 'Awesome description!', 0),
('addons/statuses/SVG/kidaha-07.svg', 'Some Verification title', 'Say something about it!', 1),
('addons/statuses/SVG/kidaha-08.svg', 'A rank title', 'And some nice description!', 0);");
?>
