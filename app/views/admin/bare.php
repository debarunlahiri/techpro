<?php
/** intelephense hints: variables injected by render() */
/** @var string $content */
/** @var string $title */
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e($title ?? 'Admin') ?> | TechPro</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef4ff',
                            600: '#1f4de6',
                            700: '#1a3dba'
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="grid min-h-screen place-items-center bg-slate-100 font-sans text-slate-700"><?= $content ?></body>

</html>
