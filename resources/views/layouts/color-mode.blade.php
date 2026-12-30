{{-- First thing inside <body>: sets the colour mode before the first paint. assets/js/plugins/setting.js reads the same key later. --}}
<script>
  (function () {
    var mode = null, mini = null;
    try { mode = localStorage.getItem('color-mode'); mini = localStorage.getItem('wayvio.railMini'); } catch (e) {}
    if (mode === 'dark' || (mode !== 'light' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.body.classList.add('dark');
    }
    if (mini === '1' && document.body.classList.contains('wv-shell')) {
      document.body.classList.add('wv-rail-mini');
    }
  })();
</script>
