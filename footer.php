<?php /* ============================================================
   THE PALA UBUD — FOOTER COMPONENT (versi Mandarin)
   Dipanggil dari halaman:  <?php require TPR_ROOT . '/footer.php'; ?>

   Blok QR dan ikon media sosial DIHAPUS — WeChat, Weibo,
   Xiaohongshu, dan Douyin belum ada akunnya. Ikon yang mengarah
   ke "#" lebih merusak kesan daripada tidak ada ikon sama sekali.
   ============================================================ */
if (!defined('TPR_BASE')) { require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php'; }
?>
<style>
/* ===== TPR FOOTER (scoped .tpr-ftr) ===== */
.tpr-ftr, .tpr-ftr * { box-sizing: border-box; margin: 0; padding: 0; }

.tpr-ftr {
  background: #f1eee4;
  color: #043323;
  font-family: var(--tpr-sans);
  padding: 88px 0 44px;
}

.tpr-ftr-inner { max-width: 1320px; margin: 0 auto; padding: 0 32px; }

.tpr-ftr-top {
  --top-width: 1020px;
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 0 32px;
  align-items: start;
  max-width: var(--top-width); margin: 0 auto;
  padding-bottom: 58px;
}

.tpr-ftr-logo { display: flex; justify-content: center; align-items: center; }
.tpr-ftr-logo img { height: 64px; width: auto; display: block; }

.tpr-ftr-col { text-align: center; }

.tpr-ftr-col h4 {
  font-family: var(--tpr-serif);
  font-size: 26px; font-weight: 400; color: #043323;
  letter-spacing: .5px; line-height: 1.2;
  margin-bottom: 18px;
}

.tpr-ftr-col ul { list-style: none; }
.tpr-ftr-col ul li { margin-bottom: 12px; }

.tpr-ftr-col ul a {
  font-family: var(--tpr-sans);
  font-size: 15px; 
  line-height: 1.4;
  letter-spacing: 0.05em;
  color: #043323; text-decoration: none; opacity: .88;
  transition: color .2s, opacity .2s;
}
.tpr-ftr-col ul a:hover { color: #b08d4f; opacity: 1; }

.tpr-ftr-contact p {
  font-family: var(--tpr-sans);
  font-size: 15px; 
  line-height: 1.4; 
  letter-spacing: 0.05em;
  color: #043323;
  opacity: .88; margin-bottom: 16px;
}
.tpr-ftr-contact a { color: #043323; text-decoration: none; transition: color .2s; }
.tpr-ftr-contact a:hover { color: #b08d4f; }

.tpr-ftr-divider { height: 1px; background: rgba(4,51,35,.14); margin-bottom: 40px; }

.tpr-ftr-legal {
  display: flex; justify-content: center; gap: 36px;
  margin-bottom: 20px; flex-wrap: wrap;
}
.tpr-ftr-legal a {
  font-size: 14px; color: rgba(4,51,35,.6);
  text-decoration: none; transition: color .2s;
}
.tpr-ftr-legal a:hover { color: #b08d4f; }

.tpr-ftr-copy { text-align: center; font-size: 14px; color: rgba(4,51,35,.5); }
.tpr-ftr-before .pala-hura__content,
.tpr-ftr-before-content {
	display: flex;
	flex-direction: column;
	justify-content: center;
	align-items: center;
}

.tpr-ftr-button {
	padding: 10px 24px;
}

.tpr-ftr-before::before {
	background: #f4e6ccd9;
	content: "";
	position: absolute;
    height: 100%;
    width: 100%;
}

.tpr-ftr-before-content, 
.tpr-ftr-before-content .pala-hura__text, 
.tpr-ftr-before-content .pala-hura__divider{
	color: #043323;
}

.tpr-ftr-before-content .pala-hura__divider{
	background: #043323;
}

.tpr-ftr-socmed {
	display: flex;
	justify-content: center;
	gap: 20px;
	margin-bottom: 20px;
  color: rgba(4, 51, 35, .6);
}
.tpr-ftr-socmed a{
	text-decoration: none;
}
.tpr-ftr-socmed svg{
	height: 23px;
	width: 23px;
}

.tpr-ftr-socmed-icons{
  display: flex;
  gap: 10px;
}


@media (max-width: 1100px) { .tpr-ftr-top { --top-width: 100%; gap: 0 24px; } }

@media (max-width: 900px) {
  .tpr-ftr { padding-top: 64px; }
  .tpr-ftr-top { grid-template-columns: 1fr 1fr; gap: 40px 24px; padding-bottom: 44px; }
  .tpr-ftr-logo { grid-column: 1 / -1; margin-bottom: 8px; }
  .tpr-ftr-divider { margin-bottom: 30px; }
}

@media (max-width: 560px) {
  .tpr-ftr { padding-top: 56px; }
  .tpr-ftr-top { grid-template-columns: 1fr; gap: 34px; }
  .tpr-ftr-legal { gap: 24px; }
}
</style>

  <div class="tpr-ftr-before">
  <!-- Ganti dengan foto Hura, WebP, lebar 2000px, target < 250 KB -->
    <img class="pala-hura__bg" src="<?php echo TPR_BASE; ?>/assets/home/images/footer-welcome.webp" alt="Welcome to The Pala" aria-hidden="true">

    <div class="pala-hura__content">
      <div class="tpr-ftr-before-content">

        <h2 class="section-title" id="pala-hura-title">
          开启您的旅程
        </h2>
        <div class="pala-hura__divider"></div>
        <p class="pala-hura__text">
          静谧有声，自在疗愈，此心安处，即是归家。
        </p>
        <a href="<?php echo TPR_BOOK_URL; ?>" class="tpr-ftr-button pala-vp-btn pala-vp-btn--solid new-button">咨询预订</a>      
      </div>
    </div>
  </div>
<footer class="tpr-ftr">
  <div class="tpr-ftr-inner">

    <div class="tpr-ftr-top">

      <div class="tpr-ftr-logo">
        <a href="<?php echo tpr_url(); ?>">
          <img src="<?php echo tpr_file('assets/website-logo.png'); ?>" alt="The Pala Ubud">
        </a>
      </div>

      <div class="tpr-ftr-col">
        <h4>别墅</h4>
        <ul>
          <li><a href="<?php echo tpr_url('villas/catur'); ?>">Catur 别墅</a></li>
          <li><a href="<?php echo tpr_url('villas/batur'); ?>">Batur 别墅</a></li>
          <li><a href="<?php echo tpr_url('villas/seraya-a'); ?>">Seraya 别墅</a></li>
          <!-- <li><a href="<?php echo tpr_url('villas/seraya-b'); ?>">Seraya 别墅</a></li> -->
          <li><a href="<?php echo tpr_url('villas/sanghyang'); ?>">Sanghyang 别墅</a></li>
          <li><a href="<?php echo tpr_url('villas/agung'); ?>">Agung 别墅</a></li>
        </ul>
      </div>

      <div class="tpr-ftr-col">
        <h4>网站导航</h4>
        <ul>
          <li><a href="<?php echo tpr_url('villas'); ?>">别墅</a></li>
          <li><a href="<?php echo tpr_url('the-resort'); ?>">度假酒店</a></li>
          <li><a href="<?php echo tpr_url('wedding-events'); ?>">婚礼与活动</a></li>
          <li><a href="<?php echo tpr_url('hura-restaurant'); ?>">Hura 餐厅</a></li>
          <li><a href="<?php echo tpr_url('experiences'); ?>">体验</a></li>
          <li><a href="<?php echo tpr_url('contact'); ?>">联系我们</a></li>
        </ul>
      </div>

      <div class="tpr-ftr-col tpr-ftr-contact">
        <h4>联系方式</h4>
        <p><a ref="https://uri.amap.com/marker?position=115.3016055,-8.509576&name=帕拉乌布度假村"
             target="_blank" rel="noopener">Jl. Kelusu, Pejeng Kelod, Bali 80552</a></p>
        <p><a href="tel:+628113888565" target="_blank" rel="noopener">+62 811-3888-565</a></p>
        <p><a href="<?php echo TPR_BOOK_URL; ?>" target="_blank" rel="noopener">enquiry@thepalaubudresort.com</a></p>
      </div>

    </div>

    <div class="tpr-ftr-divider"></div>
    <div class="tpr-ftr-socmed">
      <p>关注我们</p>
      <div class="tpr-ftr-socmed-icons">
        <a href="https://www.facebook.com/people/The-Pala-Ubud/61550837793889/" target="_blank" rel="noopener">
          <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none"><path d="M20.5 10.5004C20.5 4.97754 16.0229 0.500389 10.5 0.500389C4.97715 0.500389 0.5 4.97754 0.5 10.5004C0.5 15.4917 4.15686 19.6287 8.9375 20.3789V13.391H6.39844V10.5004H8.9375V8.29726C8.9375 5.79101 10.4304 4.40664 12.7146 4.40664C13.8087 4.40664 14.9531 4.60195 14.9531 4.60195V7.06289H13.6921C12.4499 7.06289 12.0625 7.83373 12.0625 8.62455V10.5004H14.8359L14.3926 13.391H12.0625V20.3789C16.8431 19.6287 20.5 15.4917 20.5 10.5004Z" stroke="black" stroke-linejoin="round"></path></svg>
        </a>
        <a href="https://www.instagram.com/thepalaubud/" target="_blank" rel="noopener">
          <svg aria-hidden="true" class="e-font-icon-svg e-fab-instagram" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"></path></svg>
        </a>
        <a href="https://www.youtube.com/@ThePalaUbud" target="_blank" rel="noopener">
          <svg xmlns="http://www.w3.org/2000/svg" width="23" height="17" viewBox="0 0 23 17" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M20.0949 0.959993C21.0421 1.21353 21.7865 1.95785 22.04 2.90501C22.4982 4.62001 22.5 8.20036 22.5 8.20036C22.5 8.20036 22.5 11.7807 22.04 13.4957C21.7865 14.4429 21.0421 15.1872 20.0949 15.4407C18.38 15.9007 11.5 15.9007 11.5 15.9007C11.5 15.9007 4.62001 15.9007 2.905 15.4407C1.95785 15.1872 1.21353 14.4429 0.959993 13.4957C0.5 11.7807 0.5 8.20036 0.5 8.20036C0.5 8.20036 0.5 4.62001 0.959993 2.90501C1.21353 1.95785 1.95785 1.21353 2.905 0.959993C4.62001 0.5 11.5 0.5 11.5 0.5C11.5 0.5 18.38 0.5 20.0949 0.959993ZM15.0134 8.20067L9.29788 11.5003V4.90101L15.0134 8.20067Z" stroke="black" stroke-linejoin="round"></path></svg>
        </a>
        <a href="https://www.tiktok.com/@the.pala.ubud" target="_blank" rel="noopener">
          <svg aria-hidden="true" class="e-font-icon-svg e-fab-tiktok" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"></path></svg>
        </a>
      </div>
    </div>

    <div class="tpr-ftr-legal">
      <a href="https://thepala.id/term-conditions-and-privacy-policy/#terms-conditions">条款与条件</a>
      <a href="https://thepala.id/term-conditions-and-privacy-policy/#privacy-policy">隐私政策</a>
    </div>

    <div class="tpr-ftr-copy">
      © <?php echo date('Y'); ?> The Pala Ubud Resort 版权所有
    </div>

  </div>
  
</footer>