@if(\App\Services\RecaptchaService::isEnabled())
    <input type="hidden" name="g-recaptcha-response" data-recaptcha-action="{{ $action }}">
    <p data-recaptcha-error role="alert" hidden>Spam protection could not verify your submission. Please try again.</p>
    @once
        @push('scripts')
            @php($siteKey = \App\Services\RecaptchaService::siteKey())
            <script src="https://www.google.com/recaptcha/api.js?render={{ rawurlencode($siteKey) }}" defer></script>
            <script>
                const recaptchaSiteKey = @js($siteKey);
                document.querySelectorAll('input[data-recaptcha-action]').forEach((field) => {
                    const form = field.form;
                    const error = form.querySelector('[data-recaptcha-error]');
                    let pending = false;

                    form.addEventListener('submit', async (event) => {
                        event.preventDefault();
                        if (pending) return;
                        pending = true;
                        error.hidden = true;
                        let timeout;

                        try {
                            const token = await new Promise((resolve, reject) => {
                                timeout = setTimeout(reject, 15000);
                                grecaptcha.ready(async () => {
                                    try {
                                        resolve(await grecaptcha.execute(recaptchaSiteKey, {action: field.dataset.recaptchaAction}));
                                    } catch (err) {
                                        reject(err);
                                    }
                                });
                            });
                            if (!token) throw new Error('Missing reCAPTCHA token');
                            if (form.reportValidity()) {
                                field.value = token;
                                form.submit();
                            }
                        } catch {
                            error.hidden = false;
                        } finally {
                            clearTimeout(timeout);
                            pending = false;
                        }
                    });
                });
            </script>
        @endpush
    @endonce
@endif
