<?php
/**
 * Title: Hero Slide
 * Slug: oryx-ai/hero-slide
 * Categories: oryx-ai
 * Description: Full-screen hero section with animated slider, particle background, and bilingual CTAs.
 */
?>

<!-- wp:html -->
<section class="oryx-hero" id="hero">
  <div class="oryx-hero__bg">
    <div class="oryx-hero__grid"></div>
    <div class="oryx-hero__particles">
      <div class="oryx-hero__particle"></div>
      <div class="oryx-hero__particle"></div>
      <div class="oryx-hero__particle"></div>
      <div class="oryx-hero__particle"></div>
      <div class="oryx-hero__particle"></div>
      <div class="oryx-hero__particle"></div>
      <div class="oryx-hero__particle"></div>
      <div class="oryx-hero__particle"></div>
    </div>
    <div class="oryx-hero__glow"></div>
  </div>

  <div class="oryx-hero__slider oryx-container">
    <!-- Slide 1 -->
    <div class="oryx-hero__slide oryx-hero__slide--active">
      <h1 class="oryx-hero__heading" data-lang-content="en">
        <span>AI Agents</span> that work while you sleep
      </h1>
      <h1 class="oryx-hero__heading" data-lang-content="ar" style="display:none">
        <span>وكلاء ذكاء اصطناعي</span> يعملون بينما تنام
      </h1>
      <p class="oryx-hero__subtext" data-lang-content="en">Deploy intelligent agents that handle customer inquiries, process data, and automate workflows around the clock.</p>
      <p class="oryx-hero__subtext" data-lang-content="ar" style="display:none">انشر وكلاء أذكياء يتعاملون مع استفسارات العملاء ومعالجة البيانات وأتمتة سير العمل على مدار الساعة.</p>
      <div class="oryx-hero__ctas">
        <a href="#contact" class="oryx-hero__btn oryx-hero__btn--primary" data-lang-content="en">Get a Free Demo</a>
        <a href="#contact" class="oryx-hero__btn oryx-hero__btn--primary" data-lang-content="ar" style="display:none">احصل على عرض مجاني</a>
        <a href="#portfolio" class="oryx-hero__btn oryx-hero__btn--secondary" data-lang-content="en">See Our Work</a>
        <a href="#portfolio" class="oryx-hero__btn oryx-hero__btn--secondary" data-lang-content="ar" style="display:none">شاهد أعمالنا</a>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="oryx-hero__slide">
      <h1 class="oryx-hero__heading" data-lang-content="en">
        Automate your workflows with <span>n8n & Make</span>
      </h1>
      <h1 class="oryx-hero__heading" data-lang-content="ar" style="display:none">
        أتمتة سير العمل بـ <span>n8n و Make</span>
      </h1>
      <p class="oryx-hero__subtext" data-lang-content="en">Connect your tools, eliminate manual tasks, and build powerful automation pipelines that scale with your business.</p>
      <p class="oryx-hero__subtext" data-lang-content="ar" style="display:none">اربط أدواتك، وتخلص من المهام اليدوية، وابنِ خطوط أتمتة قوية تتوسع مع أعمالك.</p>
      <div class="oryx-hero__ctas">
        <a href="#contact" class="oryx-hero__btn oryx-hero__btn--primary" data-lang-content="en">Start Automating</a>
        <a href="#contact" class="oryx-hero__btn oryx-hero__btn--primary" data-lang-content="ar" style="display:none">ابدأ الأتمتة</a>
        <a href="#services" class="oryx-hero__btn oryx-hero__btn--secondary" data-lang-content="en">Learn More</a>
        <a href="#services" class="oryx-hero__btn oryx-hero__btn--secondary" data-lang-content="ar" style="display:none">اعرف المزيد</a>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="oryx-hero__slide">
      <h1 class="oryx-hero__heading" data-lang-content="en">
        Custom <span>GPT & Voice AI</span> for your business
      </h1>
      <h1 class="oryx-hero__heading" data-lang-content="ar" style="display:none">
        <span>GPT مخصص وصوت AI</span> لعملك
      </h1>
      <p class="oryx-hero__subtext" data-lang-content="en">Build custom language models and voice assistants tailored to your industry, brand, and customer needs.</p>
      <p class="oryx-hero__subtext" data-lang-content="ar" style="display:none">ابنِ نماذج لغوية مخصصة ومساعدين صوتيين مصممين لصناعتك وعلامتك التجارية واحتياجات عملائك.</p>
      <div class="oryx-hero__ctas">
        <a href="#contact" class="oryx-hero__btn oryx-hero__btn--primary" data-lang-content="en">Book a Free Call</a>
        <a href="#contact" class="oryx-hero__btn oryx-hero__btn--primary" data-lang-content="ar" style="display:none">احجز مكالمة مجانية</a>
        <a href="#pricing" class="oryx-hero__btn oryx-hero__btn--secondary" data-lang-content="en">View Pricing</a>
        <a href="#pricing" class="oryx-hero__btn oryx-hero__btn--secondary" data-lang-content="ar" style="display:none">شاهد الأسعار</a>
      </div>
    </div>

    <!-- Dots -->
    <div class="oryx-hero__dots">
      <button class="oryx-hero__dot oryx-hero__dot--active" aria-label="Slide 1"></button>
      <button class="oryx-hero__dot" aria-label="Slide 2"></button>
      <button class="oryx-hero__dot" aria-label="Slide 3"></button>
    </div>
  </div>
</section>
<!-- /wp:html -->
