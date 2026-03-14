<?php
/**
 * Title: Service Card Grid
 * Slug: oryx-ai/service-card
 * Categories: oryx-ai
 * Description: A grid of 5 AI service cards with icons, titles, and descriptions.
 */
?>

<!-- wp:html -->
<section class="oryx-section oryx-services" id="services">
  <div class="oryx-container">
    <h6 class="oryx-section__subtitle" style="margin-bottom:8px;color:var(--oryx-violet-light);" data-lang-content="en">OUR SERVICES</h6>
    <h6 class="oryx-section__subtitle" style="margin-bottom:8px;color:var(--oryx-violet-light);" data-lang-content="ar" style="display:none">خدماتنا</h6>
    <h2 class="oryx-section__title" data-lang-content="en">What We Build</h2>
    <h2 class="oryx-section__title" data-lang-content="ar" style="display:none">ماذا نبني</h2>
    <p class="oryx-section__subtitle" data-lang-content="en">End-to-end AI solutions designed to transform your business operations</p>
    <p class="oryx-section__subtitle" data-lang-content="ar" style="display:none">حلول ذكاء اصطناعي متكاملة مصممة لتحويل عمليات أعمالك</p>

    <div class="oryx-services__grid">

      <!-- Card 1: AI Agents -->
      <div class="oryx-service-card">
        <div class="oryx-service-card__icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="12" rx="2"/><circle cx="9" cy="10" r="1.5"/><circle cx="15" cy="10" r="1.5"/><path d="M8 18h8"/><path d="M12 16v2"/></svg>
        </div>
        <h3 class="oryx-service-card__title" data-lang-content="en">AI Agents & Automation</h3>
        <h3 class="oryx-service-card__title" data-lang-content="ar" style="display:none">وكلاء الذكاء الاصطناعي والأتمتة</h3>
        <p class="oryx-service-card__desc" data-lang-content="en">Intelligent agents that handle tasks autonomously — from customer support to data processing — 24/7.</p>
        <p class="oryx-service-card__desc" data-lang-content="ar" style="display:none">وكلاء أذكياء يتعاملون مع المهام بشكل مستقل — من دعم العملاء إلى معالجة البيانات — على مدار الساعة.</p>
        <a href="#" class="oryx-service-card__link" data-lang-content="en">Learn More →</a>
        <a href="#" class="oryx-service-card__link" data-lang-content="ar" style="display:none">اعرف المزيد ←</a>
      </div>

      <!-- Card 2: AI Chatbots -->
      <div class="oryx-service-card">
        <div class="oryx-service-card__icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><circle cx="9" cy="10" r="1"/><circle cx="15" cy="10" r="1"/><path d="M9 14s1.5 2 3 2 3-2 3-2"/></svg>
        </div>
        <h3 class="oryx-service-card__title" data-lang-content="en">AI Chatbots</h3>
        <h3 class="oryx-service-card__title" data-lang-content="ar" style="display:none">روبوتات المحادثة الذكية</h3>
        <p class="oryx-service-card__desc" data-lang-content="en">Conversational AI bots that engage visitors, qualify leads, and resolve inquiries with human-like precision.</p>
        <p class="oryx-service-card__desc" data-lang-content="ar" style="display:none">روبوتات محادثة ذكية تتفاعل مع الزوار وتؤهل العملاء وتحل الاستفسارات بدقة بشرية.</p>
        <a href="#" class="oryx-service-card__link" data-lang-content="en">Learn More →</a>
        <a href="#" class="oryx-service-card__link" data-lang-content="ar" style="display:none">اعرف المزيد ←</a>
      </div>

      <!-- Card 3: AI Workflow -->
      <div class="oryx-service-card">
        <div class="oryx-service-card__icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="6" cy="6" r="3"/><circle cx="18" cy="6" r="3"/><circle cx="12" cy="18" r="3"/><line x1="8.5" y1="7.5" x2="10.5" y2="16"/><line x1="15.5" y1="7.5" x2="13.5" y2="16"/></svg>
        </div>
        <h3 class="oryx-service-card__title" data-lang-content="en">AI Workflow (n8n / Make)</h3>
        <h3 class="oryx-service-card__title" data-lang-content="ar" style="display:none">أتمتة سير العمل (n8n / Make)</h3>
        <p class="oryx-service-card__desc" data-lang-content="en">Custom workflow automation using n8n and Make — connect 500+ apps and eliminate repetitive manual work.</p>
        <p class="oryx-service-card__desc" data-lang-content="ar" style="display:none">أتمتة سير العمل المخصصة باستخدام n8n و Make — اربط أكثر من 500 تطبيق وتخلص من العمل اليدوي المتكرر.</p>
        <a href="#" class="oryx-service-card__link" data-lang-content="en">Learn More →</a>
        <a href="#" class="oryx-service-card__link" data-lang-content="ar" style="display:none">اعرف المزيد ←</a>
      </div>

      <!-- Card 4: Custom GPT -->
      <div class="oryx-service-card">
        <div class="oryx-service-card__icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2a7 7 0 0 1 7 7c0 2.5-1.5 4.5-3 6v2H8v-2c-1.5-1.5-3-3.5-3-6a7 7 0 0 1 7-7z"/><line x1="9" y1="19" x2="15" y2="19"/><line x1="10" y1="22" x2="14" y2="22"/></svg>
        </div>
        <h3 class="oryx-service-card__title" data-lang-content="en">Custom GPT & LLM Solutions</h3>
        <h3 class="oryx-service-card__title" data-lang-content="ar" style="display:none">حلول GPT و LLM المخصصة</h3>
        <p class="oryx-service-card__desc" data-lang-content="en">Fine-tuned language models built for your domain — trained on your data, aligned with your brand voice.</p>
        <p class="oryx-service-card__desc" data-lang-content="ar" style="display:none">نماذج لغوية مخصصة لمجالك — مدربة على بياناتك ومتوافقة مع صوت علامتك التجارية.</p>
        <a href="#" class="oryx-service-card__link" data-lang-content="en">Learn More →</a>
        <a href="#" class="oryx-service-card__link" data-lang-content="ar" style="display:none">اعرف المزيد ←</a>
      </div>

      <!-- Card 5: Voice AI -->
      <div class="oryx-service-card">
        <div class="oryx-service-card__icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 1v22M8 5v14M4 9v6M16 5v14M20 9v6"/></svg>
        </div>
        <h3 class="oryx-service-card__title" data-lang-content="en">Voice AI</h3>
        <h3 class="oryx-service-card__title" data-lang-content="ar" style="display:none">الصوت الذكي</h3>
        <p class="oryx-service-card__desc" data-lang-content="en">Voice assistants and speech-to-text solutions for call centers, IVR systems, and conversational interfaces.</p>
        <p class="oryx-service-card__desc" data-lang-content="ar" style="display:none">مساعدين صوتيين وحلول تحويل الصوت إلى نص لمراكز الاتصال وأنظمة الرد الآلي والواجهات الحوارية.</p>
        <a href="#" class="oryx-service-card__link" data-lang-content="en">Learn More →</a>
        <a href="#" class="oryx-service-card__link" data-lang-content="ar" style="display:none">اعرف المزيد ←</a>
      </div>

    </div>
  </div>
</section>
<!-- /wp:html -->
