<?php

class MessengerController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->View->render('messenger/index', array(
            'users' => UserModel::getPublicProfilesOfAllUsersExceptCurrentUser())
        );
    }

    public function chat($user_id)
    {
        if (isset($user_id)) {
            $this->View->render('messenger/chat'
            );
        } else {
            Redirect::home();
        }
    }
}
