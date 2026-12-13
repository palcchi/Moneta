<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function index()
    {
        $data['title'] = 'Akun';
        $data['google_ready'] = is_https()
            && !empty(MONETA_SETTINGS['GOOGLE_CLIENT_ID'])
            && !empty(MONETA_SETTINGS['GOOGLE_CLIENT_SECRET'])
            && function_exists('curl_init')
            && parse_url(MONETA_SETTINGS['GOOGLE_REDIRECT_URI'] ?? '', PHP_URL_HOST) === strtolower($this->input->server('HTTP_HOST') ?? '');
        $this->load->view('v_header', $data);
        $this->load->view('v_akun');
        $this->load->view('v_footer');
    }

    public function google()
    {
        $config = $this->google_config();
        $state = bin2hex(random_bytes(32));
        $verifier = bin2hex(random_bytes(32));
        $this->session->set_userdata('google_oauth', array($state, $verifier, time()));
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, TRUE)), '+/', '-_'), '=');
        $query = http_build_query(array(
            'client_id' => $config['GOOGLE_CLIENT_ID'],
            'redirect_uri' => $config['GOOGLE_REDIRECT_URI'],
            'response_type' => 'code',
            'scope' => 'openid',
            'state' => $state,
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
        ), '', '&', PHP_QUERY_RFC3986);
        redirect('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function google_callback()
    {
        $config = $this->google_config();
        $attempt = $this->session->userdata('google_oauth');
        $this->session->unset_userdata('google_oauth');
        $state = $this->input->get('state');
        $code = $this->input->get('code');
        if (!$attempt || time() - $attempt[2] > 600 || !is_string($state)
            || !hash_equals($attempt[0], $state) || !is_string($code) || $code === '') {
            return $this->login_failed();
        }

        $token = $this->google_request('https://oauth2.googleapis.com/token', array(
            'client_id' => $config['GOOGLE_CLIENT_ID'],
            'client_secret' => $config['GOOGLE_CLIENT_SECRET'],
            'redirect_uri' => $config['GOOGLE_REDIRECT_URI'],
            'grant_type' => 'authorization_code',
            'code_verifier' => $attempt[1],
            'code' => $code,
        ));
        $access_token = $token['access_token'] ?? '';
        if (!is_string($access_token) || !preg_match('/^[A-Za-z0-9._~+\/=\-]+$/D', $access_token)) {
            return $this->login_failed();
        }

        $profile = $this->google_request('https://openidconnect.googleapis.com/v1/userinfo', NULL, $access_token);
        if (!isset($profile['sub']) || !is_string($profile['sub']) || $profile['sub'] === '') {
            return $this->login_failed();
        }
        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata('google_wallet_owner', hash('sha256', 'google:'.$profile['sub']));
        redirect('dashboard');
    }

    public function keluar()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        $this->session->unset_userdata(array('google_wallet_owner', 'google_oauth'));
        $this->session->sess_regenerate(TRUE);
        redirect('dashboard');
    }

    private function google_config()
    {
        $config = MONETA_SETTINGS;
        if (!is_https() || empty($config['GOOGLE_CLIENT_ID']) || empty($config['GOOGLE_CLIENT_SECRET'])
            || empty($config['GOOGLE_REDIRECT_URI']) || !function_exists('curl_init')) {
            show_404();
        }
        return $config;
    }

    private function google_request($url, $body = NULL, $token = NULL)
    {
        $request = curl_init($url);
        curl_setopt_array($request, array(
            CURLOPT_RETURNTRANSFER => TRUE,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => $token === NULL ? array('Accept: application/json') :
                array('Accept: application/json', 'Authorization: Bearer '.$token),
        ));
        if ($body !== NULL) {
            curl_setopt($request, CURLOPT_POSTFIELDS, http_build_query($body));
        }
        $response = curl_exec($request);
        $status = curl_getinfo($request, CURLINFO_HTTP_CODE);
        return $status === 200 && is_string($response) ? json_decode($response, TRUE) : NULL;
    }

    private function login_failed()
    {
        $this->session->set_flashdata('gagal', 'Login Google gagal. Silakan coba lagi.');
        redirect('dashboard');
    }
}
