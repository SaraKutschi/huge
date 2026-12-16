<?php
/**
 * UserGroupModel
 * Verwaltet die Benutzergruppen (Tabelle user_groups).
 */
class UserGroupModel
{
    // alle Gruppen für das Auswahlfeld
    public static function getAllGroups()
    {
        $database = DatabaseFactory::getFactory()->getConnection();

        $query = $database->prepare("SELECT group_id, group_name FROM user_groups ORDER BY group_id");
        $query->execute();

        $groups = $query->fetchAll();
        array_walk_recursive($groups, 'Filter::XSSFilter');

        return $groups;
    }

    // gibt es diese Gruppe?
    public static function groupExists($group_id)
    {
        $database = DatabaseFactory::getFactory()->getConnection();

        $query = $database->prepare("SELECT group_id FROM user_groups WHERE group_id = :group_id LIMIT 1");
        $query->execute(array(':group_id' => $group_id));

        return $query->fetch() !== false;
    }

    // aktuelle Gruppe direkt aus der Datenbank (nicht aus der Session)
    public static function getGroupIdOfUser($user_id)
    {
        $database = DatabaseFactory::getFactory()->getConnection();

        $query = $database->prepare("SELECT user_account_type FROM users WHERE user_id = :user_id LIMIT 1");
        $query->execute(array(':user_id' => $user_id));
        $user = $query->fetch();

        return $user ? (int)$user->user_account_type : null;
    }

    // Gruppe eines Users setzen (Admin)
    public static function setUserGroup($user_id, $group_id)
    {
        if (!ctype_digit((string)$user_id) || !ctype_digit((string)$group_id)) {
            Session::add('feedback_negative', Text::get('FEEDBACK_USER_GROUP_INVALID'));
            return false;
        }

        // Admin darf seine eigene Gruppe nicht ändern (sonst sperrt er sich aus)
        if ($user_id == Session::get('user_id')) {
            Session::add('feedback_negative', Text::get('FEEDBACK_USER_GROUP_CANT_CHANGE_OWN'));
            return false;
        }

        if (!self::groupExists($group_id)) {
            Session::add('feedback_negative', Text::get('FEEDBACK_USER_GROUP_INVALID'));
            return false;
        }

        $database = DatabaseFactory::getFactory()->getConnection();

        $query = $database->prepare("UPDATE users SET user_account_type = :group_id WHERE user_id = :user_id LIMIT 1");
        $success = $query->execute(array(':group_id' => $group_id, ':user_id' => $user_id));

        if ($success) {
            Session::add('feedback_positive', Text::get('FEEDBACK_USER_GROUP_CHANGE_SUCCESSFUL'));
            return true;
        }

        Session::add('feedback_negative', Text::get('FEEDBACK_USER_GROUP_CHANGE_FAILED'));
        return false;
    }
}