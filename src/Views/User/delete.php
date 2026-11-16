<?php

use App\Models\Role;
use App\Models\User;

/** @var Role $role */
/** @var User $user */

echo '<pre>';
var_dump($user);
echo '</pre>';
?>
<h2>Delete user <?= ucfirst($user->username) ?></h2>
<!-- <script defer src="/assets/js/updateUserData.js"></script> -->
<div class="row">
    <div class="col"><?= $user->role ?></div>
    <div class="col"><?= $user->created->format('d.m.Y') ?></div>
    <div class="col"><?= $user->modified->format('d.m.Y') ?></div>
</div>
<div>
    <input type="hidden" name="id" id="id" value="<?= $user->id ?>">
    <button type="submit" name="submit" id="submit">Delete user</button>
</div>