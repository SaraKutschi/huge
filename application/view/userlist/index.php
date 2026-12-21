<div class="container">
    <h1>User list</h1>
    <div class="box">
        <?php $this->renderFeedbackMessages(); ?>
        <h3>All users and their groups</h3>
        <div>Every logged-in user can see this list. Nothing can be changed here.</div>
        <div>
            <table id="userlist-table" class="overview-table display">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Avatar</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Group</th>
                    <th>Active</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($this->users as $user) { ?>
                    <tr class="<?= ($user->user_active == 0 ? 'inactive' : 'active'); ?>">
                        <td><?= $user->user_id; ?></td>
                        <td class="avatar">
                            <?php if (isset($user->user_avatar_link)) { ?>
                                <img src="<?= $user->user_avatar_link; ?>"/>
                            <?php } ?>
                        </td>
                        <td><?= $user->user_name; ?></td>
                        <td><?= $user->user_email; ?></td>
                        <td><?= $user->group_name ? $user->group_name : 'Unknown (' . $user->user_account_type . ')'; ?></td>
                        <td><?= ($user->user_active == 0 ? 'No' : 'Yes'); ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#userlist-table').DataTable({
            order: [[2, 'asc']],
            columnDefs: [{ targets: 1, orderable: false, searchable: false }]
        });
    });
</script>
