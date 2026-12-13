<?php
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'none'; form-action 'self'; frame-ancestors 'none'; style-src 'unsafe-inline'");
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
    http_response_code(403);
    exit('Buka formulir ini melalui HTTPS.');
}
$key_file = __DIR__.'/moneta-setup-key.php';
$key_hash = is_file($key_file) ? require $key_file : '';
if (!is_string($key_hash) || $key_hash === '') {
    http_response_code(404);
    exit;
}
$path = __DIR__.'/application/config/moneta-local.php';
$error = '';
$saved = FALSE;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $posted = static function ($field) {
        return is_string($_POST[$field] ?? NULL) ? $_POST[$field] : '';
    };
    if (!hash_equals($key_hash, hash('sha256', $posted('key')))) {
        http_response_code(403);
        $error = 'Kode setup salah.';
    } else {
        $settings = is_file($path) ? require $path : array();
        $settings['MONETA_DB_HOST'] = 'sql110.infinityfree.com';
        $settings['MONETA_DB_USER'] = 'if0_43686031';
        $settings['MONETA_DB_NAME'] = 'if0_43686031_moneta';
        $settings['MONETA_DB_PASSWORD'] = $posted('db_password') ?: ($settings['MONETA_DB_PASSWORD'] ?? '');
        $client = trim($posted('client_id'));
        $secret = trim($posted('client_secret'));
        if (($client === '') !== ($secret === '') || ($client !== '' && !preg_match('/^[a-zA-Z0-9._-]+\.apps\.googleusercontent\.com$/D', $client))) {
            $error = 'Isi Client ID Google dan Client Secret yang sesuai, atau kosongkan keduanya.';
        } else {
            if ($client !== '') {
                $settings['GOOGLE_CLIENT_ID'] = $client;
                $settings['GOOGLE_CLIENT_SECRET'] = $secret;
                $settings['GOOGLE_REDIRECT_URI'] = 'https://moneta.valliant.works/index.php/auth/google_callback';
            }
            try {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                $db = new mysqli($settings['MONETA_DB_HOST'], $settings['MONETA_DB_USER'],
                    $settings['MONETA_DB_PASSWORD'], $settings['MONETA_DB_NAME']);
                foreach (array('kartu_wallet', 'catatan_wallet', 'tiket_wallet') as $table) {
                    $db->query('SELECT 1 FROM '.$table.' LIMIT 1');
                }
                $tmp = dirname($path).'/moneta-'.bin2hex(random_bytes(12)).'.php';
                $contents = "<?php\nif (realpath(\$_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; }\nreturn ".var_export($settings, TRUE).";\n";
                $saved = file_put_contents($tmp, $contents, LOCK_EX) === strlen($contents) && rename($tmp, $path);
                if (!$saved && is_file($tmp)) {
                    unlink($tmp);
                }
                if ($saved && $client !== '') {
                    unlink($key_file);
                }
                if (!$saved) {
                    $error = 'Hosting gagal menyimpan konfigurasi.';
                }
            } catch (mysqli_sql_exception $exception) {
                $error = 'Koneksi atau tabel MySQL gagal diperiksa. Periksa password akun hosting.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Setup Moneta</title>
<style>
body{font:1rem system-ui,sans-serif;max-width:30rem;margin:3rem auto;padding:0 1.25rem}label{display:block;margin:1rem 0}input{display:block;box-sizing:border-box;width:100%;font:inherit;padding:.55rem}button{font:inherit;padding:.6rem 1rem}code{overflow-wrap:anywhere}
</style>
<h1>Setup Moneta</h1>
<?php if ($saved): ?>
<p role="status">Koneksi database dan ketiga tabel berhasil diperiksa. Konfigurasi tersimpan.</p>
<?php if (!is_file($key_file)): ?><p>Form setup telah dikunci.</p><?php endif; ?>
<a href="./">Buka Moneta</a>
<?php else: ?>
<?php if ($error !== ''): ?><p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post" autocomplete="off">
<label>Kode setup <input type="password" name="key" required></label>
<label>Password akun hosting InfinityFree <input type="password" name="db_password" placeholder="Isi saat pertama kali setup"></label>
<label>Google Client ID <input type="text" name="client_id"></label>
<label>Google Client Secret <input type="password" name="client_secret"></label>
<p>Redirect URI Google <code>https://moneta.valliant.works/index.php/auth/google_callback</code></p>
<button>Simpan konfigurasi</button>
</form>
<?php endif; ?>
</html>
