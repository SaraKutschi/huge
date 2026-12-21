-- Table for the user groups (names for users.user_account_type)
-- 1 = Guest, 2 = User, 7 = Admin, 3 - 6 are free for future groups

CREATE TABLE IF NOT EXISTS `huge`.`user_groups` (
 `group_id` tinyint(1) NOT NULL COMMENT 'matches users.user_account_type',
 `group_name` varchar(64) COLLATE utf8_unicode_ci NOT NULL COMMENT 'name of the group',
 PRIMARY KEY (`group_id`),
 UNIQUE KEY `group_name` (`group_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='user groups';

INSERT INTO `huge`.`user_groups` (`group_id`, `group_name`) VALUES
  (1, 'Guest'),
  (2, 'User'),
  (7, 'Admin')
ON DUPLICATE KEY UPDATE `group_name` = VALUES(`group_name`);
