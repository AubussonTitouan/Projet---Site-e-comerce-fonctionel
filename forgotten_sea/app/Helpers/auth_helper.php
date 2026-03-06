<?php

function is_admin(): bool
{
    $auth = auth();

    if (!$auth->loggedIn()) {
        return false;
    }

    $db = db_connect();

    $user = $db->table('user')->where('id', $auth->id())->get()->getRow();

    $access = empty($user) ? false : ($user->is_admin ?? false);

    return $access;
}
