<?php if(Yii::$app->request->getPathInfo() === ''): ?>
<div class="home-loading" hidden aria-hidden="true">
    <div class="home-loading-indicator">
        <img class="home-loading-logo" src="/images/static/logo.webp" width="180" height="180" alt="" fetchpriority="high">
    </div>
</div>
<?php endif; ?>
