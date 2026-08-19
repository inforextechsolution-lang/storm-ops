<?php if(auth()->guard()->check()): ?>
    <?php if(\App\Support\DemoMode::isDemoUser(auth()->user())): ?>
        <div style="position:sticky;top:0;z-index:70;background:linear-gradient(90deg,#2b78c5,#35c4c2);color:#04121f;font-weight:600;font-size:.82rem;text-align:center;padding:8px 14px;letter-spacing:.01em">
            🧪 <strong>DEMO MODE — Sample Data</strong> · everything here is fictional &amp; read-only
            <a href="https://rextechsolution.com/auto-hail-pdr/#demo-request" target="_blank" rel="noopener" style="color:#04121f;text-decoration:underline;font-weight:700;margin-left:8px">Request a Personalized Demo →</a>
        </div>
    <?php endif; ?>
<?php endif; ?>
<?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/partials/demo-ribbon.blade.php ENDPATH**/ ?>