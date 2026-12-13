{{-- AdSense slot: renders ONLY after approval (ADSENSE_ENABLED + publisher ID + slot ID in .env).
     No fake ad boxes are shown to visitors or AdSense reviewers before approval. --}}
@if (config('adsense.enabled') && config('adsense.publisher_id') && config('adsense.slot_in_content'))
<div class="ad-slot" aria-label="Advertisement">
    <span>Advertisement</span>
    <ins class="adsbygoogle" style="display:block"
         data-ad-client="{{ config('adsense.publisher_id') }}"
         data-ad-slot="{{ config('adsense.slot_in_content') }}"
         data-ad-format="auto" data-full-width-responsive="true"></ins>
    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
</div>
@endif
