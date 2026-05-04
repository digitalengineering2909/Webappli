<head>
    <!-- Meta & Title -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title>DEE</title>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- DataTables CSS (Bootstrap 5 and Responsive) -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<!-- Your custom styles (optional) -->
<link rel="stylesheet" href="<?php echo e(asset('build/assets/css/styles.css')); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- Feather Icons -->
<script src="https://unpkg.com/feather-icons"></script>

<?php echo $__env->yieldContent('styles'); ?>
</head>
<?php /**PATH C:\DEE-web\DigitalNeww (4)\DigitalNeww\digitalnew\resources\views/partials/head.blade.php ENDPATH**/ ?>