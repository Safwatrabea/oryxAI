<?php
/**
 * Title: Contact Form
 * Slug: oryx-ai/contact-form
 * Description: 2-col contact section — styled form (left) + contact details card (right). Vanilla JS validation + success state.
 * Categories: oryx-ai
 * Keywords: contact, form, email, enquiry
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-section oryx-contact-form-section" id="contact-form" aria-labelledby="contact-form-heading">
  <div class="oryx-container">
    <div class="oryx-contact-form-grid">

      <!-- Left: Form -->
      <div class="oryx-contact-form-wrap">
        <h2 id="contact-form-heading" class="oryx-contact-form-wrap__title"><?php esc_html_e( 'Send Us a Message', 'oryx-ai' ); ?></h2>

        <form class="oryx-contact-form" id="oryx-contact-form" novalidate aria-label="<?php esc_attr_e( 'Contact form', 'oryx-ai' ); ?>">

          <div class="oryx-contact-form__row">
            <div class="oryx-contact-form__group">
              <label for="cf-name"
                data-ar-label="<?php esc_attr_e( 'الاسم الكامل', 'oryx-ai' ); ?>"><?php esc_html_e( 'Full Name', 'oryx-ai' ); ?> <span aria-hidden="true">*</span></label>
              <input type="text" id="cf-name" name="name" required autocomplete="name"
                placeholder="<?php esc_attr_e( 'e.g. Ahmed Al-Rashidi', 'oryx-ai' ); ?>"
                data-ar-placeholder="<?php esc_attr_e( 'مثال: أحمد الراشدي', 'oryx-ai' ); ?>">
              <span class="oryx-contact-form__error" role="alert"></span>
            </div>
            <div class="oryx-contact-form__group">
              <label for="cf-email"
                data-ar-label="<?php esc_attr_e( 'البريد الإلكتروني', 'oryx-ai' ); ?>"><?php esc_html_e( 'Email Address', 'oryx-ai' ); ?> <span aria-hidden="true">*</span></label>
              <input type="email" id="cf-email" name="email" required autocomplete="email"
                placeholder="<?php esc_attr_e( 'you@company.com', 'oryx-ai' ); ?>"
                data-ar-placeholder="<?php esc_attr_e( 'بريدك@شركتك.com', 'oryx-ai' ); ?>">
              <span class="oryx-contact-form__error" role="alert"></span>
            </div>
          </div>

          <div class="oryx-contact-form__row">
            <div class="oryx-contact-form__group">
              <label for="cf-company"
                data-ar-label="<?php esc_attr_e( 'اسم الشركة', 'oryx-ai' ); ?>"><?php esc_html_e( 'Company Name', 'oryx-ai' ); ?></label>
              <input type="text" id="cf-company" name="company" autocomplete="organization"
                placeholder="<?php esc_attr_e( 'Your company', 'oryx-ai' ); ?>"
                data-ar-placeholder="<?php esc_attr_e( 'اسم شركتك', 'oryx-ai' ); ?>">
            </div>
            <div class="oryx-contact-form__group">
              <label for="cf-phone"
                data-ar-label="<?php esc_attr_e( 'الجوال / واتساب', 'oryx-ai' ); ?>"><?php esc_html_e( 'Phone / WhatsApp', 'oryx-ai' ); ?></label>
              <input type="tel" id="cf-phone" name="phone" autocomplete="tel"
                placeholder="<?php esc_attr_e( '+966 5X XXX XXXX', 'oryx-ai' ); ?>"
                data-ar-placeholder="<?php esc_attr_e( '966+5X XXX XXXX', 'oryx-ai' ); ?>">
            </div>
          </div>

          <div class="oryx-contact-form__row">
            <div class="oryx-contact-form__group">
              <label for="cf-service"
                data-ar-label="<?php esc_attr_e( 'الخدمة المطلوبة', 'oryx-ai' ); ?>"><?php esc_html_e( 'Service Interested In', 'oryx-ai' ); ?></label>
              <select id="cf-service" name="service">
                <option value=""><?php esc_html_e( '— Select a service —', 'oryx-ai' ); ?></option>
                <option value="agents"><?php esc_html_e( 'AI Agents', 'oryx-ai' ); ?></option>
                <option value="chatbot"><?php esc_html_e( 'AI Chatbot', 'oryx-ai' ); ?></option>
                <option value="workflow"><?php esc_html_e( 'Workflow Automation', 'oryx-ai' ); ?></option>
                <option value="gpt"><?php esc_html_e( 'Custom GPT', 'oryx-ai' ); ?></option>
                <option value="voice"><?php esc_html_e( 'Voice AI', 'oryx-ai' ); ?></option>
                <option value="full-stack"><?php esc_html_e( 'Full AI Stack', 'oryx-ai' ); ?></option>
                <option value="unsure"><?php esc_html_e( 'Not Sure Yet', 'oryx-ai' ); ?></option>
              </select>
            </div>
            <div class="oryx-contact-form__group">
              <label for="cf-plan"
                data-ar-label="<?php esc_attr_e( 'الخطة', 'oryx-ai' ); ?>"><?php esc_html_e( 'Plan', 'oryx-ai' ); ?></label>
              <select id="cf-plan" name="plan">
                <option value=""><?php esc_html_e( '— Select a plan —', 'oryx-ai' ); ?></option>
                <option value="starter"><?php esc_html_e( 'Starter', 'oryx-ai' ); ?></option>
                <option value="pro"><?php esc_html_e( 'Pro', 'oryx-ai' ); ?></option>
                <option value="enterprise"><?php esc_html_e( 'Enterprise', 'oryx-ai' ); ?></option>
                <option value="custom"><?php esc_html_e( 'Custom / Not Sure', 'oryx-ai' ); ?></option>
              </select>
            </div>
          </div>

          <div class="oryx-contact-form__group">
            <label for="cf-message"
              data-ar-label="<?php esc_attr_e( 'وصف المشروع', 'oryx-ai' ); ?>"><?php esc_html_e( 'Message / Project Description', 'oryx-ai' ); ?> <span aria-hidden="true">*</span></label>
            <textarea id="cf-message" name="message" rows="5" required
              placeholder="<?php esc_attr_e( 'Tell us about your project, your goals, and any timeline constraints...', 'oryx-ai' ); ?>"
              data-ar-placeholder="<?php esc_attr_e( 'أخبرنا عن مشروعك وأهدافك وأي قيود على الجدول الزمني...', 'oryx-ai' ); ?>"></textarea>
            <span class="oryx-contact-form__error" role="alert"></span>
          </div>

          <div class="oryx-contact-form__group">
            <label for="cf-source"
              data-ar-label="<?php esc_attr_e( 'كيف عرفت عنا؟', 'oryx-ai' ); ?>"><?php esc_html_e( 'How did you hear about us?', 'oryx-ai' ); ?></label>
            <select id="cf-source" name="source">
              <option value=""><?php esc_html_e( '— Select —', 'oryx-ai' ); ?></option>
              <option value="google"><?php esc_html_e( 'Google', 'oryx-ai' ); ?></option>
              <option value="linkedin"><?php esc_html_e( 'LinkedIn', 'oryx-ai' ); ?></option>
              <option value="referral"><?php esc_html_e( 'Referral', 'oryx-ai' ); ?></option>
              <option value="social"><?php esc_html_e( 'Social Media', 'oryx-ai' ); ?></option>
              <option value="other"><?php esc_html_e( 'Other', 'oryx-ai' ); ?></option>
            </select>
          </div>

          <button type="submit" class="oryx-btn oryx-btn--primary oryx-btn--full oryx-contact-form__submit">
            <?php esc_html_e( 'Send Message →', 'oryx-ai' ); ?>
          </button>

          <p class="oryx-contact-form__privacy">
            🔒 <?php esc_html_e( 'Your data is safe. We never share your info.', 'oryx-ai' ); ?>
          </p>

        </form>

        <!-- Success State (hidden by default, shown by JS) -->
        <div class="oryx-contact-success" id="oryx-contact-success" hidden aria-live="polite">
          <div class="oryx-contact-success__icon" aria-hidden="true">✅</div>
          <h3><?php esc_html_e( 'Message sent!', 'oryx-ai' ); ?></h3>
          <p><?php esc_html_e( 'We\'ll be in touch within 24 hours. Watch your inbox!', 'oryx-ai' ); ?></p>
        </div>
      </div><!-- /.oryx-contact-form-wrap -->

      <!-- Right: Contact Details Card -->
      <div class="oryx-contact-details">
        <div class="oryx-contact-details__card">
          <h3 class="oryx-contact-details__title"><?php esc_html_e( 'Other ways to reach us', 'oryx-ai' ); ?></h3>

          <a href="https://wa.me/966500000000" class="oryx-contact-details__item" target="_blank" rel="noopener noreferrer">
            <svg class="oryx-contact-details__icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            <div>
              <strong>WhatsApp</strong>
              <span>+966 50 000 0000</span>
            </div>
          </a>

          <a href="mailto:hello@oryx.ai" class="oryx-contact-details__item">
            <svg class="oryx-contact-details__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <div>
              <strong>Email</strong>
              <span>hello@oryx.ai</span>
            </div>
          </a>

          <div class="oryx-contact-details__item">
            <svg class="oryx-contact-details__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <div>
              <strong><?php esc_html_e( 'Location', 'oryx-ai' ); ?></strong>
              <span><?php esc_html_e( 'Riyadh, Saudi Arabia', 'oryx-ai' ); ?></span>
            </div>
          </div>

          <div class="oryx-contact-details__hours">
            <strong><?php esc_html_e( 'Office Hours', 'oryx-ai' ); ?></strong>
            <span><?php esc_html_e( 'Sun–Thu, 9am–6pm GST', 'oryx-ai' ); ?></span>
          </div>

          <hr class="oryx-contact-details__divider" aria-hidden="true">

          <div class="oryx-contact-details__urgent">
            <p><?php esc_html_e( 'Emergency / Urgent project?', 'oryx-ai' ); ?></p>
            <a href="https://wa.me/966500000000?text=URGENT" class="oryx-btn oryx-btn--primary oryx-btn--full" target="_blank" rel="noopener noreferrer">
              <svg viewBox="0 0 24 24" fill="currentColor" style="width:16px;height:16px" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
              <?php esc_html_e( 'WhatsApp Us Now', 'oryx-ai' ); ?>
            </a>
          </div>
        </div>
      </div><!-- /.oryx-contact-details -->

    </div><!-- /.oryx-contact-form-grid -->
  </div>
</section>
<!-- /wp:html -->
