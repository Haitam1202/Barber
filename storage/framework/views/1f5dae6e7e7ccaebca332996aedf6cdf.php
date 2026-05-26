<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'Barber House')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen antialiased">
    <div class="bh-noise"></div>
    <?php echo e($slot); ?>

</body>
</html>
<?php /**PATH /Users/phamtam/BARBER/CATTOC/resources/views/layouts/guest.blade.php ENDPATH**/ ?>