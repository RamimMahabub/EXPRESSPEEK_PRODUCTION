<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="ep-public">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    
    <title><?php echo $__env->yieldContent('seo_title', 'ExpressPeek | International Courier & Cargo from Bangladesh to 220+ Countries'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('seo_description', 'Ship parcels, documents, and cargo from Bangladesh to the USA, UK, Canada & 220+ countries. Trusted courier service for Bangladeshi expats and businesses. Get an instant quote.'); ?>">
    <meta name="robots" content="<?php echo $__env->yieldContent('robots', 'index, follow'); ?>">
    <link rel="canonical" href="<?php echo $__env->yieldContent('canonical', url()->current()); ?>">

    
    <meta property="og:type" content="<?php echo $__env->yieldContent('og_type', 'website'); ?>">
    <meta property="og:title" content="<?php echo $__env->yieldContent('seo_title', 'ExpressPeek | International Courier & Cargo from Bangladesh to 220+ Countries'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('seo_description', 'Ship parcels, documents, and cargo from Bangladesh to the USA, UK, Canada & 220+ countries. Trusted courier service for Bangladeshi expats and businesses.'); ?>">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta property="og:site_name" content="ExpressPeek">
    <meta property="og:locale" content="<?php echo e(app()->getLocale() === 'bn' ? 'bn_BD' : 'en_US'); ?>">
    <meta property="og:image" content="<?php echo $__env->yieldContent('og_image', asset('images/express-peek-logo.webp')); ?>">

    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $__env->yieldContent('seo_title', 'ExpressPeek | International Courier & Cargo from Bangladesh to 220+ Countries'); ?>">
    <meta name="twitter:description" content="<?php echo $__env->yieldContent('seo_description', 'Ship parcels, documents, and cargo from Bangladesh to the USA, UK, Canada & 220+ countries.'); ?>">

    
    <meta name="geo.region" content="BD">
    <meta name="geo.placename" content="Dhaka">
    <meta name="geo.position" content="23.7276;90.4178">
    <meta name="ICBM" content="23.7276, 90.4178">

    
    <?php if (! empty(trim($__env->yieldContent('hreflang')))): ?>
        <?php echo $__env->yieldContent('hreflang'); ?>
    <?php else: ?>
        <link rel="alternate" hreflang="en" href="<?php echo e(url()->current()); ?>">
        <link rel="alternate" hreflang="x-default" href="<?php echo e(url()->current()); ?>">
    <?php endif; ?>

    <?php echo $__env->yieldPushContent('seo'); ?>

    <?php echo $__env->make('partials.favicon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <?php echo $__env->yieldPushContent('head'); ?>
    <?php echo $__env->make('partials.locale-fonts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('partials.meta-pixel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="bg-white text-[#0B1A3B] antialiased selection:bg-[#1652C5]/15 selection:text-[#0B1A3B]">


<?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<main>
    <?php echo $__env->yieldContent('content'); ?>
</main>


<?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php echo $__env->yieldPushContent('scripts'); ?>
<?php echo $__env->make('components.quote-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<?php echo $__env->make('partials.schema', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->yieldPushContent('schema'); ?>
</body>
</html>
<?php /**PATH D:\projects\expresspeek_app\expresspeek_app\resources\views/layouts/customer.blade.php ENDPATH**/ ?>