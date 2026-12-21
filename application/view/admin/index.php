<div class="container">
    <h1>User administration</h1>

    <div class="box">

        <!-- echo out the system feedback (error and success messages) -->
        <?php $this->renderFeedbackMessages(); ?>

        <h3>All users and their groups</h3>

        <div>
            Here you can change the group of a user, suspend a user or soft delete a user.
        </div>
        <div>
            <table id="admin-table" class="overview-table display">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Avatar</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Active</th>
                    <th>Profile</th>
                    <th>Group</th>
                    <th>Suspend (days)</th>
                    <th>Soft delete</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($this->users as $user) { ?>
                    <?php $isSelf = ($user->user_id == Session::get('user_id')); ?>
                    <tr class="<?= ($user->user_active == 0 ? 'inactive' : 'active'); ?>">
                        <td><?= $user->user_id; ?></td>
                        <td class="avatar">
                            <?php if (isset($user->user_avatar_link)) { ?>
                                <img src="<?= $user->user_avatar_link; ?>"/>
                            <?php } ?>
                        </td>
                        <td><?= $user->user_name; ?></td>
                        <td><?= $user->user_email; ?></td>
                        <td><?= ($user->user_active == 0 ? 'No' : 'Yes'); ?></td>
                        <td>
                            <a href="<?= Config::get('URL') . 'profile/showProfile/' . $user->user_id; ?>">Profile</a>
                        </td>
                        <td data-order="<?= $user->group_name; ?>" data-search="<?= $user->group_name; ?>">
                            <form action="<?= Config::get('URL'); ?>admin/actionSetUserGroup" method="post">
                                <input type="hidden" name="user_id" value="<?= $user->user_id; ?>" />
                                <select name="group_id" <?= $isSelf ? 'disabled' : ''; ?>>
                                    <?php foreach ($this->groups as $group) { ?>
                                        <option value="<?= $group->group_id; ?>" <?= ($group->group_id == $user->user_account_type ? 'selected' : ''); ?>>
                                            <?= $group->group_name; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <?php if (!$isSelf) { ?><input type="submit" value="Save" /><?php } ?>
                            </form>
                        </td>
                        <!-- the form attribute connects these fields to the form in the last cell -->
                        <td><input type="number" name="suspension" form="settings-<?= $user->user_id; ?>" /></td>
                        <td><input type="checkbox" name="softDelete" form="settings-<?= $user->user_id; ?>" <?php if ($user->user_deleted) { ?> checked <?php } ?> /></td>
                        <td>
                            <form id="settings-<?= $user->user_id; ?>" action="<?= Config::get('URL'); ?>admin/actionAccountSettings" method="post">
                                <input type="hidden" name="user_id" value="<?= $user->user_id; ?>" />
                                <input type="submit" value="Apply" />
                            </form>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#admin-table').DataTable({
            order: [[0, 'asc']],
            columnDefs: [{ targets: [1, 5, 7, 8, 9], orderable: false, searchable: false }]
        });
    });
</script>
