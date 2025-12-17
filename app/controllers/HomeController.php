<?php


class HomeController extends Controller {

    public function index() {
        $data = [
            'title' => 'Welcome to ' . APP_NAME,
            'message' => 'Your next adventure starts here!'
        ];

        $this->view('home/index', $data);
    }

    public function about() {
        $data = [
            'title' => 'About Us - ' . APP_NAME
        ];

        $this->view('home/about', $data);
    }

    public function contact() {
        $data = [
            'title' => 'Contact Us - ' . APP_NAME
        ];

        $this->view('home/contact', $data);
    }

    public function faq() {
        $data = [
            'title' => 'FAQ - ' . APP_NAME
        ];

        $this->view('home/faq', $data);
    }
}