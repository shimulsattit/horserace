<?php
namespace Tests\Feature;
use App\Support\AffiliateLink;
use Tests\TestCase;
class AffiliateAdSenseReadinessTest extends TestCase {
    public function test_placeholder_affiliate_links_are_hidden(): void {
        $this->assertNull(AffiliateLink::real('https://example.com/watch-live'));
        $this->assertNull(AffiliateLink::real(null));
        $this->assertSame('https://partner.example.org/x', AffiliateLink::real('https://partner.example.org/x'));
    }
    public function test_ads_txt_hidden_without_publisher_id(): void {
        config(['adsense.publisher_id' => null]);
        $this->get('/ads.txt')->assertNotFound();
    }
    public function test_ads_txt_with_publisher_id(): void {
        config(['adsense.publisher_id' => 'ca-pub-1234567890123456']);
        $this->get('/ads.txt')->assertOk()->assertSee('google.com, pub-1234567890123456, DIRECT');
    }
}
