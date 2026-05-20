<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/UrlModel.php';

$error = '';
$success = '';
$shortUrl = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $originalUrl = trim($_POST['url'] ?? '');
    
    if (empty($originalUrl)) {
        $error = 'URL is required.';
    } elseif (!filter_var($originalUrl, FILTER_VALIDATE_URL)) {
        $error = 'Invalid URL format.';
    } else {
        $urlModel = new UrlModel($pdo);
        $shortCode = generateShortCode();
        
        while ($urlModel->getByShortCode($shortCode)) {
            $shortCode = generateShortCode();
        }
        
        if ($urlModel->create($originalUrl, $shortCode)) {
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
            $baseDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
            $baseDir = rtrim($baseDir, '/') . '/';
            $shortUrl = $protocol . $_SERVER['HTTP_HOST'] . $baseDir . $shortCode;
            $success = 'URL shortened successfully!';
        } else {
            $error = 'Failed to shorten URL.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>URL Shortener</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h1 class="h4 mb-0">URL Shortener</h1>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                            <div class="input-group">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($shortUrl); ?>" readonly id="shortUrl">
                                <button class="btn btn-outline-primary" onclick="copyUrl()">Copy</button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="url" class="form-label">Enter URL to shorten:</label>
                                <input type="url" class="form-control" id="url" name="url" placeholder="https://example.com" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Shorten</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function copyUrl() {
            const copyText = document.getElementById("shortUrl");
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            document.execCommand("copy");
        }
    </script>
</body>
</html>