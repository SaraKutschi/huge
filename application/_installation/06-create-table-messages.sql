CREATE TABLE IF NOT EXISTS `huge`.`messages` (
 `sender_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
 `recipient_id` int(11) unsigned NOT NULL,
 `message` text NOT NULL,
 `is_read` tinyint(1) NOT NULL DEFAULT '0',
 PRIMARY KEY (`sender_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='user messages';
