<?php
use App\DTO\ShowUserWithRoleDTO;

/** @var ShowUserWithRoleDTO $user */

// echo '<pre>';
// var_dump($user);
// echo '</pre>';
?>
<h2>Delete user <?= ucfirst($user->username) ?></h2>
<!-- <script defer src="/assets/js/updateUserData.js"></script> -->
<div class="row">
    <div class="col"><?= $user->role ?></div>
    <div class="col"><?= $user->created->format('d.m.Y') ?></div>
    <div class="col"><?= $user->modified->format('d.m.Y') ?></div>
</div>
<div>
    <form action="" method="post">
        <input type="hidden" name="id" id="id" value="<?= $user->id ?>">
        <button type="submit" name="submit" id="submit">Delete user</button>
    </form>
</div>