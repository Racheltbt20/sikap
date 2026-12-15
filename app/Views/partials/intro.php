<?php
// app/Views/partials/intro.php
// Layar pembuka, tampil sekali per sesi. Dipasang tepat setelah <body>.
?>
<script>try{if(sessionStorage.getItem('intro'))document.documentElement.classList.add('tanpa-intro')}catch(e){}</script>
<div class="intro" id="intro" aria-hidden="true">
  <div class="intro__logo"><img src="/assets/img/logo.png" alt=""></div>
  <p class="intro__nama">SIKAP</p>
  <p class="intro__ket">Sistem Informasi Kedisiplinan<br>dan Poin Siswa</p>
</div>
<script src="/assets/js/intro.js?v=1"></script>