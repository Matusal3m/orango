<?php
    /** @var mixed $this */
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
</head>

<body class="antialiased text-slate-900 bg-slate-50 min-h-screen">
    <?= $this->section('content')?>
    <?= $this->section('scripts')?>
</body>

</html>
