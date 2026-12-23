<?php
/* =========================================================
   /cn/weddings/venues/_venue-modal.php

   Modal formulir咨询. Di-include dari _venue-template.php,
   tepat sebelum footer.

   Variabel opsional:
   $venue['place_cn'], $venue['name_cn'] — dikirim ke EmailJS
   sebagai parameter 'venue' supaya tim tahu venue mana yang
   ditanyakan. Tambahkan {{venue}} ke template EmailJS agar
   nilainya muncul di email masuk.
   ========================================================= */

$modal_venue = trim(($venue['place_cn'] ?? '') . ' ' . ($venue['name_cn'] ?? ''));
?>

<div class="pala-mod" data-mod hidden>
   <div class="pala-mod__box" role="dialog" aria-modal="true"
      aria-labelledby="pala-mod-title" data-mod-box>

      <button class="pala-mod__close" type="button" data-mod-close aria-label="关闭">×</button>

      <!-- ==================== FORMULIR ==================== -->
      <div class="pala-mod__form-wrap" data-mod-form-wrap>

         <div class="pala-mod__top">
            <p class="pala-mod__eyebrow eyebrow">活动咨询</p>
            <h2 class="pala-mod__title" id="pala-mod-title">规划您的专属活动</h2>
            <p class="pala-mod__desc">请填写下方表单，我们的团队将尽快与您联系。</p>
         </div>

         <form class="pala-mod__form" id="palaInquiryForm" novalidate>

            <input type="hidden" id="pala-venue" value="<?php echo $modal_venue; ?>">

            <div class="pala-mod__group">
               <label for="pala-event">活动类型</label>
               <select id="pala-event" required>
                  <option value="" selected hidden>请选择活动类型</option>
                  <option value="婚礼">婚礼</option>
                  <option value="静修">静修</option>
                  <option value="企业活动">企业活动</option>
                  <option value="家庭聚会">家庭聚会</option>
                  <option value="其他活动">其他活动</option>
               </select>
            </div>

            <div class="pala-mod__group">
               <label for="pala-name">姓名</label>
               <input type="text" id="pala-name" placeholder="您的姓名"
                  minlength="2" maxlength="60" autocomplete="name" required>
            </div>

            <div class="pala-mod__group">
               <label for="pala-phone">联系电话</label>
               <input type="tel" id="pala-phone" placeholder="+86"
                  inputmode="tel" autocomplete="tel" required>
            </div>

            <div class="pala-mod__group">
               <label for="pala-email">电子邮箱</label>
               <input type="email" id="pala-email" placeholder="your@email.com"
                  autocomplete="email" required>
            </div>

            <div class="pala-mod__group">
               <label for="pala-date">希望日期</label>
               <input type="date" id="pala-date" required>
            </div>

            <div class="pala-mod__group">
               <label for="pala-guest">预计人数</label>
               <!-- min diturunkan ke 2: Riverside menerima upacara untuk dua orang,
                    min=10 versi Inggris akan menolak pengajuan yang sah -->
               <input type="number" id="pala-guest" placeholder="60" min="2" max="500" required>
            </div>

            <div class="pala-mod__group">
               <label for="pala-notes">补充说明</label>
               <textarea id="pala-notes" placeholder="请简单描述您的活动设想…"
                  minlength="5" maxlength="1000" required></textarea>
            </div>

            <button type="submit" class="pala-mod__submit" data-mod-submit>
               <span data-mod-btn-text>提交咨询</span>
               <span data-mod-btn-load hidden>提交中…</span>
            </button>

            <p class="pala-mod__fallback">
               也可直接邮件联系：
               <a href="mailto:enquiry@thepalaubudresort.com">enquiry@thepalaubudresort.com</a>
            </p>

         </form>
      </div>

      <!-- ==================== BERHASIL ==================== -->
      <div class="pala-mod__done" data-mod-done hidden>
         <div class="pala-mod__done-icon" aria-hidden="true">✓</div>
         <p class="pala-mod__eyebrow eyebrow">咨询已收到</p>
         <h3 class="pala-mod__title">感谢您</h3>
         <p class="pala-mod__done-desc">
            您的咨询已成功提交，我们的团队将尽快与您联系。
         </p>
         <button type="button" class="pala-mod__submit pala-mod__done-btn" data-mod-close>好的</button>
      </div>

   </div>
</div>

<!-- EmailJS — sebaiknya di-self-host di /cn/assets/js/ agar tidak
     bergantung pada CDN luar yang lambat diakses dari Tiongkok. -->
<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
<script>
   emailjs.init("Ksmr9A44NrYwj5KXG");
</script>