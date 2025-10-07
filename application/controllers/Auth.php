<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index() {
        $this->load->view('login');
    }

    public function register() {
        if($this->input->post()){
            $data = [
                'username' => $this->input->post('username'),
                'email'    => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            ];
            $this->User_model->insert($data);
            $this->session->set_flashdata('success', 'Registration successful. Please login.');
            redirect('auth');
        }
    }

    public function login() {
        if($this->input->post()){
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $user = $this->User_model->getByEmail($email);

            if($user && password_verify($password, $user->password)){
                $this->session->set_userdata('user_id', $user->id);
                $this->session->set_userdata('username', $user->username);
                $this->session->set_userdata('role', $user->role);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Invalid login');
                redirect('auth');
            }
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
