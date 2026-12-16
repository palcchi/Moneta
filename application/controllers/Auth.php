<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function index()
    {
        $data['title'] = 'Akun';
        $data['profil_google'] = $this->session->userdata('google_wallet_profile') ?: array();
        $data['kartu_tamu'] = $data['tiket_tamu'] = $data['dompet_tamu'] = $data['avatar_tamu'] = 0;
        if ($this->session->userdata('google_wallet_owner')) {
            $tamu = pemilik_tamu();
            $data['kartu_tamu'] = $this->db->where('pemilik', $tamu)->count_all_results('kartu_wallet');
            $data['dompet_tamu'] = $this->db->where('pemilik', $tamu)->count_all_results('dompet_keuangan');
            $data['avatar_tamu'] = $this->db->where('pemilik', $tamu)->count_all_results('studio_avatar');
            $data['tiket_tamu'] = $this->db->where('pemilik', $tamu)->count_all_results('tiket_wallet');
        }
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
            'scope' => 'openid email profile',
            'prompt' => 'select_account',
            'state' => $state,
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
        ), '', '&', PHP_QUERY_RFC3986);
        session_write_close();
        redirect('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function google_callback()
    {
        $config = $this->google_config();
        $attempt = $this->session->userdata('google_oauth');
        $state = $this->input->get('state');
        $code = $this->input->get('code');
        if (!$attempt || time() - $attempt[2] > 600 || !is_string($state) || !hash_equals($attempt[0], $state)) {
            return $this->login_failed('Sesi masuk sudah berakhir. Mulai lagi dari halaman Akun.');
        }
        $this->session->unset_userdata('google_oauth');
        if ($this->input->get('error') === 'access_denied') {
            return $this->login_failed('Masuk dengan Google dibatalkan.');
        }
        if (!is_string($code) || $code === '') {
            return $this->login_failed('Google belum mengirim konfirmasi masuk. Silakan coba lagi.');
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
            return $this->login_failed('Konfirmasi Google gagal diverifikasi. Silakan coba lagi.');
        }

        $profile = $this->google_request('https://openidconnect.googleapis.com/v1/userinfo', NULL, $access_token);
        if (!isset($profile['sub']) || !is_string($profile['sub']) || $profile['sub'] === '') {
            return $this->login_failed('Profil Google gagal dimuat. Silakan coba lagi.');
        }
        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata(array(
            'google_wallet_owner' => hash('sha256', 'google:'.$profile['sub']),
            'google_wallet_profile' => array(
                'name' => is_string($profile['name'] ?? NULL) ? mb_substr($profile['name'], 0, 80) : '',
                'email' => ($profile['email_verified'] ?? FALSE) === TRUE && is_string($profile['email'] ?? NULL)
                    ? mb_substr($profile['email'], 0, 254) : ''
            )
        ));
        $this->session->set_flashdata('sukses', 'Berhasil masuk dengan Google.');
        session_write_close();
        redirect('auth', 'location', 303);
    }

    public function pindahkan_dompet()
    {
        $akun = $this->session->userdata('google_wallet_owner');
        if ($this->input->method() !== 'post' || !is_string($akun)) {
            show_404();
        }
        $tamu = pemilik_tamu();
        $this->db->trans_begin();
        $this->db->where('pemilik', $tamu)->update('kartu_wallet', array('pemilik' => $akun));
        $this->db->where('pemilik', $tamu)->update('dompet_keuangan', array('pemilik' => $akun));
        $this->db->where('pemilik', $tamu)->update('studio_avatar', array('pemilik' => $akun));
        // QR yang sudah ada di akun tetap disimpan di dompet tamu.
        $this->db->query('UPDATE tiket_wallet AS tamu LEFT JOIN tiket_wallet AS akun
            ON akun.pemilik = ? AND akun.sidik_kode = tamu.sidik_kode
            SET tamu.pemilik = ? WHERE tamu.pemilik = ? AND akun.id_tiket IS NULL', array($akun, $akun, $tamu));
        if (!$this->db->trans_status()) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('gagal', 'Data tamu gagal dipindahkan. Coba lagi.');
        } elseif ($this->db->trans_commit()) {
            $this->session->set_flashdata('sukses', 'Data tamu sudah dipindahkan. Tiket dengan QR yang sama tetap ada di dompet tamu.');
        } else {
            $this->session->set_flashdata('gagal', 'Data tamu gagal dipindahkan. Coba lagi.');
        }
        redirect('auth');
    }

    public function keluar()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        $this->session->unset_userdata(array('google_wallet_owner', 'google_wallet_profile', 'google_oauth'));
        $this->session->sess_regenerate(TRUE);
        $this->session->set_flashdata('sukses', 'Kamu sudah keluar dari akun Google.');
        session_write_close();
        redirect('auth', 'location', 303);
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
        if ($status !== 200) {
            log_message('error', 'Moneta Google OAuth request failed, HTTP '.$status.', cURL '.curl_errno($request));
        }
        return $status === 200 && is_string($response) ? json_decode($response, TRUE) : NULL;
    }

    private function login_failed($message)
    {
        $this->session->set_flashdata('gagal', $message);
        session_write_close();
        redirect('auth', 'location', 303);
    }
}
