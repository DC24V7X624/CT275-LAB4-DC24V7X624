<?php

namespace App\Controllers;
use App\Models\Url;
class HomeController extends Controller
{
    protected $db;                                                                  
    public function __construct()
    {
        if (!AUTHGUARD()->isUserLoggedIn()) {
            redirect('/login');
        }

        parent::__construct();
        $this->db =PDO();
    }

    public function index()
    {
        $shortUrl = new Url($this->db);
        $userId = AUTHGUARD()->user()->id;
        $userUrls = $shortUrl->findByUser($userId);
        $flashData = session_get_once( 'flash_data', []);
        $errors= $flashData['errors'] ?? [];
        $old = $flashData['old'] ?? [];     
        $this->sendPage('index',[
            'urls' => $userUrls,
            'errors'=> $errors,
            'old'  => $old
        ]);
    }
}
