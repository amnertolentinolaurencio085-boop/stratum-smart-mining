<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#17191c">
<meta name="robots" content="noindex">
<title><?= e($titulo ?? 'Iniciar sesión') ?> · Stratum</title>
<script>try{const t=localStorage.getItem('stratum.theme');if(t==='dark'||t==='light')document.documentElement.dataset.theme=t;}catch{}</script>
<link rel="icon" href="<?= asset('favicon.svg') ?>">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="auth-body">
<?= $content ?>
</body>
</html>
