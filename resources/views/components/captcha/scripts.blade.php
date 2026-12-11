@if (\App\Support\Captcha::anyEnabled())
    <script>
        (() => {
            const widgets = '.g-recaptcha, .cf-turnstile';
            const submitters = 'button[type="submit"], button:not([type]), input[type="submit"]';

            const solved = (form) => Array.from(form.querySelectorAll(widgets)).every((widget) => {
                const token = widget.querySelector('[name="g-recaptcha-response"], [name="cf-turnstile-response"]');

                return token !== null && token.value.trim() !== '';
            });

            const refresh = () => document.querySelectorAll('form').forEach((form) => {
                if (! form.querySelector(widgets)) {
                    return;
                }

                const ready = solved(form);

                form.querySelectorAll(submitters).forEach((button) => {
                    if (ready && button.hasAttribute('data-captcha-locked')) {
                        button.disabled = false;
                        button.removeAttribute('data-captcha-locked');
                    } else if (! ready && ! button.disabled) {
                        button.disabled = true;
                        button.setAttribute('data-captcha-locked', '');
                    }
                });
            });

            window.atomCaptchaChanged = () => setTimeout(refresh);

            document.addEventListener('submit', (event) => {
                if (event.target.querySelector(widgets) && ! solved(event.target)) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                }
            }, true);

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', refresh);
            } else {
                refresh();
            }
        })();
    </script>
@endif

@if (\App\Support\Captcha::recaptchaEnabled())
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif

@if (\App\Support\Captcha::turnstileEnabled())
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endif
