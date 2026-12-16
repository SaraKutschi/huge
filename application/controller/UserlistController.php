<?php

class UserlistController extends Controller
{
    public function __construct()
    {
        parent::__construct();

        // jeder eingeloggte User darf die Liste sehen
        Auth::checkAuthentication();
    }

    public function index()
    {
        $this->View->render('userlist/index', array(
            'users' => UserModel::getPublicProfilesOfAllUsers())
        );
    }
}