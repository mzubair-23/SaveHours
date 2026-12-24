@csrf
<input type="hidden" name="form_token" value="{{ App\Support\FormGuard::token() }}">
<input type="text" name="fax_number" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="display:none">
@if (App\Support\FormGuard::turnstileEnabled())
<div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-appearance="interaction-only"></div>
@endif
