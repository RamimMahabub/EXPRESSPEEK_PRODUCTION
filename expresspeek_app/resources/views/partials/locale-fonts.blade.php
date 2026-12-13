<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>window.APP_LOCALE = @json(app()->getLocale());</script>
@if(app()->getLocale() === 'bn')
<style>
    html[lang="bn"] body,
    html[lang="bn"] button,
    html[lang="bn"] input,
    html[lang="bn"] select,
    html[lang="bn"] textarea,
    html[lang="bn"] * {
        font-family: 'Hind Siliguri', 'Inter', 'Manrope', sans-serif;
    }
</style>
@endif
