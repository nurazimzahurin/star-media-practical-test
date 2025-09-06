<div id="consent-box" class="hidden fixed inset-0 bg-black/75 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded shadow max-w-lg text-center">
        <p class="mb-4">
            Cookies are necessary for this website to function properly, for performance measurement, and to provide you with the best experience.
        </p>
        <p class="mb-4">
            By continuing to access or use this site, you acknowledge and consent to our 
            <a href="{{ route('terms') }}" class="text-blue-600 underline">Terms & Conditions</a> and 
            <a href="{{ route('privacy') }}" class="text-blue-600 underline">Privacy Statement</a>.
        </p>
        <div class="flex justify-center space-x-4">
            <input type="hidden" id="consentVersion" name="consentVersion" value="{!! $consentVersion !!}">
            <button id="accept-consent" class="bg-blue-600 text-white px-4 py-2 rounded">Accept</button>
            <button id="decline-consent" class="bg-gray-400 text-white px-4 py-2 rounded">Decline</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const consent_box = document.getElementById('consent-box');

    if (!document.cookie.includes("user_consent")) {
        consent_box.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    } else {
        getConsent().then(valid => {
            if (!valid) {
                consent_box.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        });
    }

    document.getElementById('accept-consent').addEventListener('click', function(){
        storeConsent(true).then(success => {
            if (!success) {
                console.error("Cookies not created, proceeding anyway.");
            }
        })
        .finally(() => {
            consent_box.classList.add('hidden');
            document.body.style.overflow = 'auto';
        });
    });

    document.getElementById('decline-consent').addEventListener('click', function(){
        storeConsent(false).then(success => {
            if (!success) {
                console.error("Cookies not created, proceeding anyway.");
            }
        })
        .finally(() => {
            consent_box.classList.add('hidden');
            document.body.style.overflow = 'auto';
        });
    });
});
</script>