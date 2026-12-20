<?php
// DEPRAX Beats: lightweight audio track listing in the current directory.
$directory = __DIR__;
$files = [];

foreach (['mp3', 'ogg'] as $extension) {
    foreach (glob($directory . '/*.' . $extension) ?: [] as $path) {
        if (is_file($path) && is_readable($path) && filesize($path) > 0) {
            $files[] = $path;
        }
    }
}

// Natural, filesystem-independent ordering.
usort($files, static function ($a, $b) {
    return strnatcasecmp(basename($a), basename($b));
});

function escapeHtml($value)
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function fileUrl($filename)
{
    // Encode a single path segment so spaces, quotes, and symbols do not break URLs.
    return rawurlencode($filename);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEPRAX Beats</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #121212;
            color: #ffffff;
            margin: 0;
            padding: 20px;
            -webkit-font-smoothing: antialiased;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            text-align: center;
        }
        h1 {
            font-size: 28px;
            margin-bottom: 5px;
            color: #1db954;
        }
        p {
            color: #b3b3b3;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .track-card {
            background-color: #282828;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: left;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .track-card h3 {
            margin: 0 0 15px 0;
            font-size: 18px;
            font-weight: 600;
            text-transform: capitalize;
            overflow-wrap: anywhere;
        }
        audio {
            width: 100%;
            outline: none;
            border-radius: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>DEPRAX Beats</h1>
        <p>Listen to my productions. Hit play.</p>

        <?php if (!$files): ?>
            <p>No tracks uploaded yet.</p>
        <?php else: ?>
            <?php foreach ($files as $path): ?>
                <?php
                    $filename = basename($path);
                    $title = str_replace(['_', '-'], ' ', pathinfo($filename, PATHINFO_FILENAME));
                    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    $mime = $extension === 'ogg' ? 'audio/ogg' : 'audio/mpeg';
                ?>
                <div class="track-card">
                    <h3><?= escapeHtml($title) ?></h3>
                    <audio controls controlsList="nodownload" preload="none">
                        <source src="<?= escapeHtml(fileUrl($filename)) ?>" type="<?= $mime ?>">
                        Your browser does not support HTML5 audio.
                    </audio>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <script>
        // Prevent overlapping playback across tracks.
        document.querySelectorAll('audio').forEach(function (player) {
            player.addEventListener('play', function () {
                document.querySelectorAll('audio').forEach(function (other) {
                    if (other !== player) {
                        other.pause();
                    }
                });
            });
        });
    </script>
</body>
</html>