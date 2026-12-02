<?php
namespace Tests\Feature;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SerialTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
    }
    private function serial(array $overrides = []): array
    {
        return array_replace(['id' => 526, 'name' => 'The Office', 'language' => 'English',
            'status' => 'Ended', 'genres' => ['Comedy'], 'rating' => ['average' => 8.5],
            'image' => null, 'summary' => '<p>Sample summary.</p>'], $overrides);
    }
    public function test_home_does_not_call_api(): void
    {
        $this->get('/')->assertOk()->assertSee('Mulai petualanganmu');
        Http::assertNothingSent();
    }
    public function test_short_keyword_is_rejected(): void
    {
        $this->get('/?q=a')->assertOk()->assertSee('Masukkan minimal 2 karakter.');
        Http::assertNothingSent();
    }
    public function test_invalid_array_keyword_is_rejected(): void
    {
        $this->get('/?q[]=office')->assertOk()->assertSee('Judul serial harus berupa teks.');
        Http::assertNothingSent();
    }
    public function test_search_renders_results_and_missing_poster(): void
    {
        Http::fake(['api.tvmaze.com/search/shows*' => Http::response([['show' => $this->serial()]])]);
        $this->get('/?q=office')->assertOk()->assertSee('The Office')->assertSee('Poster belum tersedia')->assertSee('Lihat detail');
        Http::assertSent(fn ($request) => str_contains($request->url(), 'q=office'));
    }
    public function test_filter_genre(): void
    {
        Http::fake(['api.tvmaze.com/search/shows*' => Http::response([
            ['show' => $this->serial()], ['show' => $this->serial(['id' => 9, 'name' => 'Drama Contoh', 'genres' => ['Drama']])],
        ])]);
        $this->get('/?q=office&genre=Comedy')->assertOk()->assertSee('The Office')->assertDontSee('Drama Contoh');
    }
    public function test_empty_search(): void
    {
        Http::fake(['api.tvmaze.com/search/shows*' => Http::response([])]);
        $this->get('/?q=zzzz')->assertOk()->assertSee('Serial tidak ditemukan');
    }
    public function test_detail_and_summary(): void
    {
        Http::fake(['api.tvmaze.com/shows/526' => Http::response($this->serial())]);
        $this->get('/serial/526')->assertOk()->assertSee('The Office')->assertSee('Sample summary.')->assertDontSee('<p>Sample summary.</p>', false)->assertSee('Sumber data di TVmaze');
    }
    public function test_invalid_id(): void
    {
        $this->get('/serial/abc')->assertNotFound();
        Http::assertNothingSent();
    }
    public function test_missing_id(): void
    {
        Http::fake(['api.tvmaze.com/shows/0' => Http::response([], 404)]);
        $this->get('/serial/0')->assertNotFound();
    }
    public function test_rate_limit(): void
    {
        Http::fake(['api.tvmaze.com/search/shows*' => Http::response([], 429)]);
        $this->get('/?q=office')->assertOk()->assertSee('Batas akses API tercapai.');
    }
    public function test_server_error(): void
    {
        Http::fake(['api.tvmaze.com/search/shows*' => Http::response([], 503)]);
        $this->get('/?q=office')->assertOk()->assertSee('API belum dapat melayani permintaan ini.');
    }
    public function test_connection_error(): void
    {
        Http::fake(['api.tvmaze.com/search/shows*' => Http::failedConnection()]);
        $this->get('/?q=office')->assertOk()->assertSee('Koneksi ke API gagal.');
    }
    public function test_malformed_data(): void
    {
        Http::fake(['api.tvmaze.com/search/shows*' => Http::response([['bad' => 'data']])]);
        $this->get('/?q=office')->assertOk()->assertSee('Format data API tidak sesuai.');
    }
}
